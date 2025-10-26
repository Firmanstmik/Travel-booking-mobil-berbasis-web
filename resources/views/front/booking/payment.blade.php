<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran - Travel App</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        .payment-method {
            cursor: pointer;
            transition: all 0.3s;
        }
        .payment-method:hover {
            box-shadow: 0 0 15px rgba(0,123,255,0.2);
        }
        .payment-method.selected {
            border-color: #0d6efd !important;
            background-color: #f0f8ff;
        }
        .countdown {
            font-size: 1.2rem;
            font-weight: bold;
        }
        .bank-logo {
            height: 40px;
            object-fit: contain;
        }
    </style>
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <!-- Timer Countdown -->
                <div class="alert alert-warning text-center mb-4">
                    <i class="fas fa-clock"></i> Selesaikan pembayaran dalam: 
                    <span class="countdown text-danger" id="countdown">23:59:45</span>
                </div>

                <div class="row">
                    <!-- Detail Booking -->
                    <div class="col-md-5 mb-4">
                        <div class="card shadow-sm">
                            <div class="card-header bg-secondary text-white">
                                <h5 class="mb-0"><i class="fas fa-receipt"></i> Detail Booking</h5>
                            </div>
                            <div class="card-body">
                                <h6 class="text-primary">{{ $booking->car->brand }} {{ $booking->car->model }}</h6>
                                <hr>
                                <div class="small">
                                    <p class="mb-2"><strong>Kode Booking:</strong> <span class="text-danger">{{ $booking->booking_code }}</span></p>
                                    <p class="mb-2"><strong>Tanggal Ambil:</strong> {{ $booking->pickup_date }} {{ $booking->pickup_time }}</p>
                                    <p class="mb-2"><strong>Tanggal Kembali:</strong> {{ $booking->return_date }} {{ $booking->return_time }}</p>
                                    <p class="mb-2"><strong>Lokasi:</strong> {{ $booking->pickup_location }}</p>
                                    <p class="mb-2"><strong>Driver:</strong> 
                                        @if($booking->driver_needed)
                                            <span class="badge bg-success">Ya</span>
                                        @else
                                            <span class="badge bg-secondary">Tidak</span>
                                        @endif
                                    </p>
                                </div>
                                <hr>
                                <div class="d-flex justify-content-between">
                                    <span>Harga Sewa:</span>
                                    <span>Rp {{ number_format($booking->rental_price, 0, ',', '.') }}</span>
                                </div>
                                @if($booking->driver_needed)
                                <div class="d-flex justify-content-between">
                                    <span>Biaya Driver:</span>
                                    <span>Rp {{ number_format($booking->driver_price, 0, ',', '.') }}</span>
                                </div>
                                @endif
                                <hr>
                                <div class="d-flex justify-content-between">
                                    <strong>Total Pembayaran:</strong>
                                    <strong class="text-primary h5">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</strong>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Metode Pembayaran -->
                    <div class="col-md-7 mb-4">
                        <div class="card shadow-sm">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0"><i class="fas fa-credit-card"></i> Pilih Metode Pembayaran</h5>
                            </div>
                            <div class="card-body">
                                <form action="{{ route('booking.process-payment', $booking->id) }}" method="POST" id="paymentForm">
                                    @csrf
                                    
                                    <!-- Bank Transfer -->
                                    <h6 class="mb-3">Transfer Bank</h6>
                                    <div class="row mb-3">
                                        <div class="col-6 mb-2">
                                            <div class="card payment-method" data-method="bca">
                                                <div class="card-body text-center py-3">
                                                    <img src="https://upload.wikimedia.org/wikipedia/commons/5/5c/Bank_Central_Asia.svg" alt="BCA" class="bank-logo mb-2">
                                                    <p class="mb-0 small">BCA</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-6 mb-2">
                                            <div class="card payment-method" data-method="bni">
                                                <div class="card-body text-center py-3">
                                                    <img src="https://upload.wikimedia.org/wikipedia/id/5/55/BNI_logo.svg" alt="BNI" class="bank-logo mb-2">
                                                    <p class="mb-0 small">BNI</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-6 mb-2">
                                            <div class="card payment-method" data-method="mandiri">
                                                <div class="card-body text-center py-3">
                                                    <img src="https://upload.wikimedia.org/wikipedia/commons/a/ad/Bank_Mandiri_logo_2016.svg" alt="Mandiri" class="bank-logo mb-2">
                                                    <p class="mb-0 small">Mandiri</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-6 mb-2">
                                            <div class="card payment-method" data-method="bri">
                                                <div class="card-body text-center py-3">
                                                    <img src="https://upload.wikimedia.org/wikipedia/commons/9/97/Logo_BRI.png" alt="BRI" class="bank-logo mb-2">
                                                    <p class="mb-0 small">BRI</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- E-Wallet -->
                                    <h6 class="mb-3">E-Wallet</h6>
                                    <div class="row mb-3">
                                        <div class="col-6 mb-2">
                                            <div class="card payment-method" data-method="gopay">
                                                <div class="card-body text-center py-3">
                                                    <i class="fas fa-wallet text-success fa-2x mb-2"></i>
                                                    <p class="mb-0 small">GoPay</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-6 mb-2">
                                            <div class="card payment-method" data-method="ovo">
                                                <div class="card-body text-center py-3">
                                                    <i class="fas fa-wallet text-purple fa-2x mb-2" style="color: #9b59b6;"></i>
                                                    <p class="mb-0 small">OVO</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-6 mb-2">
                                            <div class="card payment-method" data-method="dana">
                                                <div class="card-body text-center py-3">
                                                    <i class="fas fa-wallet text-primary fa-2x mb-2"></i>
                                                    <p class="mb-0 small">DANA</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-6 mb-2">
                                            <div class="card payment-method" data-method="shopeepay">
                                                <div class="card-body text-center py-3">
                                                    <i class="fas fa-wallet text-orange fa-2x mb-2" style="color: #ff6f00;"></i>
                                                    <p class="mb-0 small">ShopeePay</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <input type="hidden" name="payment_method" id="payment_method" required>

                                    <!-- Virtual Account Info (akan muncul setelah pilih metode) -->
                                    <div id="payment-info" class="alert alert-info d-none">
                                        <h6 class="alert-heading">Instruksi Pembayaran</h6>
                                        <p class="mb-2">Silakan transfer ke:</p>
                                        <div class="bg-white p-3 rounded">
                                            <p class="mb-1"><strong>Nomor Virtual Account:</strong></p>
                                            <h4 class="text-primary mb-2" id="va-number">-</h4>
                                            <button type="button" class="btn btn-sm btn-outline-primary" onclick="copyVA()">
                                                <i class="fas fa-copy"></i> Salin
                                            </button>
                                        </div>
                                        <p class="mt-3 mb-1"><strong>Total yang harus dibayar:</strong></p>
                                        <h4 class="text-danger">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</h4>
                                    </div>

                                    <div class="d-grid gap-2">
                                        <button type="submit" class="btn btn-primary btn-lg" id="payButton" disabled>
                                            <i class="fas fa-lock"></i> Bayar Sekarang
                                        </button>
                                        <a href="{{ route('booking.cancel', $booking->id) }}" class="btn btn-outline-danger">
                                            <i class="fas fa-times"></i> Batalkan Booking
                                        </a>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
    <script>
        // Countdown Timer
        let countdownTime = 24 * 60 * 60; // 24 hours in seconds
        
        function updateCountdown() {
            const hours = Math.floor(countdownTime / 3600);
            const minutes = Math.floor((countdownTime % 3600) / 60);
            const seconds = countdownTime % 60;
            
            document.getElementById('countdown').textContent = 
                `${hours.toString().padStart(2, '0')}:${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
            
            if (countdownTime > 0) {
                countdownTime--;
                setTimeout(updateCountdown, 1000);
            } else {
                alert('Waktu pembayaran habis. Booking akan dibatalkan.');
                window.location.href = '{{ route("booking.expired", $booking->id) }}';
            }
        }
        
        updateCountdown();

        // Payment Method Selection
        const paymentMethods = document.querySelectorAll('.payment-method');
        const paymentMethodInput = document.getElementById('payment_method');
        const payButton = document.getElementById('payButton');
        const paymentInfo = document.getElementById('payment-info');
        const vaNumber = document.getElementById('va-number');

        paymentMethods.forEach(method => {
            method.addEventListener('click', function() {
                // Remove selected class from all
                paymentMethods.forEach(m => m.classList.remove('selected'));
                
                // Add selected class to clicked
                this.classList.add('selected');
                
                // Set payment method value
                const methodValue = this.dataset.method;
                paymentMethodInput.value = methodValue;
                
                // Generate Virtual Account Number
                const vaPrefix = {
                    'bca': '8001',
                    'bni': '8002',
                    'mandiri': '8003',
                    'bri': '8004',
                    'gopay': '0812',
                    'ovo': '0813',
                    'dana': '0814',
                    'shopeepay': '0815'
                };
                
                const randomNumbers = Math.floor(Math.random() * 100000000).toString().padStart(8, '0');
                vaNumber.textContent = vaPrefix[methodValue] + randomNumbers;
                
                // Show payment info
                paymentInfo.classList.remove('d-none');
                
                // Enable pay button
                payButton.disabled = false;
            });
        });

        // Copy VA Number
        function copyVA() {
            const vaText = document.getElementById('va-number').textContent;
            navigator.clipboard.writeText(vaText).then(function() {
                alert('Nomor Virtual Account berhasil disalin!');
            });
        }

        // Simulate payment processing
        document.getElementById('paymentForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            payButton.disabled = true;
            payButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memproses pembayaran...';
            
            // Simulate payment processing delay
            setTimeout(() => {
                // Random success/failed for demo (80% success rate)
                const isSuccess = Math.random() > 0.2;
                
                if (isSuccess) {
                    window.location.href = '{{ route("booking.success", $booking->id) }}';
                } else {
                    window.location.href = '{{ route("booking.failed", $booking->id) }}';
                }
            }, 3000);
        });
    </script>
</body>
</html>