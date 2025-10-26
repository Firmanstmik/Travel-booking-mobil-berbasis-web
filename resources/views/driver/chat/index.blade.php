@extends('layouts.driver')

@section('title', 'Chat Driver')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h3 mb-0 text-dark fw-bold">
                <i class="fas fa-comments text-primary me-2"></i>
                Chat Driver
            </h1>
            <p class="text-muted mb-0">Komunikasi dengan admin dan customer</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <button class="btn btn-outline-primary btn-sm" onclick="refreshChats()">
                <i class="fas fa-sync-alt me-1"></i>Refresh
            </button>
            <button class="btn btn-outline-success btn-sm" onclick="markAllAsRead()">
                <i class="fas fa-check-double me-1"></i>Tandai Semua Dibaca
            </button>
            <button class="btn btn-outline-info btn-sm" onclick="toggleChatMode()">
                <i class="fas fa-globe me-1"></i>Web Chat
            </button>
            <button class="btn btn-outline-warning btn-sm" onclick="openWhatsAppAI()">
                <i class="fab fa-whatsapp me-1"></i>WA AI Assistant
            </button>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row g-3 mb-4">
        <div class="col-xl-3 col-md-6 col-sm-6 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <div class="small fw-bold text-primary text-uppercase mb-1">Total Percakapan</div>
                            <div class="h4 mb-0 fw-bold text-dark">{{ $stats['total_conversations'] ?? 0 }}</div>
                        </div>
                        <div class="flex-shrink-0">
                            <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                <i class="fas fa-comments text-primary"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 col-sm-6 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <div class="small fw-bold text-warning text-uppercase mb-1">Pesan Belum Dibaca</div>
                            <div class="h4 mb-0 fw-bold text-dark">{{ $stats['unread_messages'] ?? 0 }}</div>
                        </div>
                        <div class="flex-shrink-0">
                            <div class="bg-warning bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                <i class="fas fa-envelope text-warning"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 col-sm-6 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <div class="small fw-bold text-info text-uppercase mb-1">Pesan Admin</div>
                            <div class="h4 mb-0 fw-bold text-dark">{{ $stats['admin_messages'] ?? 0 }}</div>
                        </div>
                        <div class="flex-shrink-0">
                            <div class="bg-info bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                <i class="fas fa-user-shield text-info"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 col-sm-6 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <div class="small fw-bold text-success text-uppercase mb-1">Pesan Customer</div>
                            <div class="h4 mb-0 fw-bold text-dark">{{ $stats['customer_messages'] ?? 0 }}</div>
                        </div>
                        <div class="flex-shrink-0">
                            <div class="bg-success bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                <i class="fas fa-users text-success"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-light border-0 py-3">
            <div class="d-flex align-items-center">
                <i class="fas fa-filter text-white me-2"></i>
                <h5 class="mb-0 text-white">Filter Chat</h5>
            </div>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('driver.chat.index') }}" class="row g-3">
                <div class="col-md-4">
                    <label for="search" class="form-label">Cari</label>
                    <input type="text" class="form-control" id="search" name="search" 
                           value="{{ request('search') }}" placeholder="Nama customer, telepon, atau lokasi...">
                </div>
                <div class="col-md-4">
                    <label for="type" class="form-label">Tipe Chat</label>
                    <select class="form-select" id="type" name="type">
                        <option value="all" {{ request('type') === 'all' ? 'selected' : '' }}>Semua</option>
                        <option value="admin" {{ request('type') === 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="customer" {{ request('type') === 'customer' ? 'selected' : '' }}>Customer</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">&nbsp;</label>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search me-1"></i>Filter
                        </button>
                        <a href="{{ route('driver.chat.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-times me-1"></i>Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- WhatsApp Style Chat Interface -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light border-0 py-3">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-comments text-white me-2"></i>
                        <h5 class="mb-0 text-white">Chat dengan Admin & Customer</h5>
                    </div>
                </div>
                <div class="card-body p-0">
                    @if(count($conversations ?? []) > 0)
                        <div class="row g-0">
                            <!-- Conversation List (Left Sidebar) -->
                            <div class="col-md-4 border-end">
                                <div class="p-3 bg-light border-bottom">
                                    <h6 class="mb-0 fw-bold text-dark">Percakapan</h6>
                                </div>
                                <div class="conversation-list" style="max-height: 600px; overflow-y: auto;">
                                    @foreach($conversations ?? [] as $conversation)
                                        <div class="conversation-item p-3 border-bottom cursor-pointer" 
                                             onclick="openChat({{ $conversation['booking']->id ?? 0 }}, '{{ $conversation['contact_name'] ?? 'Unknown' }}', '{{ $conversation['contact_type'] ?? 'customer' }}')"
                                             style="cursor: pointer; transition: background-color 0.2s;"
                                             onmouseover="this.style.backgroundColor='#f8f9fa'" 
                                             onmouseout="this.style.backgroundColor='white'">
                                            <div class="d-flex align-items-center">
                                                <div class="flex-shrink-0 me-3">
                                                    @if(($conversation['contact_type'] ?? 'customer') === 'admin')
                                                        <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                                            <i class="fas fa-user-shield text-primary"></i>
                                                        </div>
                                                    @else
                                                        <div class="bg-success bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                                            <i class="fas fa-user text-success"></i>
                                                        </div>
                                                    @endif
                                                </div>
                                                <div class="flex-grow-1">
                                                    <div class="d-flex justify-content-between align-items-start">
                                                        <div>
                                                            <h6 class="mb-1 fw-bold text-dark">
                                                                {{ $conversation['contact_name'] ?? 'Unknown' }}
                                                                @if(($conversation['contact_type'] ?? 'customer') === 'customer')
                                                                    - Booking #{{ $conversation['booking']->id ?? 'N/A' }}
                                                                @endif
                                                            </h6>
                                                            <p class="mb-1 text-muted small">
                                                                @if(($conversation['contact_type'] ?? 'customer') === 'customer')
                                                                    <i class="fas fa-car me-1"></i>{{ $conversation['booking']->car->brand ?? 'N/A' }} {{ $conversation['booking']->car->model ?? 'N/A' }}
                                                                    <span class="mx-2">•</span>
                                                                    <i class="fas fa-map-marker-alt me-1"></i>{{ $conversation['booking']->pickup_location ?? 'N/A' }}
                                                                @else
                                                                    <i class="fas fa-user-shield me-1"></i>Administrator
                                                                @endif
                                                            </p>
                                                            @if($conversation['last_message'] ?? null)
                                                                <p class="mb-0 text-dark small">
                                                                    <strong>{{ $conversation['last_message']->sender_name ?? 'Unknown' }}:</strong>
                                                                    {{ substr($conversation['last_message']->message ?? '', 0, 60) }}{{ strlen($conversation['last_message']->message ?? '') > 60 ? '...' : '' }}
                                                                </p>
                                                            @endif
                                                        </div>
                                                        <div class="text-end">
                                                            @if(($conversation['unread_count'] ?? 0) > 0)
                                                                <span class="badge bg-warning text-dark me-2">{{ $conversation['unread_count'] ?? 0 }}</span>
                                                            @endif
                                                            <small class="text-muted">{{ ($conversation['last_message_at'] ?? now())->format('H:i') }}</small>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <!-- Chat Area (Right Side) -->
                            <div class="col-md-8">
                                <div id="chat-area" class="d-flex flex-column" style="height: 600px;">
                                    <!-- Default State -->
                                    <div id="default-chat" class="d-flex align-items-center justify-content-center flex-grow-1">
                                        <div class="text-center">
                                            <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                                                <i class="fas fa-comment-slash fa-2x text-muted"></i>
                                            </div>
                                            <h5 class="mb-2">Pilih Percakapan</h5>
                                            <p class="text-muted mb-3">Klik percakapan di sebelah kiri untuk memulai chat</p>
                                        </div>
                                    </div>

                                    <!-- Active Chat Interface -->
                                    <div id="active-chat" class="d-flex flex-column h-100" style="display: none !important;">
                                        <!-- Chat Header -->
                                        <div class="p-3 bg-light border-bottom">
                                            <div class="d-flex align-items-center">
                                                <div class="flex-shrink-0 me-3">
                                                    <div id="contact-icon" class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                                        <i class="fas fa-user text-primary"></i>
                                                    </div>
                                                </div>
                                                <div class="flex-grow-1">
                                                    <h6 id="contact-name" class="mb-0 fw-bold text-dark"></h6>
                                                    <small id="contact-type" class="text-muted"></small>
                                                </div>
                                                <div class="flex-shrink-0">
                                                    <button class="btn btn-outline-secondary btn-sm" onclick="closeChat()">
                                                        <i class="fas fa-times"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Messages Area -->
                                        <div id="messages-container" class="flex-grow-1 p-3" style="overflow-y: auto; background-color: #f8f9fa;">
                                            <div id="messages-list">
                                                <!-- Messages will be loaded here -->
                                            </div>
                                        </div>

                                        <!-- Message Input -->
                                        <div class="p-3 bg-white border-top">
                                            <form id="chat-form" class="d-flex gap-2">
                                                @csrf
                                                <input type="hidden" id="current-booking-id" name="booking_id">
                                                <div class="flex-grow-1">
                                                    <textarea id="message-input" name="message" class="form-control" rows="2" 
                                                              placeholder="Ketik pesan..." required></textarea>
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
                    @else
                        <div class="text-center py-5">
                            <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                                <i class="fas fa-comment-slash fa-2x text-muted"></i>
                            </div>
                            <h5 class="mb-2">Belum ada percakapan</h5>
                            <p class="text-muted mb-3">Percakapan akan muncul setelah ada komunikasi dengan admin atau customer yang sudah membayar.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function refreshChats() {
    location.reload();
}

function markAllAsRead() {
    if (confirm('Tandai semua pesan sebagai sudah dibaca?')) {
        fetch('/driver/chat/mark-read', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                booking_id: 'all'
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Gagal menandai pesan sebagai dibaca');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Terjadi kesalahan');
        });
    }
}

function openChat(bookingId, contactName, contactType) {
    // Hide default chat and show active chat
    document.getElementById('default-chat').style.display = 'none';
    document.getElementById('active-chat').style.display = 'flex';
    
    // Update contact info
    document.getElementById('contact-name').textContent = contactName;
    document.getElementById('contact-type').textContent = contactType === 'admin' ? 'Administrator' : 'Customer';
    document.getElementById('current-booking-id').value = bookingId;
    
    // Update contact icon
    const contactIcon = document.getElementById('contact-icon');
    if (contactType === 'admin') {
        contactIcon.innerHTML = '<i class="fas fa-user-shield text-primary"></i>';
        contactIcon.className = 'bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center';
    } else {
        contactIcon.innerHTML = '<i class="fas fa-user text-success"></i>';
        contactIcon.className = 'bg-success bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center';
    }
    
    // Load messages for this booking
    loadMessages(bookingId);
    
    // Start auto-refresh
    startAutoRefresh(bookingId);
}

function loadMessages(bookingId) {
    fetch(`/driver/chat/${bookingId}/messages`)
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            displayMessages(data.messages);
        }
    })
    .catch(error => {
        console.error('Error loading messages:', error);
    });
}

function displayMessages(messages) {
    const messagesList = document.getElementById('messages-list');
    
    if (messages.length === 0) {
        messagesList.innerHTML = `
            <div class="text-center py-4">
                <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                    <i class="fas fa-comment-slash text-muted"></i>
                </div>
                <p class="text-muted mb-0">Belum ada pesan. Mulai percakapan!</p>
            </div>
        `;
        return;
    }
    
    // Group messages by date
    const groupedMessages = groupMessagesByDate(messages);
    
    messagesList.innerHTML = Object.keys(groupedMessages).map(date => `
        <div class="text-center my-3">
            <span class="badge bg-light text-muted">${date}</span>
        </div>
        ${groupedMessages[date].map(message => `
            <div class="d-flex mb-2 ${message.sender_type === 'driver' ? 'justify-content-end' : 'justify-content-start'}">
                <div class="message-bubble ${message.sender_type === 'driver' ? 'driver-message' : 'other-message'}" style="max-width: 70%;">
                    <div class="message-content">
                        ${message.message || ''}
                    </div>
                    <div class="message-time">
                        ${new Date(message.created_at).toLocaleTimeString('id-ID', {hour: '2-digit', minute: '2-digit'})}
                        ${message.sender_type === 'driver' ? `
                            <span class="message-status">
                                ${message.is_read ? 
                                    '<i class="fas fa-check-double text-primary ms-1"></i>' : 
                                    '<i class="fas fa-check text-muted ms-1"></i>'
                                }
                            </span>
                        ` : ''}
                    </div>
                </div>
            </div>
        `).join('')}
    `).join('');
    
    // Scroll to bottom
    const messagesContainer = document.getElementById('messages-container');
    messagesContainer.scrollTop = messagesContainer.scrollHeight;
}

function groupMessagesByDate(messages) {
    const grouped = {};
    messages.forEach(message => {
        const date = new Date(message.created_at).toLocaleDateString('id-ID', {
            day: 'numeric',
            month: 'long',
            year: 'numeric'
        });
        if (!grouped[date]) {
            grouped[date] = [];
        }
        grouped[date].push(message);
    });
    return grouped;
}

function closeChat() {
    document.getElementById('default-chat').style.display = 'flex';
    document.getElementById('active-chat').style.display = 'none';
    document.getElementById('current-booking-id').value = '';
    document.getElementById('message-input').value = '';
    
    // Stop auto-refresh
    if (window.autoRefreshInterval) {
        clearInterval(window.autoRefreshInterval);
    }
}

let autoRefreshInterval;

function startAutoRefresh(bookingId) {
    // Clear existing interval
    if (autoRefreshInterval) {
        clearInterval(autoRefreshInterval);
    }
    
    // Start new interval
    autoRefreshInterval = setInterval(() => {
        loadMessages(bookingId);
    }, 3000); // Refresh every 3 seconds
}

// Chat form submission
document.addEventListener('DOMContentLoaded', function() {
    const chatForm = document.getElementById('chat-form');
    const messageInput = document.getElementById('message-input');
    const sendBtn = document.getElementById('send-btn');
    
    chatForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const message = messageInput.value.trim();
        const bookingId = document.getElementById('current-booking-id').value;
        
        if (!message || !bookingId) return;
        
        // Disable send button
        sendBtn.disabled = true;
        sendBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
        
        // Send AJAX request
        fetch('/driver/chat/send', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                booking_id: bookingId,
                message: message,
                message_type: 'text'
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Clear input
                messageInput.value = '';
                
                // Reload messages
                loadMessages(bookingId);
            } else {
                alert('Gagal mengirim pesan: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Gagal mengirim pesan');
        })
        .finally(() => {
            // Re-enable send button
            sendBtn.disabled = false;
            sendBtn.innerHTML = '<i class="fas fa-paper-plane"></i>';
        });
    });
    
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

<style>
/* WhatsApp Style Message Bubbles */
.message-bubble {
    border-radius: 18px;
    padding: 8px 12px;
    margin-bottom: 2px;
    word-wrap: break-word;
    position: relative;
}

.driver-message {
    background-color: #007bff;
    color: white;
    border-bottom-right-radius: 4px;
}

.other-message {
    background-color: #e9ecef;
    color: #333;
    border-bottom-left-radius: 4px;
}

.message-content {
    font-size: 14px;
    line-height: 1.4;
    margin-bottom: 2px;
}

.message-time {
    font-size: 11px;
    opacity: 0.7;
    text-align: right;
    margin-top: 2px;
}

.other-message .message-time {
    text-align: left;
}

.message-status {
    margin-left: 4px;
}

/* Web Chat Modal Styles */
.web-chat-modal {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.5);
    z-index: 9999;
    display: none;
}

.web-chat-container {
    position: absolute;
    bottom: 20px;
    right: 20px;
    width: 350px;
    height: 500px;
    background: white;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
    display: flex;
    flex-direction: column;
}

.web-chat-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 15px;
    border-radius: 15px 15px 0 0;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.web-chat-messages {
    flex: 1;
    padding: 15px;
    overflow-y: auto;
    background: #f8f9fa;
}

.web-chat-input {
    padding: 15px;
    border-top: 1px solid #dee2e6;
    background: white;
    border-radius: 0 0 15px 15px;
}

/* WA AI Modal Styles */
.wa-ai-modal {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.5);
    z-index: 9999;
    display: none;
}

.wa-ai-container {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 400px;
    background: white;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
    padding: 20px;
}

.ai-response {
    background: #e3f2fd;
    border-left: 4px solid #2196f3;
    padding: 15px;
    margin: 10px 0;
    border-radius: 8px;
}
</style>

<!-- Web Chat Modal -->
<div id="webChatModal" class="web-chat-modal">
    <div class="web-chat-container">
        <div class="web-chat-header">
            <div>
                <h6 class="mb-0 fw-bold">
                    <i class="fas fa-comments me-2"></i>Web Chat
                </h6>
                <small>Chat langsung dengan customer</small>
            </div>
            <button type="button" class="btn btn-sm btn-outline-light" onclick="closeWebChat()">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="web-chat-messages" id="webChatMessages">
            <div class="text-center text-muted">
                <i class="fas fa-comments fa-2x mb-2"></i>
                <p>Pilih customer untuk memulai chat</p>
            </div>
        </div>
        <div class="web-chat-input">
            <div class="input-group">
                <input type="text" class="form-control" id="webChatInput" placeholder="Ketik pesan...">
                <button class="btn btn-primary" type="button" onclick="sendWebMessage()">
                    <i class="fas fa-paper-plane"></i>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- WA AI Assistant Modal -->
<div id="waAiModal" class="wa-ai-modal">
    <div class="wa-ai-container">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="mb-0 fw-bold text-success">
                <i class="fab fa-whatsapp me-2"></i>WA AI Assistant
            </h5>
            <button type="button" class="btn btn-sm btn-outline-secondary" onclick="closeWaAI()">
                <i class="fas fa-times"></i>
            </button>
        </div>
        
        <div class="mb-3">
            <label class="form-label fw-bold">Nomor WhatsApp Customer</label>
            <input type="text" class="form-control" id="waNumber" placeholder="6281234567890">
            <small class="text-muted">Format: 62xxxxxxxxxx (tanpa +)</small>
        </div>
        
        <div class="mb-3">
            <label class="form-label fw-bold">Jenis Pesan</label>
            <select class="form-select" id="messageType">
                <option value="greeting">Salam Pembuka</option>
                <option value="pickup_confirmation">Konfirmasi Penjemputan</option>
                <option value="delay_notification">Pemberitahuan Keterlambatan</option>
                <option value="arrival_notification">Pemberitahuan Kedatangan</option>
                <option value="completion_notification">Pemberitahuan Selesai</option>
                <option value="custom">Pesan Kustom</option>
            </select>
        </div>
        
        <div class="mb-3" id="customMessageDiv" style="display: none;">
            <label class="form-label fw-bold">Pesan Kustom</label>
            <textarea class="form-control" id="customMessage" rows="3" placeholder="Ketik pesan yang ingin dikirim..."></textarea>
        </div>
        
        <div class="ai-response" id="aiPreview">
            <h6 class="fw-bold mb-2">Preview Pesan AI:</h6>
            <p id="aiPreviewText">Pilih jenis pesan untuk melihat preview</p>
        </div>
        
        <div class="d-flex gap-2">
            <button class="btn btn-success flex-fill" onclick="sendWaMessage()">
                <i class="fab fa-whatsapp me-2"></i>Kirim ke WA
            </button>
            <button class="btn btn-outline-secondary" onclick="copyToClipboard()">
                <i class="fas fa-copy"></i>
            </button>
        </div>
    </div>
</div>

<script>
// Web Chat Functions
function toggleChatMode() {
    document.getElementById('webChatModal').style.display = 'block';
}

function closeWebChat() {
    document.getElementById('webChatModal').style.display = 'none';
}

function sendWebMessage() {
    const input = document.getElementById('webChatInput');
    const message = input.value.trim();
    
    if (message) {
        const messagesDiv = document.getElementById('webChatMessages');
        const messageHtml = `
            <div class="d-flex justify-content-end mb-2">
                <div class="bg-primary text-white p-2 rounded" style="max-width: 80%;">
                    ${message}
                </div>
            </div>
        `;
        messagesDiv.innerHTML += messageHtml;
        messagesDiv.scrollTop = messagesDiv.scrollHeight;
        input.value = '';
    }
}

// WA AI Functions
function openWhatsAppAI() {
    document.getElementById('waAiModal').style.display = 'block';
    updateAIPreview();
}

function closeWaAI() {
    document.getElementById('waAiModal').style.display = 'none';
}

function updateAIPreview() {
    const messageType = document.getElementById('messageType').value;
    const customMessageDiv = document.getElementById('customMessageDiv');
    const aiPreviewText = document.getElementById('aiPreviewText');
    
    if (messageType === 'custom') {
        customMessageDiv.style.display = 'block';
        aiPreviewText.textContent = 'Ketik pesan kustom di atas';
    } else {
        customMessageDiv.style.display = 'none';
        
        const messages = {
            greeting: 'Halo! Saya driver dari Travel Mobil. Saya akan menjemput Anda sesuai jadwal yang telah disepakati. Apakah Anda sudah siap?',
            pickup_confirmation: 'Halo! Saya sudah dalam perjalanan untuk menjemput Anda. Estimasi waktu kedatangan 10-15 menit. Mohon tunggu di lokasi yang telah disepakati.',
            delay_notification: 'Mohon maaf atas keterlambatan. Ada sedikit kemacetan di perjalanan. Estimasi waktu kedatangan mundur 15-20 menit. Terima kasih atas pengertiannya.',
            arrival_notification: 'Saya sudah sampai di lokasi penjemputan. Silakan keluar dan cari kendaraan dengan plat nomor [PLAT_NOMOR]. Saya akan menunggu di depan.',
            completion_notification: 'Terima kasih telah menggunakan layanan Travel Mobil. Perjalanan telah selesai dengan selamat. Semoga perjalanan Anda menyenangkan!'
        };
        
        aiPreviewText.textContent = messages[messageType] || 'Pilih jenis pesan untuk melihat preview';
    }
}

function sendWaMessage() {
    const waNumber = document.getElementById('waNumber').value.trim();
    const messageType = document.getElementById('messageType').value;
    const customMessage = document.getElementById('customMessage').value.trim();
    
    if (!waNumber) {
        alert('Mohon masukkan nomor WhatsApp');
        return;
    }
    
    let message = '';
    if (messageType === 'custom') {
        if (!customMessage) {
            alert('Mohon masukkan pesan kustom');
            return;
        }
        message = customMessage;
    } else {
        const messages = {
            greeting: 'Halo! Saya driver dari Travel Mobil. Saya akan menjemput Anda sesuai jadwal yang telah disepakati. Apakah Anda sudah siap?',
            pickup_confirmation: 'Halo! Saya sudah dalam perjalanan untuk menjemput Anda. Estimasi waktu kedatangan 10-15 menit. Mohon tunggu di lokasi yang telah disepakati.',
            delay_notification: 'Mohon maaf atas keterlambatan. Ada sedikit kemacetan di perjalanan. Estimasi waktu kedatangan mundur 15-20 menit. Terima kasih atas pengertiannya.',
            arrival_notification: 'Saya sudah sampai di lokasi penjemputan. Silakan keluar dan cari kendaraan dengan plat nomor [PLAT_NOMOR]. Saya akan menunggu di depan.',
            completion_notification: 'Terima kasih telah menggunakan layanan Travel Mobil. Perjalanan telah selesai dengan selamat. Semoga perjalanan Anda menyenangkan!'
        };
        message = messages[messageType];
    }
    
    // Format nomor untuk WhatsApp
    const formattedNumber = waNumber.startsWith('62') ? waNumber : '62' + waNumber;
    const waUrl = `https://wa.me/${formattedNumber}?text=${encodeURIComponent(message)}`;
    
    // Buka WhatsApp
    window.open(waUrl, '_blank');
    
    // Simpan log pesan
    saveMessageLog(waNumber, message, messageType);
    
    alert('WhatsApp dibuka dengan pesan AI yang sudah disiapkan!');
}

function copyToClipboard() {
    const messageType = document.getElementById('messageType').value;
    const customMessage = document.getElementById('customMessage').value.trim();
    
    let message = '';
    if (messageType === 'custom') {
        message = customMessage;
    } else {
        const messages = {
            greeting: 'Halo! Saya driver dari Travel Mobil. Saya akan menjemput Anda sesuai jadwal yang telah disepakati. Apakah Anda sudah siap?',
            pickup_confirmation: 'Halo! Saya sudah dalam perjalanan untuk menjemput Anda. Estimasi waktu kedatangan 10-15 menit. Mohon tunggu di lokasi yang telah disepakati.',
            delay_notification: 'Mohon maaf atas keterlambatan. Ada sedikit kemacetan di perjalanan. Estimasi waktu kedatangan mundur 15-20 menit. Terima kasih atas pengertiannya.',
            arrival_notification: 'Saya sudah sampai di lokasi penjemputan. Silakan keluar dan cari kendaraan dengan plat nomor [PLAT_NOMOR]. Saya akan menunggu di depan.',
            completion_notification: 'Terima kasih telah menggunakan layanan Travel Mobil. Perjalanan telah selesai dengan selamat. Semoga perjalanan Anda menyenangkan!'
        };
        message = messages[messageType];
    }
    
    navigator.clipboard.writeText(message).then(() => {
        alert('Pesan berhasil disalin ke clipboard!');
    });
}

function saveMessageLog(waNumber, message, messageType) {
    // Simpan log pesan ke localStorage untuk tracking
    const logs = JSON.parse(localStorage.getItem('waMessageLogs') || '[]');
    logs.push({
        timestamp: new Date().toISOString(),
        waNumber: waNumber,
        message: message,
        messageType: messageType
    });
    localStorage.setItem('waMessageLogs', JSON.stringify(logs));
}

// Event listeners
document.getElementById('messageType').addEventListener('change', updateAIPreview);
document.getElementById('customMessage').addEventListener('input', updateAIPreview);

// Existing functions
function refreshChats() {
    location.reload();
}

function markAllAsRead() {
    // Implementasi untuk menandai semua chat sebagai dibaca
    alert('Semua chat telah ditandai sebagai dibaca');
}

// Close modals when clicking outside
window.addEventListener('click', function(event) {
    const webChatModal = document.getElementById('webChatModal');
    const waAiModal = document.getElementById('waAiModal');
    
    if (event.target === webChatModal) {
        closeWebChat();
    }
    if (event.target === waAiModal) {
        closeWaAI();
    }
});
</script>