

<?php $__env->startSection('title', 'Chat Admin - Driver'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h3 mb-0 text-dark fw-bold">
                <i class="fas fa-comments text-primary me-2"></i>
                Chat Admin - Driver
            </h1>
            <p class="text-muted mb-0">Komunikasi dengan driver aktif</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <button class="btn btn-outline-primary btn-sm" onclick="refreshChats()">
                <i class="fas fa-sync-alt me-1"></i>Refresh
            </button>
            <button class="btn btn-outline-success btn-sm" onclick="markAllAsRead()">
                <i class="fas fa-check-double me-1"></i>Tandai Semua Dibaca
            </button>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row g-3 mb-4">
        <div class="col-xl-2 col-md-4 col-sm-6 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <div class="small fw-bold text-primary text-uppercase mb-1">Driver Aktif</div>
                            <div class="h4 mb-0 fw-bold text-dark"><?php echo e($stats['total_drivers']); ?></div>
                        </div>
                        <div class="flex-shrink-0">
                            <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                <i class="fas fa-user-tie text-primary"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-md-4 col-sm-6 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <div class="small fw-bold text-warning text-uppercase mb-1">Pesan Belum Dibaca</div>
                            <div class="h4 mb-0 fw-bold text-dark"><?php echo e($stats['unread_messages']); ?></div>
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

        <div class="col-xl-2 col-md-4 col-sm-6 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <div class="small fw-bold text-success text-uppercase mb-1">Chat Aktif</div>
                            <div class="h4 mb-0 fw-bold text-dark"><?php echo e($stats['active_chats']); ?></div>
                        </div>
                        <div class="flex-shrink-0">
                            <div class="bg-success bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                <i class="fas fa-comment-dots text-success"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-md-4 col-sm-6 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <div class="small fw-bold text-info text-uppercase mb-1">Total Pesan</div>
                            <div class="h4 mb-0 fw-bold text-dark"><?php echo e($stats['total_messages']); ?></div>
                        </div>
                        <div class="flex-shrink-0">
                            <div class="bg-info bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                <i class="fas fa-comment text-info"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-md-4 col-sm-6 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <div class="small fw-bold text-secondary text-uppercase mb-1">Pesan Driver</div>
                            <div class="h4 mb-0 fw-bold text-dark"><?php echo e($stats['driver_messages']); ?></div>
                        </div>
                        <div class="flex-shrink-0">
                            <div class="bg-secondary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                <i class="fas fa-user-tie text-secondary"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-md-4 col-sm-6 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <div class="small fw-bold text-danger text-uppercase mb-1">Pesan Admin</div>
                            <div class="h4 mb-0 fw-bold text-dark"><?php echo e($stats['admin_messages']); ?></div>
                        </div>
                        <div class="flex-shrink-0">
                            <div class="bg-danger bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                <i class="fas fa-user-shield text-danger"></i>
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
            <form method="GET" action="<?php echo e(route('admin.chat.index')); ?>" class="row g-3">
                <div class="col-md-4">
                    <label for="search" class="form-label">Cari</label>
                    <input type="text" class="form-control" id="search" name="search" 
                           value="<?php echo e($search); ?>" placeholder="Nama customer, telepon, atau lokasi...">
                </div>
                <div class="col-md-4">
                    <label for="driver_id" class="form-label">Driver</label>
                    <select class="form-select" id="driver_id" name="driver_id">
                        <option value="">Semua Driver</option>
                        <?php $__currentLoopData = $activeDrivers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $driver): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($driver->id); ?>" <?php echo e($driverId == $driver->id ? 'selected' : ''); ?>>
                                <?php echo e($driver->name); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">&nbsp;</label>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search me-1"></i>Filter
                        </button>
                        <a href="<?php echo e(route('admin.chat.index')); ?>" class="btn btn-outline-secondary">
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
                        <h5 class="mb-0 text-white">Chat dengan Driver</h5>
                    </div>
                </div>
                <div class="card-body p-0">
                    <?php if(count($driverConversations) > 0): ?>
                        <div class="row g-0">
                            <!-- Driver List (Left Sidebar) -->
                            <div class="col-md-4 border-end">
                                <div class="p-3 bg-light border-bottom">
                                    <h6 class="mb-0 fw-bold text-dark">Driver Aktif</h6>
                                </div>
                                <div class="driver-list" style="max-height: 600px; overflow-y: auto;">
                                    <?php $__currentLoopData = $driverConversations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $driverConv): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="driver-item p-3 border-bottom cursor-pointer" 
                                             onclick="showDriverChats(<?php echo e($driverConv['driver']->id); ?>)"
                                             style="cursor: pointer; transition: background-color 0.2s;"
                                             onmouseover="this.style.backgroundColor='#f8f9fa'" 
                                             onmouseout="this.style.backgroundColor='white'">
                                            <div class="d-flex align-items-center">
                                                <div class="flex-shrink-0 me-3">
                                                    <?php if($driverConv['driver']->photo): ?>
                                                        <img src="<?php echo e(asset('storage/' . $driverConv['driver']->photo)); ?>" 
                                                             alt="<?php echo e($driverConv['driver']->name); ?>" 
                                                             class="rounded-circle" 
                                                             style="width: 50px; height: 50px; object-fit: cover;">
                                                    <?php else: ?>
                                                        <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center" 
                                                             style="width: 50px; height: 50px;">
                                                            <i class="fas fa-user-tie text-primary"></i>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                                <div class="flex-grow-1">
                                                    <div class="d-flex justify-content-between align-items-start">
                                                        <div>
                                                            <h6 class="mb-1 fw-bold text-dark"><?php echo e($driverConv['driver']->name); ?></h6>
                                                            <p class="mb-0 text-muted small">
                                                                <?php echo e(count($driverConv['conversations'])); ?> percakapan
                                                            </p>
                                                        </div>
                                                        <div class="text-end">
                                                            <?php if($driverConv['total_unread'] > 0): ?>
                                                                <span class="badge bg-warning text-dark"><?php echo e($driverConv['total_unread']); ?></span>
                                                            <?php endif; ?>
                                                            <small class="text-muted d-block"><?php echo e($driverConv['last_activity']->format('H:i')); ?></small>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
                                            <h5 class="mb-2">Pilih Driver</h5>
                                            <p class="text-muted mb-3">Klik driver di sebelah kiri untuk memulai chat</p>
                                        </div>
                                    </div>

                                    <!-- Active Chat Interface -->
                                    <div id="active-chat" class="d-flex flex-column h-100" style="display: none !important;">
                                        <!-- Chat Header -->
                                        <div class="p-3 bg-light border-bottom">
                                            <div class="d-flex align-items-center">
                                                <div class="flex-shrink-0 me-3">
                                                    <img id="driver-photo" src="" alt="" class="rounded-circle" style="width: 40px; height: 40px; object-fit: cover; display: none;">
                                                    <div id="driver-icon" class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                                        <i class="fas fa-user-tie text-primary"></i>
                                                    </div>
                                                </div>
                                                <div class="flex-grow-1">
                                                    <h6 id="driver-name" class="mb-0 fw-bold text-dark"></h6>
                                                    <small id="driver-status" class="text-muted">Driver Aktif</small>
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
                                                <?php echo csrf_field(); ?>
                                                <input type="hidden" id="current-driver-id" name="driver_id">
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
                    <?php else: ?>
                        <div class="text-center py-5">
                            <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                                <i class="fas fa-comment-slash fa-2x text-muted"></i>
                            </div>
                            <h5 class="mb-2">Belum ada driver aktif</h5>
                            <p class="text-muted mb-3">Driver harus aktif untuk bisa chat dengan admin.</p>
                        </div>
                    <?php endif; ?>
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
        fetch('<?php echo e(route("admin.chat.markRead")); ?>', {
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

function showDriverChats(driverId) {
    // Find driver conversations
    const driverConversations = <?php echo json_encode($driverConversations, 15, 512) ?>;
    const driverConv = driverConversations.find(dc => dc.driver.id === driverId);
    
    if (driverConv) {
        // Hide default chat and show active chat
        document.getElementById('default-chat').style.display = 'none';
        document.getElementById('active-chat').style.display = 'flex';
        
        // Update driver info
        document.getElementById('driver-name').textContent = driverConv.driver.name;
        document.getElementById('current-driver-id').value = driverConv.driver.id;
        
        // Update driver photo
        if (driverConv.driver.photo) {
            document.getElementById('driver-photo').src = `/storage/${driverConv.driver.photo}`;
            document.getElementById('driver-photo').style.display = 'block';
            document.getElementById('driver-icon').style.display = 'none';
        } else {
            document.getElementById('driver-photo').style.display = 'none';
            document.getElementById('driver-icon').style.display = 'flex';
        }
        
        // Start direct chat with driver (no booking selection needed)
        startDirectChat(driverConv.driver.id, driverConv.driver.name, driverConv.driver.photo);
    }
}

function startDirectChat(driverId, driverName, driverPhoto) {
    // Update current driver
    document.getElementById('current-driver-id').value = driverId;
    document.getElementById('current-booking-id').value = ''; // No specific booking
    
    // Update header
    document.getElementById('driver-name').textContent = driverName;
    
    // Load all messages with this driver
    loadDriverMessages(driverId);
    
    // Start auto-refresh
    startAutoRefresh(driverId);
}

function openChatConversation(bookingId, customerName, driverId) {
    // Update current booking
    document.getElementById('current-booking-id').value = bookingId;
    
    // Update header
    document.getElementById('driver-name').textContent = `${customerName} - Driver`;
    
    // Load messages for this booking
    loadMessages(bookingId);
    
    // Start auto-refresh
    startAutoRefresh(bookingId);
}

function loadDriverMessages(driverId) {
    fetch(`<?php echo e(route('admin.chat.driverMessages', '')); ?>/${driverId}`)
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            displayMessages(data.messages);
        }
    })
    .catch(error => {
        console.error('Error loading driver messages:', error);
    });
}

function loadMessages(bookingId) {
    fetch(`<?php echo e(route('admin.chat.messages', '')); ?>/${bookingId}`)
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
    
    // Check for new messages and show notifications
    checkForNewMessages(messages);
    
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
            <div class="d-flex mb-2 ${message.sender_type === 'admin' ? 'justify-content-end' : 'justify-content-start'}">
                <div class="message-bubble ${message.sender_type === 'admin' ? 'admin-message' : 'driver-message'}" style="max-width: 70%;">
                    <div class="message-content">
                        ${message.message || ''}
                    </div>
                    <div class="message-time">
                        ${new Date(message.created_at).toLocaleTimeString('id-ID', {hour: '2-digit', minute: '2-digit'})}
                        ${message.sender_type === 'admin' ? `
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
    document.getElementById('current-driver-id').value = '';
    document.getElementById('current-booking-id').value = '';
    document.getElementById('message-input').value = '';
    
    // Stop auto-refresh
    if (window.autoRefreshInterval) {
        clearInterval(window.autoRefreshInterval);
    }
}

let autoRefreshInterval;
let lastMessageCount = 0;

function startAutoRefresh(driverId) {
    // Clear existing interval
    if (autoRefreshInterval) {
        clearInterval(autoRefreshInterval);
    }
    
    // Start new interval
    autoRefreshInterval = setInterval(() => {
        if (document.getElementById('current-driver-id').value) {
            loadDriverMessages(document.getElementById('current-driver-id').value);
        }
    }, 3000); // Refresh every 3 seconds
}

// Notification functions
function showNotification(title, message, senderName) {
    // Create notification element
    const notification = document.createElement('div');
    notification.className = 'notification';
    notification.innerHTML = `
        <div class="notification-header">
            <i class="fas fa-comment me-2"></i>
            ${title}
            <span class="notification-close" onclick="closeNotification(this)">×</span>
        </div>
        <div class="notification-body">
            <strong>${senderName}:</strong> ${message}
        </div>
    `;
    
    // Add to page
    document.body.appendChild(notification);
    
    // Play notification sound
    playNotificationSound();
    
    // Auto remove after 5 seconds
    setTimeout(() => {
        if (notification.parentNode) {
            notification.parentNode.removeChild(notification);
        }
    }, 5000);
}

function closeNotification(element) {
    element.parentNode.parentNode.remove();
}

function playNotificationSound() {
    // Create audio element for notification sound
    const audio = new Audio('data:audio/wav;base64,UklGRnoGAABXQVZFZm10IBAAAAABAAEAQB8AAEAfAAABAAgAZGF0YQoGAACBhYqFbF1fdJivrJBhNjVgodDbq2EcBj+a2/LDciUFLIHO8tiJNwgZaLvt559NEAxQp+PwtmMcBjiR1/LMeSwFJHfH8N2QQAoUXrTp66hVFApGn+DyvmwhBSuBzvLZiTYIG2m98OScTgwOUarm7blmGgU7k9n1unEiBC13yO/eizEIHWq+8+OWT');
    audio.play().catch(e => console.log('Could not play notification sound:', e));
}

// Check for new messages and show notifications
function checkForNewMessages(messages) {
    if (messages.length > lastMessageCount) {
        const newMessages = messages.slice(lastMessageCount);
        newMessages.forEach(message => {
            if (message.sender_type === 'driver') {
                showNotification(
                    'Pesan Baru dari Driver',
                    message.message.substring(0, 50) + (message.message.length > 50 ? '...' : ''),
                    message.sender_name || 'Driver'
                );
            }
        });
        lastMessageCount = messages.length;
    }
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
        fetch('<?php echo e(route("admin.chat.store")); ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                booking_id: bookingId || null,
                driver_id: document.getElementById('current-driver-id').value,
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
<?php $__env->stopSection(); ?>

<style>
/* WhatsApp Style Message Bubbles */
.message-bubble {
    border-radius: 18px;
    padding: 8px 12px;
    margin-bottom: 2px;
    word-wrap: break-word;
    position: relative;
}

.admin-message {
    background-color: #007bff;
    color: white;
    border-bottom-right-radius: 4px;
}

.driver-message {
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

.driver-message .message-time {
    text-align: left;
}

.message-status {
    margin-left: 4px;
}

/* Notification Styles */
.notification {
    position: fixed;
    top: 20px;
    right: 20px;
    background: #25d366;
    color: white;
    padding: 12px 16px;
    border-radius: 8px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    z-index: 9999;
    animation: slideIn 0.3s ease-out;
    max-width: 300px;
}

.notification-header {
    font-weight: bold;
    margin-bottom: 4px;
    display: flex;
    align-items: center;
}

.notification-body {
    font-size: 14px;
    opacity: 0.9;
}

.notification-close {
    margin-left: auto;
    cursor: pointer;
    opacity: 0.7;
}

.notification-close:hover {
    opacity: 1;
}

@keyframes slideIn {
    from {
        transform: translateX(100%);
        opacity: 0;
    }
    to {
        transform: translateX(0);
        opacity: 1;
    }
}

/* Sound notification */
.notification-sound {
    display: none;
}
</style>
<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\PROJECT KKN\laravel-travel\resources\views/admin/chat/index.blade.php ENDPATH**/ ?>