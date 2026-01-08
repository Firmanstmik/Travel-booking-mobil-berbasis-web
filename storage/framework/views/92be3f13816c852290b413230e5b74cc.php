<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modern Car Rental Hero Section</title>
    
    <!-- Preload critical fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet"></style>
    <style>

        :root {
            /* Modern color palette */
            --primary: #0f172a;
            --primary-light: #1e293b;
            --secondary: #0ea5e9;
            --accent: #f59e0b;
            --success: #10b981;
            --danger: #ef4444;
            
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
            --gradient-primary: linear-gradient(135deg, #ffbf00ff 0%, #ffffffff 100%);
            --gradient-secondary: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            --gradient-ocean: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --gradient-whatsapp: linear-gradient(135deg, #25D366 0%, #128C7E 100%);
            --gradient-hero: linear-gradient(135deg, #667eea 0%, #504daeff 50%, #466adfca 100%);
            
            /* Typography */
            --font-primary: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            --font-display: 'Playfair Display', serif;

        }
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: var(--font-primary);
            overflow-x: hidden;
        }

        .hero-section {
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            position: relative;
            display: flex;
            align-items: center;
            padding: 80px 0;
            overflow: hidden;
        }

     .hero-contenthero {
  position: relative; /* jadi parent untuk positioning */
  z-index: 2; /* biar teks tetap di atas default */
}

.car {
  position: absolute;
  top: 50%;      /* geser vertikal */
  right: 0;      /* posisikan ke kanan */
  transform: translateY(-50%); /* biar center */
  z-index: 1;    /* biar bisa berada di bawah/atas tergantung kebutuhan */
  width: 65%;  /* atur sesuai ukuran */
  pointer-events: none; /* biar gambar nggak ganggu klik button */
}

.car img {
  width: 100%;
  height: auto;
}


        .hero-contenthero {
            margin-left: 3rem;
            margin-top: 70px;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 1000"><defs><radialGradient id="a" cx="50%" cy="50%"><stop offset="0%" style="stop-color:rgba(255,255,255,0.1)"/><stop offset="100%" style="stop-color:rgba(255,255,255,0)"/></radialGradient></defs><circle cx="200" cy="300" r="100" fill="url(%23a)"/><circle cx="800" cy="200" r="150" fill="url(%23a)"/><circle cx="600" cy="700" r="80" fill="url(%23a)"/></svg>') no-repeat;
            background-size: cover;
            animation: float 20s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(180deg); }
        }

        .hero-titlehero {
            font-size: 2.8rem;
            font-weight: 800;
            color: white;
            text-shadow: 0 10px 30px rgba(0,0,0,0.3);
            margin-bottom: 2rem;
            line-height: 1.2;
            padding-top: 0;
            font-family: var(--font-primary);
        }

        .hero-titlehero span {
            background: linear-gradient(45deg, #ff6b6b, #feca57, #48dbfb, #ff9ff3);
            background-size: 400% 400%;
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: gradientShift 4s ease infinite;
        }

        @keyframes gradientShift {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }

        .heroo-subtitle {
            font-size: 1rem;
            color: rgba(255,255,255,0.9);
            margin-bottom: 3rem;
            font-weight: 300;
        }

        .btn-modern {
            padding: 18px 40px;
            border-radius: 50px;
            border: none;
            font-weight: 600;
            font-size: 1.1rem;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 12px;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
            overflow: hidden;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .btn-primary-modern {
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: white;
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
        }

        .btn-primary-modern:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(102, 126, 234, 0.6);
            color: white;
        }

        .btn-secondary-modern {
            background: rgba(255,255,255,0.15);
            color: white;
            backdrop-filter: blur(10px);
            border: 2px solid rgba(255,255,255,0.3);
        }

        .btn-secondary-modern:hover {
            background: rgba(255,255,255,0.25);
            transform: translateY(-3px);
            color: white;
        }

        .btn-modern::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: 0.5s;
        }

        .btn-modern:hover::before {
            left: 100%;
        }

        .floating-car {
            position: relative;
            animation: floatCar 6s ease-in-out infinite;
            filter: drop-shadow(0 20px 40px rgba(0,0,0,0.3));
        }

        @keyframes floatCar {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-30px) rotate(2deg); }
        }


    @media (max-width: 768px) {

        .hero-contenthero {
    margin-top: -20px; /* geser konten lebih dekat ke mobil */
    text-align: center; /* biar lebih rapih di hp */
  }

  .hero-titlehero {
    font-size: 22px; /* kecilin biar pas */
    line-height: 1.3;
    margin-bottom: 15px; /* rapetin jarak bawah */
  }

  .heroo-subtitle {
    font-size: 0.9rem;
    line-height: 1.5;
    margin-bottom: 20px; /* rapetin jarak subtitle */
    margin-right: 50px;
    text-align:center;
  }


  .hero-titlehero {
      font-size: 1.8rem;   /* lebih kecil dari desktop */
      margin-bottom: 1rem;
      text-align: center;
      margin-right: 50px;
  }

  .btn-modern {
      padding: 12px 24px;
      font-size: 0.6rem;
      margin-right: 20px;
  }

    .d-flex {
    flex-wrap: nowrap !important;   /* biar tidak turun */
    justify-content: center;        /* tetap di tengah */
  }

  .car {
    position: relative;   /* supaya ikut flow, bukan absolute */
    top: auto;
    right: auto;
    transform: none;
    width: 90%;           /* lebih kecil biar pas di layar HP */
    display: block;
    margin-top: 70px;
  }
}


        .stats-card {
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(15px);
            border-radius: 20px;
            padding: 2rem;
            text-align: center;
            border: 1px solid rgba(255,255,255,0.2);
            transition: all 0.3s ease;
        }

        .stats-card:hover {
            transform: translateY(-10px);
            background: rgba(255,255,255,0.15);
        }

        .stats-number {
            font-size: 2.5rem;
            font-weight: 800;
            color: white;
            margin-bottom: 0.5rem;
        }

        .stats-label {
            color: rgba(255,255,255,0.8);
            font-weight: 500;
        }

        .particle {
            position: absolute;
            width: 4px;
            height: 4px;
            background: white;
            border-radius: 50%;
            animation: particle 15s linear infinite;
        }

        @keyframes particle {
            0% {
                transform: translateY(100vh) translateX(0);
                opacity: 0;
            }
            10% {
                opacity: 1;
            }
            90% {
                opacity: 1;
            }
            100% {
                transform: translateY(-100px) translateX(100px);
                opacity: 0;
            }
        }

        .feature-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(45deg, #667eea, #764ba2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            font-size: 2rem;
            color: white;
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
            transition: all 0.3s ease;
        }

        .feature-icon:hover {
            transform: scale(1.1);
            box-shadow: 0 15px 40px rgba(102, 126, 234, 0.5);
        }

        .world-map {
            position: absolute;
            top: 10%;
            right: -10%;
            opacity: 0.1;
            width: 60%;
            animation: rotate 50s linear infinite;
        }

        @keyframes rotate {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        

        .glow-effect {
            position: relative;
        }

        .glow-effect::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            border-radius: inherit;
            padding: 2px;
            background: linear-gradient(45deg, #667eea, #764ba2, #ff6b6b, #feca57);
            mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
            mask-composite: exclude;
            animation: borderGlow 3s linear infinite;
        }

        @keyframes borderGlow {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }

        /* Particles */
        .particles {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            pointer-events: none;
        }

        .custom-shape {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            overflow: hidden;
            line-height: 0;
        }

        .custom-shape svg {
            position: relative;
            display: block;
            width: calc(100% + 1.3px);
            height: 150px;
        }

        .custom-shape .shape-fill {
            fill: #FFFFFF;
        }

        
    </style>
</head>
<body>
    <section class="hero-section">
        <!-- Animated Background Particles -->
        <div class="particles">
            <div class="particle" style="left: 10%; animation-delay: 0s;"></div>
            <div class="particle" style="left: 20%; animation-delay: 2s;"></div>
            <div class="particle" style="left: 30%; animation-delay: 4s;"></div>
            <div class="particle" style="left: 40%; animation-delay: 6s;"></div>
            <div class="particle" style="left: 50%; animation-delay: 8s;"></div>
            <div class="particle" style="left: 60%; animation-delay: 10s;"></div>
            <div class="particle" style="left: 70%; animation-delay: 12s;"></div>
            <div class="particle" style="left: 80%; animation-delay: 14s;"></div>
            <div class="particle" style="left: 90%; animation-delay: 16s;"></div>
        </div>

        <!-- World Map Background -->
        <div class="world-map">
            
            <svg viewBox="0 0 1000 500" xmlns="http://www.w3.org/2000/svg">
                <path d="M100,200 Q300,100 500,200 T900,200" stroke="rgba(255,255,255,0.1)" stroke-width="2" fill="none"/>
                <circle cx="200" cy="180" r="3" fill="rgba(255,255,255,0.2)"/>
                <circle cx="400" cy="220" r="3" fill="rgba(255,255,255,0.2)"/>
                <circle cx="600" cy="160" r="3" fill="rgba(255,255,255,0.2)"/>
                <circle cx="800" cy="240" r="3" fill="rgba(255,255,255,0.2)"/>
            </svg>
            
        </div>

        <div class="container-fluid">
            <div class="row align-items-center h-100 position-relative">

            
  <!-- gambar mobil -->
  <div class="car">
    <img src="front/assets/media/hero/hero-group.png" alt="Premium Car">
  </div>
  <div class="col-lg-12 col-md-14">
    <div class="hero-contenthero">
      <h1 class="hero-titlehero">
        📱 Klik, Pilih, Jalan!<br>
        <span>Booking</span> Mudah<br>
        Perjalanan Terarah
      </h1>
      <p class="heroo-subtitle">
        Nikmati pengalaman rental mobil yang tak terlupakan <br> dengan teknologi
        terdepan dan pelayanan terbaik <br>di kelasnya.
      </p>
      <div class="d-flex flex-wrap gap-3 mb-5">
        <a href="/rental" class="btn-modern btn-primary-modern glow-effect">
          <i class="fas fa-car"></i> Lihat Semua Mobil
        </a>
           
        <a href="/contact" class="btn-modern btn-secondary-modern">
          <i class="fas fa-phone"></i> Hubungi Kami
        </a>
      </div>
    </div>
  </div>

</div>


            <!-- Stats Section -->
            <div class="row mt-5">
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="stats-card">
                        <div class="feature-icon">
                            <i class="fas fa-car"></i>
                        </div>
                        <div class="stats-number">15+</div>
                        <div class="stats-label">Mobil Tersedia</div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="stats-card">
                        <div class="feature-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="stats-number">5K+</div>
                        <div class="stats-label">Pelanggan Puas</div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="stats-card">
                        <div class="feature-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div class="stats-number">30+</div>
                        <div class="stats-label">Kota Jangkauan</div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="stats-card">
                        <div class="feature-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="stats-number">24/7</div>
                        <div class="stats-label">Layanan Support</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Custom Shape Divider -->
        <div class="custom-shape">
            <svg data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none">
                <path d="M985.66,92.83C906.67,72,823.78,31,743.84,14.19c-82.26-17.34-168.06-16.33-250.45.39-57.84,11.73-114,31.07-172,41.86A600.21,600.21,0,0,1,0,27.35V120H1200V95.8C1132.19,118.92,1055.71,111.31,985.66,92.83Z" class="shape-fill"></path>
            </svg>
        </div>
    </section>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script>
        // Add smooth scrolling and interactive effects
        document.addEventListener('DOMContentLoaded', function() {
            // Parallax effect for hero elements
            window.addEventListener('scroll', function() {
                const scrolled = window.pageYOffset;
                const parallax = document.querySelector('.world-map');
                if (parallax) {
                    parallax.style.transform = `translateY(${scrolled * 0.5}px) rotate(${scrolled * 0.1}deg)`;
                }
            });

            // Add hover effects to buttons
            const buttons = document.querySelectorAll('.btn-modern');
            buttons.forEach(button => {
                button.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-5px) scale(1.05)';
                });
                
                button.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0) scale(1)';
                });
            });

            // Intersection Observer for animations
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };

            const observer = new IntersectionObserver(function(entries) {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }
                });
            }, observerOptions);

            // Observe stats cards
            const statsCards = document.querySelectorAll('.stats-card');
            statsCards.forEach(card => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(50px)';
                card.style.transition = 'all 0.8s ease';
                observer.observe(card);
            });

            // Create dynamic particles
            function createParticle() {
                const particle = document.createElement('div');
                particle.className = 'particle';
                particle.style.left = Math.random() * 100 + '%';
                particle.style.animationDelay = Math.random() * 15 + 's';
                particle.style.animationDuration = (Math.random() * 10 + 10) + 's';
                document.querySelector('.particles').appendChild(particle);

                // Remove particle after animation
                setTimeout(() => {
                    if (particle.parentNode) {
                        particle.parentNode.removeChild(particle);
                    }
                }, 25000);
            }

            // Create particles periodically
            setInterval(createParticle, 3000);
        });
    </script>
</body>
</html><?php /**PATH D:\PROJECT KKN\laravel-travel\resources\views/front/home/sections/hero.blade.php ENDPATH**/ ?>