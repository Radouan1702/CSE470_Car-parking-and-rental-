@extends('layouts.app')

@section('title', 'Messages')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Messages</h3>
    </div>

    <div class="card">
        <div class="list-group list-group-flush">
            @forelse ($conversations as $c)
                @php
                    $me = auth()->id();
                    $partner = $c->user_one_id === $me ? $c->userTwo : $c->userOne;
                @endphp
                <a href="{{ route('conversations.show', $c) }}" class="list-group-item list-group-item-action">
                    <div class="d-flex justify-content-between">
                        <div>
                            <strong>{{ $partner?->name ?? 'User' }}</strong>
                            <div class="text-muted small">
                                {{ $c->lastMessage?->body ? Str::limit($c->lastMessage->body, 80) : 'No messages yet' }}
                            </div>
                        </div>
                        <div class="text-muted small">
                            {{ $c->lastMessage?->created_at?->diffForHumans() }}
                        </div>
                    </div>
                </a>
            @empty
                <div class="list-group-item text-muted">
                    No conversations yet.
                </div>
            @endforelse
        </div>
    </div>

    <div class="mt-3">
        {{ $conversations->links() }}
    </div>
</div>
@endsection



