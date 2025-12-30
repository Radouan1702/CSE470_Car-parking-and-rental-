<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    /**
     * Display all conversations for the authenticated user.
     */
    public function index()
    {
        $conversations = Auth::user()->conversations()
            ->with(['user1', 'user2', 'messages' => function($query) {
                $query->latest()->limit(1);
            }])
            ->orderBy('last_message_at', 'desc')
            ->paginate(20);

        return view('messages.index', compact('conversations'));
    }

    /**
     * Show a specific conversation.
     */
    public function show(Conversation $conversation)
    {
        // Check if user is part of this conversation
        if ($conversation->user1_id !== Auth::id() && $conversation->user2_id !== Auth::id()) {
            abort(403, 'Unauthorized access to this conversation.');
        }

        $conversation->load(['user1', 'user2', 'messages.sender']);
        
        // Mark messages as read
        $conversation->markAsRead(Auth::id());

        $otherUser = $conversation->getOtherUser(Auth::id());

        return view('messages.show', compact('conversation', 'otherUser'));
    }

    /**
     * Start a new conversation or redirect to existing one.
     */
    public function start(Request $request)
    {
        $validated = $request->validate([
            'recipient_id' => 'required|exists:users,id',
            'subject' => 'nullable|string|max:255',
            'type' => 'required|in:parking,rental,general',
            'reference_id' => 'nullable|integer',
            'message' => 'required|string|max:2000',
        ]);

        if ($validated['recipient_id'] == Auth::id()) {
            return back()->with('error', 'You cannot message yourself.');
        }

        // Check if conversation already exists
        $existingConversation = Conversation::where(function ($query) use ($validated) {
            $query->where('user1_id', Auth::id())
                  ->where('user2_id', $validated['recipient_id']);
        })->orWhere(function ($query) use ($validated) {
            $query->where('user1_id', $validated['recipient_id'])
                  ->where('user2_id', Auth::id());
        })->first();

        if ($existingConversation) {
            // Add message to existing conversation
            Message::create([
                'conversation_id' => $existingConversation->id,
                'sender_id' => Auth::id(),
                'message' => $validated['message'],
            ]);

            $existingConversation->updateLastMessageTime();

            return redirect()->route('messages.show', $existingConversation)
                ->with('success', 'Message sent successfully!');
        }

        // Create new conversation
        $conversation = Conversation::create([
            'user1_id' => Auth::id(),
            'user2_id' => $validated['recipient_id'],
            'subject' => $validated['subject'],
            'type' => $validated['type'],
            'reference_id' => $validated['reference_id'],
            'last_message_at' => now(),
        ]);

        // Create first message
        Message::create([
            'conversation_id' => $conversation->id,
            'sender_id' => Auth::id(),
            'message' => $validated['message'],
        ]);

        return redirect()->route('messages.show', $conversation)
            ->with('success', 'Conversation started successfully!');
    }

    /**
     * Send a message in an existing conversation.
     */
    public function send(Request $request, Conversation $conversation)
    {
        // Check if user is part of this conversation
        if ($conversation->user1_id !== Auth::id() && $conversation->user2_id !== Auth::id()) {
            abort(403, 'Unauthorized access to this conversation.');
        }

        $validated = $request->validate([
            'message' => 'required|string|max:2000',
            'attachments.*' => 'nullable|file|max:5120', // 5MB max per file
        ]);

        // Handle file attachments
        $attachments = [];
        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $path = $file->store('message-attachments', 'public');
                $attachments[] = [
                    'name' => $file->getClientOriginalName(),
                    'path' => $path,
                    'size' => $file->getSize(),
                ];
            }
        }

        // Create message
        Message::create([
            'conversation_id' => $conversation->id,
            'sender_id' => Auth::id(),
            'message' => $validated['message'],
            'attachments' => !empty($attachments) ? $attachments : null,
        ]);

        // Update conversation timestamp
        $conversation->updateLastMessageTime();

        // Send notification to other user
        $otherUser = $conversation->getOtherUser(Auth::id());
        $otherUser->notify(new \App\Notifications\NewMessage($conversation, Auth::user()));

        if ($request->ajax()) {
            return response()->json(['success' => true]);
        }

        return back()->with('success', 'Message sent successfully!');
    }

    /**
     * Delete a conversation.
     */
    public function destroy(Conversation $conversation)
    {
        // Check if user is part of this conversation
        if ($conversation->user1_id !== Auth::id() && $conversation->user2_id !== Auth::id()) {
            abort(403, 'Unauthorized access to this conversation.');
        }

        $conversation->delete();

        return redirect()->route('messages.index')
            ->with('success', 'Conversation deleted successfully!');
    }

    /**
     * Get unread messages count (AJAX).
     */
    public function unreadCount()
    {
        $count = Auth::user()->conversations()
            ->get()
            ->sum(function($conversation) {
                return $conversation->getUnreadCount(Auth::id());
            });

        return response()->json(['count' => $count]);
    }

    /**
     * Load more messages (AJAX for infinite scroll).
     */
    public function loadMessages(Conversation $conversation, Request $request)
    {
        // Check if user is part of this conversation
        if ($conversation->user1_id !== Auth::id() && $conversation->user2_id !== Auth::id()) {
            abort(403);
        }

        $messages = $conversation->messages()
            ->with('sender')
            ->where('id', '<', $request->before_id)
            ->orderBy('created_at', 'desc')
            ->limit(20)
            ->get();

        return response()->json($messages);
    }
}
