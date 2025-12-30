@extends('layouts.carbook')
@section('title', 'Messages')

@section('content')
<section class="hero-wrap hero-wrap-2 js-fullheight" style="background-image: url('{{ asset('carbook/images/bg_3.jpg') }}'); height: 250px;" data-stellar-background-ratio="0.5">
    <div class="overlay"></div>
    <div class="container">
        <div class="row no-gutters slider-text js-fullheight align-items-end justify-content-start" style="height: 250px;">
            <div class="col-md-9 ftco-animate pb-5">
                <p class="breadcrumbs"><span class="mr-2"><a href="{{ route('welcome') }}">Home <i class="ion-ios-arrow-forward"></i></a></span> <span>Messages <i class="ion-ios-arrow-forward"></i></span></p>
                <h1 class="mb-3 bread">My Messages</h1>
            </div>
        </div>
    </div>
</section>

<section class="ftco-section">
    <div class="container">
        <div class="row">
            <div class="col-md-4">
                <!-- Conversations List -->
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <i class="fas fa-comments"></i> Conversations
                    </div>
                    <div class="list-group list-group-flush" style="max-height: 600px; overflow-y: auto;">
                        @forelse($conversations as $conversation)
                            @php
                                $otherUser = $conversation->getOtherUser(Auth::id());
                                $lastMessage = $conversation->getLastMessage();
                                $unreadCount = $conversation->getUnreadCount(Auth::id());
                            @endphp
                            <a href="{{ route('messages.show', $conversation) }}" class="list-group-item list-group-item-action {{ request()->route('conversation') && request()->route('conversation')->id == $conversation->id ? 'active' : '' }}">
                                <div class="d-flex w-100 justify-content-between">
                                    <h6 class="mb-1">
                                        <i class="fas fa-user-circle"></i> {{ $otherUser->name }}
                                        @if($unreadCount > 0)
                                            <span class="badge badge-danger ml-2">{{ $unreadCount }}</span>
                                        @endif
                                    </h6>
                                    <small>{{ $conversation->last_message_at ? $conversation->last_message_at->diffForHumans() : '' }}</small>
                                </div>
                                @if($lastMessage)
                                    <p class="mb-1 text-truncate">{{ Str::limit($lastMessage->message, 50) }}</p>
                                @endif
                                <small class="text-muted">
                                    <i class="fas fa-tag"></i> {{ ucfirst($conversation->type) }}
                                </small>
                            </a>
                        @empty
                            <div class="list-group-item text-center text-muted">
                                <i class="fas fa-inbox fa-3x mb-3"></i>
                                <p>No conversations yet</p>
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- Pagination -->
                @if($conversations->hasPages())
                    <div class="mt-3">
                        {{ $conversations->links() }}
                    </div>
                @endif
            </div>

            <div class="col-md-8">
                <!-- Message Placeholder -->
                <div class="card">
                    <div class="card-body text-center py-5">
                        <i class="fas fa-comment-dots fa-5x text-muted mb-4"></i>
                        <h4>Select a conversation</h4>
                        <p class="text-muted">Choose a conversation from the list to view messages</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    // Auto-refresh unread count
    setInterval(function() {
        fetch('{{ route('messages.unread-count') }}')
            .then(response => response.json())
            .then(data => {
                const badge = document.getElementById('unread-badge');
                if (data.count > 0) {
                    badge.textContent = data.count;
                    badge.style.display = 'inline';
                } else {
                    badge.style.display = 'none';
                }
            });
    }, 30000); // Every 30 seconds
</script>
@endsection
