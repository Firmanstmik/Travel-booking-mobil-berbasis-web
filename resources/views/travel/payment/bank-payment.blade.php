<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>💳 Pembayaran via Bank - Atlas Transport</title>
    
    <!-- Preload critical fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        :root {
            /* Modern color palette */
            --primary: #0f172a;
            --primary-light: #1e293b;
            --secondary: #0ea5e9;
            --accent: #f59e0b;
            --success: #10b981;
            --danger: #ef4444;
            --warning: #f59e0b;
            
            /* Neutral colors */
            --white: #ffffff;
            --gray-50: #f8fafc;
            --gray-100: #f1f5f9;
            --gray-200: #e2e8f0;
            --gray-300: #cbd5e1;
            --gray-400: #94a3b8;
            --gray-500: #64748b;
            --gray-600: #475569;
            --gray-700: #334155;
            --gray-800: #1e293b;
            --gray-900: #0f172a;
            
            /* Glass morphism */
            --glass-bg: rgba(255, 255, 255, 0.1);
            --glass-border: rgba(255, 255, 255, 0.2);
            --glass-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37);
            
            /* Gradients */
            --gradient-primary: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --gradient-secondary: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            --gradient-success: linear-gradient(135deg, #10b981 0%, #059669 100%);
            --gradient-bank: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            
            /* Typography */
            --font-primary: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            --font-display: 'Playfair Display', serif;
            
            /* Spacing */
            --space-xs: 0.25rem;
            --space-sm: 0.5rem;
            --space-md: 1rem;
            --space-lg: 1.5rem;
            --space-xl: 2rem;
            --space-2xl: 3rem;
            --space-3xl: 4rem;
            
            /* Border radius */
            --radius-sm: 0.375rem;
            --radius-md: 0.5rem;
            --radius-lg: 0.75rem;
            --radius-xl: 1rem;
            --radius-2xl: 1.5rem;
            --radius-full: 9999px;
            
            /* Shadows */
            --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
            --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
            --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1);
            --shadow-xl: 0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1);
            --shadow-2xl: 0 25px 50px -12px rgb(0 0 0 / 0.25);
            
            /* Transitions */
            --transition-fast: 0.15s ease;
            --transition-base: 0.3s ease;
            --transition-slow: 0.5s ease;
        }
        
        /* Reset and base styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        html {
            scroll-behavior: smooth;
            font-size: 16px;
        }
        
        body {
            font-family: var(--font-primary);
            line-height: 1.6;
            color: var(--gray-800);
            background: var(--gray-50);
            overflow-x: hidden;
        }
        
        /* Enhanced Hero Section */
        .hero-section {
            background: var(--gradient-bank);
            padding: var(--space-3xl) 0;
            position: relative;
            overflow: hidden;
        }
        
        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url("data:image/svg+xml,%3Csvg width='80' height='80' viewBox='0 0 80 80' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.08'%3E%3Ccircle cx='40' cy='40' r='2'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E") repeat;
            opacity: 0.3;
            animation: float 20s ease-in-out infinite;
        }
        
        .hero-content {
            text-align: center;
            color: var(--white);
            position: relative;
            z-index: 3;
            max-width: 600px;
            margin: 0 auto;
        }
        
        .hero-title {
            font-family: var(--font-display);
            font-size: clamp(1.5rem, 4vw, 2.5rem);
            font-weight: 800;
            line-height: 1.2;
            margin-bottom: var(--space-lg);
            text-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
        }
        
        .hero-subtitle {
            font-size: 1.1rem;
            opacity: 0.95;
            margin-bottom: var(--space-xl);
        }
        
        /* Payment Form Styles */
        .payment-container {
            max-width: 900px;
            margin: 0 auto;
            padding: var(--space-3xl) var(--space-md);
        }
        
        .payment-card {
            background: var(--white);
            border-radius: var(--radius-2xl);
            box-shadow: var(--shadow-2xl);
            overflow: hidden;
            border: 1px solid var(--gray-200);
        }
        
        .payment-header {
            background: var(--gradient-bank);
            color: var(--white);
            padding: var(--space-2xl);
            text-align: center;
        }
        
        .payment-header h2 {
            font-family: var(--font-display);
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: var(--space-sm);
        }
        
        .payment-header p {
            opacity: 0.9;
            margin: 0;
        }
        
        .payment-body {
            padding: var(--space-3xl);
        }
        
        /* Form Styles */
        .form-section {
            margin-bottom: var(--space-3xl);
        }
        
        .section-title {
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--gray-900);
            margin-bottom: var(--space-lg);
            display: flex;
            align-items: center;
            gap: var(--space-sm);
        }
        
        .section-title i {
            color: var(--secondary);
            font-size: 1.1rem;
        }
        
        .form-floating {
            margin-bottom: var(--space-lg);
        }
        
        .form-floating > .form-control {
            border: 2px solid var(--gray-200);
            border-radius: var(--radius-lg);
            padding: 1rem 0.75rem;
            font-size: 1rem;
            transition: all var(--transition-base);
        }
        
        .form-floating > .form-control:focus {
            border-color: var(--secondary);
            box-shadow: 0 0 0 3px rgba(14, 165, 233, 0.1);
        }
        
        .form-floating > label {
            color: var(--gray-600);
            font-weight: 500;
        }
        
        .form-select {
            border: 2px solid var(--gray-200);
            border-radius: var(--radius-lg);
            padding: 1rem 0.75rem;
            font-size: 1rem;
            transition: all var(--transition-base);
        }
        
        .form-select:focus {
            border-color: var(--secondary);
            box-shadow: 0 0 0 3px rgba(14, 165, 233, 0.1);
        }
        
        /* File Upload Styles */
        .file-upload-area {
            border: 2px dashed var(--gray-300);
            border-radius: var(--radius-lg);
            padding: var(--space-2xl);
            text-align: center;
            transition: all var(--transition-base);
            cursor: pointer;
            background: var(--gray-50);
        }
        
        .file-upload-area:hover {
            border-color: var(--secondary);
            background: rgba(14, 165, 233, 0.05);
        }
        
        .file-upload-area.dragover {
            border-color: var(--secondary);
            background: rgba(14, 165, 233, 0.1);
        }
        
        .file-upload-icon {
            font-size: 2.5rem;
            color: var(--gray-400);
            margin-bottom: var(--space-md);
        }
        
        .file-upload-text {
            color: var(--gray-600);
            font-weight: 500;
            margin-bottom: var(--space-sm);
        }
        
        .file-upload-hint {
            color: var(--gray-500);
            font-size: 0.9rem;
        }
        
        /* Bank Selection */
        .bank-options {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: var(--space-md);
            margin-bottom: var(--space-lg);
        }
        
        .bank-option {
            border: 2px solid var(--gray-200);
            border-radius: var(--radius-lg);
            padding: var(--space-lg);
            text-align: center;
            cursor: pointer;
            transition: all var(--transition-base);
            background: var(--white);
        }
        
        .bank-option:hover {
            border-color: var(--secondary);
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }
        
        .bank-option.selected {
            border-color: var(--secondary);
            background: rgba(14, 165, 233, 0.05);
            box-shadow: var(--shadow-md);
        }
        
        .bank-logo {
            width: 60px;
            height: 60px;
            margin: 0 auto var(--space-md);
            background: var(--gray-100);
            border-radius: var(--radius-lg);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: var(--gray-600);
        }
        
        .bank-name {
            font-weight: 600;
            color: var(--gray-900);
            margin-bottom: var(--space-xs);
        }
        
        .bank-account {
            font-size: 0.9rem;
            color: var(--gray-600);
        }
        
        /* Buttons */
        .btn-primary {
            background: var(--gradient-bank);
            border: none;
            border-radius: var(--radius-lg);
            padding: var(--space-lg) var(--space-2xl);
            font-weight: 600;
            font-size: 1rem;
            transition: all var(--transition-base);
            box-shadow: var(--shadow-md);
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
            background: linear-gradient(135deg, #5a67d8 0%, #6b46c1 100%);
        }
        
        .btn-secondary {
            background: var(--gray-100);
            border: 2px solid var(--gray-300);
            color: var(--gray-700);
            border-radius: var(--radius-lg);
            padding: var(--space-lg) var(--space-2xl);
            font-weight: 600;
            font-size: 1rem;
            transition: all var(--transition-base);
        }
        
        .btn-secondary:hover {
            background: var(--gray-200);
            border-color: var(--gray-400);
            transform: translateY(-1px);
        }
        
        /* Alert Styles */
        .alert {
            border-radius: var(--radius-lg);
            border: none;
            padding: var(--space-lg);
            margin-bottom: var(--space-lg);
        }
        
        .alert-info {
            background: rgba(14, 165, 233, 0.1);
            color: var(--gray-800);
            border-left: 4px solid var(--secondary);
        }
        
        .alert-success {
            background: rgba(16, 185, 129, 0.1);
            color: var(--gray-800);
            border-left: 4px solid var(--success);
        }
        
        .alert-danger {
            background: rgba(239, 68, 68, 0.1);
            color: var(--gray-800);
            border-left: 4px solid var(--danger);
        }
        
        /* Summary Card */
        .summary-card {
            background: var(--gray-50);
            border-radius: var(--radius-lg);
            padding: var(--space-xl);
            margin-bottom: var(--space-xl);
            border: 1px solid var(--gray-200);
        }
        
        .summary-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: var(--space-sm) 0;
            border-bottom: 1px solid var(--gray-200);
        }
        
        .summary-item:last-child {
            border-bottom: none;
            font-weight: 700;
            font-size: 1.1rem;
            color: var(--gray-900);
        }
        
        .summary-label {
            color: var(--gray-600);
        }
        
        .summary-value {
            color: var(--gray-900);
            font-weight: 600;
        }
        
        /* Loading States */
        .loading {
            display: none;
            text-align: center;
            padding: var(--space-2xl);
        }
        
        .spinner {
            width: 40px;
            height: 40px;
            border: 3px solid var(--gray-200);
            border-top: 3px solid var(--secondary);
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: 0 auto var(--space-md);
        }
        
        /* Animations */
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-8px); }
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .fade-in {
            animation: fadeInUp 0.6s ease both;
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .payment-container {
                padding: var(--space-lg) var(--space-sm);
            }
            
            .payment-body {
                padding: var(--space-xl);
            }
            
            .bank-options {
                grid-template-columns: 1fr;
            }
            
            .hero-section {
                padding: var(--space-2xl) 0;
            }
        }
        
        @media (max-width: 480px) {
            .payment-body {
                padding: var(--space-lg);
            }
            
            .bank-option {
                padding: var(--space-md);
            }
        }
    </style>
</head>
<body>
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="hero-content">
                <h1 class="hero-title">💳 Pembayaran via Bank</h1>
                <p class="hero-subtitle">
                    Lakukan pembayaran dengan aman dan mudah melalui transfer bank
                </p>
            </div>
        </div>
    </section>

    <!-- Payment Form -->
    <div class="payment-container">
        <div class="payment-card fade-in">
            <div class="payment-header">
                <h2><i class="fas fa-university me-2"></i>Form Pembayaran Bank</h2>
                <p>Lengkapi data pembayaran Anda dengan benar</p>
            </div>
            
            <div class="payment-body">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <h6 class="alert-heading">
                            <i class="fas fa-exclamation-triangle me-2"></i>Terjadi Kesalahan
                        </h6>
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Booking Summary -->
                <div class="form-section">
                    <h3 class="section-title">
                        <i class="fas fa-receipt"></i>
                        Ringkasan Booking
                    </h3>
                    
                    <div class="summary-card">
                        <div class="summary-item">
                            <span class="summary-label">ID Booking:</span>
                            <span class="summary-value">#{{ $booking->id ?? 'TEMP' }}</span>
                        </div>
                        <div class="summary-item">
                            <span class="summary-label">Nama Pemesan:</span>
                            <span class="summary-value">{{ $booking->customer_name ?? 'Belum diisi' }}</span>
                        </div>
                        <div class="summary-item">
                            <span class="summary-label">Rute:</span>
                            <span class="summary-value">{{ $booking->departure_city ?? 'Lombok' }} → {{ $booking->destination_city ?? 'Lombok' }}</span>
                        </div>
                        <div class="summary-item">
                            <span class="summary-label">Tanggal:</span>
                            <span class="summary-value">{{ isset($booking->departure_date) ? \Carbon\Carbon::parse($booking->departure_date)->format('d M Y') : date('d M Y') }}</span>
                        </div>
                        <div class="summary-item">
                            <span class="summary-label">Total Pembayaran:</span>
                            <span class="summary-value text-success">Rp {{ number_format($booking->total_price ?? 500000, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>

                <form action="{{ route('travel.payment.store', $booking->id ?? 'temp') }}" method="POST" enctype="multipart/form-data" id="paymentForm">
                    @csrf
                    
                    <!-- Customer Information -->
                    <div class="form-section">
                        <h3 class="section-title">
                            <i class="fas fa-user"></i>
                            Data Pemesan
                        </h3>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control @error('customer_name') is-invalid @enderror" 
                                           id="customer_name" name="customer_name" 
                                           value="{{ old('customer_name', $booking->customer_name ?? '') }}" 
                                           placeholder="Nama Lengkap" required>
                                    <label for="customer_name">Nama Lengkap <span class="text-danger">*</span></label>
                                    @error('customer_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="email" class="form-control @error('customer_email') is-invalid @enderror" 
                                           id="customer_email" name="customer_email" 
                                           value="{{ old('customer_email', $booking->customer_email ?? '') }}" 
                                           placeholder="Email" required>
                                    <label for="customer_email">Email <span class="text-danger">*</span></label>
                                    @error('customer_email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="tel" class="form-control @error('customer_phone') is-invalid @enderror" 
                                           id="customer_phone" name="customer_phone" 
                                           value="{{ old('customer_phone', $booking->customer_phone ?? '') }}" 
                                           placeholder="Nomor Telepon" required>
                                    <label for="customer_phone">Nomor Telepon <span class="text-danger">*</span></label>
                                    @error('customer_phone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control @error('account_number') is-invalid @enderror" 
                                           id="account_number" name="account_number" 
                                           value="{{ old('account_number') }}" 
                                           placeholder="Nomor Rekening Pengirim">
                                    <label for="account_number">Nomor Rekening Pengirim</label>
                                    @error('account_number')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Bank Selection -->
                    <div class="form-section">
                        <h3 class="section-title">
                            <i class="fas fa-university"></i>
                            Pilihan Bank
                        </h3>
                        
                        <div class="bank-options">
                            <div class="bank-option" data-bank="BRI">
                                <div class="bank-logo">
                                    <i class="fas fa-university"></i>
                                </div>
                                <div class="bank-name">BRI</div>
                                <div class="bank-account">1234567890</div>
                            </div>
                            <div class="bank-option" data-bank="BNI">
                                <div class="bank-logo">
                                    <i class="fas fa-university"></i>
                                </div>
                                <div class="bank-name">BNI</div>
                                <div class="bank-account">0987654321</div>
                            </div>
                            <div class="bank-option" data-bank="Mandiri">
                                <div class="bank-logo">
                                    <i class="fas fa-university"></i>
                                </div>
                                <div class="bank-name">Mandiri</div>
                                <div class="bank-account">1122334455</div>
                            </div>
                            <div class="bank-option" data-bank="BCA">
                                <div class="bank-logo">
                                    <i class="fas fa-university"></i>
                                </div>
                                <div class="bank-name">BCA</div>
                                <div class="bank-account">5566778899</div>
                            </div>
                            <div class="bank-option" data-bank="QRIS">
                                <div class="bank-logo">
                                    <i class="fas fa-qrcode"></i>
                                </div>
                                <div class="bank-name">QRIS</div>
                                <div class="bank-account">GoPay, DANA, OVO</div>
                            </div>
                        </div>
                        
                        <input type="hidden" id="selected_bank" name="bank_name" value="{{ old('bank_name') }}" required>
                        @error('bank_name')
                            <div class="text-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Payment Amount -->
                    <div class="form-section">
                        <h3 class="section-title">
                            <i class="fas fa-money-bill-wave"></i>
                            Jumlah Pembayaran
                        </h3>
                        
                        <div class="form-floating">
                            <input type="number" class="form-control @error('amount') is-invalid @enderror" 
                                   id="amount" name="amount" 
                                   value="{{ old('amount', $booking->total_price ?? 500000) }}" 
                                   min="0" step="1000" required>
                            <label for="amount">Jumlah Pembayaran (Rp) <span class="text-danger">*</span></label>
                            @error('amount')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Payment Proof Upload -->
                    <div class="form-section">
                        <h3 class="section-title">
                            <i class="fas fa-upload"></i>
                            Upload Bukti Pembayaran
                        </h3>
                        
                        <div class="file-upload-area" id="fileUploadArea">
                            <div class="file-upload-icon">
                                <i class="fas fa-cloud-upload-alt"></i>
                            </div>
                            <div class="file-upload-text">Klik atau drag & drop file bukti pembayaran</div>
                            <div class="file-upload-hint">Format: JPG, PNG, PDF. Maksimal 2MB</div>
                            <input type="file" class="form-control @error('payment_proof') is-invalid @enderror" 
                                   id="payment_proof" name="payment_proof" 
                                   accept="image/*,.pdf" required style="display: none;">
                            @error('payment_proof')
                                <div class="text-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Payment Instructions -->
                    <div class="alert alert-info">
                        <h6 class="alert-heading">
                            <i class="fas fa-info-circle me-2"></i>Instruksi Pembayaran
                        </h6>
                        <ol class="mb-0">
                            <li>Lakukan transfer ke rekening bank yang dipilih atau scan QRIS untuk e-wallet</li>
                            <li>Upload bukti transfer atau screenshot pembayaran QRIS</li>
                            <li>Admin akan memverifikasi pembayaran Anda</li>
                            <li>Status booking akan diupdate setelah pembayaran dikonfirmasi</li>
                        </ol>
                    </div>

                    <!-- Submit Button -->
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="{{ url()->previous() }}" class="btn btn-secondary me-md-2">
                            <i class="fas fa-arrow-left me-2"></i>Kembali
                        </a>
                        <button type="submit" class="btn btn-primary" id="submitBtn">
                            <i class="fas fa-credit-card me-2"></i>Kirim Pembayaran
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Loading Overlay -->
    <div class="loading" id="loadingOverlay">
        <div class="spinner"></div>
        <p>Mengirim pembayaran...</p>
    </div>

    <!-- Toast Notification -->
    <div class="toast-container position-fixed top-0 end-0 p-3">
        <div id="successToast" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="toast-header bg-success text-white">
                <i class="fas fa-check-circle me-2"></i>
                <strong class="me-auto">Berhasil!</strong>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
            <div class="toast-body">
                Pembayaran berhasil dikirim! Menunggu konfirmasi admin.
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Bank selection
            const bankOptions = document.querySelectorAll('.bank-option');
            const selectedBankInput = document.getElementById('selected_bank');
            
            bankOptions.forEach(option => {
                option.addEventListener('click', function() {
                    // Remove selected class from all options
                    bankOptions.forEach(opt => opt.classList.remove('selected'));
                    
                    // Add selected class to clicked option
                    this.classList.add('selected');
                    
                    // Set hidden input value
                    selectedBankInput.value = this.dataset.bank;
                });
            });
            
            // File upload handling
            const fileUploadArea = document.getElementById('fileUploadArea');
            const fileInput = document.getElementById('payment_proof');
            
            fileUploadArea.addEventListener('click', function() {
                fileInput.click();
            });
            
            fileUploadArea.addEventListener('dragover', function(e) {
                e.preventDefault();
                this.classList.add('dragover');
            });
            
            fileUploadArea.addEventListener('dragleave', function(e) {
                e.preventDefault();
                this.classList.remove('dragover');
            });
            
            fileUploadArea.addEventListener('drop', function(e) {
                e.preventDefault();
                this.classList.remove('dragover');
                
                const files = e.dataTransfer.files;
                if (files.length > 0) {
                    fileInput.files = files;
                    updateFileDisplay(files[0]);
                }
            });
            
            fileInput.addEventListener('change', function() {
                if (this.files.length > 0) {
                    updateFileDisplay(this.files[0]);
                }
            });
            
            function updateFileDisplay(file) {
                const maxSize = 2 * 1024 * 1024; // 2MB
                const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'application/pdf'];
                
                if (file.size > maxSize) {
                    alert('File terlalu besar. Maksimal 2MB.');
                    fileInput.value = '';
                    return;
                }
                
                if (!allowedTypes.includes(file.type)) {
                    alert('Format file tidak didukung. Gunakan JPG, PNG, atau PDF.');
                    fileInput.value = '';
                    return;
                }
                
                // Update display
                const icon = fileUploadArea.querySelector('.file-upload-icon i');
                const text = fileUploadArea.querySelector('.file-upload-text');
                
                icon.className = 'fas fa-check-circle';
                icon.style.color = 'var(--success)';
                text.textContent = `File dipilih: ${file.name}`;
                text.style.color = 'var(--success)';
            }
            
            // Form submission
            const form = document.getElementById('paymentForm');
            const submitBtn = document.getElementById('submitBtn');
            const loadingOverlay = document.getElementById('loadingOverlay');
            
            form.addEventListener('submit', function(e) {
                // Validate bank selection
                if (!selectedBankInput.value) {
                    e.preventDefault();
                    alert('Pilih bank terlebih dahulu.');
                    return;
                }
                
                // Validate file upload
                if (!fileInput.files.length) {
                    e.preventDefault();
                    alert('Upload bukti pembayaran terlebih dahulu.');
                    return;
                }
                
                // Show loading
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Mengirim...';
                loadingOverlay.style.display = 'block';
                
                // Show success toast after a short delay
                setTimeout(() => {
                    const toast = new bootstrap.Toast(document.getElementById('successToast'));
                    toast.show();
                }, 1000);
            });
            
            // Auto-fill amount
            const amountInput = document.getElementById('amount');
            if (!amountInput.value) {
                amountInput.value = {{ $booking->total_price ?? 500000 }};
            }
        });
    </script>
</body>
</html>
