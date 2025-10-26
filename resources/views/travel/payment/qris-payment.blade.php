@extends('layouts.app')

@section('title', 'QRIS Payment')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-lg">
                <div class="card-header bg-gradient-primary text-white">
                    <h4 class="mb-0">
                        <i class="fas fa-qrcode me-2"></i>QRIS Payment
                    </h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h5>Payment Details</h5>
                            <div class="mb-3">
                                <strong>Booking ID:</strong> #{{ $booking->id }}
                            </div>
                            <div class="mb-3">
                                <strong>Service:</strong> {{ $booking->car->full_name ?? $booking->tour->title ?? 'Service' }}
                            </div>
                            <div class="mb-3">
                                <strong>Customer:</strong> {{ $booking->customer_name }}
                            </div>
                            <div class="mb-3">
                                <strong>Amount:</strong> 
                                <span class="h5 text-primary">{{ $booking->formatted_total_price }}</span>
                            </div>
                        </div>
                        
                        <div class="col-md-6 text-center">
                            <div class="qr-container mb-4">
                                <div class="qr-placeholder">
                                    <i class="fas fa-qrcode fa-5x text-muted mb-3"></i>
                                    <h6>QR Code</h6>
                                    <p class="text-muted">Scan with your mobile payment app</p>
                                </div>
                            </div>
                            
                            <div class="payment-methods">
                                <h6>Supported Payment Apps</h6>
                                <div class="d-flex justify-content-center gap-3 mb-3">
                                    <div class="payment-app">
                                        <i class="fab fa-whatsapp fa-2x text-success"></i>
                                        <small>WhatsApp</small>
                                    </div>
                                    <div class="payment-app">
                                        <i class="fas fa-mobile-alt fa-2x text-primary"></i>
                                        <small>GoPay</small>
                                    </div>
                                    <div class="payment-app">
                                        <i class="fas fa-credit-card fa-2x text-info"></i>
                                        <small>DANA</small>
                                    </div>
                                    <div class="payment-app">
                                        <i class="fas fa-wallet fa-2x text-warning"></i>
                                        <small>OVO</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Payment Instructions:</strong>
                        <ol class="mb-0 mt-2">
                            <li>Open your mobile payment app (GoPay, DANA, OVO, etc.)</li>
                            <li>Scan the QR code above</li>
                            <li>Enter the amount: <strong>{{ $booking->formatted_total_price }}</strong></li>
                            <li>Complete the payment</li>
                            <li>Upload proof of payment below</li>
                        </ol>
                    </div>
                    
                    <form action="{{ route('travel.payment.qris.store', $booking->id) }}" method="POST" enctype="multipart/form-data" id="qrisPaymentForm">
                        @csrf
                        
                        <div class="mb-3">
                            <label for="payment_proof" class="form-label">Upload Payment Proof</label>
                            <input type="file" class="form-control @error('payment_proof') is-invalid @enderror" 
                                   id="payment_proof" name="payment_proof" 
                                   accept="image/*,.pdf" required>
                            <div class="form-text">
                                <i class="fas fa-info-circle me-1"></i>
                                Upload screenshot or receipt of your QRIS payment (JPG, PNG, PDF, max 2MB)
                            </div>
                            @error('payment_proof')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label for="payment_method" class="form-label">Payment Method Used</label>
                            <select class="form-select @error('payment_method') is-invalid @enderror" 
                                    id="payment_method" name="payment_method" required>
                                <option value="">-- Select Payment Method --</option>
                                <option value="gopay">GoPay</option>
                                <option value="dana">DANA</option>
                                <option value="ovo">OVO</option>
                                <option value="shopeepay">ShopeePay</option>
                                <option value="linkaja">LinkAja</option>
                                <option value="other">Other</option>
                            </select>
                            @error('payment_method')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label for="transaction_id" class="form-label">Transaction ID (Optional)</label>
                            <input type="text" class="form-control @error('transaction_id') is-invalid @enderror" 
                                   id="transaction_id" name="transaction_id" 
                                   placeholder="Enter transaction ID if available">
                            @error('transaction_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="{{ route('homepage') }}" class="btn btn-secondary me-md-2">Cancel</a>
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-check-circle me-2"></i>Submit Payment Proof
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.bg-gradient-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.qr-container {
    border: 2px dashed #dee2e6;
    border-radius: 10px;
    padding: 2rem;
    background-color: #f8f9fa;
}

.qr-placeholder {
    color: #6c757d;
}

.payment-app {
    text-align: center;
    padding: 0.5rem;
    border-radius: 8px;
    background-color: #f8f9fa;
    transition: transform 0.2s;
}

.payment-app:hover {
    transform: translateY(-2px);
    background-color: #e9ecef;
}

.payment-app small {
    display: block;
    margin-top: 0.5rem;
    font-size: 0.8rem;
}

@media (max-width: 768px) {
    .payment-app {
        padding: 0.3rem;
    }
    
    .payment-app i {
        font-size: 1.5rem !important;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('qrisPaymentForm');
    const fileInput = document.getElementById('payment_proof');
    
    // File size validation
    fileInput.addEventListener('change', function() {
        const file = this.files[0];
        if (file) {
            const maxSize = 2 * 1024 * 1024; // 2MB
            if (file.size > maxSize) {
                alert('File size must be less than 2MB');
                this.value = '';
                return;
            }
            
            // Show file name
            const fileName = file.name;
            const fileInfo = document.createElement('small');
            fileInfo.className = 'text-success';
            fileInfo.innerHTML = `<i class="fas fa-check me-1"></i>Selected: ${fileName}`;
            
            // Remove previous file info
            const existingInfo = this.parentNode.querySelector('.text-success');
            if (existingInfo) {
                existingInfo.remove();
            }
            
            this.parentNode.appendChild(fileInfo);
        }
    });
    
    // Form submission
    form.addEventListener('submit', function(e) {
        const file = fileInput.files[0];
        if (!file) {
            e.preventDefault();
            alert('Please select a payment proof file');
            return;
        }
        
        // Show loading state
        const submitBtn = this.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Processing...';
        submitBtn.disabled = true;
        
        // Re-enable button after 3 seconds (in case of error)
        setTimeout(() => {
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        }, 3000);
    });
});
</script>
@endsection
