@extends('layouts.admin')

@section('title', 'Management Keuangan')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h3 mb-0 text-dark fw-bold">
                <i class="fas fa-chart-line text-primary me-2"></i>
                Management Keuangan
            </h1>
            <p class="text-muted mb-0">Monitor pendapatan dan kelola pembayaran</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin.finance.payments') }}" class="btn btn-outline-primary">
                <i class="fas fa-list me-1"></i>Semua Pembayaran
            </a>
            <a href="{{ route('admin.bookings.index') }}" class="btn btn-outline-info">
                <i class="fas fa-calendar-check me-1"></i>Lihat Bookings
            </a>
            <a href="{{ route('admin.finance.reports') }}" class="btn btn-outline-success">
                <i class="fas fa-chart-bar me-1"></i>Laporan
            </a>
            <a href="{{ route('admin.finance.export') }}" class="btn btn-outline-secondary">
                <i class="fas fa-download me-1"></i>Export CSV
            </a>
        </div>
    </div>

    <!-- Financial Stats Cards -->
    <div class="row g-3 mb-4">
        <div class="col-xl-3 col-md-6 col-sm-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <div class="small fw-bold text-primary text-uppercase mb-1">
                                Total Pendapatan
                            </div>
                            <div class="h4 mb-0 fw-bold text-dark">Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}</div>
                            <div class="text-xs text-muted">
                                <i class="fas fa-arrow-up me-1"></i>
                                {{ $stats['revenue_growth'] }}% dari bulan lalu
                            </div>
                        </div>
                        <div class="flex-shrink-0">
                            <div class="bg-primary bg-opacity-10 rounded-circle p-3">
                                <i class="fas fa-dollar-sign text-primary fa-lg"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 col-sm-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <div class="small fw-bold text-success text-uppercase mb-1">
                                Pembayaran Berhasil
                            </div>
                            <div class="h4 mb-0 fw-bold text-dark">{{ $stats['successful_payments'] }}</div>
                            <div class="text-xs text-muted">
                                <i class="fas fa-check-circle me-1"></i>
                                {{ $stats['success_rate'] }}% success rate
                            </div>
                        </div>
                        <div class="flex-shrink-0">
                            <div class="bg-success bg-opacity-10 rounded-circle p-3">
                                <i class="fas fa-check-circle text-success fa-lg"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 col-sm-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <div class="small fw-bold text-warning text-uppercase mb-1">
                                Pembayaran Tertunda
                            </div>
                            <div class="h4 mb-0 fw-bold text-dark">{{ $stats['pending_payments'] }}</div>
                            <div class="text-xs text-muted">
                                <i class="fas fa-clock me-1"></i>
                                Menunggu konfirmasi
                            </div>
                        </div>
                        <div class="flex-shrink-0">
                            <div class="bg-warning bg-opacity-10 rounded-circle p-3">
                                <i class="fas fa-clock text-warning fa-lg"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 col-sm-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <div class="small fw-bold text-info text-uppercase mb-1">
                                Rata-rata Transaksi
                            </div>
                            <div class="h4 mb-0 fw-bold text-dark">Rp {{ number_format($stats['average_transaction'], 0, ',', '.') }}</div>
                            <div class="text-xs text-muted">
                                <i class="fas fa-chart-bar me-1"></i>
                                Per transaksi
                            </div>
                        </div>
                        <div class="flex-shrink-0">
                            <div class="bg-info bg-opacity-10 rounded-circle p-3">
                                <i class="fas fa-chart-bar text-info fa-lg"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="row g-3 mb-4">
        <!-- Revenue Chart -->
        <div class="col-xl-8 col-lg-7">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-light border-0 py-3">
                    <h6 class="mb-0 fw-bold text-white">
                        <i class="fas fa-chart-line me-2 text-white"></i>Trend Pendapatan
                    </h6>
                </div>
                <div class="card-body">
                    <div class="chart-container" style="position: relative; height: 300px;">
                        <canvas id="revenueChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Payment Methods Chart -->
        <div class="col-xl-4 col-lg-5">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-light border-0 py-3">
                    <h6 class="mb-0 fw-bold text-white">
                        <i class="fas fa-chart-pie me-2 text-white"></i>Metode Pembayaran
                    </h6>
                </div>
                <div class="card-body">
                    <div class="chart-container" style="position: relative; height: 300px;">
                        <canvas id="paymentMethodsChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Payments Table -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-light border-0 py-3">
            <h6 class="mb-0 fw-bold text-white">
                <i class="fas fa-list me-2 text-white"></i>Pembayaran Terbaru
            </h6>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="border-0 px-3 py-2 text-xs fw-bold text-uppercase">ID</th>
                            <th class="border-0 px-3 py-2 text-xs fw-bold text-uppercase">Customer</th>
                            <th class="border-0 px-3 py-2 text-xs fw-bold text-uppercase">Kendaraan</th>
                            <th class="border-0 px-3 py-2 text-xs fw-bold text-uppercase">Jumlah</th>
                            <th class="border-0 px-3 py-2 text-xs fw-bold text-uppercase">Metode</th>
                            <th class="border-0 px-3 py-2 text-xs fw-bold text-uppercase">Status</th>
                            <th class="border-0 px-3 py-2 text-xs fw-bold text-uppercase">Tanggal</th>
                            <th class="border-0 px-3 py-2 text-xs fw-bold text-uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentPayments as $booking)
                        <tr>
                            <td class="px-3 py-2 text-sm fw-medium">#{{ $booking->id }}</td>
                            <td class="px-3 py-2">
                                <div class="d-flex align-items-center">
                                    <div class="bg-primary bg-opacity-10 rounded-circle me-2 p-2">
                                        <i class="fas fa-user text-primary"></i>
                                    </div>
                                    <div>
                                        <div class="text-sm fw-bold">{{ $booking->customer_name ?? 'N/A' }}</div>
                                        <div class="text-xs text-muted">{{ $booking->customer_phone ?? 'N/A' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-3 py-2">
                                <div class="d-flex align-items-center">
                                    <div class="bg-success bg-opacity-10 rounded-circle me-2 p-2">
                                        <i class="fas fa-car text-success"></i>
                                    </div>
                                    <div>
                                        <div class="text-sm fw-bold">{{ $booking->car->brand ?? 'N/A' }} {{ $booking->car->model ?? '' }}</div>
                                        <div class="text-xs text-muted">{{ $booking->pickup_location ?? 'N/A' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-3 py-2 text-sm fw-bold text-success">
                                Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                            </td>
                            <td class="px-3 py-2">
                                <span class="badge bg-info bg-opacity-10 text-info border border-info">
                                    {{ ucfirst($booking->payment_method) }}
                                </span>
                            </td>
                            <td class="px-3 py-2">
                                @php
                                    $paymentStatus = $booking->payment ? $booking->payment->payment_status : $booking->payment_status;
                                @endphp
                                @if($paymentStatus == 'success' || $paymentStatus == 'paid')
                                    <span class="badge bg-success bg-opacity-10 text-success border border-success">
                                        <i class="fas fa-check-circle me-1"></i>Berhasil
                                    </span>
                                @elseif($paymentStatus == 'pending')
                                    <span class="badge bg-warning bg-opacity-10 text-warning border border-warning">
                                        <i class="fas fa-clock me-1"></i>Tertunda
                                    </span>
                                @else
                                    <span class="badge bg-danger bg-opacity-10 text-danger border border-danger">
                                        <i class="fas fa-times-circle me-1"></i>Gagal
                                    </span>
                                @endif
                            </td>
                            <td class="px-3 py-2 text-sm">{{ $booking->created_at->format('d M Y, H:i') }}</td>
                            <td class="px-3 py-2">
                                <div class="d-flex flex-wrap gap-1">
                                    <a href="{{ route('admin.bookings.show', $booking) }}" 
                                       class="btn btn-sm btn-outline-primary" title="Lihat Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    @if($paymentStatus == 'pending')
                                        <button type="button" class="btn btn-sm btn-outline-success" 
                                                onclick="updatePaymentStatus({{ $booking->id }}, 'success')" title="Konfirmasi">
                                            <i class="fas fa-check"></i>
                                        </button>
                                    @endif
                                    @if($booking->payment)
                                        <a href="{{ route('admin.finance.payments.show', $booking->payment) }}" 
                                           class="btn btn-sm btn-outline-info" title="Lihat Detail Pembayaran">
                                            <i class="fas fa-credit-card"></i>
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-5">
                                <div class="text-center">
                                    <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                                        <i class="fas fa-credit-card fa-2x text-muted"></i>
                                    </div>
                                    <h5 class="mb-2">Belum ada pembayaran</h5>
                                    <p class="text-muted mb-3">Pembayaran akan muncul di sini setelah ada transaksi</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            @if($recentPayments->hasPages())
            <div class="d-flex justify-content-center p-3 border-top">
                {{ $recentPayments->links() }}
            </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.chart-container {
    position: relative;
    height: 300px;
}
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Revenue Chart
const revenueCtx = document.getElementById('revenueChart').getContext('2d');
new Chart(revenueCtx, {
    type: 'line',
    data: {
        labels: {!! json_encode(array_column($chartData['revenue'], 'month')) !!},
        datasets: [{
            label: 'Pendapatan',
            data: {!! json_encode(array_column($chartData['revenue'], 'revenue')) !!},
            borderColor: 'rgb(78, 115, 223)',
            backgroundColor: 'rgba(78, 115, 223, 0.1)',
            tension: 0.4,
            fill: true
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: false
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: function(value) {
                        return 'Rp ' + value.toLocaleString();
                    }
                }
            }
        }
    }
});

// Payment Methods Chart
const paymentMethodsCtx = document.getElementById('paymentMethodsChart').getContext('2d');
new Chart(paymentMethodsCtx, {
    type: 'doughnut',
    data: {
        labels: {!! json_encode(array_column($chartData['payment_methods'], 'method')) !!},
        datasets: [{
            data: {!! json_encode(array_column($chartData['payment_methods'], 'count')) !!},
            backgroundColor: [
                '#4e73df',
                '#1cc88a',
                '#36b9cc',
                '#f6c23e',
                '#e74a3b'
            ]
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'bottom'
            }
        }
    }
});

// Update payment status
function updatePaymentStatus(paymentId, status) {
    if (confirm('Apakah Anda yakin ingin mengupdate status pembayaran ini?')) {
        fetch(`/admin/finance/payments/${paymentId}/status`, {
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
                alert('Status pembayaran berhasil diupdate!');
                location.reload();
            } else {
                alert('Gagal mengupdate status: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Terjadi kesalahan saat mengupdate status');
        });
    }
}
</script>
@endpush