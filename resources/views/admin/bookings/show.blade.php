@extends('layouts.admin')

@section('title', 'Detail Booking')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h3 mb-0 text-dark fw-bold">
                <i class="fas fa-calendar-check text-primary me-2"></i>
                Detail Booking: {{ $booking->customer_name }}
            </h1>
            <p class="text-muted mb-0">Informasi lengkap booking kendaraan</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin.bookings.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i>Kembali
            </a>
            <a href="{{ route('admin.bookings.edit', $booking) }}" class="btn btn-outline-warning">
                <i class="fas fa-edit me-1"></i>Edit
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <!-- Booking Info Card -->
            <div class="card border-0 shadow-lg">
                <div class="card-header border-0 py-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <h5 class="mb-0 fw-bold text-white">
                        <i class="fas fa-calendar-check me-3 text-warning"></i>Informasi Booking
                    </h5>
                </div>
                <div class="card-body p-4">
                    <div class="row g-4">
                        <!-- Customer Info -->
                        <div class="col-md-6">
                            <div class="d-flex align-items-center p-3 bg-light rounded">
                                <div class="bg-primary bg-opacity-10 rounded-circle p-2 me-3">
                                    <i class="fas fa-user text-primary"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1 fw-bold">Nama Customer</h6>
                                    <p class="mb-0 text-muted">{{ $booking->customer_name }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="d-flex align-items-center p-3 bg-light rounded">
                                <div class="bg-success bg-opacity-10 rounded-circle p-2 me-3">
                                    <i class="fas fa-phone text-success"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1 fw-bold">Nomor HP</h6>
                                    <p class="mb-0 text-muted">{{ $booking->customer_phone }}</p>
                                </div>
                            </div>
                        </div>


                        <div class="col-md-6">
                            <div class="d-flex align-items-center p-3 bg-light rounded">
                                <div class="bg-warning bg-opacity-10 rounded-circle p-2 me-3">
                                    <i class="fas fa-hashtag text-warning"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1 fw-bold">Order ID</h6>
                                    <p class="mb-0 text-muted">{{ $booking->order_id ?? 'N/A' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Vehicle Information Card -->
            <div class="card border-0 shadow-lg mt-4">
                <div class="card-header border-0 py-4" style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);">
                    <h5 class="mb-0 fw-bold text-dark">
                        <i class="fas fa-car me-3 text-primary"></i>Informasi Kendaraan
                    </h5>
                </div>
                <div class="card-body p-4">
                    <!-- Vehicle Image Section -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="text-center">
                                @if($booking->car && $booking->car->image)
                                    <div class="position-relative d-inline-block">
                                        <img src="{{ asset('storage/' . $booking->car->image) }}" 
                                             alt="{{ $booking->car->brand }} {{ $booking->car->model }}" 
                                             class="img-fluid rounded shadow-sm vehicle-image" 
                                             style="max-height: 300px; width: auto; object-fit: cover; cursor: pointer;"
                                             data-bs-toggle="modal" 
                                             data-bs-target="#vehicleImageModal">
                                        <div class="position-absolute top-0 end-0 m-2">
                                            <span class="badge bg-primary bg-opacity-75">
                                                <i class="fas fa-search-plus me-1"></i>Klik untuk memperbesar
                                            </span>
                                        </div>
                                    </div>
                                @else
                                    <div class="bg-light rounded d-flex align-items-center justify-content-center" 
                                         style="height: 200px;">
                                        <div class="text-center">
                                            <i class="fas fa-car fa-3x text-muted mb-3"></i>
                                            <p class="text-muted mb-0">Gambar kendaraan tidak tersedia</p>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="d-flex align-items-center p-3 bg-light rounded">
                                <div class="bg-success bg-opacity-10 rounded-circle p-2 me-3">
                                    <i class="fas fa-car text-success"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1 fw-bold">Kendaraan</h6>
                                    <p class="mb-0 text-muted">{{ $booking->car->brand ?? 'N/A' }} {{ $booking->car->model ?? '' }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="d-flex align-items-center p-3 bg-light rounded">
                                <div class="bg-info bg-opacity-10 rounded-circle p-2 me-3">
                                    <i class="fas fa-tag text-info"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1 fw-bold">Tipe</h6>
                                    <p class="mb-0 text-muted">{{ ucfirst($booking->car->type ?? 'N/A') }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="d-flex align-items-center p-3 bg-light rounded">
                                <div class="bg-primary bg-opacity-10 rounded-circle p-2 me-3">
                                    <i class="fas fa-users text-primary"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1 fw-bold">Jumlah Kursi</h6>
                                    <p class="mb-0 text-muted">{{ $booking->car->seats ?? 'N/A' }} Kursi</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="d-flex align-items-center p-3 bg-light rounded">
                                <div class="bg-warning bg-opacity-10 rounded-circle p-2 me-3">
                                    <i class="fas fa-clock text-warning"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1 fw-bold">Durasi</h6>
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
                                    <p class="mb-0 text-muted">{{ $packageType }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Additional Vehicle Information -->
                        @if($booking->car)
                        <div class="col-md-6">
                            <div class="d-flex align-items-center p-3 bg-light rounded">
                                <div class="bg-info bg-opacity-10 rounded-circle p-2 me-3">
                                    <i class="fas fa-dollar-sign text-info"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1 fw-bold">Harga Paket</h6>
                                    <p class="mb-0 text-muted">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="d-flex align-items-center p-3 bg-light rounded">
                                <div class="bg-success bg-opacity-10 rounded-circle p-2 me-3">
                                    <i class="fas fa-calendar-alt text-success"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1 fw-bold">Tanggal Jemput</h6>
                                    <p class="mb-0 text-muted">{{ \Carbon\Carbon::parse($booking->pickup_date)->format('d M Y') }} {{ $booking->pickup_time }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="d-flex align-items-center p-3 bg-light rounded">
                                <div class="bg-info bg-opacity-10 rounded-circle p-2 me-3">
                                    <i class="fas fa-calendar-check text-info"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1 fw-bold">Tanggal Selesai</h6>
                                    @php
                                        $packageType = '';
                                        if ($booking->duration_hours == 24) {
                                            $packageType = 'day';
                                        } elseif ($booking->duration_hours == 168) {
                                            $packageType = 'week';
                                        } elseif ($booking->duration_hours == 720) {
                                            $packageType = 'month';
                                        }
                                        $endDate = \Carbon\Carbon::parse($booking->pickup_date);
                                        switch($packageType) {
                                            case 'day':
                                                $endDate->addDay();
                                                break;
                                            case 'week':
                                                $endDate->addWeek();
                                                break;
                                            case 'month':
                                                $endDate->addMonth();
                                                break;
                                        }
                                    @endphp
                                    <p class="mb-0 text-muted">{{ $endDate->format('d M Y') }} {{ $booking->pickup_time }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Countdown Timer Section -->
                        @if($booking->status === 'in_progress')
                        <div class="col-12">
                            <div class="card border-0 shadow-sm mb-3 countdown-card">
                                <div class="card-body p-4 text-center">
                                    <h5 class="text-white mb-3">
                                        <i class="fas fa-clock me-2"></i>Sisa Waktu Booking
                                    </h5>
                                    <div id="countdown-timer" class="display-4 text-white fw-bold mb-2">
                                        <!-- Countdown will be inserted here by JavaScript -->
                                    </div>
                                    <div id="countdown-status" class="text-white-50">
                                        <!-- Status will be updated by JavaScript -->
                                    </div>
                                    <div class="mt-3">
                                        <div class="progress" style="height: 8px;">
                                            <div id="progress-bar" class="progress-bar bg-warning" role="progressbar" style="width: 0%"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif

                        <div class="col-md-6">
                            <div class="d-flex align-items-center p-3 bg-light rounded">
                                <div class="bg-primary bg-opacity-10 rounded-circle p-2 me-3">
                                    <i class="fas fa-map-marker-alt text-primary"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1 fw-bold">Lokasi Jemput</h6>
                                    <p class="mb-0 text-muted">{{ $booking->pickup_location ?? 'N/A' }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="d-flex align-items-center p-3 bg-light rounded">
                                <div class="bg-warning bg-opacity-10 rounded-circle p-2 me-3">
                                    <i class="fas fa-credit-card text-warning"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1 fw-bold">Metode Pembayaran</h6>
                                    <p class="mb-0 text-muted">{{ ucfirst($booking->payment_method) }}</p>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Pickup Information Card -->
            <div class="card border-0 shadow-lg mt-4">
                <div class="card-header border-0 py-4" style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);">
                    <h5 class="mb-0 fw-bold text-dark">
                        <i class="fas fa-map-marker-alt me-3 text-primary"></i>Informasi Penjemputan
                    </h5>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="d-flex align-items-center p-3 bg-light rounded">
                                <div class="bg-primary bg-opacity-10 rounded-circle p-2 me-3">
                                    <i class="fas fa-calendar text-primary"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1 fw-bold">Tanggal Jemput</h6>
                                    <p class="mb-0 text-muted">{{ \Carbon\Carbon::parse($booking->pickup_date)->format('d M Y') }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="d-flex align-items-center p-3 bg-light rounded">
                                <div class="bg-success bg-opacity-10 rounded-circle p-2 me-3">
                                    <i class="fas fa-clock text-success"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1 fw-bold">Waktu Jemput</h6>
                                    <p class="mb-0 text-muted">{{ $booking->pickup_time }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="d-flex align-items-start p-3 bg-light rounded">
                                <div class="bg-danger bg-opacity-10 rounded-circle p-2 me-3">
                                    <i class="fas fa-map-marker-alt text-danger"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1 fw-bold">Lokasi Jemput</h6>
                                    <p class="mb-0 text-muted">{{ $booking->pickup_location }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Payment Information Card -->
            <div class="card border-0 shadow-lg mt-4">
                <div class="card-header border-0 py-4" style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);">
                    <h5 class="mb-0 fw-bold text-dark">
                        <i class="fas fa-credit-card me-3 text-primary"></i>Informasi Pembayaran
                    </h5>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="d-flex align-items-center p-3 bg-light rounded">
                                <div class="bg-success bg-opacity-10 rounded-circle p-2 me-3">
                                    <i class="fas fa-dollar-sign text-success"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1 fw-bold">Total Harga</h6>
                                    <p class="mb-0 text-muted fw-bold text-success">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="d-flex align-items-center p-3 bg-light rounded">
                                <div class="bg-info bg-opacity-10 rounded-circle p-2 me-3">
                                    <i class="fas fa-credit-card text-info"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1 fw-bold">Metode Pembayaran</h6>
                                    <p class="mb-0 text-muted">{{ ucfirst($booking->payment_method) }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="d-flex align-items-center p-3 bg-light rounded">
                                <div class="bg-warning bg-opacity-10 rounded-circle p-2 me-3">
                                    <i class="fas fa-info-circle text-warning"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1 fw-bold">Status Pembayaran</h6>
                                    <span class="badge bg-success bg-opacity-10 text-success border border-success">
                                        <i class="fas fa-check-circle me-1"></i>Lunas
                                    </span>
                                </div>
                            </div>
                        </div>

                        @if($booking->paid_at)
                        <div class="col-md-6">
                            <div class="d-flex align-items-center p-3 bg-light rounded">
                                <div class="bg-primary bg-opacity-10 rounded-circle p-2 me-3">
                                    <i class="fas fa-calendar-check text-primary"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1 fw-bold">Tanggal Bayar</h6>
                                    <p class="mb-0 text-muted">{{ \Carbon\Carbon::parse($booking->paid_at)->format('d M Y H:i') }}</p>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            @if($booking->notes)
            <!-- Notes Card -->
            <div class="card border-0 shadow-lg mt-4">
                <div class="card-header border-0 py-4" style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);">
                    <h5 class="mb-0 fw-bold text-dark">
                        <i class="fas fa-sticky-note me-3 text-primary"></i>Catatan
                    </h5>
                </div>
                <div class="card-body p-4">
                    <div class="d-flex align-items-start p-3 bg-light rounded">
                        <div class="bg-info bg-opacity-10 rounded-circle p-2 me-3">
                            <i class="fas fa-comment text-info"></i>
                        </div>
                        <div>
                            <p class="mb-0 text-muted">{{ $booking->notes }}</p>
                        </div>
                    </div>
                </div>
            </div>
            @endif
        </div>

        <div class="col-lg-4">
            <!-- Quick Actions Card -->
            <div class="card border-0 shadow-lg">
                <div class="card-header border-0 py-4" style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);">
                    <h5 class="mb-0 fw-bold text-dark">
                        <i class="fas fa-bolt me-3 text-primary"></i>Aksi Cepat
                    </h5>
                </div>
                <div class="card-body p-4">
                    <div class="d-grid gap-2">
                        @if(!$booking->driver && $booking->status !== 'cancelled')
                            <button type="button" class="btn btn-primary" onclick="assignDriver({{ $booking->id }})">
                                <i class="fas fa-user-plus me-2"></i>Tugaskan Driver
                            </button>
                        @endif
                        
                        <a href="{{ route('admin.bookings.edit', $booking) }}" class="btn btn-warning">
                            <i class="fas fa-edit me-2"></i>Edit Booking
                        </a>
                        
                        <form action="{{ route('admin.bookings.destroy', $booking) }}" method="POST" 
                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus booking ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger w-100">
                                <i class="fas fa-trash me-2"></i>Hapus Booking
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Booking Status Card -->
            <div class="card border-0 shadow-lg mt-4">
                <div class="card-header border-0 py-4" style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);">
                    <h5 class="mb-0 fw-bold text-dark">
                        <i class="fas fa-info-circle me-3 text-primary"></i>Status Booking
                    </h5>
                </div>
                <div class="card-body p-4">
                    <div class="d-flex flex-column gap-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted">Status:</span>
                            @if($booking->status === 'pending')
                                <span class="badge bg-warning bg-opacity-10 text-warning border border-warning">
                                    <i class="fas fa-clock me-1"></i>Pending
                                </span>
                            @elseif($booking->status === 'confirmed')
                                <span class="badge bg-info bg-opacity-10 text-info border border-info">
                                    <i class="fas fa-check me-1"></i>Confirmed
                                </span>
                            @elseif($booking->status === 'in_progress')
                                <span class="badge bg-primary bg-opacity-10 text-primary border border-primary">
                                    <i class="fas fa-car-side me-1"></i>Sedang Berlangsung
                                </span>
                            @elseif($booking->status === 'completed')
                                <span class="badge bg-success bg-opacity-10 text-success border border-success">
                                    <i class="fas fa-check-circle me-1"></i>Selesai
                                </span>
                            @elseif($booking->status === 'cancelled')
                                <span class="badge bg-danger bg-opacity-10 text-danger border border-danger">
                                    <i class="fas fa-times-circle me-1"></i>Dibatalkan
                                </span>
                            @endif
                        </div>
                        
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted">Driver:</span>
                            @if($booking->driver)
                                <span class="fw-bold text-primary">{{ $booking->driver->name }}</span>
                            @else
                                <span class="text-warning">Belum Ditugaskan</span>
                            @endif
                        </div>
                        
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted">Dibuat:</span>
                            <span class="fw-bold">{{ \Carbon\Carbon::parse($booking->created_at)->format('d M Y H:i') }}</span>
                        </div>
                        
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted">Diupdate:</span>
                            <span class="fw-bold">{{ \Carbon\Carbon::parse($booking->updated_at)->format('d M Y H:i') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Driver Information Card -->
            @if($booking->driver)
            <div class="card border-0 shadow-lg mt-4">
                <div class="card-header border-0 py-4" style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);">
                    <h5 class="mb-0 fw-bold text-dark">
                        <i class="fas fa-user me-3 text-primary"></i>Informasi Driver
                    </h5>
                </div>
                <div class="card-body p-4">
                    <div class="d-flex flex-column gap-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted">Nama:</span>
                            <span class="fw-bold">{{ $booking->driver->name }}</span>
                        </div>
                        
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted">HP:</span>
                            <span class="fw-bold">{{ $booking->driver->phone }}</span>
                        </div>
                        
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted">Email:</span>
                            <span class="fw-bold">{{ $booking->driver->email }}</span>
                        </div>
                        
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted">Status:</span>
                            @if($booking->driver->status === 'available')
                                <span class="badge bg-success bg-opacity-10 text-success border border-success">
                                    <i class="fas fa-check-circle me-1"></i>Siap Ditugaskan
                                </span>
                            @else
                                <span class="badge bg-warning bg-opacity-10 text-warning border border-warning">
                                    <i class="fas fa-car-side me-1"></i>Sedang Mengemudi
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Assign Driver Modal -->
<div class="modal fade" id="assignDriverModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tugaskan Driver</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="assignDriverForm" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="driver_id" class="form-label">Pilih Driver</label>
                        <select name="driver_id" id="driver_id" class="form-select" required>
                            <option value="">Pilih Driver</option>
                            @foreach($drivers as $driver)
                                @if($driver->is_active && $driver->status === 'available')
                                    <option value="{{ $driver->id }}">{{ $driver->name }} - {{ $driver->phone }}</option>
                                @endif
                            @endforeach
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" form="assignDriverForm" class="btn btn-primary">Tugaskan</button>
            </div>
        </div>
    </div>
</div>

<!-- Vehicle Image Modal -->
@if($booking->car && $booking->car->image)
<div class="modal fade" id="vehicleImageModal" tabindex="-1" aria-labelledby="vehicleImageModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="vehicleImageModalLabel">
                    <i class="fas fa-car me-2"></i>{{ $booking->car->brand }} {{ $booking->car->model }}
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <img src="{{ asset('storage/' . $booking->car->image) }}" 
                     alt="{{ $booking->car->brand }} {{ $booking->car->model }}" 
                     class="img-fluid rounded shadow">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                <a href="{{ asset('storage/' . $booking->car->image) }}" 
                   target="_blank" 
                   class="btn btn-primary">
                    <i class="fas fa-external-link-alt me-1"></i>Buka di Tab Baru
                </a>
            </div>
        </div>
    </div>
</div>
@endif
@endsection

@push('styles')
<style>
.vehicle-image {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.vehicle-image:hover {
    transform: scale(1.05);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15) !important;
}

.vehicle-image:hover + .position-absolute .badge {
    opacity: 0.8;
}

.position-absolute .badge {
    transition: opacity 0.3s ease;
}

/* Countdown Timer Styles */
#countdown-timer .badge {
    font-size: 1.2rem;
    padding: 0.5rem 0.8rem;
    margin: 0.2rem;
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.05); }
    100% { transform: scale(1); }
}

#progress-bar {
    transition: width 1s ease-in-out, background-color 0.5s ease;
}

.countdown-card {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
}

.countdown-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 15px 40px rgba(0,0,0,0.3);
    transition: all 0.3s ease;
}
</style>
@endpush

@push('scripts')
<script>
// Booking data for countdown timer
const bookingData = {
    pickupDate: '{{ \Carbon\Carbon::parse($booking->pickup_date)->format("Y-m-d") }} {{ $booking->pickup_time }}',
    durationHours: {{ $booking->duration_hours }},
    status: '{{ $booking->status }}',
    packageType: '{{ $packageType }}'
};

// Calculate end date
const pickupDate = new Date(bookingData.pickupDate);
let endDate = new Date(pickupDate);

switch(bookingData.packageType) {
    case 'day':
        endDate.setDate(pickupDate.getDate() + 1);
        break;
    case 'week':
        endDate.setDate(pickupDate.getDate() + 7);
        break;
    case 'month':
        endDate.setMonth(pickupDate.getMonth() + 1);
        break;
}

// Countdown timer function
function updateCountdown() {
    if (bookingData.status !== 'in_progress') {
        return;
    }

    const now = new Date();
    const timeLeft = endDate - now;

    if (timeLeft <= 0) {
        // Booking has ended
        document.getElementById('countdown-timer').innerHTML = '<span class="text-danger">WAKTU HABIS</span>';
        document.getElementById('countdown-status').textContent = 'Booking akan otomatis selesai';
        document.getElementById('progress-bar').style.width = '100%';
        document.getElementById('progress-bar').className = 'progress-bar bg-danger';
        return;
    }

    // Calculate time components
    const days = Math.floor(timeLeft / (1000 * 60 * 60 * 24));
    const hours = Math.floor((timeLeft % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
    const minutes = Math.floor((timeLeft % (1000 * 60 * 60)) / (1000 * 60));
    const seconds = Math.floor((timeLeft % (1000 * 60)) / 1000);

    // Format countdown display
    let countdownText = '';
    if (days > 0) {
        countdownText += `<span class="badge bg-primary me-1">${days}H</span>`;
    }
    if (hours > 0 || days > 0) {
        countdownText += `<span class="badge bg-info me-1">${hours}J</span>`;
    }
    if (minutes > 0 || hours > 0 || days > 0) {
        countdownText += `<span class="badge bg-warning me-1">${minutes}M</span>`;
    }
    countdownText += `<span class="badge bg-success">${seconds}S</span>`;

    document.getElementById('countdown-timer').innerHTML = countdownText;

    // Update status text
    let statusText = '';
    if (days > 0) {
        statusText = `${days} hari ${hours} jam ${minutes} menit tersisa`;
    } else if (hours > 0) {
        statusText = `${hours} jam ${minutes} menit tersisa`;
    } else if (minutes > 0) {
        statusText = `${minutes} menit tersisa`;
    } else {
        statusText = `${seconds} detik tersisa`;
    }
    document.getElementById('countdown-status').textContent = statusText;

    // Update progress bar
    const totalDuration = endDate - pickupDate;
    const elapsed = now - pickupDate;
    const progress = Math.min((elapsed / totalDuration) * 100, 100);
    
    const progressBar = document.getElementById('progress-bar');
    progressBar.style.width = progress + '%';
    
    // Change color based on time remaining
    if (timeLeft < 24 * 60 * 60 * 1000) { // Less than 1 day
        progressBar.className = 'progress-bar bg-danger';
    } else if (timeLeft < 3 * 24 * 60 * 60 * 1000) { // Less than 3 days
        progressBar.className = 'progress-bar bg-warning';
    } else {
        progressBar.className = 'progress-bar bg-success';
    }
}

// Initialize countdown
         // Display current Indonesia time
         function displayIndonesiaTime() {
             const now = new Date();
             const indonesiaTime = new Date(now.toLocaleString("en-US", {timeZone: "Asia/Makassar"}));
             
             const timeString = indonesiaTime.toLocaleString('id-ID', {
                 weekday: 'long',
                 year: 'numeric',
                 month: 'long',
                 day: 'numeric',
                 hour: '2-digit',
                 minute: '2-digit',
                 second: '2-digit',
                 timeZone: 'Asia/Makassar'
             });
             
             // Add time display element if it doesn't exist
             let timeDisplay = document.getElementById('indonesia-time');
             if (!timeDisplay) {
                 timeDisplay = document.createElement('div');
                 timeDisplay.id = 'indonesia-time';
                 timeDisplay.className = 'text-center text-white-50 mb-3';
                 timeDisplay.style.fontSize = '0.9rem';
                 
                 const countdownCard = document.querySelector('.countdown-card .card-body');
                 if (countdownCard) {
                     countdownCard.insertBefore(timeDisplay, countdownCard.firstChild);
                 }
             }
             
             timeDisplay.innerHTML = `<i class="fas fa-clock me-1"></i>Waktu Indonesia Tengah: ${timeString}`;
         }

         if (bookingData.status === 'in_progress') {
             displayIndonesiaTime();
             setInterval(displayIndonesiaTime, 1000);
             updateCountdown();
             setInterval(updateCountdown, 1000); // Update every second
         }

function assignDriver(bookingId) {
    const form = document.getElementById('assignDriverForm');
    form.action = `/admin/bookings/${bookingId}/assign-driver`;
    new bootstrap.Modal(document.getElementById('assignDriverModal')).show();
}
</script>
@endpush