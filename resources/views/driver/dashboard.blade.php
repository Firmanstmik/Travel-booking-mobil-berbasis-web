@extends('layouts.driver')

@section('title', 'Driver Dashboard')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h3 mb-0 text-dark fw-bold">
                <i class="fas fa-tachometer-alt text-primary me-2"></i>
                Driver Dashboard
            </h1>
            <p class="text-muted mb-0">Welcome back, {{ $driver->name ?? 'Driver' }}!</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <button class="btn btn-outline-primary btn-sm" onclick="refreshDashboard()">
                <i class="fas fa-sync-alt me-1"></i>Refresh
            </button>
            <a href="{{ route('driver.chat.index') }}" class="btn btn-outline-success btn-sm">
                <i class="fas fa-comments me-1"></i>View Chats
            </a>
        </div>
    </div>

    <!-- Error Messages -->
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Success Messages -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 col-sm-6 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <div class="small fw-bold text-primary text-uppercase mb-1">Total Booking</div>
                            <div class="h4 mb-0 fw-bold text-dark">{{ $stats['total_bookings'] ?? 0 }}</div>
                        </div>
                        <div class="flex-shrink-0">
                            <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                <i class="fas fa-calendar-alt text-primary"></i>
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
                            <div class="small fw-bold text-warning text-uppercase mb-1">Sedang Berlangsung</div>
                            <div class="h4 mb-0 fw-bold text-dark">{{ $stats['active_bookings'] ?? 0 }}</div>
                        </div>
                        <div class="flex-shrink-0">
                            <div class="bg-warning bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                <i class="fas fa-car-side text-warning"></i>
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
                            <div class="small fw-bold text-success text-uppercase mb-1">Selesai</div>
                            <div class="h4 mb-0 fw-bold text-dark">{{ $stats['completed_bookings'] ?? 0 }}</div>
                        </div>
                        <div class="flex-shrink-0">
                            <div class="bg-success bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                <i class="fas fa-check-circle text-success"></i>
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
                            <div class="small fw-bold text-info text-uppercase mb-1">Rating</div>
                            <div class="h4 mb-0 fw-bold text-dark">{{ number_format($driver->rating ?? 0, 1) }} ⭐</div>
                        </div>
                        <div class="flex-shrink-0">
                            <div class="bg-info bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                <i class="fas fa-star text-info"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Vehicle Management -->
    @if($assignedVehicles && count($assignedVehicles) > 0)
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header border-0 py-4" style="background: linear-gradient(135deg, #28a745 0%, #20c997 100%);">
                    <h5 class="mb-0 fw-bold text-white">
                        <i class="fas fa-car me-3 text-warning"></i>Kendaraan yang Ditugaskan
                    </h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="px-3 py-3 text-dark fw-bold">
                                        <i class="fas fa-car text-success me-2"></i>Kendaraan
                                    </th>
                                    <th class="px-3 py-3 text-dark fw-bold">
                                        <i class="fas fa-info-circle text-success me-2"></i>Status
                                    </th>
                                    <th class="px-3 py-3 text-dark fw-bold">
                                        <i class="fas fa-dollar-sign text-success me-2"></i>Harga
                                    </th>
                                    <th class="px-3 py-3 text-dark fw-bold">
                                        <i class="fas fa-cogs text-success me-2"></i>Aksi
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($assignedVehicles as $vehicle)
                                    <tr>
                                        <td class="px-3 py-3">
                    <div class="d-flex align-items-center">
                                                <img src="{{ $vehicle['image'] }}" alt="{{ $vehicle['brand'] }}" 
                                                     class="rounded me-3" style="width: 50px; height: 40px; object-fit: cover;">
                                                <div>
                                                    <div class="fw-bold">{{ $vehicle['brand'] }} {{ $vehicle['model'] }}</div>
                                                    <div class="text-muted small">{{ $vehicle['type'] }} - {{ $vehicle['seats'] }} kursi</div>
                    </div>
                </div>
                                        </td>
                                        <td class="px-3 py-3">
                                            @if($vehicle['is_available'])
                                                <span class="badge bg-success bg-opacity-10 text-success border border-success">
                                                    <i class="fas fa-check-circle me-1"></i>Tersedia
                                                </span>
                                            @else
                                                <span class="badge bg-warning bg-opacity-10 text-warning border border-warning">
                                                    <i class="fas fa-car-side me-1"></i>Sedang Digunakan
                                                        </span>
                                            @endif
                                        </td>
                                        <td class="px-3 py-3">
                                            <div class="small">
                                                <div>Per jam: Rp {{ number_format($vehicle['price_per_hour'] ?? 0, 0, ',', '.') }}</div>
                                                <div>Per hari: Rp {{ number_format($vehicle['price_per_day'] ?? 0, 0, ',', '.') }}</div>
                                                    </div>
                                        </td>
                                        <td class="px-3 py-3">
                                            <div class="d-flex gap-1">
                                                @if($vehicle['is_available'])
                                                    <button type="button" 
                                                            class="btn btn-sm btn-outline-warning" 
                                                            title="Tandai Sedang Digunakan"
                                                            onclick="updateVehicleAvailability({{ $vehicle['id'] }}, false)">
                                                        <i class="fas fa-car-side"></i>
                                                    </button>
                                                @else
                                                    <button type="button" 
                                                            class="btn btn-sm btn-outline-success" 
                                                            title="Tandai Tersedia"
                                                            onclick="updateVehicleAvailability({{ $vehicle['id'] }}, true)">
                                                        <i class="fas fa-check"></i>
                                                    </button>
                                                @endif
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
                        </div>
                    @endif

    <div class="row">
        <!-- Recent Bookings -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header border-0 py-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <h5 class="mb-0 fw-bold text-white">
                        <i class="fas fa-calendar-check me-3 text-warning"></i>Penugasan Terbaru
                    </h5>
                    </div>
                <div class="card-body p-0">
                    @if($recentBookings && count($recentBookings) > 0)
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="px-3 py-3 text-dark fw-bold">
                                            <i class="fas fa-user text-primary me-2"></i>Customer
                                        </th>
                                        <th class="px-3 py-3 text-dark fw-bold">
                                            <i class="fas fa-car text-primary me-2"></i>Kendaraan
                                        </th>
                                        <th class="px-3 py-3 text-dark fw-bold">
                                            <i class="fas fa-calendar text-primary me-2"></i>Tanggal Jemput
                                        </th>
                                        <th class="px-3 py-3 text-dark fw-bold">
                                            <i class="fas fa-map-marker-alt text-primary me-2"></i>Lokasi
                                        </th>
                                        <th class="px-3 py-3 text-dark fw-bold">
                                            <i class="fas fa-info-circle text-primary me-2"></i>Status
                                        </th>
                                        <th class="px-3 py-3 text-dark fw-bold">
                                            <i class="fas fa-cogs text-primary me-2"></i>Aksi
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentBookings as $booking)
                                        <tr>
                                            <td class="px-3 py-3">
                                                <div class="d-flex align-items-center">
                                                    <div class="bg-primary bg-opacity-10 rounded-circle me-2 p-2">
                                                        <i class="fas fa-user text-primary"></i>
                                                    </div>
                                                <div>
                                                        <div class="fw-bold">{{ $booking['customer_name'] ?? 'N/A' }}</div>
                                                        <div class="text-muted small">{{ $booking['customer_phone'] ?? 'N/A' }}</div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-3 py-3">
                                                <div class="d-flex align-items-center">
                                                    <div class="bg-success bg-opacity-10 rounded-circle me-2 p-2">
                                                        <i class="fas fa-car text-success"></i>
                                                    </div>
                                                <div>
                                                        <div class="fw-bold">{{ $booking['car']['brand'] ?? 'N/A' }} {{ $booking['car']['model'] ?? 'N/A' }}</div>
                                                        <div class="text-muted small">{{ $booking['car']['type'] ?? 'N/A' }}</div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-3 py-3">
                                                <div class="d-flex flex-column">
                                                    <div class="fw-bold">{{ \Carbon\Carbon::parse($booking['pickup_date'])->format('d M Y') }}</div>
                                                    <div class="text-muted small">{{ $booking['pickup_time'] }}</div>
                                                </div>
                                            </td>
                                            <td class="px-3 py-3">
                                                <div class="text-truncate" style="max-width: 200px;" title="{{ $booking['pickup_location'] }}">
                                                    {{ $booking['pickup_location'] }}
                                                </div>
                                            </td>
                                            <td class="px-3 py-3">
                                                @if($booking['status'] === 'pending')
                                                    <span class="badge bg-warning bg-opacity-10 text-warning border border-warning">
                                                        <i class="fas fa-clock me-1"></i>Pending
                                                    </span>
                                                @elseif($booking['status'] === 'confirmed')
                                                    <span class="badge bg-info bg-opacity-10 text-info border border-info">
                                                        <i class="fas fa-check me-1"></i>Confirmed
                                                    </span>
                                                @elseif($booking['status'] === 'in_progress')
                                                    <span class="badge bg-primary bg-opacity-10 text-primary border border-primary">
                                                        <i class="fas fa-car-side me-1"></i>Sedang Berlangsung
                                                    </span>
                                                @elseif($booking['status'] === 'completed')
                                                    <span class="badge bg-success bg-opacity-10 text-success border border-success">
                                                        <i class="fas fa-check-circle me-1"></i>Selesai
                                                    </span>
                                                @elseif($booking['status'] === 'cancelled')
                                                    <span class="badge bg-danger bg-opacity-10 text-danger border border-danger">
                                                        <i class="fas fa-times-circle me-1"></i>Dibatalkan
                                                </span>
                                                @endif
                                            </td>
                                            <td class="px-3 py-3">
                                                <div class="d-flex flex-wrap gap-1">
                                                @if($booking['status'] === 'confirmed')
                                                        <button type="button" 
                                                                class="btn btn-sm btn-outline-primary" 
                                                                title="Mulai Perjalanan"
                                                            onclick="updateBookingStatus({{ $booking['id'] }}, 'in_progress')">
                                                            <i class="fas fa-play"></i>
                                                    </button>
                                                @elseif($booking['status'] === 'in_progress')
                                                        <button type="button" 
                                                                class="btn btn-sm btn-outline-success" 
                                                                title="Selesai"
                                                            onclick="updateBookingStatus({{ $booking['id'] }}, 'completed')">
                                                            <i class="fas fa-check"></i>
                                                    </button>
                                                @endif
                                                
                                                    <div class="dropdown">
                                                        <button class="btn btn-sm btn-outline-info dropdown-toggle" 
                                                                type="button" 
                                                                data-bs-toggle="dropdown" 
                                                                title="Chat Customer">
                                                            <i class="fas fa-comments"></i>
                                                        </button>
                                                        <ul class="dropdown-menu">
                                                            <li>
                                                                <a class="dropdown-item" href="{{ route('driver.chat.show', $booking['id']) }}">
                                                                    <i class="fas fa-comments me-2"></i>Chat Web
                                                                </a>
                                                            </li>
                                                            <li>
                                                                <a class="dropdown-item" href="#" onclick="openWAChat('{{ $booking['customer_phone'] }}', '{{ $booking['customer_name'] }}', {{ $booking['id'] }})">
                                                                    <i class="fab fa-whatsapp me-2 text-success"></i>Chat WA Manual
                                                                </a>
                                                            </li>
                                                            <li>
                                                                <a class="dropdown-item" href="#" onclick="openWAAutoChat('{{ $booking['customer_phone'] }}', '{{ $booking['customer_name'] }}', {{ $booking['id'] }})">
                                                                    <i class="fas fa-robot me-2 text-primary"></i>WA AI Assistant
                                                                </a>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">Tidak ada penugasan</h5>
                            <p class="text-muted">Belum ada booking yang ditugaskan kepada Anda</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Driver Info & Actions -->
        <div class="col-lg-4">

            <!-- Driver Status Card -->
            <div class="card border-0 shadow-sm">
                <div class="card-header border-0 py-4" style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);">
                    <h5 class="mb-0 fw-bold text-dark">
                        <i class="fas fa-user me-3 text-primary"></i>Status Driver
                    </h5>
                </div>
                <div class="card-body p-4">
                    <div class="d-flex flex-column gap-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted">Nama:</span>
                            <span class="fw-bold">{{ $driver->name }}</span>
                        </div>
                        
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted">HP:</span>
                            <span class="fw-bold">{{ $driver->phone }}</span>
                        </div>
                        
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted">Email:</span>
                            <span class="fw-bold">{{ $driver->email }}</span>
                        </div>
                        
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted">Status:</span>
                            @if($driver->status === 'available')
                                <span class="badge bg-success bg-opacity-10 text-success border border-success">
                                    <i class="fas fa-check-circle me-1"></i>Siap Ditugaskan
                                </span>
                            @else
                                <span class="badge bg-warning bg-opacity-10 text-warning border border-warning">
                                    <i class="fas fa-car-side me-1"></i>Sedang Mengemudi
                                </span>
                            @endif
    </div>

                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted">Status Akun:</span>
                            @if($driver->is_active)
                                <span class="badge bg-success bg-opacity-10 text-success border border-success">
                                    <i class="fas fa-check-circle me-1"></i>Aktif
                                </span>
                            @else
                                <span class="badge bg-danger bg-opacity-10 text-danger border border-danger">
                                    <i class="fas fa-times-circle me-1"></i>Tidak Aktif
                                </span>
                            @endif
                    </div>
                </div>
                            </div>
                        </div>

            <!-- Quick Actions Card -->
            <div class="card border-0 shadow-sm mt-4">
                <div class="card-header border-0 py-4" style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);">
                    <h5 class="mb-0 fw-bold text-dark">
                        <i class="fas fa-bolt me-3 text-primary"></i>Aksi Cepat
                    </h5>
                </div>
                <div class="card-body p-4">
                    <div class="d-grid gap-2">
                        <a href="{{ route('driver.chat.index') }}" class="btn btn-primary">
                            <i class="fas fa-comments me-2"></i>Lihat Semua Chat
                        </a>
                        
                        <a href="{{ route('driver.profile') }}" class="btn btn-outline-warning">
                            <i class="fas fa-user-edit me-2"></i>Edit Profil
                        </a>
                        
                        <form action="{{ route('driver.logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger w-100">
                                <i class="fas fa-sign-out-alt me-2"></i>Logout
                            </button>
                        </form>
                    </div>
                            </div>
                        </div>

            <!-- Earnings Card -->
            <div class="card border-0 shadow-sm mt-4">
                <div class="card-header border-0 py-4" style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);">
                    <h5 class="mb-0 fw-bold text-dark">
                        <i class="fas fa-dollar-sign me-3 text-primary"></i>Pendapatan
                    </h5>
                </div>
                <div class="card-body p-4">
                    <div class="d-flex flex-column gap-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted">Hari Ini:</span>
                            <span class="fw-bold text-primary">Rp {{ number_format($stats['today_earnings'] ?? 0, 0, ',', '.') }}</span>
                            </div>
                        
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted">Minggu Ini:</span>
                            <span class="fw-bold text-success">Rp {{ number_format($stats['weekly_earnings'] ?? 0, 0, ',', '.') }}</span>
                        </div>
                        
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted">Total:</span>
                            <span class="fw-bold text-info">Rp {{ number_format($stats['total_earnings'] ?? 0, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function refreshDashboard() {
    location.reload();
}

function updateBookingStatus(bookingId, status) {
    if (confirm('Apakah Anda yakin ingin mengubah status booking ini?')) {
        fetch(`/driver/bookings/${bookingId}/status`, {
            method: 'PATCH',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ status: status })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showAlert('success', data.message);
                setTimeout(() => location.reload(), 1000);
            } else {
                showAlert('error', data.message || 'Gagal mengubah status booking');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showAlert('error', 'Terjadi kesalahan saat mengubah status booking');
        });
    }
}

function updateVehicleAvailability(vehicleId, isAvailable) {
    if (confirm('Apakah Anda yakin ingin mengubah status kendaraan ini?')) {
        fetch(`/driver/vehicles/${vehicleId}/availability`, {
            method: 'PATCH',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ is_available: isAvailable })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showAlert('success', data.message);
                setTimeout(() => location.reload(), 1000);
            } else {
                showAlert('error', data.message || 'Gagal mengubah status kendaraan');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showAlert('error', 'Terjadi kesalahan saat mengubah status kendaraan');
        });
    }
}

function showAlert(type, message) {
    const alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
    const alertHtml = `
        <div class="alert ${alertClass} alert-dismissible fade show" role="alert">
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    `;
    
    // Insert at the top of the page
    const container = document.querySelector('.container-fluid');
    container.insertAdjacentHTML('afterbegin', alertHtml);
    
    // Auto dismiss after 5 seconds
    setTimeout(() => {
        const alert = container.querySelector('.alert');
        if (alert) {
            alert.remove();
        }
    }, 5000);
}

// Auto refresh dashboard every 30 seconds
setInterval(() => {
    fetch('/driver/dashboard/data')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Update stats if needed
                console.log('Dashboard data refreshed');
            }
        })
        .catch(error => {
            console.error('Auto refresh error:', error);
        });
}, 30000);

// WA Chat Functions
function openWAChat(phone, customerName, bookingId) {
    const formattedNumber = phone.startsWith('62') ? phone : '62' + phone;
    const waUrl = `https://wa.me/${formattedNumber}`;
    window.open(waUrl, '_blank');
    
    // Log manual chat
    logChatActivity(phone, customerName, bookingId, 'manual');
}

function openWAAutoChat(phone, customerName, bookingId) {
    document.getElementById('waAutoChatModal').style.display = 'block';
    document.getElementById('waAutoPhone').value = phone;
    document.getElementById('waAutoCustomerName').value = customerName;
    document.getElementById('waAutoBookingId').value = bookingId;
    
    // Load chat history
    loadChatHistory(phone, bookingId);
}

function closeWAAutoChat() {
    document.getElementById('waAutoChatModal').style.display = 'none';
}

function sendWAMessage() {
    const phone = document.getElementById('waAutoPhone').value;
    const messageType = document.getElementById('waAutoMessageType').value;
    const customMessage = document.getElementById('waAutoCustomMessage').value.trim();
    const customerName = document.getElementById('waAutoCustomerName').value;
    
    if (!phone) {
        alert('Nomor WhatsApp tidak valid');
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
            greeting: `Halo ${customerName}! Saya driver dari Travel Mobil. Saya akan menjemput Anda sesuai jadwal yang telah disepakati. Apakah Anda sudah siap?`,
            pickup_confirmation: `Halo ${customerName}! Saya sudah dalam perjalanan untuk menjemput Anda. Estimasi waktu kedatangan 10-15 menit. Mohon tunggu di lokasi yang telah disepakati.`,
            delay_notification: `Mohon maaf ${customerName}, ada sedikit kemacetan di perjalanan. Estimasi waktu kedatangan mundur 15-20 menit. Terima kasih atas pengertiannya.`,
            arrival_notification: `Halo ${customerName}! Saya sudah sampai di lokasi penjemputan. Silakan keluar dan cari kendaraan dengan plat nomor [PLAT_NOMOR]. Saya akan menunggu di depan.`,
            completion_notification: `Terima kasih ${customerName} telah menggunakan layanan Travel Mobil. Perjalanan telah selesai dengan selamat. Semoga perjalanan Anda menyenangkan!`
        };
        message = messages[messageType];
    }
    
    // Format nomor untuk WhatsApp
    const formattedNumber = phone.startsWith('62') ? phone : '62' + phone;
    const waUrl = `https://wa.me/${formattedNumber}?text=${encodeURIComponent(message)}`;
    
    // Buka WhatsApp
    window.open(waUrl, '_blank');
    
    // Simpan pesan ke database
    saveMessageToDatabase(phone, message, messageType, 'sent');
    
    // Enable auto-response
    enableAutoResponse(phone, customerName);
    
    alert('WhatsApp dibuka dengan pesan AI! Auto-response telah diaktifkan.');
}

function enableAutoResponse(phone, customerName) {
    // Simpan setting auto-response
    const autoResponseSettings = {
        phone: phone,
        customerName: customerName,
        enabled: true,
        enabledAt: new Date().toISOString(),
        responses: {
            greeting: ['halo', 'hai', 'hi', 'hello'],
            pickup_question: ['kapan', 'jam berapa', 'sudah jalan', 'dimana'],
            delay_question: ['kenapa lama', 'macet', 'terlambat'],
            arrival_question: ['sudah sampai', 'dimana', 'lokasi'],
            completion_question: ['selesai', 'sudah sampai tujuan', 'terima kasih']
        }
    };
    
    localStorage.setItem(`autoResponse_${phone}`, JSON.stringify(autoResponseSettings));
    
    // Show auto-response status
    document.getElementById('autoResponseStatus').style.display = 'block';
    
    // Show notification
    showAlert('success', `Auto-response untuk ${customerName} telah diaktifkan!`);
}

function loadChatHistory(phone, bookingId) {
    // Load chat history dari localStorage atau database
    const chatHistory = JSON.parse(localStorage.getItem(`chatHistory_${phone}`) || '[]');
    const chatContainer = document.getElementById('waAutoChatHistory');
    
    if (chatHistory.length > 0) {
        chatContainer.innerHTML = chatHistory.map(msg => `
            <div class="chat-message ${msg.type === 'sent' ? 'sent' : 'received'}">
                <div class="message-content">${msg.message}</div>
                <div class="message-time">${new Date(msg.timestamp).toLocaleTimeString()}</div>
            </div>
        `).join('');
    } else {
        chatContainer.innerHTML = '<div class="text-center text-muted">Belum ada riwayat chat</div>';
    }
}

function saveMessageToDatabase(phone, message, messageType, direction) {
    // Simpan ke localStorage untuk sementara
    const chatHistory = JSON.parse(localStorage.getItem(`chatHistory_${phone}`) || '[]');
    chatHistory.push({
        message: message,
        type: direction,
        messageType: messageType,
        timestamp: new Date().toISOString()
    });
    localStorage.setItem(`chatHistory_${phone}`, JSON.stringify(chatHistory));
}

function updateAutoResponsePreview() {
    const messageType = document.getElementById('waAutoMessageType').value;
    const customMessageDiv = document.getElementById('waAutoCustomMessageDiv');
    const previewText = document.getElementById('waAutoPreviewText');
    const customerName = document.getElementById('waAutoCustomerName').value;
    
    if (messageType === 'custom') {
        customMessageDiv.style.display = 'block';
        previewText.textContent = 'Ketik pesan kustom di atas';
    } else {
        customMessageDiv.style.display = 'none';
        
        const messages = {
            greeting: `Halo ${customerName}! Saya driver dari Travel Mobil. Saya akan menjemput Anda sesuai jadwal yang telah disepakati. Apakah Anda sudah siap?`,
            pickup_confirmation: `Halo ${customerName}! Saya sudah dalam perjalanan untuk menjemput Anda. Estimasi waktu kedatangan 10-15 menit. Mohon tunggu di lokasi yang telah disepakati.`,
            delay_notification: `Mohon maaf ${customerName}, ada sedikit kemacetan di perjalanan. Estimasi waktu kedatangan mundur 15-20 menit. Terima kasih atas pengertiannya.`,
            arrival_notification: `Halo ${customerName}! Saya sudah sampai di lokasi penjemputan. Silakan keluar dan cari kendaraan dengan plat nomor [PLAT_NOMOR]. Saya akan menunggu di depan.`,
            completion_notification: `Terima kasih ${customerName} telah menggunakan layanan Travel Mobil. Perjalanan telah selesai dengan selamat. Semoga perjalanan Anda menyenangkan!`
        };
        
        previewText.textContent = messages[messageType] || 'Pilih jenis pesan untuk melihat preview';
    }
}

// Auto-response simulation (untuk demo)
function simulateCustomerResponse(phone, customerMessage) {
    const autoResponseSettings = JSON.parse(localStorage.getItem(`autoResponse_${phone}`) || '{}');
    
    if (!autoResponseSettings.enabled) {
        return null;
    }
    
    const message = customerMessage.toLowerCase();
    let response = '';
    
    // AI Response Logic
    if (autoResponseSettings.responses.greeting.some(word => message.includes(word))) {
        response = 'Halo! Terima kasih sudah menghubungi. Saya driver yang akan menjemput Anda. Ada yang bisa saya bantu?';
    } else if (autoResponseSettings.responses.pickup_question.some(word => message.includes(word))) {
        response = 'Saya sedang dalam perjalanan untuk menjemput Anda. Estimasi waktu kedatangan sekitar 10-15 menit lagi. Mohon tunggu di lokasi yang telah disepakati.';
    } else if (autoResponseSettings.responses.delay_question.some(word => message.includes(word))) {
        response = 'Mohon maaf atas keterlambatan. Ada sedikit kemacetan di perjalanan. Saya akan segera sampai. Terima kasih atas pengertiannya.';
    } else if (autoResponseSettings.responses.arrival_question.some(word => message.includes(word))) {
        response = 'Saya sudah sampai di lokasi penjemputan. Silakan keluar dan cari kendaraan dengan plat nomor yang telah diberikan. Saya akan menunggu di depan.';
    } else if (autoResponseSettings.responses.completion_question.some(word => message.includes(word))) {
        response = 'Terima kasih! Perjalanan telah selesai dengan selamat. Semoga perjalanan Anda menyenangkan. Jika ada yang kurang berkenan, mohon maaf.';
    } else {
        response = 'Terima kasih atas pesannya. Saya akan segera merespons. Mohon tunggu sebentar.';
    }
    
    // Simpan response ke chat history
    saveMessageToDatabase(phone, response, 'auto_response', 'sent');
    
    return response;
}

// WhatsApp Bot Functions
function testWhatsAppBot() {
    const testMessage = prompt('Masukkan pesan untuk test bot:', 'halo');
    if (testMessage) {
        fetch('/driver/whatsapp-bot/test', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ message: testMessage })
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                showBotTestModal(data.message, data.response, data.driver_name);
            } else {
                showAlert('error', 'Gagal test bot: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showAlert('error', 'Terjadi kesalahan saat test bot');
        });
    }
}

function viewBotSettings() {
    showBotSettingsModal();
}

function showBotTestModal(message, response, driverName) {
    const modalHtml = `
        <div class="modal fade show" id="botTestModal" style="display: block; background: rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header" style="background: linear-gradient(135deg, #25d366 0%, #128c7e 100%);">
                        <h5 class="modal-title text-white fw-bold">
                            <i class="fab fa-whatsapp me-2"></i>WhatsApp Bot Test
                        </h5>
                        <button type="button" class="btn-close btn-close-white" onclick="closeBotTestModal()"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h6 class="fw-bold text-primary mb-3">
                                    <i class="fas fa-user me-2"></i>Customer Message
                                </h6>
                                <div class="bg-light p-3 rounded">
                                    <p class="mb-0">"${message}"</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h6 class="fw-bold text-success mb-3">
                                    <i class="fas fa-robot me-2"></i>Bot Response
                                </h6>
                                <div class="bg-success bg-opacity-10 p-3 rounded">
                                    <p class="mb-0">"${response}"</p>
                                </div>
                            </div>
                        </div>
                        <div class="mt-3">
                            <small class="text-muted">
                                <i class="fas fa-info-circle me-1"></i>
                                Bot akan merespons dengan nama driver: <strong>${driverName}</strong>
                            </small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" onclick="closeBotTestModal()">Tutup</button>
                        <button type="button" class="btn btn-success" onclick="copyBotResponse('${response}')">
                            <i class="fas fa-copy me-2"></i>Copy Response
                        </button>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    document.body.insertAdjacentHTML('beforeend', modalHtml);
}

function showBotSettingsModal() {
    const modalHtml = `
        <div class="modal fade show" id="botSettingsModal" style="display: block; background: rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header" style="background: linear-gradient(135deg, #25d366 0%, #128c7e 100%);">
                        <h5 class="modal-title text-white fw-bold">
                            <i class="fas fa-cog me-2"></i>WhatsApp Bot Settings
                        </h5>
                        <button type="button" class="btn-close btn-close-white" onclick="closeBotSettingsModal()"></button>
                    </div>
                    <div class="modal-body">
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            <strong>Bot Status:</strong> AI Chatbot aktif dan siap merespons pesan customer secara otomatis.
                        </div>
                        
                        <h6 class="fw-bold mb-3">Bot Response Templates:</h6>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="card mb-3">
                                    <div class="card-body">
                                        <h6 class="card-title text-primary">Greeting</h6>
                                        <p class="card-text small">Keywords: halo, hai, hi, hello</p>
                                        <p class="card-text small text-muted">"Halo [Customer]! Saya [Driver], driver dari Travel Mobil..."</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card mb-3">
                                    <div class="card-body">
                                        <h6 class="card-title text-success">Pickup Time</h6>
                                        <p class="card-text small">Keywords: kapan, jam berapa, waktu</p>
                                        <p class="card-text small text-muted">"Saya akan menjemput Anda pada jam [time]..."</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card mb-3">
                                    <div class="card-body">
                                        <h6 class="card-title text-info">Location</h6>
                                        <p class="card-text small">Keywords: dimana, lokasi, tempat</p>
                                        <p class="card-text small text-muted">"Saya akan menjemput Anda di [location]..."</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card mb-3">
                                    <div class="card-body">
                                        <h6 class="card-title text-warning">Status</h6>
                                        <p class="card-text small">Keywords: sudah jalan, sudah berangkat</p>
                                        <p class="card-text small text-muted">"Saya sedang dalam perjalanan..."</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle me-2"></i>
                            <strong>Auto-Response Active:</strong> Bot akan otomatis merespons pesan customer berdasarkan keyword yang terdeteksi.
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" onclick="closeBotSettingsModal()">Tutup</button>
                        <button type="button" class="btn btn-success" onclick="refreshBotStatus()">
                            <i class="fas fa-sync-alt me-2"></i>Refresh Status
                        </button>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    document.body.insertAdjacentHTML('beforeend', modalHtml);
}

function closeBotTestModal() {
    const modal = document.getElementById('botTestModal');
    if (modal) {
        modal.remove();
    }
}

function closeBotSettingsModal() {
    const modal = document.getElementById('botSettingsModal');
    if (modal) {
        modal.remove();
    }
}

function copyBotResponse(response) {
    navigator.clipboard.writeText(response).then(() => {
        showAlert('success', 'Response berhasil disalin ke clipboard!');
    });
}

function refreshBotStatus() {
    fetch('/driver/whatsapp-bot/status')
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                document.getElementById('botResponses').textContent = data.active_bookings || 0;
                document.getElementById('botChats').textContent = data.active_bookings || 0;
                showAlert('success', 'Bot status berhasil diupdate!');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showAlert('error', 'Gagal update bot status');
        });
}

// Load bot status on page load
document.addEventListener('DOMContentLoaded', function() {
    refreshBotStatus();
});
</script>

<!-- WA AI Assistant Modal -->
<div id="waAutoChatModal" class="modal fade" tabindex="-1" style="display: none;">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header" style="background: linear-gradient(135deg, #25d366 0%, #128c7e 100%);">
                <h5 class="modal-title text-white fw-bold">
                    <i class="fab fa-whatsapp me-2"></i>WA AI Assistant
                </h5>
                <button type="button" class="btn-close btn-close-white" onclick="closeWAAutoChat()"></button>
            </div>
            <div class="modal-body">
                <!-- Customer Info -->
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Customer</label>
                        <input type="text" class="form-control" id="waAutoCustomerName" readonly>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Nomor WhatsApp</label>
                        <input type="text" class="form-control" id="waAutoPhone" readonly>
                    </div>
                </div>
                
                <!-- Message Type -->
                <div class="mb-3">
                    <label class="form-label fw-bold">Jenis Pesan</label>
                    <select class="form-select" id="waAutoMessageType" onchange="updateAutoResponsePreview()">
                        <option value="greeting">Salam Pembuka</option>
                        <option value="pickup_confirmation">Konfirmasi Penjemputan</option>
                        <option value="delay_notification">Pemberitahuan Keterlambatan</option>
                        <option value="arrival_notification">Pemberitahuan Kedatangan</option>
                        <option value="completion_notification">Pemberitahuan Selesai</option>
                        <option value="custom">Pesan Kustom</option>
                    </select>
                </div>
                
                <!-- Custom Message -->
                <div class="mb-3" id="waAutoCustomMessageDiv" style="display: none;">
                    <label class="form-label fw-bold">Pesan Kustom</label>
                    <textarea class="form-control" id="waAutoCustomMessage" rows="3" placeholder="Ketik pesan yang ingin dikirim..."></textarea>
                </div>
                
                <!-- AI Preview -->
                <div class="alert alert-info" id="waAutoPreview">
                    <h6 class="fw-bold mb-2">Preview Pesan AI:</h6>
                    <p id="waAutoPreviewText">Pilih jenis pesan untuk melihat preview</p>
                </div>
                
                <!-- Chat History -->
                <div class="mb-3">
                    <h6 class="fw-bold">Riwayat Chat</h6>
                    <div id="waAutoChatHistory" style="max-height: 200px; overflow-y: auto; border: 1px solid #dee2e6; border-radius: 8px; padding: 10px; background: #f8f9fa;">
                        <div class="text-center text-muted">Belum ada riwayat chat</div>
                    </div>
                </div>
                
                <!-- Auto Response Status -->
                <div class="alert alert-success" id="autoResponseStatus" style="display: none;">
                    <i class="fas fa-robot me-2"></i>
                    <strong>Auto-Response Aktif!</strong> Sistem akan merespons pesan customer secara otomatis.
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeWAAutoChat()">Tutup</button>
                <button type="button" class="btn btn-success" onclick="sendWAMessage()">
                    <i class="fab fa-whatsapp me-2"></i>Kirim ke WA & Aktifkan Auto-Response
                </button>
            </div>
        </div>
    </div>
</div>

<style>
/* Chat Message Styles */
.chat-message {
    margin-bottom: 10px;
    padding: 8px 12px;
    border-radius: 12px;
    max-width: 80%;
}

.chat-message.sent {
    background: #dcf8c6;
    margin-left: auto;
    text-align: right;
}

.chat-message.received {
    background: #ffffff;
    border: 1px solid #e5e5e5;
}

.message-content {
    font-size: 14px;
    line-height: 1.4;
    margin-bottom: 2px;
}

.message-time {
    font-size: 11px;
    opacity: 0.7;
}

/* Modal Styles */
.modal-content {
    border-radius: 15px;
    border: none;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
}

.modal-header {
    border-radius: 15px 15px 0 0;
}

.modal-footer {
    border-radius: 0 0 15px 15px;
    border-top: 1px solid #dee2e6;
}
</style>