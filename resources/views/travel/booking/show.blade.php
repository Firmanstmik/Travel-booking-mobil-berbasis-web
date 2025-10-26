@extends('layouts.app')

@section('title', 'Detail Booking Travel')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">
                        <i class="fas fa-receipt me-2"></i>
                        Detail Booking Travel
                    </h4>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <!-- Booking Information -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <h5 class="text-primary border-bottom pb-2">
                                <i class="fas fa-info-circle me-2"></i>Informasi Booking
                            </h5>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="card border-0 bg-light">
                                <div class="card-body">
                                    <h6 class="card-title text-muted">ID Booking</h6>
                                    <p class="card-text fw-bold">#{{ $booking->id }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card border-0 bg-light">
                                <div class="card-body">
                                    <h6 class="card-title text-muted">Status</h6>
                                    <span class="badge bg-{{ $booking->status === 'pending' ? 'warning' : ($booking->status === 'paid' ? 'success' : 'danger') }}">
                                        {{ ucfirst($booking->status) }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Customer Information -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <h5 class="text-primary border-bottom pb-2">
                                <i class="fas fa-user me-2"></i>Informasi Pelanggan
                            </h5>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <strong>Nama:</strong><br>
                            {{ $booking->customer_name }}
                        </div>
                        <div class="col-md-4">
                            <strong>Email:</strong><br>
                            {{ $booking->customer_email }}
                        </div>
                        <div class="col-md-4">
                            <strong>Telepon:</strong><br>
                            {{ $booking->customer_phone }}
                        </div>
                    </div>

                    <!-- Travel Information -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <h5 class="text-primary border-bottom pb-2">
                                <i class="fas fa-route me-2"></i>Informasi Perjalanan
                            </h5>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Kota Keberangkatan:</strong><br>
                            {{ $booking->departure_city }}
                        </div>
                        <div class="col-md-6">
                            <strong>Kota Tujuan:</strong><br>
                            {{ $booking->destination_city }}
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Tanggal Keberangkatan:</strong><br>
                            {{ $booking->departure_date ? \Carbon\Carbon::parse($booking->departure_date)->format('d M Y') : '-' }}
                        </div>
                        <div class="col-md-6">
                            <strong>Waktu Keberangkatan:</strong><br>
                            {{ $booking->pickup_time }}
                        </div>
                    </div>

                    <!-- Car Information -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <h5 class="text-primary border-bottom pb-2">
                                <i class="fas fa-car me-2"></i>Informasi Mobil
                            </h5>
                        </div>
                    </div>

                    @if($booking->car)
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Mobil:</strong><br>
                            {{ $booking->car->brand }} {{ $booking->car->model }}
                        </div>
                        <div class="col-md-6">
                            <strong>Harga per Jam:</strong><br>
                            {{ $booking->car->formatted_price }}
                        </div>
                    </div>
                    @endif

                    <!-- Payment Information -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <h5 class="text-primary border-bottom pb-2">
                                <i class="fas fa-credit-card me-2"></i>Informasi Pembayaran
                            </h5>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Total Harga:</strong><br>
                            <span class="h5 text-success">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span>
                        </div>
                        <div class="col-md-6">
                            <strong>Status Pembayaran:</strong><br>
                            <span class="badge bg-{{ $booking->payment_status === 'paid' ? 'success' : 'warning' }}">
                                {{ ucfirst($booking->payment_status) }}
                            </span>
                        </div>
                    </div>

                    @if($booking->payment)
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Metode Pembayaran:</strong><br>
                            {{ ucfirst($booking->payment->payment_method) }}
                        </div>
                        <div class="col-md-6">
                            <strong>Status Pembayaran:</strong><br>
                            <span class="badge bg-{{ $booking->payment->payment_status === 'success' ? 'success' : ($booking->payment->payment_status === 'failed' ? 'danger' : 'warning') }}">
                                {{ ucfirst($booking->payment->payment_status) }}
                            </span>
                        </div>
                    </div>
                    @endif

                    <!-- Notes -->
                    @if($booking->notes)
                    <div class="row mb-4">
                        <div class="col-12">
                            <h5 class="text-primary border-bottom pb-2">
                                <i class="fas fa-sticky-note me-2"></i>Catatan
                            </h5>
                            <p class="text-muted">{{ $booking->notes }}</p>
                        </div>
                    </div>
                    @endif

                    <!-- Action Buttons -->
                    <div class="row">
                        <div class="col-12">
                            <div class="d-grid gap-2 d-md-flex justify-content-md-between">
                                <a href="{{ route('travel.booking.create') }}" class="btn btn-outline-primary">
                                    <i class="fas fa-plus me-2"></i>Buat Booking Baru
                                </a>
                                
                                @if($booking->status === 'pending' && $booking->payment_status !== 'paid')
                                <div class="d-flex gap-2">
                                    <a href="{{ route('travel.payment.show', $booking->id) }}" class="btn btn-success">
                                        <i class="fas fa-university me-2"></i>Bayar via Bank
                                    </a>
                                    <a href="{{ route('travel.payment.show', $booking->id) }}" class="btn btn-outline-success">
                                        <i class="fas fa-mobile-alt me-2"></i>E-Wallet
                                    </a>
                                </div>
                                @endif
                                
                                <a href="{{ route('homepage') }}" class="btn btn-secondary">
                                    <i class="fas fa-home me-2"></i>Kembali ke Beranda
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection


