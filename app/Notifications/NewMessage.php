<?php

namespace App\Notifications;

use App\Models\Conversation;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewMessage extends Notification
{
    use Queueable;

    protected $conversation;
    protected $sender;

    public function __construct(Conversation $conversation, User $sender)
    {
        $this->conversation = $conversation;
        $this->sender = $sender;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toArray($notifiable)
    {
        return [
            'type' => 'new_message',
            'conversation_id' => $this->conversation->id,
            'sender_id' => $this->sender->id,
            'sender_name' => $this->sender->name,
            'message' => 'You have a new message from ' . $this->sender->name,
        ];
    }
}
