<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran - {{ $booking->car->brand }} {{ $booking->car->model }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #e8ecf0 100%);
            min-height: 100vh;
            padding: 2rem 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .payment-container {
            max-width: 600px;
            width: 100%;
        }
        
        .payment-card {
            background: white;
            border-radius: 1.5rem;
            padding: 3rem;
            box-shadow: 0 20px 60px rgba(0,0,0,0.2);
        }
        
        .payment-header {
            text-align: center;
            margin-bottom: 2.5rem;
        }
        
        .payment-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #25D366 0%, #128C7E 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            box-shadow: 0 8px 24px rgba(37, 211, 102, 0.3);
        }
        
        .payment-icon i {
            font-size: 2.5rem;
            color: white;
        }
        
        .payment-header h1 {
            font-size: 2rem;
            color: #111827;
            margin-bottom: 0.5rem;
        }
        
        .payment-info {
            background: #f8f9fa;
            padding: 2rem;
            border-radius: 1rem;
            margin-bottom: 2rem;
        }
        
        .info-item {
            display: flex;
            justify-content: space-between;
            padding: 1rem 0;
            border-bottom: 1px solid #e5e7eb;
        }
        
        .info-item:last-child {
            border-bottom: none;
        }
        
        .info-label {
            color: #64748b;
            font-weight: 500;
        }
        
        .info-value {
            color: #111827;
            font-weight: 600;
            font-size: 1.1rem;
        }
        
        .account-details {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 2rem;
            border-radius: 1rem;
            margin-bottom: 2rem;
            text-align: center;
        }
        
        .account-details h3 {
            font-size: 1.25rem;
            margin-bottom: 1rem;
            opacity: 0.9;
        }
        
        .account-number {
            font-size: 2rem;
            font-weight: 700;
            letter-spacing: 2px;
            margin: 1rem 0;
            background: rgba(255,255,255,0.1);
            padding: 1rem;
            border-radius: 0.5rem;
            display: inline-block;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .account-number:hover {
            background: rgba(255,255,255,0.2);
            transform: scale(1.05);
        }
        
        .copy-btn {
            background: rgba(255,255,255,0.2);
            border: none;
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
            cursor: pointer;
            margin-left: 0.5rem;
            transition: all 0.3s;
        }
        
        .copy-btn:hover {
            background: rgba(255,255,255,0.3);
        }
        
        .btn-proceed {
            width: 100%;
            padding: 1.25rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 1rem;
            font-size: 1.1rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .btn-proceed:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 40px rgba(102, 126, 234, 0.4);
        }
        
        .fallback-message {
            background: #fff9db;
            border: 1px solid #fbbf24;
            padding: 1.5rem;
            border-radius: 1rem;
            margin-top: 2rem;
            color: #92400e;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="payment-container">
        <div class="payment-card">
            <div class="payment-header">
                <div class="payment-icon">
                    <i class="fab fa-cc-visa"></i>
                </div>
                <h1>Lanjutkan Pembayaran</h1>
                <p style="color: #64748b;">Transfer ke rekening kami untuk melanjutkan booking</p>
            </div>
            
            <div class="payment-info">
                <div class="info-item">
                    <span class="info-label">No. Booking</span>
                    <span class="info-value">#{{ str_pad($booking->id, 8, '0', STR_PAD_LEFT) }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Total Pembayaran</span>
                    <span class="info-value" style="color: #667eea;">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span>
                </div>
            </div>
            
            @if($config)
            <div class="account-details">
                <h3>
                    <i class="fas fa-{{ $booking->payment_method === 'transfer' ? 'university' : 'mobile-alt' }}"></i> 
                    Rekening Pembayaran
                </h3>
                <div style="margin: 1rem 0;">
                    <div style="font-size: 1.1rem; opacity: 0.9;">
                        {{ $booking->payment_method === 'transfer' ? $config['bank_name'] : $config['provider'] }}
                    </div>
                    <div class="account-number" id="account-number" onclick="copyToClipboard()">
                        {{ $config['account_number'] }}
                        <button class="copy-btn" onclick="copyToClipboard(event)">
                            <i class="fas fa-copy"></i>
                        </button>
                    </div>
                    <div style="font-size: 0.95rem; opacity: 0.8;">
                        {{ $config['account_holder'] ?? $config['account_name'] }}
                    </div>
                </div>
            </div>
            
            <form method="POST" action="{{ route('rental.booking.payment.redirect') }}">
                @csrf
                <input type="hidden" name="booking_id" value="{{ $booking->id }}">
                
                <button type="submit" class="btn-proceed">
                    <i class="fas fa-mobile-alt"></i>
                    @if($booking->payment_method === 'transfer')
                        Buka Aplikasi BCA
                    @else
                        Buka Aplikasi DANA/GoPay
                    @endif
                </button>
            </form>
            @endif
            
            <div class="fallback-message">
                <p><i class="fas fa-info-circle"></i> Jika aplikasi tidak terbuka, transfer manual ke rekening di atas lalu konfirmasi ke admin via WhatsApp</p>
            </div>
        </div>
    </div>
    
    <script>
        function copyToClipboard(event) {
            if (event) {
                event.stopPropagation();
            }
            
            const accountNumber = '{{ $config['account_number'] ?? '' }}';
            
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(accountNumber).then(() => {
                    showNotification('Nomor rekening berhasil disalin!');
                }).catch(() => {
                    copyFallback(accountNumber);
                });
            } else {
                copyFallback(accountNumber);
            }
        }
        
        function copyFallback(text) {
            const textarea = document.createElement('textarea');
            textarea.value = text;
            textarea.style.position = 'fixed';
            textarea.style.opacity = '0';
            document.body.appendChild(textarea);
            textarea.select();
            document.execCommand('copy');
            document.body.removeChild(textarea);
            showNotification('Nomor rekening berhasil disalin!');
        }
        
        function showNotification(message) {
            const notification = document.createElement('div');
            notification.textContent = message;
            notification.style.cssText = `
                position: fixed;
                top: 20px;
                right: 20px;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                color: white;
                padding: 1rem 2rem;
                border-radius: 1rem;
                box-shadow: 0 8px 24px rgba(0,0,0,0.3);
                z-index: 1000;
                font-weight: 600;
            `;
            document.body.appendChild(notification);
            
            setTimeout(() => {
                notification.style.opacity = '0';
                notification.style.transition = 'opacity 0.3s';
                setTimeout(() => notification.remove(), 300);
            }, 3000);
        }
    </script>
</body>
</html>

