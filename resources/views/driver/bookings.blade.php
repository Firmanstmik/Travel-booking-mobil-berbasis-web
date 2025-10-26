@extends('layouts.driver')

@section('title', 'Driver Bookings')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h3 mb-0 text-dark fw-bold">
                <i class="fas fa-calendar-check text-primary me-2"></i>
                Driver Bookings
            </h1>
            <p class="text-muted mb-0">Kelola semua booking yang ditugaskan</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <button class="btn btn-outline-primary btn-sm" onclick="refreshBookings()">
                <i class="fas fa-sync-alt me-1"></i>Refresh
            </button>
            <a href="{{ route('driver.dashboard') }}" class="btn btn-outline-secondary btn-sm">
                <i class="fas fa-arrow-left me-1"></i>Back to Dashboard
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

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Bookings Table -->
    <div class="card border-0 shadow-sm">
        <div class="card-header border-0 py-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
            <h5 class="mb-0 fw-bold text-white">
                <i class="fas fa-list me-3 text-warning"></i>Daftar Booking
            </h5>
        </div>
        <div class="card-body p-0">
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
                                <i class="fas fa-calendar text-primary me-2"></i>Tanggal & Waktu
                            </th>
                            <th class="px-3 py-3 text-dark fw-bold">
                                <i class="fas fa-map-marker-alt text-primary me-2"></i>Lokasi Jemput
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
                        @forelse($bookings ?? [] as $booking)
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
                                        
                                        <a href="{{ route('driver.chat.show', $booking['id']) }}" 
                                           class="btn btn-sm btn-outline-info" title="Chat Customer">
                                            <i class="fas fa-comments"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <div class="text-muted">
                                        <i class="fas fa-calendar-times fa-3x mb-3"></i>
                                        <p class="mb-0">Belum ada booking yang ditugaskan</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
function refreshBookings() {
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

function showAlert(type, message) {
    const alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
    const alertHtml = `
        <div class="alert ${alertClass} alert-dismissible fade show" role="alert">
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    `;
    
    const container = document.querySelector('.container-fluid');
    container.insertAdjacentHTML('afterbegin', alertHtml);
    
    setTimeout(() => {
        const alert = container.querySelector('.alert');
        if (alert) {
            alert.remove();
        }
    }, 5000);
}
</script>
@endsection
