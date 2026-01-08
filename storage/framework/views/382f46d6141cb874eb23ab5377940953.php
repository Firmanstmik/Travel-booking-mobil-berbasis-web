 
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atlas Transport</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            background: #f8f9fa;
        }

        .vehicles-section {
            padding: 4rem 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            position: relative;
            overflow: hidden;
        }

        .vehicles-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1rem;
            position: relative;
            z-index: 2;
        }

        .content-wrapper {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
            align-items: center;
            min-height: 500px;
        }

        .image-section {
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
        }

        .image-container {
            position: relative;
            width: 100%;
            max-width: 400px;
            height: 300px;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(255, 255, 255, 0.61);
            transform: perspective(1000px) rotateY(-5deg);
            transition: transform 0.3s ease;
        }

        .image-container p{
          color: #f8f9fa;
          padding: 1rem 1rem;
        }

        .image-container:hover {
            transform: perspective(1000px) rotateY(0deg) scale(1.05);
        }

        .car-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            background: linear-gradient(45deg, #667eea, #764ba2);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
            font-weight: bold;
        }

        .text-section {
            padding: 2rem;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            backdrop-filter: blur(10px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .section-title {
            font-size: 2.2rem;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 1.5rem;
            line-height: 1.2;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .section-description {
            color: #555;
            font-size: 1.1rem;
            line-height: 1.8;
            margin-bottom: 2rem;
        }

        .cta-button {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 1rem 2rem;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            font-size: 1rem;
            transition: all 0.3s ease;
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
            border: none;
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }

        .cta-button::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }

        .cta-button:hover::before {
            left: 100%;
        }

        .cta-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 40px rgba(102, 126, 234, 0.4);
        }

        .cta-icon {
            width: 20px;
            height: 20px;
            transition: transform 0.3s ease;
        }

        .cta-button:hover .cta-icon {
            transform: translateX(5px);
        }

        /* Floating elements */
        .floating-element {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
        }

        .floating-1 {
            width: 80px;
            height: 80px;
            top: 10%;
            left: 10%;
            animation: float 6s ease-in-out infinite;
        }

        .floating-2 {
            width: 60px;
            height: 60px;
            top: 70%;
            right: 15%;
            animation: float 8s ease-in-out infinite reverse;
        }

        .floating-3 {
            width: 40px;
            height: 40px;
            top: 30%;
            right: 30%;
            animation: float 7s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0px) rotate(0deg);
            }
            50% {
                transform: translateY(-20px) rotate(180deg);
            }
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .vehicles-section {
                padding: 2rem 0;
                min-height: auto;
            }

            .container {
                padding: 0 1rem;
            }

            .content-wrapper {
                grid-template-columns: 1fr;
                gap: 2rem;
                text-align: center;
            }

            .section-title {
                font-size: 1.8rem;
                margin-bottom: 1rem;
            }

            .section-description {
                font-size: 1rem;
                margin-bottom: 1.5rem;
            }

            .text-section {
                padding: 1.5rem;
                margin: 0 0.5rem;
            }

            .image-container {
                max-width: 300px;
                height: 200px;
                transform: none;
            }

            .image-container:hover {
                transform: scale(1.02);
            }

            .cta-button {
                padding: 0.8rem 1.5rem;
                font-size: 0.9rem;
                width: 100%;
                justify-content: center;
            }

            .floating-element {
                display: none;
            }
        }

        @media (max-width: 480px) {
            .vehicles-section {
                padding: 1.5rem 0;
            }

            .section-title {
                font-size: 1.6rem;
                line-height: 1.3;
            }

            .section-description {
                font-size: 0.95rem;
                line-height: 1.6;
            }

            .text-section {
                padding: 1.2rem;
                border-radius: 15px;
            }

            .image-container {
                max-width: 280px;
                height: 180px;
                border-radius: 15px;
            }
        }

        /* Dark mode support */
        @media (prefers-color-scheme: dark) {
            .text-section {
                background: rgba(30, 30, 30, 0.95);
                color: #e0e0e0;
                border: 1px solid rgba(255, 255, 255, 0.1);
            }

            .section-description {
                color: #b0b0b0;
            }
        }
    </style>
</head>
<body>
    <section class="vehicles-section">
        <div class="floating-element floating-1"></div>
        <div class="floating-element floating-2"></div>
        <div class="floating-element floating-3"></div>
        
        <div class="container">
            <div class="content-wrapper">
                <div class="image-section">
                    <div class="image-container">
                      <p>Atlas Transport</p>
                        <div class="car-image">
                            
                            <img src="front/assets/media/cars/toyota.jpg" alt="Mobil Blog" width="100%">
                        </div>
                    </div>
                </div>
                
                <div class="text-section">
                    <h2 class="section-title">Perjalanan Kami Hingga Saat Ini</h2>
                    <p class="section-description">
                        Atlas Transport hadir untuk memberikan pengalaman perjalanan yang nyaman, aman, dan terpercaya bagi setiap pelanggan. 
                        Sejak awal berdiri, kami berkomitmen menghadirkan layanan transportasi dengan armada yang terawat serta pelayanan yang profesional.
                        <br><br>
                        Dengan berbagai pilihan mobil dan sistem pemesanan yang mudah, kami selalu siap mendampingi perjalanan Anda, baik untuk kebutuhan pribadi, keluarga, maupun perjalanan bisnis.
                    </p>
                    
                    <a href="/rental" class="cta-button">
                        <span>Lihat Armada Kami</span>
                        <svg class="cta-icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M5 12H19M19 12L12 5M19 12L12 19" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </section>
</body>
</html><?php /**PATH D:\PROJECT KKN\laravel-travel\resources\views/front/about/sections/vehicle.blade.php ENDPATH**/ ?>