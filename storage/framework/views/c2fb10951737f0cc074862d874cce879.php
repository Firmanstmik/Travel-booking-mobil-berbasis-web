<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atlas Transport - Modern Experience</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-blue: #ffffffff;
            --secondary-purple: #ffffffff;
            --accent-pink: #ffaa00ff;
            --accent-red: #f9cd08ff;
            --glass-bg: rgba(255, 255, 255, 0.1);
            --glass-border: rgba(255, 255, 255, 0.2);
            --text-primary: #2c3e50;
            --text-secondary: #7f8c8d;
            --shadow-soft: 0 20px 40px rgba(0, 0, 0, 0.1);
            --shadow-medium: 0 30px 60px rgba(0, 0, 0, 0.15);
            --shadow-strong: 0 40px 80px rgba(0, 0, 0, 0.2);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            line-height: 1.6;
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--secondary-purple) 100%);
            min-height: 100vh;
            overflow-x: hidden;
        }

        .hero-section {
            padding: 80px 0 120px;
            position: relative;
        }

        .main-wrapper {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0;
        }

        .mobil {
            margin-right: 2rem;
        }

        .content-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 80px;
            align-items: center;
            margin-bottom: 120px;
        }

        .vehicle-display {
            position: relative;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .vehicle-wrapper {
            position: relative;
            width: 100%;
            max-width: 600px;
        }

        .vehicle-svg {
            width: 100%;
            height: auto;
            filter: drop-shadow(0 30px 60px rgba(0, 0, 0, 0.3));
        }

        .vehicle-glow {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 120%;
            height: 120%;
            background: radial-gradient(ellipse at center, rgba(102, 126, 234, 0.3) 0%, transparent 70%);
            border-radius: 50%;
            opacity: 0.6;
        }

        .text-content {
            color: white;
            margin-right: 40px;
        }

        .heading-primary {
            font-size: clamp(2.5rem, 3vw, 4rem);
            font-weight: 800;
            line-height: 1.1;
            margin-bottom: 30px;
            background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .desk {
            font-size: 1.1rem;
            line-height: 1.8;
            margin-bottom: 50px;
            color: rgba(255, 255, 255, 0.9);
        }

        .highlight-text {
            background: linear-gradient(135deg, var(--accent-pink) 0%, var(--accent-red) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-weight: 600;
        }

        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
            margin-bottom: 60px;
        }

        .service-card {
            background: var(--glass-bg);
            backdrop-filter: blur(20px);
            border: 1px solid var(--glass-border);
            border-radius: 20px;
            padding: 30px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .service-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-strong);
            border-color: rgba(255, 255, 255, 0.3);
            background: rgba(255, 255, 255, 0.15);
        }

        .service-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
            font-size: 24px;
            color: white;
            box-shadow: var(--shadow-soft);
            transition: transform 0.3s ease;
        }

        .service-card:hover .service-icon {
            transform: scale(1.1);
        }

        .service-card:nth-child(1) .service-icon {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .service-card:nth-child(2) .service-icon {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }

        .service-card:nth-child(3) .service-icon {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        }

        .service-card:nth-child(4) .service-icon {
            background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
        }

        .service-title {
            font-size: 1.2rem;
            font-weight: 600;
            color: white;
            margin-bottom: 15px;
        }

        .service-text {
            color: rgba(255, 255, 255, 0.8);
            line-height: 1.6;
        }

        .primary-button {
            display: inline-flex;
            align-items: center;
            gap: 15px;
            padding: 18px 40px;
            background: linear-gradient(135deg, var(--accent-pink) 0%, var(--accent-red) 100%);
            color: white;
            text-decoration: none;
            border-radius: 50px;
            font-weight: 600;
            font-size: 1.1rem;
            box-shadow: var(--shadow-medium);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .primary-button:hover {
            transform: translateY(-5px);
            box-shadow: 0 30px 60px rgba(240, 147, 251, 0.4);
            color: white;
        }

        .button-icon {
            transition: transform 0.3s ease;
        }

        .primary-button:hover .button-icon {
            transform: translateX(5px);
        }

        .statistics-section {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 40px;
            margin-top: 80px;
        }

        .stat-item {
            text-align: center;
        }

        .stat-number {
            font-size: 3rem;
            font-weight: 800;
            color: white;
            margin-bottom: 10px;
        }

        .stat-label {
            color: rgba(255, 255, 255, 0.8);
            font-weight: 500;
        }

        .decorative-elements {
            position: absolute;
            width: 100%;
            height: 100%;
            pointer-events: none;
            overflow: hidden;
        }

        .decoration-circle {
            position: absolute;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 50%;
        }

        .decoration-circle:nth-child(1) {
            width: 200px;
            height: 200px;
            top: 10%;
            right: 10%;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, transparent 70%);
        }

        .decoration-circle:nth-child(2) {
            width: 300px;
            height: 300px;
            bottom: 15%;
            left: 5%;
            background: radial-gradient(circle, rgba(240, 147, 251, 0.1) 0%, transparent 70%);
        }

        /* Responsive Design */
        @media (max-width: 992px) {
            .content-grid {
                grid-template-columns: 1fr;
                gap: 60px;
                text-align: center;
            }

            .vehicle-display {
                order: -1;
            }

            .services-grid {
                grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
                gap: 20px;
            }

            .hero-section {
                padding: 60px 0 80px;
            }
        }

        @media (max-width: 768px) {
            .services-grid {
                grid-template-columns: 1fr;
            }

            .service-card {
                padding: 25px;
            }

            .main-wrapper {
                padding: 0 15px;
            }

            .statistics-section {
                grid-template-columns: repeat(2, 1fr);
                gap: 30px;
            }

            .stat-number {
                font-size: 2.5rem;
            }
        }

        @media (max-width: 480px) {
            .statistics-section {
                grid-template-columns: 1fr;
            }

            .content-grid {
                gap: 40px;
            }
        }

        @media (max-width: 768px) {

  .heading-primary {
    font-size: 1.8rem;
    text-align: center;
    margin-left: 30px;
  }

  .desk {
    font-size: 0.95rem;
    text-align: center;
    margin-left: 30px;
  }

  .primary-button {
    margin: 0 auto;
    justify-content: center;
    font-size: 0.7rem;
    
     display: inline-flex;      /* jangan block */
  width: auto;               /* otomatis sesuai isi */
  max-width: max-content;    /* biar nggak ikut parent */
  white-space: nowrap;       /* teks nggak pindah ke bawah */
  padding: 10px 20px;        /* biar enak dilihat */
  }
}


    </style>
</head>
<body>
    
    <section class="hero-section">
        <div class="decorative-elements">
            <div class="decoration-circle"></div>
            <div class="decoration-circle"></div>
        </div>

        <div class="main-wrapper">
            <div class="content-grid">
                <!-- Car Image Section -->
                
                        <div class="mobil">
                        <img src="front/assets/media/cars/pngwing-17.png" alt="">
                        </div>
              
                <!-- Content Section -->
                <div class="text-content">
                    <h2 class="heading-primary">Jelajahi Keindahan Lombok <br>dengan Atlas Transport</h2>
                    <p class="desk">
                        Dari pesona <span class="highlight-text">Desa Adat Sade</span>, birunya pantai <span class="highlight-text">Kuta Mandalika</span>, 
                        hingga sunset indah di <span class="highlight-text">Tanjung Aan</span> — semua bisa Anda nikmati dengan perjalanan 
                        yang nyaman dan aman bersama kami.
                        <br><br>
                        <span class="highlight-text">Atlas Transport</span> hadir di Desa Rembitan sebagai sahabat wisata Anda, 
                        siap mengantar dengan layanan rental harian maupun per jam, 
                        agar liburan Lombok Anda makin bebas dan tak terlupakan.
                    </p>

                    <a href="/about" class="primary-button">
                        <span>Tentang Kami</span>
                        <i class="fas fa-arrow-right button-icon"></i>
                    </a>
                </div>
            </div>

            <!-- Services Grid -->
            <div class="services-grid">
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-plane"></i>
                    </div>
                    <h6 class="service-title">Jemputan Bandara</h6>
                    <p class="service-text">
                        Tiba di Lombok dengan tenang, karena tim kami siap menjemput langsung di bandara 
                        dan mengantar Anda ke tujuan dengan nyaman.
                    </p>
                </div>

                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-globe-asia"></i>
                    </div>
                    <h6 class="service-title">Jaringan Luas</h6>
                    <p class="service-text">
                        Dengan koneksi di berbagai destinasi wisata, perjalanan Anda jadi lebih mudah 
                        dan fleksibel kapan pun dibutuhkan.
                    </p>
                </div>

                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h6 class="service-title">Metode Pembayaran Aman</h6>
                    <p class="service-text">
                        Nikmati kenyamanan transaksi dengan pilihan pembayaran yang aman, cepat, 
                        dan terpercaya untuk setiap perjalanan Anda.
                    </p>
                </div>

                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-car"></i>
                    </div>
                    <h6 class="service-title">Mobil Bersih & Terawat</h6>
                    <p class="service-text">
                        Semua armada selalu dirawat, dibersihkan, dan disanitasi secara rutin demi 
                        kenyamanan serta keamanan perjalanan Anda.
                    </p>
                </div>
            </div>

            <!-- Statistics Section -->
            <div class="statistics-section">
                <div class="stat-item">
                    <div class="stat-number">500+</div>
                    <div class="stat-label">Perjalanan Selesai</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">50+</div>
                    <div class="stat-label">Destinasi Wisata</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">24/7</div>
                    <div class="stat-label">Layanan Siaga</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">99%</div>
                    <div class="stat-label">Kepuasan Pelanggan</div>
                </div>
            </div>
        </div>
    </section>

</body>
</html><?php /**PATH D:\PROJECT KKN\laravel-travel\resources\views/front/home/sections/about.blade.php ENDPATH**/ ?>