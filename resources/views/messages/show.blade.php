@extends('layouts.carbook')
@section('title', 'Conversation')

@section('content')
<section class="hero-wrap hero-wrap-2 js-fullheight" style="background-image: url('{{ asset('carbook/images/bg_3.jpg') }}'); height: 250px;" data-stellar-background-ratio="0.5">
    <div class="overlay"></div>
    <div class="container">
        <div class="row no-gutters slider-text js-fullheight align-items-end justify-content-start" style="height: 250px;">
            <div class="col-md-9 ftco-animate pb-5">
                <p class="breadcrumbs">
                    <span class="mr-2"><a href="{{ route('welcome') }}">Home <i class="ion-ios-arrow-forward"></i></a></span>
                    <span class="mr-2"><a href="{{ route('messages.index') }}">Messages <i class="ion-ios-arrow-forward"></i></a></span>
                    <span>{{ $otherUser->name }} <i class="ion-ios-arrow-forward"></i></span>
                </p>
                <h1 class="mb-3 bread">Chat with {{ $otherUser->name }}</h1>
            </div>
        </div>
    </div>
</section>

<section class="ftco-section">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <!-- Chat Header -->
                    <div class="card-header bg-primary text-white">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <i class="fas fa-user-circle fa-2x"></i>
                                <strong class="ml-2">{{ $otherUser->name }}</strong>
                                @if($conversation->subject)
                                    <span class="ml-3"><i class="fas fa-tag"></i> {{ $conversation->subject }}</span>
                                @endif
                            </div>
                            <div>
                                <a href="{{ route('messages.index') }}" class="btn btn-sm btn-light">
                                    <i class="fas fa-arrow-left"></i> Back
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Messages Container -->
                    <div class="card-body" style="height: 500px; overflow-y: auto;" id="messagesContainer">
                        @foreach($conversation->messages as $message)
                            <div class="message mb-3 {{ $message->sender_id == Auth::id() ? 'text-right' : '' }}">
                                <div class="d-inline-block" style="max-width: 70%;">
                                    <div class="card {{ $message->sender_id == Auth::id() ? 'bg-primary text-white' : 'bg-light' }}">
                                        <div class="card-body py-2 px-3">
                                            @if($message->sender_id != Auth::id())
                                                <strong class="d-block mb-1">{{ $message->sender->name }}</strong>
                                            @endif
                                            <p class="mb-1">{{ $message->message }}</p>
                                            
                                            @if($message->attachments)
                                                <div class="attachments mt-2">
                                                    @foreach($message->attachments as $attachment)
                                                        <a href="{{ asset('storage/' . $attachment['path']) }}" target="_blank" class="btn btn-sm {{ $message->sender_id == Auth::id() ? 'btn-light' : 'btn-primary' }}">
                                                            <i class="fas fa-paperclip"></i> {{ $attachment['name'] }}
                                                        </a>
                                                    @endforeach
                                                </div>
                                            @endif
                                            
                                            <small class="text-muted d-block mt-1">
                                                {{ $message->created_at->format('M d, Y h:i A') }}
                                                @if($message->sender_id == Auth::id() && $message->is_read)
                                                    <i class="fas fa-check-double ml-1"></i>
                                                @endif
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Message Input -->
                    <div class="card-footer">
                        <form action="{{ route('messages.send', $conversation) }}" method="POST" enctype="multipart/form-data" id="messageForm">
                            @csrf
                            <div class="input-group">
                                <input type="text" class="form-control" name="message" id="messageInput" placeholder="Type your message..." required autocomplete="off">
                                <div class="input-group-append">
                                    <label for="attachments" class="btn btn-outline-secondary mb-0">
                                        <i class="fas fa-paperclip"></i>
                                        <input type="file" id="attachments" name="attachments[]" multiple style="display: none;" accept="image/*,.pdf,.doc,.docx">
                                    </label>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-paper-plane"></i> Send
                                    </button>
                                </div>
                            </div>
                            <small id="attachmentInfo" class="text-muted"></small>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    // Auto-scroll to bottom
    function scrollToBottom() {
        const container = document.getElementById('messagesContainer');
        container.scrollTop = container.scrollHeight;
    }

    document.addEventListener('DOMContentLoaded', function() {
        scrollToBottom();

        // Show selected files
        document.getElementById('attachments').addEventListener('change', function(e) {
            const info = document.getElementById('attachmentInfo');
            if (this.files.length > 0) {
                const fileNames = Array.from(this.files).map(f => f.name).join(', ');
                info.textContent = `Attachments: ${fileNames}`;
            } else {
                info.textContent = '';
            }
        });

        // Auto-refresh messages every 10 seconds
        setInterval(function() {
            location.reload();
        }, 10000);
    });

    // Focus on message input
    document.getElementById('messageInput').focus();
</script>
@endsection
