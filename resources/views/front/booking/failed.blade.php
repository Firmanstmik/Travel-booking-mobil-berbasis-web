<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran Gagal - Travel App</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        .failed-x {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: block;
            stroke-width: 2;
            stroke: #dc3545;
            stroke-miterlimit: 10;
            margin: 10% auto;
            box-shadow: inset 0px 0px 0px #dc3545;
            animation: fill .4s ease-in-out .4s forwards, scale .3s ease-in-out .9s both;
        }

        .failed-x__circle {
            stroke-dasharray: 166;
            stroke-dashoffset: 166;
            stroke-width: 2;
            stroke-miterlimit: 10;
            stroke: #dc3545;
            fill: #fff;
            animation: stroke 0.6s cubic-bezier(0.65, 0, 0.45, 1) forwards;
        }

        .failed-x__cross {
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
                box-shadow: inset 0px 0px 0px 30px #dc3545;
            }
        }

        .shake {
            animation: shake 0.82s cubic-bezier(.36,.07,.19,.97) both;
            transform: translate3d(0, 0, 0);
        }

        @keyframes shake {
            10%, 90% {
                transform: translate3d(-1px, 0, 0);
            }
            20%, 80% {
                transform: translate3d(2px, 0, 0);
            }
            30%, 50%, 70% {
                transform: translate3d(-4px, 0, 0);
            }
            40%, 60% {
                transform: translate3d(4px, 0, 0);
            }
        }

        .failure-reasons {
            background: #f8f9fa;
            border-left: 4px solid #dc3545;
            padding: 15px;
            margin: 20px 0;
        }

        .retry-steps {
            background: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 15px;
            margin: 20px 0;
        }

        .btn-retry {
            background: linear-gradient(45deg, #007bff, #0056b3);
            border: none;
            transition: all 0.3s;
        }

        .btn-retry:hover {
            background: linear-gradient(45deg, #0056b3, #004085);
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 123, 255, 0.3);
        }

        .contact-card {
            border: 1px solid #e9ecef;
            border-radius: 10px;
            transition: all 0.3s;
        }

        .contact-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <!-- Failed Payment Card -->
                <div class="card shadow-lg mb-4 shake">
                    <div class="card-body text-center py-5">
                        <svg class="failed-x" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 52 52">
                            <circle class="failed-x__circle" cx="26" cy="26" r="25" fill="none"/>
                            <path class="failed-x__cross" fill="none" d="M16 16 36 36 M36 16 16 36"/>
                        </svg>
                        
                        <h2 class="text-danger mb-3">Pembayaran Gagal!</h2>
                        <p class="text-muted mb-4">Maaf, pembayaran Anda tidak berhasil diproses. Jangan khawatir, booking Anda masih tersimpan.</p>
                        
                        @if(isset($booking))
                        <div class="alert alert-warning">
                            <h5 class="alert-heading">Kode Booking Anda</h5>
                            <h4 class="mb-0 text-dark">{{ $booking->booking_code }}</h4>
                            <small class="text-muted">Booking masih aktif selama 24 jam</small>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Possible Reasons -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-danger text-white">
                        <h5 class="mb-0"><i class="fas fa-exclamation-triangle"></i> Kemungkinan Penyebab</h5>
                    </div>
                    <div class="card-body">
                        <div class="failure-reasons">
                            <h6 class="text-danger mb-3">Pembayaran gagal bisa disebabkan oleh:</h6>
                            <ul class="mb-0">
                                <li>Saldo atau limit kartu tidak mencukupi</li>
                                <li>Koneksi internet terputus saat transaksi</li>
                                <li>Data kartu atau informasi pembayaran tidak valid</li>
                                <li>Transaksi ditolak oleh bank atau penyedia layanan</li>
                                <li>Waktu transaksi sudah habis (timeout)</li>
                                <li>Gangguan pada sistem pembayaran</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- What to do next -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-warning text-dark">
                        <h5 class="mb-0"><i class="fas fa-lightbulb"></i> Apa yang Harus Dilakukan?</h5>
                    </div>
                    <div class="card-body">
                        <div class="retry-steps">
                            <h6 class="text-warning mb-3">Silakan coba langkah berikut:</h6>
                            <ol class="mb-0">
                                <li><strong>Periksa saldo/limit</strong> - Pastikan saldo atau limit kartu mencukupi</li>
                                <li><strong>Cek koneksi internet</strong> - Pastikan koneksi internet stabil</li>
                                <li><strong>Verifikasi data</strong> - Periksa kembali data pembayaran Anda</li>
                                <li><strong>Coba metode lain</strong> - Gunakan metode pembayaran yang berbeda</li>
                                <li><strong>Hubungi bank</strong> - Jika masih gagal, hubungi bank Anda</li>
                            </ol>
                        </div>
                    </div>
                </div>

                @if(isset($booking))
                <!-- Booking Summary -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-secondary text-white">
                        <h5 class="mb-0"><i class="fas fa-car"></i> Detail Booking Yang Tertunda</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h6 class="text-primary">{{ $booking->car->brand }} {{ $booking->car->model }}</h6>
                                <p class="mb-2"><strong>Tanggal:</strong> {{ \Carbon\Carbon::parse($booking->pickup_date)->format('d F Y') }}</p>
                                <p class="mb-2"><strong>Waktu:</strong> {{ $booking->pickup_time }} - {{ $booking->return_time }}</p>
                                <p class="mb-2"><strong>Lokasi:</strong> {{ $booking->pickup_location }}</p>
                            </div>
                            <div class="col-md-6">
                                <p class="mb-2"><strong>Driver:</strong> 
                                    @if($booking->driver_needed)
                                        <span class="badge bg-success">Ya</span>
                                    @else
                                        <span class="badge bg-secondary">Tidak</span>
                                    @endif
                                </p>
                                <hr>
                                <p class="mb-2"><strong>Total yang harus dibayar:</strong></p>
                                <h4 class="text-primary">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</h4>
                                <span class="badge bg-warning text-dark">
                                    <i class="fas fa-clock"></i> Menunggu Pembayaran
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Help & Contact -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0"><i class="fas fa-headset"></i> Butuh Bantuan?</h5>
                    </div>
                    <div class="card-body">
                        <p class="mb-3">Tim customer service kami siap membantu Anda 24/7:</p>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <div class="contact-card text-center p-3">
                                    <i class="fas fa-phone-alt text-primary fa-2x mb-2"></i>
                                    <h6>Telepon</h6>
                                    <p class="mb-2">0812-3456-7890</p>
                                    <a href="tel:081234567890" class="btn btn-sm btn-outline-primary">Hubungi</a>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="contact-card text-center p-3">
                                    <i class="fab fa-whatsapp text-success fa-2x mb-2"></i>
                                    <h6>WhatsApp</h6>
                                    <p class="mb-2">0812-3456-7890</p>
                                    <button onclick="sendWhatsApp()" class="btn btn-sm btn-outline-success">Chat</button>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="contact-card text-center p-3">
                                    <i class="fas fa-envelope text-info fa-2x mb-2"></i>
                                    <h6>Email</h6>
                                    <p class="mb-2">support@travelapp.com</p>
                                    <a href="mailto:support@travelapp.com" class="btn btn-sm btn-outline-info">Email</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="d-grid gap-2">
                    @if(isset($booking))
                    <a href="{{ route('payment.show', $booking) }}" class="btn btn-retry btn-primary btn-lg">
                        <i class="fas fa-redo-alt"></i> Coba Pembayaran Lagi
                    </a>
                    <a href="{{ route('booking.create') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-plus"></i> Buat Booking Baru
                    </a>
                    @else
                    <a href="{{ route('booking.create') }}" class="btn btn-retry btn-primary btn-lg">
                        <i class="fas fa-car"></i> Buat Booking Baru
                    </a>
                    @endif
                    <a href="{{ route('home') }}" class="btn btn-outline-primary">
                        <i class="fas fa-home"></i> Kembali ke Beranda
                    </a>
                </div>

                <!-- Tips -->
                <div class="mt-4">
                    <div class="alert alert-light">
                        <h6 class="alert-heading"><i class="fas fa-lightbulb text-warning"></i> Tips untuk Pembayaran Berhasil:</h6>
                        <ul class="mb-0 small">
                            <li>Pastikan koneksi internet stabil selama proses pembayaran</li>
                            <li>Jangan menutup atau refresh halaman saat transaksi berlangsung</li>
                            <li>Gunakan browser yang mendukung dan sudah diperbarui</li>
                            <li>Pastikan kartu/rekening Anda aktif dan saldo mencukupi</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
    <script>
        // Send WhatsApp message
        function sendWhatsApp() {
            const bookingCode = '{{ isset($booking) ? $booking->booking_code : "" }}';
            let message;
            
            if (bookingCode) {
                message = encodeURIComponent('Halo, saya mengalami masalah pembayaran untuk booking dengan kode: ' + bookingCode + '. Mohon bantuan untuk menyelesaikan pembayaran.');
            } else {
                message = encodeURIComponent('Halo, saya mengalami masalah pembayaran saat booking mobil. Mohon bantuan.');
            }
            
            window.open('https://wa.me/6281234567890?text=' + message, '_blank');
        }

        // Auto redirect with countdown (optional)
        let countdown = 30;
        const countdownElement = document.createElement('div');
        countdownElement.className = 'alert alert-info text-center mt-3';
        countdownElement.innerHTML = `<i class="fas fa-info-circle"></i> Halaman akan otomatis kembali ke beranda dalam <strong id="countdown">${countdown}</strong> detik. <button class="btn btn-sm btn-outline-primary ms-2" onclick="clearInterval(countdownTimer)">Batalkan</button>`;
        
        // Uncomment lines below if you want auto redirect
        // document.querySelector('.container').appendChild(countdownElement);
        // const countdownTimer = setInterval(() => {
        //     countdown--;
        //     document.getElementById('countdown').textContent = countdown;
        //     if (countdown <= 0) {
        //         window.location.href = '{{ route("home") }}';
        //     }
        // }, 1000);

        // Add some interactive feedback
        document.querySelectorAll('.contact-card').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.borderColor = '#007bff';
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.borderColor = '#e9ecef';
            });
        });

        // Track retry attempts (for analytics)
        document.querySelector('.btn-retry')?.addEventListener('click', function() {
            // You can add analytics tracking here
            console.log('User attempted to retry payment');
        });
    </script>

    <!-- Print Styles -->
    <style media="print">
        .btn, 
        .contact-card .btn,
        .alert-info {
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