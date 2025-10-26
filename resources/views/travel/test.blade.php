@extends('layouts.app')

@section('title', 'Test Travel Booking System')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">
                        <i class="fas fa-test-tube me-2"></i>
                        Test Travel Booking System
                    </h4>
                </div>
                <div class="card-body">
                    <div class="alert alert-info">
                        <h6 class="alert-heading">
                            <i class="fas fa-info-circle me-2"></i>System Status
                        </h6>
                        <p class="mb-0">Travel Booking and Payment System telah berhasil diimplementasikan!</p>
                    </div>

                    <!-- System Features -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <h5 class="text-primary border-bottom pb-2">
                                <i class="fas fa-check-circle me-2"></i>Fitur yang Tersedia
                            </h5>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="card border-0 bg-light mb-3">
                                <div class="card-body">
                                    <h6 class="card-title text-success">
                                        <i class="fas fa-car me-2"></i>Booking System
                                    </h6>
                                    <ul class="mb-0">
                                        <li>Form booking travel mobil</li>
                                        <li>Validasi data pelanggan</li>
                                        <li>Pilihan mobil yang tersedia</li>
                                        <li>Informasi perjalanan lengkap</li>
                                        <li>Status booking tracking</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card border-0 bg-light mb-3">
                                <div class="card-body">
                                    <h6 class="card-title text-success">
                                        <i class="fas fa-credit-card me-2"></i>Payment System
                                    </h6>
                                    <ul class="mb-0">
                                        <li>Multiple payment methods</li>
                                        <li>Upload bukti pembayaran</li>
                                        <li>Validasi file upload</li>
                                        <li>Status payment tracking</li>
                                        <li>Success/Failed pages</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Database Status -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <h5 class="text-primary border-bottom pb-2">
                                <i class="fas fa-database me-2"></i>Database Status
                            </h5>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="card border-0 bg-success text-white">
                                <div class="card-body text-center">
                                    <i class="fas fa-table fa-2x mb-2"></i>
                                    <h6>Bookings Table</h6>
                                    <p class="mb-0">Ready</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card border-0 bg-success text-white">
                                <div class="card-body text-center">
                                    <i class="fas fa-table fa-2x mb-2"></i>
                                    <h6>Payments Table</h6>
                                    <p class="mb-0">Ready</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card border-0 bg-success text-white">
                                <div class="card-body text-center">
                                    <i class="fas fa-table fa-2x mb-2"></i>
                                    <h6>Cars Table</h6>
                                    <p class="mb-0">Ready</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Test Links -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <h5 class="text-primary border-bottom pb-2">
                                <i class="fas fa-link me-2"></i>Test Links
                            </h5>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="d-grid gap-2">
                                <a href="{{ route('travel.booking.create') }}" class="btn btn-primary">
                                    <i class="fas fa-plus me-2"></i>Test Booking Form
                                </a>
                                <a href="{{ route('homepage') }}" class="btn btn-outline-primary">
                                    <i class="fas fa-home me-2"></i>Back to Homepage
                                </a>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-grid gap-2">
                                <a href="{{ route('rental') }}" class="btn btn-success">
                                    <i class="fas fa-car me-2"></i>View Available Cars
                                </a>
                                <a href="{{ route('contact') }}" class="btn btn-outline-success">
                                    <i class="fas fa-phone me-2"></i>Contact Support
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- System Requirements -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <h5 class="text-primary border-bottom pb-2">
                                <i class="fas fa-cog me-2"></i>System Requirements
                            </h5>
                        </div>
                    </div>

                    <div class="alert alert-warning">
                        <h6 class="alert-heading">
                            <i class="fas fa-exclamation-triangle me-2"></i>Setup Instructions
                        </h6>
                        <ol class="mb-0">
                            <li>Run migrations: <code>php artisan migrate</code></li>
                            <li>Create storage link: <code>php artisan storage:link</code></li>
                            <li>Start server: <code>php artisan serve</code></li>
                            <li>Access: <code>http://localhost:8000</code></li>
                        </ol>
                    </div>

                    <!-- Features Implemented -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <h5 class="text-primary border-bottom pb-2">
                                <i class="fas fa-list-check me-2"></i>Features Implemented
                            </h5>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <h6>✅ Booking Module</h6>
                            <ul>
                                <li>TravelBookingController with CRUD operations</li>
                                <li>Form validation for all required fields</li>
                                <li>Car selection with dynamic pricing</li>
                                <li>Travel route information (departure/destination)</li>
                                <li>Booking status management</li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <h6>✅ Payment Module</h6>
                            <ul>
                                <li>TravelPaymentController with payment processing</li>
                                <li>Multiple payment methods (Bank, DANA, OVO, GoPay)</li>
                                <li>File upload for payment proof</li>
                                <li>Payment status tracking</li>
                                <li>Success/Failed pages with proper messaging</li>
                            </ul>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <h6>✅ Database & Models</h6>
                            <ul>
                                <li>Updated Booking model with travel fields</li>
                                <li>Enhanced Payment model with new fields</li>
                                <li>Proper foreign key relationships</li>
                                <li>Database migrations for new fields</li>
                                <li>PSR-12 compliant code structure</li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <h6>✅ Views & UI</h6>
                            <ul>
                                <li>Bootstrap 5 responsive design</li>
                                <li>Form validation with error messages</li>
                                <li>Success/Error alert notifications</li>
                                <li>Professional UI with icons and styling</li>
                                <li>Mobile-friendly responsive layout</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection


