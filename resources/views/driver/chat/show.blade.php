@extends('layouts.app')

@section('title', 'Chat with Customer')

@section('content')
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-3 col-lg-2 d-md-block bg-dark sidebar">
            <div class="position-sticky pt-3">
                <div class="text-center mb-4">
                    @if($driver->photo)
                        <img src="{{ asset('storage/' . $driver->photo) }}" alt="Driver Avatar" class="rounded-circle mb-2" width="60" height="60">
                    @else
                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center mb-2" width="60" height="60">
                            {{ substr($driver->name ?? 'D', 0, 1) }}
                        </div>
                    @endif
                    <h6 class="text-white">{{ $driver->name }}</h6>
                </div>
                
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link text-white" href="{{ route('driver.dashboard') }}">
                            <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="{{ route('driver.chat.index') }}">
                            <i class="fas fa-comments me-2"></i>All Chats
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <div>
                    <h1 class="h2">Chat with {{ $booking->user->name ?? $booking->customer_name ?? 'Customer' }}</h1>
                    <p class="text-muted">{{ $booking->car->brand ?? 'Vehicle' }} {{ $booking->car->model ?? '' }} • {{ $booking->pickup_date ? \Carbon\Carbon::parse($booking->pickup_date)->format('d/m/Y H:i') : 'N/A' }}</p>
                </div>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <span class="badge bg-{{ $booking->status === 'confirmed' ? 'success' : ($booking->status === 'in_progress' ? 'warning' : 'secondary') }}">
                        {{ ucfirst(str_replace('_', ' ', $booking->status)) }}
                    </span>
                </div>
            </div>

            <!-- Chat Container -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header bg-primary text-white">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-0">{{ $booking->user->name ?? $booking->customer_name ?? 'Customer' }}</h6>
                                    <small>{{ $booking->customer_phone ?? 'N/A' }}</small>
                                </div>
                                <div>
                                    <span class="badge bg-light text-dark">{{ $booking->car->brand ?? 'Vehicle' }} {{ $booking->car->model ?? '' }}</span>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Chat Messages -->
                        <div class="card-body chat-messages" id="chatMessages" style="height: 400px; overflow-y: auto;">
                            @foreach($chats ?? [] as $chat)
                            <div class="message {{ $chat->sender_type === 'driver' ? 'message-sent' : 'message-received' }}">
                                <div class="message-content">
                                    <div class="message-header">
                                        <strong>{{ $chat->sender_name ?? 'Unknown' }}</strong>
                                        <small class="text-muted">{{ $chat->created_at->format('H:i') }}</small>
                                    </div>
                                    <div class="message-body">
                                        @if($chat->message_type === 'text')
                                            {{ $chat->message }}
                                        @elseif($chat->message_type === 'image')
                                            <img src="{{ asset('storage/' . $chat->file_path) }}" alt="Image" class="img-fluid" style="max-width: 200px;">
                                        @elseif($chat->message_type === 'file')
                                            <a href="{{ asset('storage/' . $chat->file_path) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-download me-1"></i>Download File
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        
                        <!-- Chat Input -->
                        <div class="card-footer">
                            <form id="chatForm" enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" name="booking_id" value="{{ $booking->id }}">
                                <div class="input-group">
                                    <input type="text" class="form-control" id="messageInput" name="message" placeholder="Type your message..." required>
                                    <input type="file" class="form-control" id="fileInput" name="file" accept="image/*,.pdf,.doc,.docx" style="display: none;">
                                    <button type="button" class="btn btn-outline-secondary" onclick="document.getElementById('fileInput').click()">
                                        <i class="fas fa-paperclip"></i>
                                    </button>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-paper-plane"></i>
                                    </button>
                                </div>
                                <div class="mt-2">
                                    <small class="text-muted">Press Enter to send message</small>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.chat-messages {
    background-color: #f8f9fa;
    border: 1px solid #dee2e6;
}

.message {
    margin-bottom: 15px;
    display: flex;
}

.message-sent {
    justify-content: flex-end;
}

.message-received {
    justify-content: flex-start;
}

.message-content {
    max-width: 70%;
    padding: 10px 15px;
    border-radius: 18px;
    position: relative;
}

.message-sent .message-content {
    background-color: #007bff;
    color: white;
    border-bottom-right-radius: 4px;
}

.message-received .message-content {
    background-color: white;
    color: #333;
    border: 1px solid #dee2e6;
    border-bottom-left-radius: 4px;
}

.message-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 5px;
}

.message-header strong {
    font-size: 0.9em;
}

.message-header small {
    font-size: 0.8em;
}

.message-body {
    word-wrap: break-word;
}

.message-sent .message-header small {
    color: rgba(255,255,255,0.8);
}

.message-received .message-header small {
    color: #6c757d;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const chatMessages = document.getElementById('chatMessages');
    const chatForm = document.getElementById('chatForm');
    const messageInput = document.getElementById('messageInput');
    const fileInput = document.getElementById('fileInput');
    
    // Auto-scroll to bottom
    chatMessages.scrollTop = chatMessages.scrollHeight;
    
    // Handle form submission
    chatForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(chatForm);
        
        fetch('/driver/chat/send', {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Add message to chat
                addMessageToChat(data.chat);
                messageInput.value = '';
                fileInput.value = '';
            } else {
                alert('Failed to send message');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Failed to send message');
        });
    });
    
    // Handle Enter key
    messageInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            chatForm.dispatchEvent(new Event('submit'));
        }
    });
    
    // Auto-refresh messages every 5 seconds
    setInterval(loadMessages, 5000);
    
    function loadMessages() {
        fetch(`/driver/chat/messages/{{ $booking->id }}`)
            .then(response => response.json())
            .then(data => {
                // Update chat with new messages
                updateChatMessages(data);
            })
            .catch(error => console.error('Error loading messages:', error));
    }
    
    function addMessageToChat(chat) {
        const messageDiv = document.createElement('div');
        messageDiv.className = 'message message-sent';
        messageDiv.innerHTML = `
            <div class="message-content">
                <div class="message-header">
                    <strong>You</strong>
                    <small class="text-muted">${new Date().toLocaleTimeString()}</small>
                </div>
                <div class="message-body">
                    ${chat.message}
                </div>
            </div>
        `;
        
        chatMessages.appendChild(messageDiv);
        chatMessages.scrollTop = chatMessages.scrollHeight;
    }
    
    function updateChatMessages(messages) {
        // This would update the chat with new messages
        // Implementation depends on your specific needs
    }
});
</script>
@endsection
