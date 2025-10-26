@extends('layouts.app')

@section('title', 'Pembayaran Gagal')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-danger text-white">
                    <h4 class="mb-0">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        Pembayaran Gagal
                    </h4>
                </div>
                <div class="card-body text-center">
                    <!-- Failed Icon -->
                    <div class="mb-4">
                        <i class="fas fa-times-circle text-danger" style="font-size: 4rem;"></i>
                    </div>

                    <h3 class="text-danger mb-3">Pembayaran Gagal!</h3>
                    <p class="text-muted mb-4">
                        Maaf, terjadi kesalahan dalam proses pembayaran. Silakan coba lagi atau hubungi customer service.
                    </p>

                    <!-- Error Information -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <h5 class="text-primary border-bottom pb-2">
                                <i class="fas fa-exclamation-circle me-2"></i>Informasi Error
                            </h5>
                        </div>
                    </div>

                    <div class="alert alert-danger">
                        <h6 class="alert-heading">
                            <i class="fas fa-times-circle me-2"></i>Kemungkinan Penyebab:
                        </h6>
                        <ul class="mb-0">
                            <li>Bukti pembayaran tidak valid atau tidak jelas</li>
                            <li>Jumlah pembayaran tidak sesuai</li>
                            <li>Format file tidak didukung</li>
                            <li>Koneksi internet terputus saat upload</li>
                            <li>Server sedang dalam maintenance</li>
                        </ul>
                    </div>

                    <!-- Solutions -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <h5 class="text-primary border-bottom pb-2">
                                <i class="fas fa-lightbulb me-2"></i>Solusi yang Disarankan
                            </h5>
                        </div>
                    </div>

                    <div class="alert alert-info">
                        <h6 class="alert-heading">
                            <i class="fas fa-info-circle me-2"></i>Coba Langkah Berikut:
                        </h6>
                        <ol class="mb-0">
                            <li>Pastikan bukti pembayaran jelas dan dapat dibaca</li>
                            <li>Periksa kembali jumlah pembayaran</li>
                            <li>Gunakan format file yang didukung (JPG, PNG, PDF)</li>
                            <li>Pastikan koneksi internet stabil</li>
                            <li>Hubungi customer service jika masalah berlanjut</li>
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
                                    <small class="text-muted">Senin - Jumat: 08:00 - 17:00</small>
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
                                    <small class="text-muted">Response dalam 24 jam</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- WhatsApp Support -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="card border-0 bg-success text-white">
                                <div class="card-body">
                                    <h6 class="card-title">
                                        <i class="fab fa-whatsapp me-2"></i>WhatsApp Support
                                    </h6>
                                    <p class="card-text mb-2">Dapatkan bantuan langsung melalui WhatsApp</p>
                                    <a href="https://wa.me/6281234567890" class="btn btn-light" target="_blank">
                                        <i class="fab fa-whatsapp me-2"></i>Chat Sekarang
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="row">
                        <div class="col-12">
                            <div class="d-grid gap-2 d-md-flex justify-content-md-center">
                                <a href="{{ route('travel.booking.create') }}" class="btn btn-primary me-md-2">
                                    <i class="fas fa-plus me-2"></i>Coba Booking Lagi
                                </a>
                                <a href="{{ route('homepage') }}" class="btn btn-secondary me-md-2">
                                    <i class="fas fa-home me-2"></i>Kembali ke Beranda
                                </a>
                                <a href="https://wa.me/6281234567890" class="btn btn-success" target="_blank">
                                    <i class="fab fa-whatsapp me-2"></i>Hubungi Support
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


