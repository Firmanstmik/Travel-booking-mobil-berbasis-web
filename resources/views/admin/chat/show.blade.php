@extends('layouts.admin')

@section('title', 'Chat - Booking #' . $booking->id)

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h3 mb-0 text-dark fw-bold">
                <i class="fas fa-comment text-primary me-2"></i>
                Chat dengan Driver - Booking #{{ $booking->id }}
            </h1>
            <p class="text-muted mb-0">{{ $booking->customer_name ?? 'N/A' }} - {{ $booking->car->brand ?? 'N/A' }} {{ $booking->car->model ?? 'N/A' }}@if($booking->driver) - Driver: {{ $booking->driver->name ?? 'N/A' }}@endif</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin.chat.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i>Kembali
            </a>
            <a href="{{ route('admin.bookings.show', $booking->id) }}" class="btn btn-outline-primary">
                <i class="fas fa-eye me-1"></i>Detail Booking
            </a>
        </div>
    </div>

    <!-- Chat Container -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-light border-0 py-3">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                <i class="fas fa-car text-primary"></i>
                            </div>
                            <div>
                                <h6 class="mb-0 fw-bold text-dark">Booking #{{ $booking->id }}</h6>
                                <small class="text-muted">{{ $booking->customer_name ?? 'N/A' }} - {{ $booking->car->brand ?? 'N/A' }} {{ $booking->car->model ?? 'N/A' }}</small>
                            </div>
                        </div>
                        <div class="d-flex align-items-center">
                            @if($booking->driver)
                                <div class="bg-success bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 30px; height: 30px;">
                                    <i class="fas fa-user-tie text-success"></i>
                                </div>
                                <small class="text-muted">{{ $booking->driver->name ?? 'N/A' }}</small>
                            @else
                                <span class="badge bg-warning text-dark">Driver belum ditugaskan</span>
                            @endif
                        </div>
                    </div>
                </div>
                
                <!-- Messages Area -->
                <div class="card-body p-0" style="height: 500px; overflow-y: auto;" id="messagesContainer">
                    <div class="p-4">
                        @if($messages->isEmpty())
                        <div class="text-center py-5">
                            <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                                <i class="fas fa-comment-slash fa-2x text-muted"></i>
                            </div>
                            <h5 class="mb-2">Belum ada pesan</h5>
                            <p class="text-muted mb-3">Mulai percakapan@if($booking->driver) dengan driver {{ $booking->driver->name ?? 'N/A' }}@else dengan customer@endif.</p>
                        </div>
                        @else
                            @foreach($messages as $message)
                            <div class="d-flex mb-3 {{ $message->sender_type === 'admin' ? 'justify-content-end' : 'justify-content-start' }}">
                                <div class="d-flex {{ $message->sender_type === 'admin' ? 'flex-row-reverse' : 'flex-row' }} align-items-end" style="max-width: 70%;">
                                    <div class="flex-shrink-0 {{ $message->sender_type === 'admin' ? 'ms-2' : 'me-2' }}">
                                        <div class="bg-{{ $message->sender_type === 'admin' ? 'primary' : 'secondary' }} bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                            <i class="fas fa-{{ $message->sender_type === 'admin' ? 'user-shield' : 'user-tie' }} text-{{ $message->sender_type === 'admin' ? 'primary' : 'secondary' }}"></i>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="bg-{{ $message->sender_type === 'admin' ? 'primary' : 'light' }} text-{{ $message->sender_type === 'admin' ? 'white' : 'dark' }} rounded-3 px-3 py-2 shadow-sm">
                                            <div class="mb-1">
                                                <strong class="small">{{ $message->sender_name ?? 'Unknown' }}</strong>
                                                <small class="opacity-75 ms-2">{{ $message->formatted_time ?? $message->created_at->format('H:i') }}</small>
                                            </div>
                                            <div class="mb-0">{{ $message->message ?? '' }}</div>
                                        </div>
                                        @if($message->sender_type === 'admin')
                                        <div class="text-end mt-1">
                                            <small class="text-muted">
                                                @if($message->is_read)
                                                    <i class="fas fa-check-double text-primary me-1"></i>Dibaca
                                                @else
                                                    <i class="fas fa-check text-muted me-1"></i>Terkirim
                                                @endif
                                            </small>
                                        </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        @endif
                    </div>
                </div>
                
                <!-- Message Input -->
                <div class="card-footer bg-light border-0 py-3">
                    <form id="chat-form" class="d-flex gap-2">
                        @csrf
                        <input type="hidden" name="booking_id" value="{{ $booking->id }}">
                        <div class="flex-grow-1">
                            <textarea name="message" id="message-input" class="form-control" rows="2" 
                                      placeholder="Ketik pesan@if($booking->driver) untuk driver {{ $booking->driver->name ?? 'N/A' }}@else untuk customer@endif..." required></textarea>
                        </div>
                        <div class="flex-shrink-0">
                            <button type="submit" class="btn btn-primary" id="send-btn">
                                <i class="fas fa-paper-plane"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const chatForm = document.getElementById('chat-form');
    const messageInput = document.getElementById('message-input');
    const sendBtn = document.getElementById('send-btn');
    const messagesContainer = document.getElementById('messagesContainer');
    
    // Auto-scroll to bottom
    function scrollToBottom() {
        messagesContainer.scrollTop = messagesContainer.scrollHeight;
    }
    
    // Scroll to bottom on page load
    scrollToBottom();
    
    // Send message
    chatForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const message = messageInput.value.trim();
        if (!message) return;
        
        // Disable send button
        sendBtn.disabled = true;
        sendBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
        
        // Send AJAX request
        fetch('{{ route("admin.chat.store") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                booking_id: {{ $booking->id }},
                message: message,
                message_type: 'text'
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Clear input
                messageInput.value = '';
                
                // Reload page to show new message
                location.reload();
            } else {
                alert('Gagal mengirim pesan: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Gagal mengirim pesan ke driver');
        })
        .finally(() => {
            // Re-enable send button
            sendBtn.disabled = false;
            sendBtn.innerHTML = '<i class="fas fa-paper-plane"></i>';
        });
    });
    
    // Auto-refresh messages every 30 seconds
    setInterval(function() {
        fetch('{{ route("admin.chat.messages", $booking->id) }}?last_message_id=0')
        .then(response => response.json())
        .then(data => {
            if (data.success && data.messages.length > 0) {
                // Check if there are new messages
                const lastMessageId = {{ $messages->isNotEmpty() ? $messages->last()->id : 0 }};
                const newMessages = data.messages.filter(msg => msg.id > lastMessageId);
                
                if (newMessages.length > 0) {
                    location.reload();
                }
            }
        })
        .catch(error => {
            console.error('Auto-refresh error:', error);
        });
    }, 30000);
    
    // Handle Enter key in textarea
    messageInput.addEventListener('keydown', function(e) {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            chatForm.dispatchEvent(new Event('submit'));
        }
    });
});
</script>
@endsection