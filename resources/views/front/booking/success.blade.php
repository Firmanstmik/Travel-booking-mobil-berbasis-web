<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran Berhasil - Travel App</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        .success-checkmark {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: block;
            stroke-width: 2;
            stroke: #4bb543;
            stroke-miterlimit: 10;
            margin: 10% auto;
            box-shadow: inset 0px 0px 0px #4bb543;
            animation: fill .4s ease-in-out .4s forwards, scale .3s ease-in-out .9s both;
        }

        .success-checkmark__circle {
            stroke-dasharray: 166;
            stroke-dashoffset: 166;
            stroke-width: 2;
            stroke-miterlimit: 10;
            stroke: #4bb543;
            fill: #fff;
            animation: stroke 0.6s cubic-bezier(0.65, 0, 0.45, 1) forwards;
        }

        .success-checkmark__check {
            transform-origin: 50% 50%;
            stroke-dasharray: 48;
            stroke-dashoffset: 48;
            animation: stroke 0.3s cubic-bezier(0.65, 0, 0.45, 1) 0.8s forwards;
        }

        @keyframes stroke {
            100% {
                stroke-dashoffset: 0;
            }
        }

        @keyframes scale {
            0%, 100% {
                transform: none;
            }
            50% {
                transform: scale3d(1.1, 1.1, 1);
            }
        }

        @keyframes fill {
            100% {
                box-shadow: inset 0px 0px 0px 30px #4bb543;
            }
        }

        .confetti {
            position: absolute;
            width: 100%;
            height: 100%;
            overflow: hidden;
            pointer-events: none;
        }

        .confetti-piece {
            position: absolute;
            width: 10px;
            height: 10px;
            background: #ffd300;
            animation: confetti-fall 3s linear forwards;
        }

        @keyframes confetti-fall {
            to {
                transform: translateY(100vh) rotate(360deg);
            }
        }

        .timeline {
            position: relative;
            padding: 0;
            list-style: none;
        }

        .timeline:before {
            content: "";
            position: absolute;
            top: 0;
            bottom: 0;
            left: 40px;
            width: 2px;
            background: #e9ecef;
        }

        .timeline li {
            position: relative;
            margin-bottom: 20px;
            padding-left: 70px;
        }

        .timeline li .timeline-badge {
            position: absolute;
            left: 25px;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            text-align: center;
            line-height: 30px;
            background: #28a745;
            color: white;
        }
    </style>
</head>
<body class="bg-light">
    <div class="confetti" id="confetti"></div>
    
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <!-- Success Card -->
                <div class="card shadow-lg mb-4">
                    <div class="card-body text-center py-5">
                        <svg class="success-checkmark" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 52 52">
                            <circle class="success-checkmark__circle" cx="26" cy="26" r="25" fill="none"/>
                            <path class="success-checkmark__check" fill="none" d="M14.1 27.2l7.1 7.2 16.7-16.8"/>
                        </svg>
                        
                        <h2 class="text-success mb-3">Pembayaran Berhasil!</h2>
                        <p class="text-muted mb-4">Terima kasih telah melakukan pembayaran. Booking Anda telah dikonfirmasi.</p>
                        
                        <div class="alert alert-success">
                            <h5 class="alert-heading">Kode Booking Anda</h5>
                            <h3 class="mb-0">{{ $booking->booking_code }}</h3>
                        </div>
                        
                        <p class="text-muted small">
                            <i class="fas fa-info-circle"></i> 
                            Simpan kode booking ini. Anda akan membutuhkannya saat pengambilan mobil.
                        </p>
                    </div>
                </div>

                <!-- Booking Details -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fas fa-car"></i> Detail Booking</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h6 class="text-primary">{{ $booking->car->brand }} {{ $booking->car->model }}</h6>
                                <p class="text-muted mb-2">{{ $booking->car->transmission }} • {{ $booking->car->seats }} Kursi</p>
                                <hr>
                                <p class="mb-2"><strong>Tanggal Ambil:</strong><br>
                                    {{ \Carbon\Carbon::parse($booking->pickup_date)->format('d F Y') }} • {{ $booking->pickup_time }}
                                </p>
                                <p class="mb-2"><strong>Tanggal Kembali:</strong><br>
                                    {{ \Carbon\Carbon::parse($booking->return_date)->format('d F Y') }} • {{ $booking->return_time }}
                                </p>
                            </div>
                            <div class="col-md-6">
                                <p class="mb-2"><strong>Lokasi Penjemputan:</strong><br>
                                    {{ $booking->pickup_location }}
                                </p>
                                <p class="mb-2"><strong>Driver:</strong> 
                                    @if($booking->driver_needed)
                                        <span class="badge bg-success">Termasuk Driver</span>
                                    @else
                                        <span class="badge bg-secondary">Tanpa Driver</span>
                                    @endif
                                </p>
                                <hr>
                                <p class="mb-2"><strong>Total Pembayaran:</strong></p>
                                <h4 class="text-success">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</h4>
                                <span class="badge bg-success">
                                    <i class="fas fa-check"></i> Sudah Dibayar
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Next Steps -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0"><i class="fas fa-list-check"></i> Langkah Selanjutnya</h5>
                    </div>
                    <div class="card-body">
                        <ul class="timeline">
                            <li>
                                <div class="timeline-badge">1</div>
                                <h6>Konfirmasi Email</h6>
                                <p class="text-muted small">Kami telah mengirimkan email konfirmasi ke alamat email Anda dengan detail booking.</p>
                            </li>
                            <li>
                                <div class="timeline-badge">2</div>
                                <h6>Persiapkan Dokumen</h6>
                                <p class="text-muted small">Siapkan KTP/SIM yang masih berlaku untuk ditunjukkan saat pengambilan mobil.</p>
                            </li>
                            <li>
                                <div class="timeline-badge">3</div>
                                <h6>Datang Tepat Waktu</h6>
                                <p class="text-muted small">Datang ke lokasi penjemputan pada tanggal dan waktu yang telah ditentukan.</p>
                            </li>
                            <li>
                                <div class="timeline-badge">4</div>
                                <h6>Ambil Mobil</h6>
                                <p class="text-muted small">Tunjukkan kode booking dan dokumen Anda untuk mengambil mobil.</p>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Contact Info -->
                <div class="card shadow-sm mb-4">
                    <div class="card-body text-center">
                        <h6 class="mb-3">Butuh Bantuan?</h6>
                        <div class="row">
                            <div class="col-md-4">
                                <i class="fas fa-phone-alt text-primary fa-2x mb-2"></i>
                                <p class="mb-0"><strong>Telepon</strong></p>
                                <p class="text-muted">0812-3456-7890</p>
                            </div>
                            <div class="col-md-4">
                                <i class="fas fa-envelope text-primary fa-2x mb-2"></i>
                                <p class="mb-0"><strong>Email</strong></p>
                                <p class="text-muted">support@travelapp.com</p>
                            </div>
                            <div class="col-md-4">
                                <i class="fab fa-whatsapp text-success fa-2x mb-2"></i>
                                <p class="mb-0"><strong>WhatsApp</strong></p>
                                <p class="text-muted">0812-3456-7890</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="d-grid gap-2">
                    <button onclick="window.print()" class="btn btn-outline-primary">
                        <i class="fas fa-print"></i> Cetak Bukti Booking
                    </button>
                    <button onclick="downloadPDF()" class="btn btn-outline-success">
                        <i class="fas fa-download"></i> Download PDF
                    </button>
                    <a href="{{ route('booking.history') }}" class="btn btn-secondary">
                        <i class="fas fa-history"></i> Lihat Riwayat Booking
                    </a>
                    <a href="{{ route('home') }}" class="btn btn-primary">
                        <i class="fas fa-home"></i> Kembali ke Beranda
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
    <script>
        // Create confetti effect
        function createConfetti() {
            const confettiContainer = document.getElementById('confetti');
            const colors = ['#f44336', '#e91e63', '#9c27b0', '#673ab7', '#3f51b5', '#2196f3', '#03a9f4', '#00bcd4', '#009688', '#4caf50', '#8bc34a', '#cddc39', '#ffeb3b', '#ffc107', '#ff9800'];
            
            for (let i = 0; i < 100; i++) {
                const confettiPiece = document.createElement('div');
                confettiPiece.className = 'confetti-piece';
                confettiPiece.style.left = Math.random() * 100 + '%';
                confettiPiece.style.backgroundColor = colors[Math.floor(Math.random() * colors.length)];
                confettiPiece.style.animationDelay = Math.random() * 3 + 's';
                confettiContainer.appendChild(confettiPiece);
            }
            
            // Remove confetti after animation
            setTimeout(() => {
                confettiContainer.innerHTML = '';
            }, 3000);
        }
        
        // Run confetti on page load
        createConfetti();

        // Download PDF function (placeholder)
        function downloadPDF() {
            alert('Fitur download PDF akan segera tersedia. Silakan gunakan fitur cetak untuk sementara.');
            window.print();
        }

        // Send WhatsApp message
        function sendWhatsApp() {
            const message = encodeURIComponent('Halo, saya ingin konfirmasi booking dengan kode: {{ $booking->booking_code }}');
            window.open('https://wa.me/6281234567890?text=' + message, '_blank');
        }
    </script>

    <!-- Print Styles -->
    <style media="print">
        .confetti, 
        .btn, 
        .alert-info,
        .timeline {
            display: none !important;
        }
        
        .card {
            border: 1px solid #dee2e6 !important;
            box-shadow: none !important;
        }
        
        @page {
            margin: 1cm;
        }
    </style>
</body>
</html>