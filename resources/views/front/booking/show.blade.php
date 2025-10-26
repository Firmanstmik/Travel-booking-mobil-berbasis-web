<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Booking - Travel Lombok</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        .booking-card {
            border: none;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .status-badge {
            padding: 8px 16px;
            border-radius: 25px;
            font-weight: bold;
            font-size: 0.85em;
        }
        .status-pending { background-color: #fef3c7; color: #92400e; }
        .status-confirmed { background-color: #dbeafe; color: #1e40af; }
        .status-completed { background-color: #d1fae5; color: #065f46; }
        .status-cancelled { background-color: #fee2e2; color: #991b1b; }
        
        .info-row {
            padding: 12px 0;
            border-bottom: 1px solid #f1f5f9;
        }
        .info-row:last-child {
            border-bottom: none;
        }
        .contact-buttons {
            position: fixed;
            right: 20px;
            bottom: 20px;
            display: flex;
            flex-direction: column;
            gap: 10px;
            z-index: 1000;
        }
        .contact-btn {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-decoration: none;
            box-shadow: 0 2px 10px rgba(0,0,0,0.3);
            transition: transform 0.2s;
        }
        .contact-btn:hover {
            transform: scale(1.1);
            color: white;
        }
        .whatsapp-btn { background-color: #25D366; }
        .phone-btn { background-color: #007bff; }
    </style>
</head>
<body class="bg-light">
    <!-- Contact Buttons -->
    <div class="contact-buttons">
        <a href="#" class="contact-btn whatsapp-btn" onclick="contactWhatsApp()" title="Chat WhatsApp">
            <i class="fab fa-whatsapp fa-lg"></i>
        </a>
        <a href="#" class="contact-btn phone-btn" onclick="callPhone()" title="Telepon">
            <i class="fas fa-phone fa-lg"></i>
        </a>
    </div>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <!-- Success Message -->
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <!-- Booking Details Card -->
                <div class="card booking-card mb-4">
                    <div class="card-header bg-primary text-white">
                        <div class="d-flex justify-content-between align-items-center">
                            <h4 class="mb-0">
                                <i class="fas fa-ticket-alt me-2"></i>Detail Booking
                            </h4>
                            <div class="status-badge status-{{ $booking->status }}">
                                {{ $booking->status_label }}
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <!-- Booking ID & Date -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <h6 class="text-muted mb-1">ID Booking</h6>
                                <h5 class="text-primary">#{{ str_pad($booking->id, 4, '0', STR_PAD_LEFT) }}</h5>
                            </div>
                            <div class="col-md-6 text-md-end">
                                <h6 class="text-muted mb-1">Tanggal Booking</h6>
                                <p class="mb-0">{{ $booking->created_at->format('d M Y, H:i') }}</p>
                            </div>
                        </div>

                        <!-- Car Information -->
                        <div class="card bg-light mb-4">
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col-md-8">
                                        <h5 class="text-primary mb-2">
                                            <i class="fas fa-car me-2"></i>{{ $booking->car->full_name }}
                                        </h5>
                                        <p class="mb-0">
                                            <span class="badge bg-secondary me-2">{{ $booking->car->type }}</span>
                                            <span class="badge bg-info me-2">{{ $booking->car->seats }} Kursi</span>
                                            <span class="badge bg-success">{{ $booking->car->transmission }}</span>
                                        </p>
                                    </div>
                                    <div class="col-md-4 text-md-end">
                                        <h4 class="text-success mb-0">{{ $booking->car->formatted_price }}</h4>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Trip Details -->
                        <div class="row">
                            <div class="col-md-12">
                                <h6 class="mb-3"><i class="fas fa-route me-2"></i>Detail Perjalanan</h6>
                            </div>
                        </div>

                        <div class="info-row">
                            <div class="row">
                                <div class="col-md-3"><strong>Dari:</strong></div>
                                <div class="col-md-9">
                                    <i class="fas fa-map-marker-alt text-success me-2"></i>{{ $booking->pickup_location }}
                                </div>
                            </div>
                        </div>

                        <div class="info-row">
                            <div class="row">
                                <div class="col-md-3"><strong>Ke:</strong></div>
                                <div class="col-md-9">
                                    <i class="fas fa-flag text-danger me-2"></i>{{ $booking->destination_location }}
                                </div>
                            </div>
                        </div>

                        <div class="info-row">
                            <div class="row">
                                <div class="col-md-3"><strong>Tanggal & Waktu:</strong></div>
                                <div class="col-md-9">
                                    <i class="fas fa-calendar-alt text-primary me-2"></i>{{ $booking->formatted_pickup_date }}
                                </div>
                            </div>
                        </div>

                        <div class="info-row">
                            <div class="row">
                                <div class="col-md-3"><strong>Durasi:</strong></div>
                                <div class="col-md-9">
                                    <i class="fas fa-clock text-info me-2"></i>{{ $booking->duration_hours }} Jam
                                </div>
                            </div>
                        </div>

                        @if($booking->notes)
                        <div class="info-row">
                            <div class="row">
                                <div class="col-md-3"><strong>Catatan:</strong></div>
                                <div class="col-md-9">
                                    <i class="fas fa-sticky-note text-warning me-2"></i>{{ $booking->notes }}
                                </div>
                            </div>
                        </div>
                        @endif

                        <!-- Pricing -->
                        <div class="row mt-4">
                            <div class="col-md-12">
                                <h6 class="mb-3"><i class="fas fa-calculator me-2"></i>Detail Biaya</h6>
                            </div>
                        </div>

                        <div class="card bg-light">
                            <div class="card-body">
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Biaya Sewa ({{ $booking->duration_hours }} jam × {{ $booking->car->formatted_price }}):</span>
                                    <strong>{{ $booking->formatted_total_price }}</strong>
                                </div>
                                <div class="d-flex justify-content-between text-muted">
                                    <small>* Biaya jarak akan dihitung oleh driver (Rp 5.000/km)</small>
                                </div>
                                <hr>
                                <div class="d-flex justify-content-between">
                                    <h5>Total Biaya Sewa:</h5>
                                    <h5 class="text-primary">{{ $booking->formatted_total_price }}</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="row">
                    <div class="col-md-12">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-center">
                            <button type="button" class="btn btn-success btn-lg me-md-3" onclick="confirmViaWhatsApp()">
                                <i class="fab fa-whatsapp me-2"></i>Konfirmasi via WhatsApp
                            </button>
                            <a href="{{ url('/') }}" class="btn btn-outline-primary btn-lg">
                                <i class="fas fa-home me-2"></i>Kembali ke Beranda
                            </a>
                        </div>
                        
                        @if($booking->status === 'pending')
                        <div class="text-center mt-3">
                            <p class="text-muted">
                                <i class="fas fa-info-circle me-1"></i>
                                Silakan hubungi kami untuk konfirmasi booking Anda
                            </p>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Additional Info -->
                <div class="card mt-4">
                    <div class="card-body">
                        <h6 class="card-title"><i class="fas fa-exclamation-triangle text-warning me-2"></i>Informasi Penting</h6>
                        <ul class="mb-0">
                            <li>Biaya sewa sudah termasuk driver dan BBM untuk jarak normal</li>
                            <li>Biaya tambahan jarak jauh akan dihitung Rp 5.000 per kilometer</li>
                            <li>Silakan konfirmasi booking Anda melalui WhatsApp untuk memastikan ketersediaan</li>
                            <li>Pembayaran dapat dilakukan cash ke driver atau transfer bank</li>
                            <li>Untuk pembatalan, silakan hubungi kami minimal 2 jam sebelum waktu penjemputan</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
    <script>
        // Konfirmasi via WhatsApp dengan detail booking
        function confirmViaWhatsApp() {
            const bookingId = '#{{ sprintf("%04d", $booking->id) }}';
            const carName = '{{ $booking->car->full_name }}';
            const pickupLocation = '{{ $booking->pickup_location }}';
            const destinationLocation = '{{ $booking->destination_location }}';
            const pickupDate = '{{ $booking->formatted_pickup_date }}';
            const duration = '{{ $booking->duration_hours }}';
            const totalPrice = '{{ $booking->formatted_total_price }}';

            let message = `Halo, saya ingin konfirmasi booking travel dengan detail:\n\n`;
            message += `🎫 ID Booking: ${bookingId}\n`;
            message += `🚗 Mobil: ${carName}\n`;
            message += `📍 Dari: ${pickupLocation}\n`;
            message += `🎯 Ke: ${destinationLocation}\n`;
            message += `📅 Tanggal & Waktu: ${pickupDate}\n`;
            message += `⏱️ Durasi: ${duration} jam\n`;
            message += `💰 Total Biaya Sewa: ${totalPrice}\n\n`;
            message += `Mohon konfirmasi ketersediaan dan informasi pembayaran. Terima kasih!`;

            const phoneNumber = '6281234567890'; // Ganti dengan nomor WhatsApp
            const encodedMessage = encodeURIComponent(message);
            const whatsappURL = `https://wa.me/${phoneNumber}?text=${encodedMessage}`;
            
            window.open(whatsappURL, '_blank');
        }

        // Contact WhatsApp umum
        function contactWhatsApp() {
            const message = 'Halo, saya ingin bertanya tentang layanan travel Lombok.';
            const phoneNumber = '6281234567890';
            const encodedMessage = encodeURIComponent(message);
            const whatsappURL = `https://wa.me/${phoneNumber}?text=${encodedMessage}`;
            
            window.open(whatsappURL, '_blank');
        }

        // Call Phone
        function callPhone() {
            window.location.href = 'tel:+6281234567890';
        }
    </script>
</body>
</html>