@extends('layouts.admin')

@section('title', 'Management Keuangan')

@section('content')
<div class="container-fluid">
    <!-- Header Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-start align-items-lg-center">
                        <div class="mb-3 mb-lg-0">
                            <h1 class="h3 mb-2 fw-bold text-dark">
                                <i class="fas fa-chart-line text-primary me-3"></i>
                                Management Keuangan
                            </h1>
                            <p class="text-muted mb-0 fs-6">Monitor pendapatan dan kelola pembayaran dari booking</p>
                        </div>
                        <div class="d-flex flex-wrap gap-2">
                            <a href="{{ route('admin.bookings.index') }}" class="btn btn-info btn-lg px-4">
                                <i class="fas fa-calendar-check me-2"></i>Lihat Bookings
                            </a>
                            <a href="{{ route('admin.finance.export') }}" class="btn btn-success btn-lg px-4">
                                <i class="fas fa-download me-2"></i>Export CSV
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 col-sm-6 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <div class="small fw-bold text-primary text-uppercase mb-1">Total Pendapatan</div>
                            <div class="h4 mb-0 fw-bold text-dark">Rp {{ number_format($stats['total_revenue'] ?? 0, 0, ',', '.') }}</div>
                        </div>
                        <div class="flex-shrink-0">
                            <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                <i class="fas fa-dollar-sign text-primary"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 col-sm-6 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <div class="small fw-bold text-success text-uppercase mb-1">Pendapatan Bulan Ini</div>
                            <div class="h4 mb-0 fw-bold text-dark">Rp {{ number_format($stats['monthly_revenue'] ?? 0, 0, ',', '.') }}</div>
                        </div>
                        <div class="flex-shrink-0">
                            <div class="bg-success bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                <i class="fas fa-calendar-month text-success"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 col-sm-6 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <div class="small fw-bold text-info text-uppercase mb-1">Pendapatan Hari Ini</div>
                            <div class="h4 mb-0 fw-bold text-dark">Rp {{ number_format($stats['today_revenue'] ?? 0, 0, ',', '.') }}</div>
                        </div>
                        <div class="flex-shrink-0">
                            <div class="bg-info bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                <i class="fas fa-calendar-day text-info"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 col-sm-6 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <div class="small fw-bold text-warning text-uppercase mb-1">Total Booking</div>
                            <div class="h4 mb-0 fw-bold text-dark">{{ $stats['total_bookings'] ?? 0 }}</div>
                        </div>
                        <div class="flex-shrink-0">
                            <div class="bg-warning bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                <i class="fas fa-calendar-alt text-warning"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header border-0 py-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <h5 class="mb-0 fw-bold text-white">
                        <i class="fas fa-filter me-3 text-warning"></i>Filter & Pencarian Pembayaran
                    </h5>
                </div>
                <div class="card-body p-4">
                    <form method="GET" action="{{ route('admin.finance.index') }}">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <label for="search" class="form-label fw-bold text-dark">Pencarian</label>
                                <input type="text" name="search" id="search" class="form-control" 
                                       placeholder="Nama, HP, kendaraan..." value="{{ request('search') }}">
                            </div>
                            <div class="col-md-3">
                                <label for="payment_method" class="form-label fw-bold text-dark">Metode Pembayaran</label>
                                <select name="payment_method" id="payment_method" class="form-select">
                                    <option value="">Semua Metode</option>
                                    <option value="whatsapp" {{ request('payment_method') == 'whatsapp' ? 'selected' : '' }}>WhatsApp</option>
                                    <option value="transfer" {{ request('payment_method') == 'transfer' ? 'selected' : '' }}>Transfer Bank</option>
                                    <option value="qris" {{ request('payment_method') == 'qris' ? 'selected' : '' }}>QRIS</option>
                                    <option value="ewallet" {{ request('payment_method') == 'ewallet' ? 'selected' : '' }}>E-Wallet</option>
                                    <option value="cash" {{ request('payment_method') == 'cash' ? 'selected' : '' }}>Cash</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label for="date_from" class="form-label fw-bold text-dark">Tanggal Dari</label>
                                <input type="date" name="date_from" id="date_from" class="form-control" 
                                       value="{{ request('date_from') }}">
                            </div>
                            <div class="col-md-2">
                                <label for="date_to" class="form-label fw-bold text-dark">Tanggal Sampai</label>
                                <input type="date" name="date_to" id="date_to" class="form-control" 
                                       value="{{ request('date_to') }}">
                            </div>
                            <div class="col-md-2 d-flex align-items-end">
                                <button type="submit" class="btn btn-primary me-2">
                                    <i class="fas fa-search me-1"></i>Filter
                                </button>
                                <a href="{{ route('admin.finance.index') }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-times me-1"></i>Reset
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Payment Methods Statistics -->
    @if(isset($stats['payment_methods']) && $stats['payment_methods']->count() > 0)
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header border-0 py-4" style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);">
                    <h5 class="mb-0 fw-bold text-dark">
                        <i class="fas fa-chart-pie me-3 text-primary"></i>Statistik Metode Pembayaran
                    </h5>
                </div>
                <div class="card-body p-4">
                    <div class="row">
                        @foreach($stats['payment_methods'] as $method)
                        <div class="col-md-2 col-sm-6 mb-3">
                            <div class="text-center p-3 bg-light rounded">
                                <div class="fw-bold text-dark">{{ ucfirst($method->payment_method) }}</div>
                                <div class="h5 mb-1 text-primary">Rp {{ number_format($method->total, 0, ',', '.') }}</div>
                                <small class="text-muted">{{ $method->count }} transaksi</small>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Payments Table -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header border-0 py-4" style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-bold text-dark">
                            <i class="fas fa-list me-3 text-primary"></i>Daftar Pembayaran
                        </h5>
                        <div class="text-muted">
                            <small>Total: {{ $bookings->total() ?? 0 }} pembayaran</small>
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="px-4 py-3 text-dark fw-bold border-0">
                                        <i class="fas fa-calendar text-primary me-2"></i>Tanggal
                                    </th>
                                    <th class="px-4 py-3 text-dark fw-bold border-0">
                                        <i class="fas fa-user text-primary me-2"></i>Customer
                                    </th>
                                    <th class="px-4 py-3 text-dark fw-bold border-0">
                                        <i class="fas fa-car text-primary me-2"></i>Kendaraan
                                    </th>
                                    <th class="px-4 py-3 text-dark fw-bold border-0">
                                        <i class="fas fa-tag text-primary me-2"></i>Paket
                                    </th>
                                    <th class="px-4 py-3 text-dark fw-bold border-0">
                                        <i class="fas fa-dollar-sign text-primary me-2"></i>Total
                                    </th>
                                    <th class="px-4 py-3 text-dark fw-bold border-0">
                                        <i class="fas fa-credit-card text-primary me-2"></i>Metode
                                    </th>
                                    <th class="px-4 py-3 text-dark fw-bold border-0">
                                        <i class="fas fa-info-circle text-primary me-2"></i>Status
                                    </th>
                                    <th class="px-4 py-3 text-dark fw-bold border-0">
                                        <i class="fas fa-cogs text-primary me-2"></i>Aksi
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($bookings ?? [] as $booking)
                                <tr class="border-bottom">
                                    <!-- Date -->
                                    <td class="px-4 py-3">
                                        <div class="fw-bold text-dark">{{ $booking->created_at->format('d M Y') }}</div>
                                        <small class="text-muted">{{ $booking->created_at->format('H:i') }}</small>
                                    </td>

                                    <!-- Customer Info -->
                                    <td class="px-4 py-3">
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary bg-opacity-10 rounded-circle me-3 p-2">
                                                <i class="fas fa-user text-primary"></i>
                                            </div>
                                            <div>
                                                <div class="fw-bold text-dark">{{ $booking->customer_name }}</div>
                                                <small class="text-muted">{{ $booking->customer_phone }}</small>
                                                @if($booking->order_id)
                                                    <br><small class="text-primary">{{ $booking->order_id }}</small>
                                                @endif
                                            </div>
                                        </div>
                                    </td>

                                    <!-- Vehicle Info -->
                                    <td class="px-4 py-3">
                                        <div class="d-flex align-items-center">
                                            @if($booking->car && $booking->car->image)
                                                <img src="{{ asset('storage/' . $booking->car->image) }}" 
                                                     alt="{{ $booking->car->brand }}" 
                                                     class="rounded me-3" 
                                                     style="width: 50px; height: 35px; object-fit: cover;">
                                            @else
                                                <div class="bg-secondary bg-opacity-10 rounded me-3 p-2">
                                                    <i class="fas fa-car text-secondary"></i>
                                                </div>
                                            @endif
                                            <div>
                                                <div class="fw-bold text-dark">
                                                    {{ $booking->car ? $booking->car->brand . ' ' . $booking->car->model : 'N/A' }}
                                                </div>
                                                @if($booking->driver)
                                                    <small class="text-success">
                                                        <i class="fas fa-user me-1"></i>{{ $booking->driver->name }}
                                                    </small>
                                                @else
                                                    <small class="text-warning">
                                                        <i class="fas fa-clock me-1"></i>Belum Ditugaskan
                                                    </small>
                                                @endif
                                            </div>
                                        </div>
                                    </td>

                                    <!-- Package -->
                                    <td class="px-4 py-3">
                                        @php
                                            $packageType = '';
                                            if ($booking->duration_hours == 24) {
                                                $packageType = 'Per Hari';
                                            } elseif ($booking->duration_hours == 168) {
                                                $packageType = 'Per Minggu';
                                            } elseif ($booking->duration_hours == 720) {
                                                $packageType = 'Per Bulan';
                                            } else {
                                                $packageType = $booking->duration_hours . ' Jam';
                                            }
                                        @endphp
                                        <span class="badge bg-info bg-opacity-10 text-info border border-info">
                                            {{ $packageType }}
                                        </span>
                                    </td>

                                    <!-- Total Price -->
                                    <td class="px-4 py-3">
                                        <div class="fw-bold text-success">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</div>
                                    </td>

                                    <!-- Payment Method -->
                                    <td class="px-4 py-3">
                                        <span class="badge bg-primary bg-opacity-10 text-primary border border-primary">
                                            {{ ucfirst($booking->payment_method) }}
                                        </span>
                                    </td>

                                    <!-- Status -->
                                    <td class="px-4 py-3">
                                        @if($booking->status === 'in_progress')
                                            <span class="badge bg-primary bg-opacity-10 text-primary border border-primary">
                                                <i class="fas fa-car-side me-1"></i>Berlangsung
                                            </span>
                                        @elseif($booking->status === 'completed')
                                            <span class="badge bg-success bg-opacity-10 text-success border border-success">
                                                <i class="fas fa-check-circle me-1"></i>Selesai
                                            </span>
                                        @else
                                            <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary">
                                                <i class="fas fa-question-circle me-1"></i>{{ ucfirst($booking->status) }}
                                            </span>
                                        @endif
                                    </td>

                                    <!-- Actions -->
                                    <td class="px-4 py-3">
                                        <div class="d-flex gap-1">
                                            <a href="{{ route('admin.bookings.show', $booking) }}" 
                                               class="btn btn-sm btn-outline-primary" 
                                               title="Lihat Detail">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('admin.bookings.edit', $booking) }}" 
                                               class="btn btn-sm btn-outline-warning" 
                                               title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="text-center py-5">
                                        <div class="text-muted">
                                            <i class="fas fa-chart-line fa-3x mb-3"></i>
                                            <h5>Tidak ada data pembayaran ditemukan</h5>
                                            <p>Belum ada data pembayaran yang tersedia.</p>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <!-- Pagination -->
                @if(isset($bookings) && $bookings->hasPages())
                <div class="card-footer border-0 py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="text-muted">
                            <small>Menampilkan {{ $bookings->firstItem() }} - {{ $bookings->lastItem() }} dari {{ $bookings->total() }} pembayaran</small>
                        </div>
                        <div>
                            {{ $bookings->links() }}
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
