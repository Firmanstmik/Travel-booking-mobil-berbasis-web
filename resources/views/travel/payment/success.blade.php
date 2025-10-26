@extends('layouts.app')

@section('title', 'Pembayaran Berhasil')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-success text-white">
                    <h4 class="mb-0">
                        <i class="fas fa-check-circle me-2"></i>
                        Pembayaran Berhasil Dikirim
                    </h4>
                </div>
                <div class="card-body text-center">
                    <!-- Success Icon -->
                    <div class="mb-4">
                        <i class="fas fa-check-circle text-success" style="font-size: 4rem;"></i>
                    </div>

                    <h3 class="text-success mb-3">Pembayaran Berhasil Dikirim!</h3>
                    <p class="text-muted mb-4">
                        Terima kasih! Bukti pembayaran Anda telah berhasil dikirim dan sedang menunggu verifikasi dari admin.
                    </p>

                    <!-- Payment Information -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <h5 class="text-primary border-bottom pb-2">
                                <i class="fas fa-receipt me-2"></i>Detail Pembayaran
                            </h5>
                        </div>
                    </div>

                    <div class="card border-0 bg-light mb-4">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <strong>ID Booking:</strong><br>
                                    #{{ $payment->booking->id }}
                                </div>
                                <div class="col-md-6">
                                    <strong>ID Pembayaran:</strong><br>
                                    #{{ $payment->id }}
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-md-6">
                                    <strong>Nama:</strong><br>
                                    {{ $payment->booking->customer_name }}
                                </div>
                                <div class="col-md-6">
                                    <strong>Rute:</strong><br>
                                    {{ $payment->booking->departure_city }} → {{ $payment->booking->destination_city }}
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-md-6">
                                    <strong>Metode Pembayaran:</strong><br>
                                    <span class="badge bg-primary">{{ ucfirst($payment->payment_method) }}</span>
                                </div>
                                <div class="col-md-6">
                                    <strong>Jumlah:</strong><br>
                                    <span class="h5 text-success">Rp {{ number_format($payment->amount, 0, ',', '.') }}</span>
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-md-6">
                                    <strong>Status:</strong><br>
                                    <span class="badge bg-warning">{{ ucfirst($payment->payment_status) }}</span>
                                </div>
                                <div class="col-md-6">
                                    <strong>Tanggal:</strong><br>
                                    {{ $payment->created_at->format('d M Y H:i') }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Next Steps -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <h5 class="text-primary border-bottom pb-2">
                                <i class="fas fa-list me-2"></i>Langkah Selanjutnya
                            </h5>
                        </div>
                    </div>

                    <div class="alert alert-info">
                        <h6 class="alert-heading">
                            <i class="fas fa-info-circle me-2"></i>Yang Akan Terjadi Selanjutnya:
                        </h6>
                        <ol class="mb-0">
                            <li>Admin akan memverifikasi bukti pembayaran Anda</li>
                            <li>Status booking akan diupdate menjadi "Paid" setelah verifikasi</li>
                            <li>Anda akan menerima konfirmasi melalui email/SMS</li>
                            <li>Driver akan menghubungi Anda sebelum tanggal keberangkatan</li>
                        </ol>
                    </div>

                    <!-- Contact Information -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <h5 class="text-primary border-bottom pb-2">
                                <i class="fas fa-phone me-2"></i>Butuh Bantuan?
                            </h5>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="card border-0 bg-light">
                                <div class="card-body">
                                    <h6 class="card-title">
                                        <i class="fas fa-phone me-2"></i>Customer Service
                                    </h6>
                                    <p class="card-text mb-0">+62 812-3456-7890</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card border-0 bg-light">
                                <div class="card-body">
                                    <h6 class="card-title">
                                        <i class="fas fa-envelope me-2"></i>Email Support
                                    </h6>
                                    <p class="card-text mb-0">support@travelmobil.com</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="d-grid gap-2 d-md-flex justify-content-md-center">
                                <a href="{{ route('travel.booking.show', $payment->booking->id) }}" class="btn btn-primary me-md-2">
                                    <i class="fas fa-eye me-2"></i>Lihat Detail Booking
                                </a>
                                <a href="{{ route('travel.booking.create') }}" class="btn btn-outline-primary me-md-2">
                                    <i class="fas fa-plus me-2"></i>Buat Booking Baru
                                </a>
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


