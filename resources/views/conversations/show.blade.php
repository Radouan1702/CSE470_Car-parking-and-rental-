@extends('layouts.app')

@section('title', 'Conversation')

@section('content')
<div class="container py-4">
    @php
        $me = auth()->id();
        $partner = $conversation->user_one_id === $me ? $conversation->userTwo : $conversation->userOne;
    @endphp

    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="mb-0">{{ $partner?->name ?? 'Conversation' }}</h4>
            <small class="text-muted">Conversation #{{ $conversation->id }}</small>
        </div>
        <a href="{{ route('conversations.index') }}" class="btn btn-outline-secondary btn-sm">Back</a>
    </div>

    <div class="card mb-3">
        <div class="card-body" style="max-height: 60vh; overflow-y: auto;">
            @forelse ($conversation->messages as $m)
                <div class="mb-3">
                    <div class="d-flex {{ $m->sender_id === $me ? 'justify-content-end' : 'justify-content-start' }}">
                        <div class="p-2 rounded {{ $m->sender_id === $me ? 'bg-primary text-white' : 'bg-light' }}" style="max-width: 75%;">
                            <div class="small {{ $m->sender_id === $me ? 'text-white-50' : 'text-muted' }}">
                                {{ $m->sender?->name ?? 'User' }} · {{ $m->created_at->diffForHumans() }}
                            </div>
                            <div>{{ $m->body }}</div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-muted">No messages yet.</div>
            @endforelse
        </div>
        <div class="card-footer">
            <form method="POST" action="{{ route('conversations.messages.store', $conversation) }}" class="d-flex gap-2">
                @csrf
                <input type="text" name="body" class="form-control" placeholder="Type a message..." required>
                <button class="btn btn-primary" type="submit">Send</button>
            </form>
            @error('body')
                <div class="text-danger small mt-2">{{ $message }}</div>
            @enderror
        </div>
    </div>
</div>
@endsection



