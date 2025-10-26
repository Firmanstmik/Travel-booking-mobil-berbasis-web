@extends('layouts.admin')

@section('title', 'AI Driver Management')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-robot text-primary me-2"></i>
                AI Driver Management
            </h1>
            <p class="text-muted mb-0">Kelola AI assistant untuk driver WhatsApp</p>
        </div>
        <div class="d-flex align-items-center">
            <div class="me-3">
                <span class="badge bg-success me-2" id="aiServerStatus">
                    <i class="fas fa-circle me-1"></i>
                    Server AI Online
                </span>
            </div>
            <button class="btn btn-primary" onclick="refreshAIStatus()">
                <i class="fas fa-sync-alt me-1"></i>
                Refresh Status
            </button>
        </div>
    </div>

    <!-- AI Status Overview -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Drivers
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800" id="totalDrivers">
                                {{ $drivers->count() }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-users fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                AI Active
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800" id="activeAIDrivers">
                                0
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-robot fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                AI Activating
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800" id="activatingAIDrivers">
                                0
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-spinner fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                AI Errors
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800" id="errorAIDrivers">
                                0
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-exclamation-triangle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- AI Driver Management Table -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-list me-2"></i>
                Driver AI Status
            </h6>
            <div class="d-flex align-items-center">
                <div class="me-3">
                    <select class="form-select form-select-sm" id="statusFilter" onchange="filterDrivers()">
                        <option value="">All Status</option>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                        <option value="activating">Activating</option>
                        <option value="deactivating">Deactivating</option>
                        <option value="error">Error</option>
                    </select>
                </div>
                <button class="btn btn-sm btn-outline-primary" onclick="exportAIData()">
                    <i class="fas fa-download me-1"></i>
                    Export
                </button>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="aiDriverTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Driver</th>
                            <th>WhatsApp</th>
                            <th>AI Status</th>
                            <th>Work Schedule</th>
                            <th>Last Activity</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($drivers as $driver)
                        <tr data-driver-id="{{ $driver->id }}" data-ai-status="{{ $driver->ai_status }}">
                            <td>
                                <div class="d-flex align-items-center">
                                    <img class="rounded-circle me-2" src="{{ $driver->photo_url }}" 
                                         alt="{{ $driver->name }}" width="40" height="40">
                                    <div>
                                        <div class="font-weight-bold">{{ $driver->name }}</div>
                                        <small class="text-muted">{{ $driver->email }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                @if($driver->phone)
                                    <span class="badge bg-success">
                                        <i class="fab fa-whatsapp me-1"></i>
                                        {{ $driver->phone }}
                                    </span>
                                @else
                                    <span class="badge bg-danger">
                                        <i class="fas fa-times me-1"></i>
                                        No WhatsApp
                                    </span>
                                @endif
                            </td>
                            <td>
                                <span class="badge {{ $driver->getAIStatusBadgeClass() }}" id="aiStatus{{ $driver->id }}">
                                    {{ $driver->getAIStatusText() }}
                                </span>
                                @if($driver->hasAIError())
                                    <br><small class="text-danger">{{ $driver->ai_error_message }}</small>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    @if($driver->isWorkingNow())
                                        <span class="badge bg-success me-2">
                                            <i class="fas fa-clock me-1"></i>
                                            Working Now
                                        </span>
                                    @else
                                        <span class="badge bg-secondary me-2">
                                            <i class="fas fa-clock me-1"></i>
                                            Off Work
                                        </span>
                                    @endif
                                    <button class="btn btn-sm btn-outline-primary" onclick="editWorkSchedule({{ $driver->id }})">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                </div>
                            </td>
                            <td>
                                @if($driver->ai_last_activity)
                                    <small class="text-muted">
                                        {{ $driver->ai_last_activity->diffForHumans() }}
                                    </small>
                                @else
                                    <small class="text-muted">Never</small>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    @if($driver->ai_status === 'inactive' || $driver->ai_status === 'error')
                                        <button class="btn btn-sm btn-success" 
                                                onclick="activateAI({{ $driver->id }})"
                                                @if(!$driver->phone) disabled title="No WhatsApp number" @endif>
                                            <i class="fas fa-play me-1"></i>
                                            Activate AI
                                        </button>
                                    @elseif($driver->ai_status === 'active')
                                        <button class="btn btn-sm btn-danger" 
                                                onclick="deactivateAI({{ $driver->id }})">
                                            <i class="fas fa-stop me-1"></i>
                                            Deactivate AI
                                        </button>
                                    @else
                                        <button class="btn btn-sm btn-warning" disabled>
                                            <i class="fas fa-spinner fa-spin me-1"></i>
                                            Processing...
                                        </button>
                                    @endif
                                    
                                    <button class="btn btn-sm btn-outline-info" 
                                            onclick="viewChatLogs({{ $driver->id }})">
                                        <i class="fas fa-comments"></i>
                                    </button>
                                    
                                    <button class="btn btn-sm btn-outline-secondary" 
                                            onclick="testAIResponse({{ $driver->id }})"
                                            @if($driver->ai_status !== 'active') disabled @endif>
                                        <i class="fas fa-flask"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Work Schedule Modal -->
<div class="modal fade" id="workScheduleModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Work Schedule</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="workScheduleForm">
                    <input type="hidden" id="workScheduleDriverId">
                    <div class="row">
                        <div class="col-md-6">
                            <h6>Monday - Friday</h6>
                            <div class="row">
                                <div class="col-6">
                                    <label class="form-label">Start Time</label>
                                    <input type="time" class="form-control" id="weekdayStart" value="08:00">
                                </div>
                                <div class="col-6">
                                    <label class="form-label">End Time</label>
                                    <input type="time" class="form-control" id="weekdayEnd" value="17:00">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <h6>Saturday</h6>
                            <div class="row">
                                <div class="col-6">
                                    <label class="form-label">Start Time</label>
                                    <input type="time" class="form-control" id="saturdayStart" value="08:00">
                                </div>
                                <div class="col-6">
                                    <label class="form-label">End Time</label>
                                    <input type="time" class="form-control" id="saturdayEnd" value="15:00">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-md-6">
                            <h6>Sunday</h6>
                            <div class="row">
                                <div class="col-6">
                                    <label class="form-label">Start Time</label>
                                    <input type="time" class="form-control" id="sundayStart" value="09:00">
                                </div>
                                <div class="col-6">
                                    <label class="form-label">End Time</label>
                                    <input type="time" class="form-control" id="sundayEnd" value="14:00">
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="saveWorkSchedule()">Save Schedule</button>
            </div>
        </div>
    </div>
</div>

<!-- Chat Logs Modal -->
<div class="modal fade" id="chatLogsModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">AI Chat Logs</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="chatLogsContent">
                    <div class="text-center">
                        <div class="spinner-border" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Test AI Modal -->
<div class="modal fade" id="testAIModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Test AI Response</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="testAIForm">
                    <input type="hidden" id="testAIDriverId">
                    <div class="mb-3">
                        <label class="form-label">Test Message</label>
                        <textarea class="form-control" id="testMessage" rows="3" 
                                  placeholder="Type a test message...">Halo, kapan jemput?</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">AI Response</label>
                        <div class="form-control" id="aiResponse" style="min-height: 100px; background-color: #f8f9fa;">
                            Click "Test AI" to generate response...
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" onclick="testAI()">Test AI</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Global variables
let aiStatusInterval;
let currentDriverId = null;

// Initialize page
document.addEventListener('DOMContentLoaded', function() {
    loadAIStatus();
    startRealTimeUpdates();
    
    // Setup WebSocket connection for real-time updates
    setupWebSocketConnection();
});

// Load AI status for all drivers
function loadAIStatus() {
    fetch('/admin/ai-driver/status', {
        method: 'GET',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'X-Requested-With': 'XMLHttpRequest'
        },
        credentials: 'same-origin'
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Network response was not ok');
        }
        return response.json();
    })
    .then(data => {
        if (data.status === 'success') {
            updateAIStatusOverview(data.ai_drivers);
            updateDriverTable(data.ai_drivers);
        } else {
            console.error('API Error:', data.message);
            showNotification('Error loading AI status: ' + data.message, 'error');
        }
    })
    .catch(error => {
        console.error('Error loading AI status:', error);
        showNotification('Error loading AI status. Please check your login.', 'error');
    });
}

// Update AI status overview cards
function updateAIStatusOverview(aiDrivers) {
    const activeCount = aiDrivers.filter(d => d.ai_status === 'active').length;
    const activatingCount = aiDrivers.filter(d => d.ai_status === 'activating').length;
    const errorCount = aiDrivers.filter(d => d.ai_status === 'error').length;
    
    document.getElementById('activeAIDrivers').textContent = activeCount;
    document.getElementById('activatingAIDrivers').textContent = activatingCount;
    document.getElementById('errorAIDrivers').textContent = errorCount;
}

// Update driver table with AI status
function updateDriverTable(aiDrivers) {
    aiDrivers.forEach(driver => {
        const row = document.querySelector(`tr[data-driver-id="${driver.driver_id}"]`);
        if (row) {
            const statusBadge = row.querySelector(`#aiStatus${driver.driver_id}`);
            if (statusBadge) {
                statusBadge.className = `badge ${getStatusBadgeClass(driver.ai_status)}`;
                statusBadge.textContent = getStatusText(driver.ai_status);
            }
            
            // Update work schedule status
            const workScheduleCell = row.querySelector('td:nth-child(4)');
            if (workScheduleCell) {
                const workStatus = driver.is_working_now ? 
                    '<span class="badge bg-success me-2"><i class="fas fa-clock me-1"></i>Working Now</span>' :
                    '<span class="badge bg-secondary me-2"><i class="fas fa-clock me-1"></i>Off Work</span>';
                workScheduleCell.innerHTML = workStatus + workScheduleCell.innerHTML.split('</span>')[1];
            }
        }
    });
}

// Get status badge class
function getStatusBadgeClass(status) {
    const classes = {
        'inactive': 'bg-secondary',
        'activating': 'bg-warning',
        'active': 'bg-success',
        'deactivating': 'bg-warning',
        'error': 'bg-danger'
    };
    return classes[status] || 'bg-secondary';
}

// Get status text
function getStatusText(status) {
    const texts = {
        'inactive': 'Nonaktif',
        'activating': 'Sedang Mengaktifkan',
        'active': 'Aktif',
        'deactivating': 'Sedang Menonaktifkan',
        'error': 'Error'
    };
    return texts[status] || 'Tidak Diketahui';
}

// Activate AI for driver
function activateAI(driverId) {
    if (!confirm('Are you sure you want to activate AI for this driver?')) {
        return;
    }
    
    // Show loading state
    const button = document.querySelector(`button[onclick="activateAI(${driverId})"]`);
    if (button) {
        button.disabled = true;
        button.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Activating...';
    }
    
    fetch('/admin/ai-driver/activate', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'X-Requested-With': 'XMLHttpRequest'
        },
        credentials: 'same-origin',
        body: JSON.stringify({ driver_id: driverId })
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Network response was not ok');
        }
        return response.json();
    })
    .then(data => {
        if (data.status === 'success') {
            showNotification(data.message, 'success');
            loadAIStatus();
        } else {
            showNotification(data.message, 'error');
            // Reset button state
            if (button) {
                button.disabled = false;
                button.innerHTML = '<i class="fas fa-play me-1"></i>Activate AI';
            }
        }
    })
    .catch(error => {
        console.error('Error activating AI:', error);
        showNotification('Error activating AI. Please check your login.', 'error');
        // Reset button state
        if (button) {
            button.disabled = false;
            button.innerHTML = '<i class="fas fa-play me-1"></i>Activate AI';
        }
    });
}

// Deactivate AI for driver
function deactivateAI(driverId) {
    if (!confirm('Are you sure you want to deactivate AI for this driver?')) {
        return;
    }
    
    // Show loading state
    const button = document.querySelector(`button[onclick="deactivateAI(${driverId})"]`);
    if (button) {
        button.disabled = true;
        button.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Deactivating...';
    }
    
    fetch('/admin/ai-driver/deactivate', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'X-Requested-With': 'XMLHttpRequest'
        },
        credentials: 'same-origin',
        body: JSON.stringify({ driver_id: driverId })
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Network response was not ok');
        }
        return response.json();
    })
    .then(data => {
        if (data.status === 'success') {
            showNotification(data.message, 'success');
            loadAIStatus();
        } else {
            showNotification(data.message, 'error');
            // Reset button state
            if (button) {
                button.disabled = false;
                button.innerHTML = '<i class="fas fa-stop me-1"></i>Deactivate AI';
            }
        }
    })
    .catch(error => {
        console.error('Error deactivating AI:', error);
        showNotification('Error deactivating AI. Please check your login.', 'error');
        // Reset button state
        if (button) {
            button.disabled = false;
            button.innerHTML = '<i class="fas fa-stop me-1"></i>Deactivate AI';
        }
    });
}

// Edit work schedule
function editWorkSchedule(driverId) {
    currentDriverId = driverId;
    // Load current work schedule and populate modal
    // For now, use default values
    document.getElementById('workScheduleDriverId').value = driverId;
    
    const modal = new bootstrap.Modal(document.getElementById('workScheduleModal'));
    modal.show();
}

// Save work schedule
function saveWorkSchedule() {
    const driverId = document.getElementById('workScheduleDriverId').value;
    const workSchedule = {
        monday: { start: document.getElementById('weekdayStart').value, end: document.getElementById('weekdayEnd').value },
        tuesday: { start: document.getElementById('weekdayStart').value, end: document.getElementById('weekdayEnd').value },
        wednesday: { start: document.getElementById('weekdayStart').value, end: document.getElementById('weekdayEnd').value },
        thursday: { start: document.getElementById('weekdayStart').value, end: document.getElementById('weekdayEnd').value },
        friday: { start: document.getElementById('weekdayStart').value, end: document.getElementById('weekdayEnd').value },
        saturday: { start: document.getElementById('saturdayStart').value, end: document.getElementById('saturdayEnd').value },
        sunday: { start: document.getElementById('sundayStart').value, end: document.getElementById('sundayEnd').value }
    };
    
    fetch('/admin/ai-driver/work-schedule', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({ 
            driver_id: driverId, 
            work_schedule: workSchedule 
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            showNotification(data.message, 'success');
            bootstrap.Modal.getInstance(document.getElementById('workScheduleModal')).hide();
            loadAIStatus();
        } else {
            showNotification(data.message, 'error');
        }
    })
    .catch(error => {
        console.error('Error saving work schedule:', error);
        showNotification('Error saving work schedule', 'error');
    });
}

// View chat logs
function viewChatLogs(driverId) {
    currentDriverId = driverId;
    
    fetch(`/admin/ai-driver/chat-logs?driver_id=${driverId}`)
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                displayChatLogs(data.chats);
            } else {
                showNotification(data.message, 'error');
            }
        })
        .catch(error => {
            console.error('Error loading chat logs:', error);
            showNotification('Error loading chat logs', 'error');
        });
    
    const modal = new bootstrap.Modal(document.getElementById('chatLogsModal'));
    modal.show();
}

// Display chat logs
function displayChatLogs(chats) {
    const content = document.getElementById('chatLogsContent');
    
    if (chats.length === 0) {
        content.innerHTML = '<div class="text-center text-muted">No chat logs found</div>';
        return;
    }
    
    let html = '<div class="table-responsive"><table class="table table-sm">';
    html += '<thead><tr><th>Time</th><th>Type</th><th>Message</th><th>Response</th></tr></thead><tbody>';
    
    chats.forEach(chat => {
        html += `<tr>
            <td><small>${new Date(chat.created_at).toLocaleString()}</small></td>
            <td><span class="badge ${chat.type === 'incoming' ? 'bg-primary' : 'bg-success'}">${chat.type}</span></td>
            <td>${chat.message || '-'}</td>
            <td>${chat.response || '-'}</td>
        </tr>`;
    });
    
    html += '</tbody></table></div>';
    content.innerHTML = html;
}

// Test AI response
function testAIResponse(driverId) {
    currentDriverId = driverId;
    document.getElementById('testAIDriverId').value = driverId;
    
    const modal = new bootstrap.Modal(document.getElementById('testAIModal'));
    modal.show();
}

// Test AI
function testAI() {
    const driverId = document.getElementById('testAIDriverId').value;
    const message = document.getElementById('testMessage').value;
    
    if (!message.trim()) {
        showNotification('Please enter a test message', 'warning');
        return;
    }
    
    fetch('/admin/ai-driver/test-ai', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({ 
            driver_id: driverId, 
            test_message: message 
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            document.getElementById('aiResponse').textContent = data.ai_response;
            showNotification('AI test completed successfully', 'success');
        } else {
            showNotification(data.message, 'error');
        }
    })
    .catch(error => {
        console.error('Error testing AI:', error);
        showNotification('Error testing AI', 'error');
    });
}

// Filter drivers by status
function filterDrivers() {
    const filter = document.getElementById('statusFilter').value;
    const rows = document.querySelectorAll('#aiDriverTable tbody tr');
    
    rows.forEach(row => {
        const status = row.getAttribute('data-ai-status');
        if (!filter || status === filter) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}

// Refresh AI status
function refreshAIStatus() {
    loadAIStatus();
    showNotification('AI status refreshed', 'success');
}

// Export AI data
function exportAIData() {
    window.open('/admin/ai-driver/export', '_blank');
}

// Start real-time updates
function startRealTimeUpdates() {
    aiStatusInterval = setInterval(loadAIStatus, 30000); // Update every 30 seconds
}

// Setup WebSocket connection for real-time updates
function setupWebSocketConnection() {
    // For now, we'll use polling instead of WebSocket
    // In production, you would use Pusher or Laravel Reverb
    console.log('Real-time updates enabled via polling');
    
    // Poll for updates every 5 seconds
    setInterval(function() {
        loadAIStatus();
    }, 5000);
}

// Show notification
function showNotification(message, type = 'info') {
    // Simple notification implementation
    const alertClass = type === 'success' ? 'alert-success' : 
                     type === 'error' ? 'alert-danger' : 
                     type === 'warning' ? 'alert-warning' : 'alert-info';
    
    const notification = document.createElement('div');
    notification.className = `alert ${alertClass} alert-dismissible fade show position-fixed`;
    notification.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
    notification.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    document.body.appendChild(notification);
    
    // Auto remove after 5 seconds
    setTimeout(() => {
        if (notification.parentNode) {
            notification.parentNode.removeChild(notification);
        }
    }, 5000);
}

// Cleanup on page unload
window.addEventListener('beforeunload', function() {
    if (aiStatusInterval) {
        clearInterval(aiStatusInterval);
    }
});
</script>
@endpush
