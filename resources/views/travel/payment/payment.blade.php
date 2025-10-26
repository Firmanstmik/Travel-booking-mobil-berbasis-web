@extends('layouts.app')

@section('title', 'Pembayaran Booking Travel')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-success text-white">
                    <h4 class="mb-0">
                        <i class="fas fa-credit-card me-2"></i>
                        Pembayaran Booking Travel
                    </h4>
                </div>
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- Booking Summary -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <h5 class="text-primary border-bottom pb-2">
                                <i class="fas fa-receipt me-2"></i>Ringkasan Booking
                            </h5>
                        </div>
                    </div>

                    <div class="card border-0 bg-light mb-4">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <strong>ID Booking:</strong> #{{ $booking->id }}<br>
                                    <strong>Nama:</strong> {{ $booking->customer_name }}<br>
                                    <strong>Rute:</strong> {{ $booking->departure_city }} → {{ $booking->destination_city }}
                                </div>
                                <div class="col-md-6">
                                    <strong>Tanggal:</strong> {{ \Carbon\Carbon::parse($booking->departure_date)->format('d M Y') }}<br>
                                    <strong>Mobil:</strong> {{ $booking->car->brand }} {{ $booking->car->model }}<br>
                                    <strong>Total:</strong> <span class="h5 text-success">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <form action="{{ route('travel.payment.store', $booking->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <!-- Payment Method -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h5 class="text-primary border-bottom pb-2">
                                    <i class="fas fa-credit-card me-2"></i>Metode Pembayaran
                                </h5>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-12">
                                <label for="payment_method" class="form-label">Pilih Metode Pembayaran <span class="text-danger">*</span></label>
                                <select class="form-select @error('payment_method') is-invalid @enderror" 
                                        id="payment_method" name="payment_method" required>
                                    <option value="">-- Pilih Metode Pembayaran --</option>
                                    <option value="bank" {{ old('payment_method') == 'bank' ? 'selected' : '' }}>
                                        <i class="fas fa-university"></i> Transfer Bank
                                    </option>
                                    <option value="dana" {{ old('payment_method') == 'dana' ? 'selected' : '' }}>
                                        <i class="fab fa-cc-diners-club"></i> DANA
                                    </option>
                                    <option value="ovo" {{ old('payment_method') == 'ovo' ? 'selected' : '' }}>
                                        <i class="fas fa-mobile-alt"></i> OVO
                                    </option>
                                    <option value="gopay" {{ old('payment_method') == 'gopay' ? 'selected' : '' }}>
                                        <i class="fas fa-wallet"></i> GoPay
                                    </option>
                                </select>
                                @error('payment_method')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Payment Method Instructions -->
                        <div class="row mb-4" id="paymentInstructions" style="display: none;">
                            <div class="col-12">
                                <div class="alert alert-info">
                                    <h6 class="alert-heading">
                                        <i class="fas fa-info-circle me-2"></i>Instruksi Pembayaran
                                    </h6>
                                    <div id="bankInstructions" style="display: none;">
                                        <p><strong>Transfer Bank:</strong></p>
                                        <ul class="mb-0">
                                            <li>Lakukan transfer ke rekening yang akan diberikan</li>
                                            <li>Upload bukti transfer (screenshot atau foto)</li>
                                            <li>Admin akan memverifikasi pembayaran Anda</li>
                                        </ul>
                                    </div>
                                    <div id="ewalletInstructions" style="display: none;">
                                        <p><strong>E-Wallet:</strong></p>
                                        <ul class="mb-0">
                                            <li>Lakukan pembayaran melalui aplikasi e-wallet</li>
                                            <li>Upload bukti pembayaran (screenshot)</li>
                                            <li>Admin akan memverifikasi pembayaran Anda</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Payment Amount -->
                        <div class="row mb-3">
                            <div class="col-12">
                                <label for="amount" class="form-label">Jumlah Pembayaran (Rp) <span class="text-danger">*</span></label>
                                <input type="number" class="form-control @error('amount') is-invalid @enderror" 
                                       id="amount" name="amount" value="{{ old('amount', $booking->total_price) }}" 
                                       min="0" step="1000" required>
                                @error('amount')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Payment Proof Upload -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h5 class="text-primary border-bottom pb-2">
                                    <i class="fas fa-upload me-2"></i>Upload Bukti Pembayaran
                                </h5>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-12">
                                <label for="payment_proof" class="form-label">Upload Bukti Pembayaran <span class="text-danger">*</span></label>
                                <input type="file" class="form-control @error('payment_proof') is-invalid @enderror" 
                                       id="payment_proof" name="payment_proof" 
                                       accept="image/*,.pdf" required>
                                <div class="form-text">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Format yang diperbolehkan: JPG, PNG, PDF. Maksimal 2MB.
                                </div>
                                @error('payment_proof')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Payment Instructions -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <div class="alert alert-info">
                                    <h6 class="alert-heading">
                                        <i class="fas fa-info-circle me-2"></i>Instruksi Pembayaran
                                    </h6>
                                    <ul class="mb-0">
                                        <li>Lakukan pembayaran sesuai dengan jumlah yang tertera</li>
                                        <li>Upload bukti pembayaran (screenshot atau foto)</li>
                                        <li>Admin akan memverifikasi pembayaran Anda</li>
                                        <li>Status booking akan diupdate setelah pembayaran dikonfirmasi</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="row">
                            <div class="col-12">
                                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                    <a href="{{ route('travel.booking.show', $booking->id) }}" class="btn btn-secondary me-md-2">
                                        <i class="fas fa-arrow-left me-2"></i>Kembali
                                    </a>
                                    <button type="submit" class="btn btn-success">
                                        <i class="fas fa-credit-card me-2"></i>Kirim Bukti Pembayaran
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const paymentMethodSelect = document.getElementById('payment_method');
    const amountInput = document.getElementById('amount');
    const paymentInstructions = document.getElementById('paymentInstructions');
    const bankInstructions = document.getElementById('bankInstructions');
    const ewalletInstructions = document.getElementById('ewalletInstructions');
    
    // Set default amount
    amountInput.value = {{ $booking->total_price }};
    
    // Handle payment method selection
    paymentMethodSelect.addEventListener('change', function() {
        const selectedMethod = this.value;
        
        // Show payment instructions
        if (selectedMethod) {
            paymentInstructions.style.display = 'block';
            
            // Show appropriate instructions based on method
            if (selectedMethod === 'bank') {
                bankInstructions.style.display = 'block';
                ewalletInstructions.style.display = 'none';
            } else if (['dana', 'ovo', 'gopay'].includes(selectedMethod)) {
                bankInstructions.style.display = 'none';
                ewalletInstructions.style.display = 'block';
            }
            
            // Auto-fill amount if not set
            if (!amountInput.value) {
                amountInput.value = {{ $booking->total_price }};
            }
        } else {
            paymentInstructions.style.display = 'none';
        }
    });
    
    // File upload validation
    const fileInput = document.getElementById('payment_proof');
    fileInput.addEventListener('change', function() {
        const file = this.files[0];
        if (file) {
            const maxSize = 2 * 1024 * 1024; // 2MB
            const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'application/pdf'];
            
            if (file.size > maxSize) {
                alert('File terlalu besar. Maksimal 2MB.');
                this.value = '';
                return;
            }
            
            if (!allowedTypes.includes(file.type)) {
                alert('Format file tidak didukung. Gunakan JPG, PNG, atau PDF.');
                this.value = '';
                return;
            }
            
            // Show success message
            const feedback = document.createElement('div');
            feedback.className = 'text-success mt-1';
            feedback.innerHTML = '<i class="fas fa-check-circle me-1"></i>File berhasil dipilih';
            this.parentNode.appendChild(feedback);
            
            // Remove feedback after 3 seconds
            setTimeout(() => {
                if (feedback.parentNode) {
                    feedback.parentNode.removeChild(feedback);
                }
            }, 3000);
        }
    });
    
    // Form submission validation
    const form = document.querySelector('form');
    form.addEventListener('submit', function(e) {
        const selectedMethod = paymentMethodSelect.value;
        const file = fileInput.files[0];
        
        if (!selectedMethod) {
            e.preventDefault();
            alert('Pilih metode pembayaran terlebih dahulu.');
            paymentMethodSelect.focus();
            return;
        }
        
        if (!file) {
            e.preventDefault();
            alert('Upload bukti pembayaran terlebih dahulu.');
            fileInput.focus();
            return;
        }
        
        // Show loading state
        const submitBtn = form.querySelector('button[type="submit"]');
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Mengirim...';
        submitBtn.disabled = true;
    });
});
</script>
@endsection


