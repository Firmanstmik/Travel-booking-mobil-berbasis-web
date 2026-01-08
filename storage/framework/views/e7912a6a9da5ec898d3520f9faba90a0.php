<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atlas Transport - Why Choose Us</title>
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

        .choose {
            position: relative;
            padding: 60px 0;
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            overflow: hidden;
        }

        .choose::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: 
                radial-gradient(circle at 25% 75%, rgba(102, 126, 234, 0.08) 0%, transparent 50%),
                radial-gradient(circle at 75% 25%, rgba(118, 75, 162, 0.06) 0%, transparent 50%),
                radial-gradient(circle at 50% 50%, rgba(255, 255, 255, 0.4) 0%, transparent 50%);
            pointer-events: none;
        }

        .container-fluid {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 20px;
            position: relative;
            z-index: 2;
        }

        .heading {
            text-align: center;
            margin-bottom: 40px;
            animation: fadeInUp 1s ease-out;
        }

        .heading h2 {
            font-size: clamp(1.8rem, 4vw, 2.5rem);
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 12px;
            line-height: 1.3;
        }

        .heading span {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            position: relative;
        }

        .heading span::after {
            content: '';
            position: absolute;
            bottom: -3px;
            left: 0;
            width: 100%;
            height: 3px;
            background: linear-gradient(90deg, #667eea, #764ba2);
            border-radius: 2px;
            animation: shimmer 2s infinite;
        }

        @keyframes shimmer {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.7; }
        }

        .heading p {
            font-size: 1rem;
            color: #64748b;
            font-weight: 400;
            max-width: 600px;
            margin: 0 auto;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 24px;
            margin-top: 32px;
        }

        .feature-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border-radius: 16px;
            padding: 24px;
            border: 1px solid rgba(226, 232, 240, 0.6);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
            animation: fadeInUp 1s ease-out;
        }

        .feature-card:nth-child(1) { animation-delay: 0.1s; }
        .feature-card:nth-child(2) { animation-delay: 0.2s; }
        .feature-card:nth-child(3) { animation-delay: 0.3s; }
        .feature-card:nth-child(4) { animation-delay: 0.4s; }

        .feature-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(102, 126, 234, 0.08), transparent);
            transition: left 0.6s;
        }

        .feature-card:hover::before {
            left: 100%;
        }

        .feature-card:hover {
            transform: translateY(-4px);
            box-shadow: 
                0 12px 32px rgba(102, 126, 234, 0.15),
                0 0 0 1px rgba(102, 126, 234, 0.1);
            border-color: rgba(102, 126, 234, 0.2);
        }

        .feature-content {
            display: flex;
            align-items: flex-start;
            gap: 16px;
        }

        .feature-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            box-shadow: 0 8px 16px rgba(102, 126, 234, 0.25);
            position: relative;
        }

        .feature-icon::after {
            content: '';
            position: absolute;
            top: -2px;
            left: -2px;
            right: -2px;
            bottom: -2px;
            background: linear-gradient(45deg, #667eea, #764ba2, #667eea);
            border-radius: 14px;
            z-index: -1;
            opacity: 0;
            transition: opacity 0.3s;
        }

        .feature-card:hover .feature-icon::after {
            opacity: 1;
        }

        .feature-icon svg {
            width: 20px;
            height: 20px;
        }

        .feature-icon svg path {
            fill: white;
        }

        .feature-text {
            flex: 1;
        }

        .feature-text h5 {
            font-size: 1.1rem;
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 8px;
            line-height: 1.4;
        }

        .feature-text p {
            font-size: 0.9rem;
            color: #64748b;
            line-height: 1.5;
            font-weight: 400;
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
            background: rgba(102, 126, 234, 0.05);
            animation: float 8s ease-in-out infinite;
        }

        .floating-shape:nth-child(1) {
            width: 100px;
            height: 100px;
            top: 15%;
            left: 5%;
            animation-delay: 0s;
        }

        .floating-shape:nth-child(2) {
            width: 150px;
            height: 150px;
            top: 70%;
            right: 8%;
            animation-delay: 3s;
        }

        .floating-shape:nth-child(3) {
            width: 80px;
            height: 80px;
            top: 45%;
            left: 85%;
            animation-delay: 6s;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-25px) rotate(180deg); }
        }

        @keyframes fadeInUp {
            0% {
                opacity: 0;
                transform: translateY(30px);
            }
            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .choose {
                padding: 40px 0;
            }

            .container-fluid {
                padding: 0 16px;
            }

            .heading {
                margin-bottom: 32px;
            }

            .heading h2 {
                font-size: 1.8rem;
                margin-bottom: 10px;
            }

            .heading p {
                font-size: 0.9rem;
            }

            .features-grid {
                grid-template-columns: 1fr;
                gap: 16px;
                margin-top: 24px;
            }

            .feature-card {
                padding: 20px;
                border-radius: 14px;
            }

            .feature-content {
                gap: 12px;
            }

            .feature-icon {
                width: 40px;
                height: 40px;
                border-radius: 10px;
            }

            .feature-icon svg {
                width: 18px;
                height: 18px;
            }

            .feature-text h5 {
                font-size: 1rem;
                margin-bottom: 6px;
            }

            .feature-text p {
                font-size: 0.85rem;
            }
        }

        @media (max-width: 480px) {
            .choose {
                padding: 32px 0;
            }

            .container-fluid {
                padding: 0 12px;
            }

            .heading h2 {
                font-size: 1.5rem;
            }

            .heading p {
                font-size: 0.85rem;
            }

            .feature-card {
                padding: 16px;
                border-radius: 12px;
            }

            .feature-content {
                gap: 10px;
            }

            .feature-icon {
                width: 36px;
                height: 36px;
                border-radius: 8px;
            }

            .feature-icon svg {
                width: 16px;
                height: 16px;
            }

            .feature-text h5 {
                font-size: 0.95rem;
                margin-bottom: 4px;
            }

            .feature-text p {
                font-size: 0.8rem;
                line-height: 1.4;
            }
        }

        /* Modern scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }

        ::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(135deg, #5a67d8, #6b46c1);
        }
    </style>
</head>
<body>
    <section class="choose">
        <div class="floating-elements">
            <div class="floating-shape"></div>
            <div class="floating-shape"></div>
            <div class="floating-shape"></div>
        </div>

        <div class="container-fluid">
            <div class="heading">
                <h2>Mengapa Harus <span>Atlas Transport?</span></h2>
                <p>Kami selalu mengutamakan kenyamanan, keamanan, dan kepuasan pelanggan di setiap perjalanan.</p>
            </div>

            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-content">
                        <div class="feature-icon">
                            <i class="fa-solid fa-shield-halved"></i>
                        </div>
                        <div class="feature-text">
                            <h5>Keamanan</h5>
                            <p>Berkendara dengan tenang bersama armada yang selalu dirawat dengan baik.</p>
                        </div>
                    </div>
                </div>

                <div class="feature-card">
                    <div class="feature-content">
                        <div class="feature-icon">
                            <i class="fa-solid fa-lock"></i>
                        </div>
                        <div class="feature-text">
                            <h5>Terpercaya</h5>
                            <p>Dipercaya pelanggan untuk perjalanan yang lancar, nyaman, dan tepat waktu.</p>
                        </div>
                    </div>
                </div>

                <div class="feature-card">
                    <div class="feature-content">
                        <div class="feature-icon">
                             <i class="fa-solid fa-handshake"></i>
                        </div>
                        <div class="feature-text">
                            <h5>Banyak Pilihan</h5>
                            <p>Pilihan mobil beragam sesuai kebutuhan, dari perjalanan singkat hingga jarak jauh.</p>
                        </div>
                    </div>
                </div>

                <div class="feature-card">
                    <div class="feature-content">
                        <div class="feature-icon">
                             <i class="fa-solid fa-car-side"></i>
                             </div>
            <div class="feature-text">
              <h5>Kenyamanan</h5>
              <p>Armada modern dengan fasilitas terbaik untuk menunjang perjalanan Anda.</p>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>
</body>
</html><?php /**PATH D:\PROJECT KKN\laravel-travel\resources\views/front/about/sections/choseus.blade.php ENDPATH**/ ?>