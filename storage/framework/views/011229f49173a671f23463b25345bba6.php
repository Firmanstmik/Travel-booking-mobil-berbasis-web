<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atlas Transport - About Section</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            line-height: 1.6;
            color: #2d3748;
        }

        .about {
            position: relative;
            min-height: 100vh;
            display: flex;
            align-items: center;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            overflow: hidden;
             padding: 60px 20px; /* Tambahin padding biar isi nggak nempel */
        }

        .about::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: 
                radial-gradient(circle at 20% 80%, rgba(120, 119, 198, 0.3) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(255, 255, 255, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 40% 40%, rgba(120, 119, 198, 0.2) 0%, transparent 50%);
            pointer-events: none;
        }

        .c-fluid {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 20px;
            position: relative;
            z-index: 2;
        }

        .c-wrapper {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0px;
            align-items: center;
            min-height: 80vh;
        }

        .hero-content {
            color: white;
            
        }

        .hero-content h2 {
            font-size: clamp(1.8rem, 4vw, 2.5rem);
            font-weight: 700;
            line-height: 1.3;
            margin-bottom: 50px;
            background: linear-gradient(135deg, #ffffff 0%, #f0f4f8 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
            text-align: center;
        }

        .hero-content img{
          width: 90%;
        }
        .hero-content span {
            background: linear-gradient(135deg, #ffd700 0%, #ffed4e 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            position: relative;
        }

        
        .hero-content span::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 100%;
            height: 3px;
            background: linear-gradient(90deg, #ffd700, #ffed4e);
            border-radius: 2px;
            animation: shimmer 2s infinite;
        }

        @keyframes shimmer {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.7; }
        }

        .f-section {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            padding: 28px;
            box-shadow: 
                0 15px 35px rgba(0, 0, 0, 0.08),
                0 0 0 1px rgba(255, 255, 255, 0.2);
            animation: slideInRight 1s ease-out;
            margin-top: 50px;
        }

        .sec-title {
            font-size: 1.2rem;
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 24px;
            position: relative;
            padding-left: 16px;
        }

        .sec-title::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 4px;
            height: 100%;
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-radius: 2px;
        }

        .features-list {
            list-style: none;
            display: grid;
            gap: 16px;
        }

        .feature-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 16px;
            border-radius: 12px;
            background: linear-gradient(135deg, #f8fafc 0%, #ffffff 100%);
            border: 1px solid rgba(226, 232, 240, 0.8);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .feature-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(102, 126, 234, 0.1), transparent);
            transition: left 0.6s;
        }

        .feature-item:hover::before {
            left: 100%;
        }

        .feature-item:hover {
            transform: translateY(-2px);
            box-shadow: 
                0 10px 30px rgba(102, 126, 234, 0.2),
                0 0 0 1px rgba(102, 126, 234, 0.1);
            border-color: rgba(102, 126, 234, 0.3);
        }

        .feature-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            box-shadow: 0 6px 12px rgba(102, 126, 234, 0.25);
        }

        .feature-icon i {
            color: white;
            font-size: 1rem;
        }

        .f-text {
            font-size: 0.9rem;
            font-weight: 500;
            color: #4a5568;
            line-height: 1.4;
        }

        .floating-elements {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            pointer-events: none;
            overflow: hidden;
        }

        .floating-shape {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            animation: float 6s ease-in-out infinite;
        }

        .floating-shape:nth-child(1) {
            width: 80px;
            height: 80px;
            top: 20%;
            left: 10%;
            animation-delay: 0s;
        }

        .floating-shape:nth-child(2) {
            width: 120px;
            height: 120px;
            top: 60%;
            right: 15%;
            animation-delay: 2s;
        }

        .floating-shape:nth-child(3) {
            width: 60px;
            height: 60px;
            top: 80%;
            left: 80%;
            animation-delay: 4s;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(180deg); }
        }

        @keyframes slideInLeft {
            0% {
                opacity: 0;
                transform: translateX(-100px);
            }
            100% {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes slideInRight {
            0% {
                opacity: 0;
                transform: translateX(100px);
            }
            100% {
                opacity: 1;
                transform: translateX(0);
            }
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .c-wrapper {
                grid-template-columns: 1fr;
                gap: 30px;
                
            }

            .hero-content img {
              margin-top: 50px;
            }

            .hero-content h2 {
                font-size: 1.8rem;
            }

            .f-section {
                padding: 20px;
            }

            .c-fluid {
                padding: 0 16px;
            }

            .about {
          
                 padding: 60px 20px; /* Tambahin padding biar isi nggak nempel */
                min-height: auto;
            }

            .sec-title {
                font-size: 1.1rem;
                margin-bottom: 20px;
            }

            .features-list {
                gap: 12px;
            }
        }

        @media (max-width: 480px) {
            .hero-content h2 {
                font-size: 1.5rem;
                margin-bottom: 0.8rem;
            }

            .hero-content img {
              max-width: 500px; /* batasi ukuran maksimal gambar */
    width: 100%; /* responsif */
            }

            .f-section {
                padding: 16px;
                border-radius: 16px;
            }

            .feature-item {
                padding: 12px;
                gap: 10px;
            }

            .feature-icon {
                width: 32px;
                height: 32px;
            }

            .feature-icon i {
                font-size: 0.8rem;
            }

            .f-text {
                font-size: 0.8rem;
                line-height: 1.3;
            }

            .sec-title {
                font-size: 1rem;
                margin-bottom: 16px;
                padding-left: 12px;
            }

            .about {
                padding: 20px 0;
            }

            .c-fluid {
                padding: 0 12px;
            }

            .c-wrapper {
                gap: 24px;
            }
        }

        
    </style>
</head>
<body>
    <section class="about">
        <div class="floating-elements">
            <div class="floating-shape"></div>
            <div class="floating-shape"></div>
            <div class="floating-shape"></div>
        </div>
        
        <div class="c-fluid">
            <div class="c-wrapper">
                <div class="hero-content">
                  
                  <img src="front/assets/media/cars/car.png" alt="about-image">
                    <h2>
                        Menyingkap Kisah di Balik<br>
                        <span>Atlas Transport</span>
                    </h2>
                </div>
                
                <div class="f-section">
                    <h6 class="sec-title">Mengapa Memilih Kami?</h6>
                    <ul class="features-list">
                        <li class="feature-item">
                            <div class="feature-icon">
                                <i class="fas fa-car"></i>
                            </div>
                            <p class="f-text">Perjalanan Nyaman dengan Armada Terawat</p>
                        </li>
                        <li class="feature-item">
                            <div class="feature-icon">
                                <i class="fas fa-list-alt"></i>
                            </div>
                            <p class="f-text">Pilihan Mobil Beragam Sesuai Kebutuhan Perjalanan</p>
                        </li>
                        <li class="feature-item">
                            <div class="feature-icon">
                                <i class="fas fa-mobile-alt"></i>
                            </div>
                            <p class="f-text">Proses Pemesanan Mudah & Pembayaran Aman</p>
                        </li>
                        <li class="feature-item">
                            <div class="feature-icon">
                                <i class="fas fa-clock"></i>
                            </div>
                            <p class="f-text">Layanan Profesional & Tepat Waktu</p>
                        </li>
                        <li class="feature-item">
                            <div class="feature-icon">
                                <i class="fas fa-dollar-sign"></i>
                            </div>
                            <p class="f-text">Harga Bersahabat dengan Kualitas Terbaik</p>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
</body>
</html><?php /**PATH D:\PROJECT KKN\laravel-travel\resources\views/front/about/sections/title.blade.php ENDPATH**/ ?>