<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Berhasil - <?php echo e($booking->order_id); ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        html {
            overflow-y: scroll;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background-color: #667eea;
            color: #1a202c;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            position: relative;
            overflow-x: hidden;
        }
        
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('<?php echo e(asset('front/assets/media/success/Sade-Rembitan.jpg')); ?>') no-repeat center/cover;
            background-attachment: fixed;
            background-position: center;
            background-size: cover;
            filter: blur(8px);
            z-index: -1;
            pointer-events: none;
        }
        
        .success-container {
            max-width: 800px;
            width: 100%;
            background: white;
            border-radius: 2rem;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            overflow: hidden;
            position: relative;
            z-index: 1;
        }
        
        .success-header {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
            padding: 3rem 2.5rem;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .success-header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            border-radius: 50%;
        }
        
        .success-header-content {
            position: relative;
            z-index: 1;
        }
        
        .success-header-top {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 2rem;
            margin-bottom: 1.5rem;
        }
        
        .success-logo {
            width: 200px;
            height: auto;
            filter: drop-shadow(0 4px 12px rgba(0,0,0,0.2));
            background: rgba(255,255,255,0.95);
            padding: 1rem;
            border-radius: 1.25rem;
        }
        
        .success-icon {
            width: 100px;
            height: 100px;
            background: rgba(255,255,255,0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            animation: pulse 2s infinite;
            flex-shrink: 0;
        }
        
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }
        
        .success-header h1 {
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
            font-weight: 700;
            position: relative;
            z-index: 1;
        }
        
        .success-header p {
            font-size: 1.2rem;
            opacity: 0.95;
            position: relative;
            z-index: 1;
        }
        
        .success-content {
            padding: 3rem 2.5rem;
        }
        
        .booking-info {
            background: linear-gradient(135deg, #f9fafb 0%, #ffffff 100%);
            padding: 2rem;
            border-radius: 1.5rem;
            margin-bottom: 2rem;
            border: 1px solid #e5e7eb;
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
            font-weight: 600;
            font-size: 0.95rem;
        }
        
        .info-value {
            color: #1e293b;
            font-weight: 700;
            font-size: 1rem;
        }
        
        .payment-section {
            background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
            padding: 2rem;
            border-radius: 1.5rem;
            margin-bottom: 2rem;
            border: 2px solid #f59e0b;
        }
        
        .payment-section h2 {
            font-size: 1.5rem;
            margin-bottom: 1.5rem;
            color: #92400e;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .account-details {
            background: white;
            padding: 1.5rem;
            border-radius: 1rem;
            margin-bottom: 1.5rem;
        }
        
        .account-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 0;
            border-bottom: 1px solid #f3f4f6;
        }
        
        .account-item:last-child {
            border-bottom: none;
        }
        
        .copy-btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 0.5rem 1.5rem;
            border-radius: 0.75rem;
            cursor: pointer;
            font-weight: 600;
            font-size: 0.875rem;
            transition: all 0.3s;
        }
        
        .copy-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
        }
        
        .action-buttons {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
            margin-top: 2rem;
        }
        
        .instruction-box {
            background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
            border-left: 5px solid #0ea5e9;
            padding: 1.5rem;
            border-radius: 1rem;
            margin-top: 2rem;
            margin-bottom: 2rem;
        }
        
        .instruction-box h3 {
            color: #0369a1;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-size: 1.1rem;
            font-weight: 700;
        }
        
        .instruction-box p {
            color: #0c4a6e;
            line-height: 1.8;
            font-size: 0.95rem;
            margin: 0.5rem 0;
        }
        
        .instruction-box ul {
            color: #0c4a6e;
            margin-left: 1.5rem;
            margin-top: 0.75rem;
        }
        
        .instruction-box li {
            margin-bottom: 0.5rem;
            line-height: 1.6;
        }

        @media print {
            .instruction-box {
                display: none !important;
            }
        }
        
        .btn {
            padding: 1.25rem 2rem;
            border: none;
            border-radius: 1rem;
            font-size: 1.05rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
            text-decoration: none;
        }
        
        .btn-download {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        .btn-download:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 40px rgba(102, 126, 234, 0.4);
        }
        
        .btn-whatsapp {
            background: linear-gradient(135deg, #25D366 0%, #128C7E 100%);
            color: white;
        }
        
        .btn-whatsapp:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 40px rgba(37, 211, 102, 0.4);
        }
        
        /* Print Styles - Hanya tampilkan detail booking */
        @media print {
            body {
                background: white;
            }
            
            .success-container {
                box-shadow: none;
                max-width: 100%;
            }
            
            .success-header {
                background: white;
                color: #1a202c;
                border: 2px solid #667eea;
            }
            
            .success-header::before {
                display: none;
            }
            
            .success-icon {
                background: #667eea;
                color: white;
            }
            
            /* Sembunyikan informasi pembayaran saat print */
            .payment-section {
                display: none !important;
            }
            
            /* Sembunyikan action buttons saat print */
            .action-buttons {
                display: none !important;
            }
            
            /* Tampilkan hanya booking info */
            .booking-info {
                page-break-inside: avoid;
            }
            
            /* Tampilkan instruction saat print */
            .instruction-box {
                background: white;
                border-left: 3px solid #0369a1;
                page-break-inside: avoid;
                margin-top: 1.5rem;
                margin-bottom: 1.5rem;
            }
            
            .instruction-box h3 {
                color: #0369a1;
                font-size: 1rem;
            }
            
            .instruction-box p {
                color: #0c4a6e;
                font-size: 0.9rem;
            }
            
            .instruction-box li {
                font-size: 0.9rem;
            }
            
            /* Hide logo saat print jika terlalu besar */
            .booking-header-logo {
                max-width: 100px;
            }
            
            /* Logo Atlas Transport tetap tampil */
            .success-logo {
                width: 150px;
                background: white;
                padding: 0.75rem;
            }
            
            .success-header-top {
                gap: 1.5rem;
            }
        }
        
        /* Mobile Responsive */
        @media (max-width: 480px) {
            body {
                padding: 0.5rem;
                padding-top: 0.5rem;
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
                background-color: transparent;
            }
            
            body::before {
                background-attachment: fixed;
            }
            
            .success-container {
                border-radius: 1rem;
                max-width: 95%;
                width: 95%;
                height: auto;
                max-height: 95vh;
                overflow: hidden;
                box-shadow: 0 10px 40px rgba(0,0,0,0.4);
                transform: scale(0.95);
            }
            
            .success-header {
                padding: 0.6rem 0.5rem;
                background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            }
            
            .success-header::before {
                display: none;
            }
            
            .success-header-top {
                gap: 0.3rem;
                margin-bottom: 0.3rem;
            }
            
            .success-logo {
                width: 60px;
                padding: 0.2rem;
            }
            
            .success-icon {
                width: 45px;
                height: 45px;
                font-size: 1.2rem;
            }
            
            .success-header h1 {
                font-size: 1rem;
                margin-bottom: 0.05rem;
                font-weight: 700;
            }
            
            .success-header p {
                font-size: 0.7rem;
                margin: 0;
            }
            
            .success-content {
                padding: 0.6rem;
                max-height: calc(100vh - 150px);
                overflow-y: auto;
            }
            
            .booking-info {
                padding: 0.5rem;
                margin-bottom: 0.4rem;
                border-radius: 0.5rem;
                border: 1px solid #e5e7eb;
                background: #fafafa;
            }
            
            .booking-info h2 {
                font-size: 0.85rem;
                margin-bottom: 0.4rem;
                display: flex;
                align-items: center;
                gap: 0.3rem;
            }
            
            .booking-info h2 i {
                font-size: 0.8rem;
            }
            
            .info-item {
                padding: 0.25rem 0;
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 0.5rem;
                align-items: center;
                border-bottom: 1px solid #f0f0f0;
            }
            
            .info-item:last-child {
                border-bottom: none;
            }
            
            .info-label {
                font-size: 0.65rem;
                color: #666;
                font-weight: 600;
            }
            
            .info-value {
                font-size: 0.7rem;
                font-weight: 600;
                text-align: right;
            }
            
            .payment-section {
                display: none;
            }
            
            .instruction-box {
                display: none;
            }
            
            .action-buttons {
                display: flex;
                flex-direction: column;
                gap: 0.4rem;
                margin-top: 0.4rem;
            }
            
            .btn {
                padding: 0.6rem 0.8rem;
                font-size: 0.7rem;
                border-radius: 0.5rem;
                gap: 0.2rem;
                line-height: 1;
            }
            
            .btn i {
                font-size: 0.7rem;
            }
        }
        
        /* Tablet: Show full details */
        @media (min-width: 481px) and (max-width: 768px) {
            body {
                padding: 0.75rem;
                padding-top: 1rem;
            }
            
            .success-container {
                max-width: 100%;
                border-radius: 1.25rem;
            }
            
            .success-header {
                padding: 1.25rem 1rem;
            }
            
            .success-header-top {
                gap: 0.75rem;
                margin-bottom: 0.75rem;
            }
            
            .success-logo {
                width: 100px;
                padding: 0.5rem;
            }
            
            .success-icon {
                width: 65px;
                height: 65px;
                font-size: 1.8rem;
            }
            
            .success-header h1 {
                font-size: 1.5rem;
                margin-bottom: 0.25rem;
            }
            
            .success-header p {
                font-size: 0.9rem;
            }
            
            .success-content {
                padding: 1.25rem 1rem;
            }
            
            .booking-info {
                padding: 1rem;
                margin-bottom: 1rem;
            }
            
            .booking-info h2 {
                font-size: 1.1rem;
                margin-bottom: 0.75rem;
            }
            
            .info-item {
                padding: 0.5rem 0;
            }
            
            .info-label {
                font-size: 0.85rem;
            }
            
            .info-value {
                font-size: 0.9rem;
            }
            
            .payment-section {
                padding: 1.25rem 1rem;
                margin-bottom: 1.25rem;
            }
            
            .payment-section h2 {
                font-size: 1.15rem;
                margin-bottom: 1rem;
            }
            
            .account-item {
                padding: 0.6rem 0;
            }
            
            .copy-btn {
                padding: 0.4rem 1rem;
                font-size: 0.8rem;
            }
            
            .instruction-box {
                padding: 1rem;
                margin: 1rem 0;
            }
            
            .instruction-box h3 {
                font-size: 0.95rem;
                margin-bottom: 0.5rem;
            }
            
            .instruction-box p {
                font-size: 0.8rem;
            }
            
            .instruction-box li {
                font-size: 0.8rem;
            }
            
            .action-buttons {
                grid-template-columns: 1fr 1fr;
                gap: 1rem;
                margin-top: 1.25rem;
            }
            
            .btn {
                padding: 1rem 1.5rem;
                font-size: 0.9rem;
            }
        }
    </style>
</head>
<body>
    <div class="success-container">
        <div class="success-header">
            <div class="success-header-content">
                <div class="success-header-top">
                    <img src="<?php echo e(asset('front/assets/media/user/Logo_Atlas_Transport.png')); ?>" alt="Atlas Transport" class="success-logo">
                    <div class="success-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                </div>
                <h1>Booking Berhasil!</h1>
                <p>Terima kasih telah memesan layanan kami</p>
            </div>
        </div>
        
        <div class="success-content">
            <div class="booking-info">
                <h2 style="margin-bottom: 1.5rem; font-size: 1.5rem; color: #111827; display: flex; align-items: center; gap: 1rem;">
                    <i class="fas fa-receipt"></i> Detail Booking
                </h2>
                
                <div class="info-item">
                    <span class="info-label">Order ID</span>
                    <span class="info-value"><?php echo e($booking->order_id); ?></span>
                </div>
                
                <div class="info-item">
                    <span class="info-label">Nama Customer</span>
                    <span class="info-value"><?php echo e($booking->customer_name); ?></span>
                </div>
                
                <div class="info-item">
                    <span class="info-label">No. Telepon</span>
                    <span class="info-value"><?php echo e($booking->customer_phone); ?></span>
                </div>
                
                <div class="info-item">
                    <span class="info-label">Kendaraan</span>
                    <span class="info-value"><?php echo e($booking->car->brand); ?> <?php echo e($booking->car->model); ?></span>
                </div>
                
                <div class="info-item">
                    <span class="info-label">Lokasi Jemput</span>
                    <span class="info-value"><?php echo e($booking->pickup_location); ?></span>
                </div>
                
                <div class="info-item">
                    <span class="info-label">Paket Booking</span>
                    <span class="info-value"><?php echo e($booking->package_type_label); ?></span>
                </div>
                
                <div class="info-item">
                    <span class="info-label">Harga</span>
                    <span class="info-value" style="color: #10b981; font-size: 1.2rem;"><?php echo e($booking->formatted_total_price); ?></span>
                </div>
                
                <div class="info-item">
                    <span class="info-label">Tanggal Jemput</span>
                    <span class="info-value"><?php echo e($booking->formatted_pickup_date); ?> - <?php echo e($booking->pickup_time); ?></span>
                </div>
                
                <div class="info-item">
                    <span class="info-label">Tanggal Berakhir/Selesai</span>
                    <span class="info-value"><?php echo e($booking->formatted_end_datetime); ?></span>
                </div>
            </div>
            
            <?php if($booking->payment_method !== 'cash'): ?>
            <div class="payment-section">
                <h2>
                    <i class="fas fa-money-check-alt"></i> Informasi Pembayaran
                </h2>
                
                <div class="account-details">
                    <?php if($booking->payment_method === 'transfer'): ?>
                        <h3 style="margin-bottom: 1rem; color: #92400e; font-size: 1.1rem; display: flex; align-items: center; gap: 0.5rem;">
                            <i class="fas fa-university"></i> Transfer Bank BRI
                        </h3>
                        <div class="account-item">
                            <div>
                                <div style="font-size: 0.875rem; color: #6b7280; margin-bottom: 0.25rem;">No. Rekening</div>
                                <div style="font-size: 1.25rem; font-weight: 700; color: #1e293b;">019101091881503</div>
                            </div>
                            <button class="copy-btn" onclick="copyToClipboard('019101091881503')">
                                <i class="fas fa-copy"></i> Salin
                            </button>
                        </div>
                        <div class="account-item">
                            <div>
                                <div style="font-size: 0.875rem; color: #6b7280; margin-bottom: 0.25rem;">Pemilik</div>
                                <div style="font-size: 1rem; font-weight: 600; color: #1e293b;">Atlas Transport</div>
                            </div>
                        </div>
                        <div style="margin-top: 1.5rem; padding: 1rem; background: rgba(16, 185, 129, 0.1); border-radius: 0.75rem;">
                            <a href="https://m.brimo.my.id/?params=BRI-019101091881503" target="_blank" class="btn" style="width: 100%; background: #10b981;">
                                <i class="fas fa-external-link-alt"></i> Buka Aplikasi BRI
                            </a>
                        </div>
                    <?php elseif($booking->payment_method === 'ewallet'): ?>
                        <h3 style="margin-bottom: 1rem; color: #92400e; font-size: 1.1rem; display: flex; align-items: center; gap: 0.5rem;">
                            <i class="fas fa-mobile-alt"></i> E-Wallet (DANA/GoPay)
                        </h3>
                        <div class="account-item">
                            <div>
                                <div style="font-size: 0.875rem; color: #6b7280; margin-bottom: 0.25rem;">No. Telepon</div>
                                <div style="font-size: 1.25rem; font-weight: 700; color: #1e293b;">+62 877-7832-7975</div>
                            </div>
                            <button class="copy-btn" onclick="copyToClipboard('+6287778327975')">
                                <i class="fas fa-copy"></i> Salin
                            </button>
                        </div>
                        <div class="account-item">
                            <div>
                                <div style="font-size: 0.875rem; color: #6b7280; margin-bottom: 0.25rem;">Pemilik</div>
                                <div style="font-size: 1rem; font-weight: 600; color: #1e293b;">Atlas Transport</div>
                            </div>
                        </div>
                        <div style="margin-top: 1.5rem; padding: 1rem; background: rgba(16, 185, 129, 0.1); border-radius: 0.75rem; display: grid; gap: 0.75rem;">
                            <a href="https://link.dana.id/qr/2g1mqg8" target="_blank" class="btn" style="width: 100%; background: #10b981;">
                                <i class="fas fa-external-link-alt"></i> Buka Aplikasi DANA
                            </a>
                            <a href="https://gopay.com/app/request-payment/?phone=6287778327975" target="_blank" class="btn" style="width: 100%; background: #00AAEE;">
                                <i class="fas fa-external-link-alt"></i> Buka Aplikasi GoPay
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endif; ?>
            
            <div class="instruction-box">
                <h3>
                    <i class="fas fa-info-circle"></i> Langkah Selanjutnya
                </h3>
                <p>Untuk melanjutkan proses booking dan penugasan driver, harap lakukan hal berikut:</p>
                <ul>
                    <li>✓ Download bukti booking (gunakan tombol di bawah)</li>
                    <li>✓ Screenshot/foto bukti pembayaran Anda</li>
                    <li>✓ Kirim kedua file tersebut ke WhatsApp admin di nomor <strong>+62 877-7832-7975</strong></li>
                    <li>✓ Admin akan segera memproses dan menugaskan driver untuk Anda</li>
                </ul>
                <p style="margin-top: 1rem; font-weight: 600; color: #0369a1;">
                    📱 Hubungi admin: <strong>+62 877-7832-7975</strong>
                </p>
            </div>
            
            <div class="action-buttons">
                <button class="btn btn-download" onclick="downloadReceipt()">
                    <i class="fas fa-download"></i> Download Bukti Booking
                </button>
                
                <div class="btn btn-whatsapp" style="gap: 1rem;">
                    <i class="fab fa-whatsapp"></i>
                    <span>Pilih Bahasa Konfirmasi</span>
                    <div style="display: flex; gap: 0.5rem;">
                        <a href="https://wa.me/6287778327975?text=<?php echo e(urlencode('Halo, saya sudah booking dengan Order ID: ' . $booking->order_id . '. Mohon konfirmasi booking saya.')); ?>" target="_blank" class="btn" style="background: rgba(255,255,255,0.15); padding: 0.75rem 1.5rem; border-radius: 999px; font-size: 0.9rem; font-weight: 600;">
                            🇮🇩 Indonesia
                        </a>
                        <a href="https://wa.me/6287778327975?text=<?php echo e(urlencode('Hello, I have completed a booking with Order ID: ' . $booking->order_id . '. Please confirm my booking.')); ?>" target="_blank" class="btn" style="background: rgba(255,255,255,0.15); padding: 0.75rem 1.5rem; border-radius: 999px; font-size: 0.9rem; font-weight: 600;">
                            🇬🇧 English
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        function copyToClipboard(text) {
            navigator.clipboard.writeText(text).then(function() {
                alert('Tersalin: ' + text);
            }, function() {
                alert('Gagal menyalin. Silakan salin manual: ' + text);
            });
        }
        
        function downloadReceipt() {
            window.print();
        }
    </script>
</body>
</html>
<?php /**PATH D:\PROJECT KKN\laravel-travel\resources\views/front/rental/booking-success.blade.php ENDPATH**/ ?>