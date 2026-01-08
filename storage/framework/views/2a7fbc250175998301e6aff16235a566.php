<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <style>
   
.brand-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: 
                radial-gradient(circle at 25% 25%, rgba(255,255,255,0.1) 0%, transparent 50%),
                radial-gradient(circle at 75% 75%, rgba(255,255,255,0.08) 0%, transparent 50%);
            pointer-events: none;
        }

        .section-title {
        margin-top: 50px;
            text-align: center;
            margin-bottom: 10px;
            color:white;
        }

        .section-title h2 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 15px;
            text-shadow: 0 2px 10px rgba(0,0,0,0.2);
        }

        .section-title p {
            font-size: 1.1rem;
            opacity: 0.9;
            max-width: 600px;
            margin: 0 auto;
        }



/* Tablet Responsiveness */
        @media (max-width: 992px) {
            .section-title h2 {
                font-size: 2.2rem;
            }
            
            .brand-grid {
                grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
                gap: 25px;
            }
            
            .brand-card {
                height: 140px;
                padding: 30px 15px;
            }
            
            .brand-card img {
                max-height: 50px;
            }
        }

        /* Mobile Responsiveness */
        @media (max-width: 768px) {
           
            
            .section-title {
                margin-bottom: 30px;
            }
            
            .section-title h2 {
                font-size: 1.8rem;
                margin-bottom: 10px;
            }
            
            .section-title p {
                font-size: 1rem;
                padding: 0 20px;
            }
            
            .brand-container {
                padding: 0 15px;
            }
            
            .brand-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 20px;
                margin-top: 30px;
            }
            
            .brand-card {
                height: 120px;
                padding: 20px 10px;
                border-radius: 20px;
            }
            
            .brand-card img {
                max-width: 80%;
                max-height: 40px;
            }
            
            .floating-shape {
                display: none;
            }
        }

        /* Small Mobile */
        @media (max-width: 480px) {
            .section-title h2 {
                font-size: 1.6rem;
            }
            
            .brand-grid {
                gap: 15px;
            }
            
            .brand-card {
                height: 100px;
                padding: 15px 8px;
                border-radius: 16px;
            }
            
            .brand-card img {
                max-height: 35px;
            }
        }

        /* Touch device optimizations */
        @media (hover: none) {
            .brand-card:hover {
                transform: none;
            }
            
            .brand-card:active {
                transform: scale(0.95);
                transition: transform 0.1s ease;
            }
        }

        /* Performance optimizations */
        .brand-card {
            will-change: transform;
        }

        .brand-card:hover {
            will-change: auto;
        }

        .brand-section {
            position: relative;
            background: linear-gradient(135deg, rgba(93, 15, 195, 0.92) 0%, rgba(149, 16, 201, 0.86) 100%);
            backdrop-filter: blur(10px);
            overflow: hidden;
        }

        .brand-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: 
                radial-gradient(circle at 20% 30%, rgba(74, 144, 226, 0.15) 0%, transparent 50%),
                radial-gradient(circle at 80% 70%, rgba(245, 166, 35, 0.15) 0%, transparent 50%),
                radial-gradient(circle at 50% 50%, rgba(126, 211, 33, 0.1) 0%, transparent 50%);
            pointer-events: none;
            z-index: 1;
        }

        .brand-section > * {
            position: relative;
            z-index: 2;
        }

        .brand-slider {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 30px;
            padding: 40px 0;
        }

        .brand-block {
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 255, 255, 0.9);
            border-radius: 20px;
            padding: 10px;
            height: 120px;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            cursor: pointer;
            position: relative;
            overflow: hidden;
            box-shadow: 
                0 10px 30px rgba(0, 0, 0, 0.1),
                0 1px 8px rgba(0, 0, 0, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .brand-block img {
            width: 180%;
        }

        .brand-block::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(
                90deg, 
                transparent, 
                rgba(144, 0, 255, 0.69), 
                transparent
            );
            transition: left 0.6s ease;
        }

        .brand-block::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(
                135deg, 
                rgba(74, 144, 226, 0.05) 0%, 
                rgba(245, 166, 35, 0.05) 50%, 
                rgba(126, 211, 33, 0.05) 100%
            );
            opacity: 0;
            transition: opacity 0.3s ease;
            pointer-events: none;
        }

        .brand-block:hover {
            transform: translateY(-10px) scale(1.03);
            box-shadow: 
                0 25px 50px rgba(0, 0, 0, 0.15),
                0 10px 20px rgba(0, 0, 0, 0.1);
            background: rgba(255, 255, 255, 0.95);
        }

        .brand-block:hover::before {
            left: 100%;
        }

        .brand-block:hover::after {
            opacity: 1;
        }

        .brand-block img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
            transition: all 0.3s ease;
            filter: grayscale(0.2) opacity(0.8);
            position: relative;
            z-index: 3;
        }

        .brand-block:hover img {
            filter: grayscale(0) opacity(1);
            transform: scale(1.05);
        }

        .brand-block:nth-child(1) { animation-delay: 0.1s; }
        .brand-block:nth-child(2) { animation-delay: 0.2s; }
        .brand-block:nth-child(3) { animation-delay: 0.3s; }
        .brand-block:nth-child(4) { animation-delay: 0.4s; }
        .brand-block:nth-child(5) { animation-delay: 0.5s; }
        .brand-block:nth-child(6) { animation-delay: 0.6s; }
        .brand-block:nth-child(7) { animation-delay: 0.7s; }
        .brand-block:nth-child(8) { animation-delay: 0.8s; }
        .brand-block:nth-child(9) { animation-delay: 0.9s; }
        .brand-block:nth-child(10) { animation-delay: 1.0s; }
        .brand-block:nth-child(11) { animation-delay: 1.1s; }
        .brand-block:nth-child(12) { animation-delay: 1.2s; }

        @keyframes slideInUp {
            from {
                opacity: 0;
                transform: translateY(40px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .brand-block {
            animation: slideInUp 0.8s ease-out forwards;
        }

        /* Floating particles effect */
        .brand-section .floating-particle {
            position: absolute;
            width: 6px;
            height: 6px;
            background: rgba(74, 144, 226, 0.3);
            border-radius: 50%;
            pointer-events: none;
            z-index: 1;
        }

        .brand-section .floating-particle:nth-child(1) {
            top: 10%;
            left: 15%;
            animation: float 8s ease-in-out infinite;
            animation-delay: 0s;
        }

        .brand-section .floating-particle:nth-child(2) {
            top: 20%;
            right: 20%;
            animation: float 10s ease-in-out infinite reverse;
            animation-delay: 2s;
            background: rgba(245, 166, 35, 0.3);
        }

        .brand-section .floating-particle:nth-child(3) {
            bottom: 25%;
            left: 25%;
            animation: float 12s ease-in-out infinite;
            animation-delay: 4s;
            background: rgba(126, 211, 33, 0.3);
        }

        .brand-section .floating-particle:nth-child(4) {
            bottom: 15%;
            right: 15%;
            animation: float 9s ease-in-out infinite reverse;
            animation-delay: 1s;
            background: rgba(208, 2, 27, 0.3);
        }

       
        /* Responsive adjustments */
        @media (max-width: 992px) {
            .brand-slider {
                grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
                gap: 25px;
            }
            
            .brand-block {
                height: 100px;
                padding: 20px;
            }
        }

        @media (max-width: 768px) {
            .brand-slider {
                grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
                gap: 20px;
                padding: 30px 0;
            }
            
            .brand-block {
                height: 80px;
                padding: 15px;
                border-radius: 15px;
            }
        }

        @media (max-width: 576px) {
            .brand-slider {
                grid-template-columns: repeat(2, 1fr);
                gap: 15px;
            }
            
            .brand-block {
                height: 70px;
                padding: 10px;
            }
        }

.brand-slider {
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
  gap: 20px; /* jarak antar logo */
}

.brand-block {
  flex: 1 1 150px; /* minimal lebar logo */
  display: flex;
  justify-content: center;
  align-items: center;
}

.brand-block img {
  max-width: 100%;
  height: auto;
  object-fit: contain;
}

/* Responsif untuk HP */
@media (max-width: 768px) {
  .brand-block {
    flex: 1 1 100%;  /* setiap logo full 1 baris */
  }

  .brand-block img {
    max-width: 70%;  /* logo agak kecil biar rapi */
    align-items: center;
    justify-content: center;
    object-fit: contain;
  }
}


        /* Add subtle pulse animation for enhanced visual appeal */
        .brand-block {
            animation: slideInUp 0.8s ease-out forwards, pulse 4s ease-in-out infinite;
        }

        @keyframes pulse {
            0%, 100% { 
                box-shadow: 
                    0 10px 30px rgba(0, 0, 0, 0.1),
                    0 1px 8px rgba(0, 0, 0, 0.06);
            }
            50% { 
                box-shadow: 
                    0 15px 35px rgba(0, 0, 0, 0.12),
                    0 5px 15px rgba(0, 0, 0, 0.08);
            }
        }

        /* Interactive glow effect */
        .brand-block:hover {
            box-shadow: 
                0 25px 50px rgba(0, 0, 0, 0.15),
                0 10px 20px rgba(0, 0, 0, 0.1),
                0 0 30px rgba(74, 144, 226, 0.2);
        }
    </style>
</head>
<body>
    <div class="brand-section">
        <!-- Floating particles -->
        <div class="floating-particle"></div>
        <div class="floating-particle"></div>
        <div class="floating-particle"></div>
        <div class="floating-particle"></div>
        


        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="brand">
                                                      <div class="section-title">
    <h2>Partner Travel Terpercaya</h2>
    <p>Bersama mitra terbaik, kami hadir untuk memudahkan Anda dalam memesan mobil dengan layanan yang aman dan nyaman.</p>
</div>
                    <div class="brand-slider">
                          <div class="brand-block">
                            <img src="<?php echo e(asset('front/assets/media/brands/brand-1.png')); ?>" alt="brand-1">
                        </div>
                        <div class="brand-block">
                            <img src="<?php echo e(asset('front/assets/media/brands/brand-2.png')); ?>" alt="brand-2">
                        </div>
                        <div class="brand-block">
                            <img src="<?php echo e(asset('front/assets/media/brands/brand-3.png')); ?>" alt="brand-3">
                        </div>
                        <div class="brand-block">
                            <img src="<?php echo e(asset('front/assets/media/brands/brand-4.png')); ?>" alt="brand-4">
                        </div>
                        <div class="brand-block">
                            <img src="<?php echo e(asset('front/assets/media/brands/brand-5.png')); ?>" alt="brand-4">
                        </div>
                        <div class="brand-block">
                            <img src="<?php echo e(asset('front/assets/media/brands/brand-6.png')); ?>" alt="brand-5">
                        </div>
                        <div class="brand-block">
                            <img src="<?php echo e(asset('front/assets/media/brands/brand-1.png')); ?>" alt="brand-1">
                        </div>
                        <div class="brand-block">
                            <img src="<?php echo e(asset('front/assets/media/brands/brand-2.png')); ?>" alt="brand-2">
                        </div>
                        <div class="brand-block">
                            <img src="<?php echo e(asset('front/assets/media/brands/brand-3.png')); ?>" alt="brand-3">
                        </div>
                        <div class="brand-block">
                            <img src="<?php echo e(asset('front/assets/media/brands/brand-4.png')); ?>" alt="brand-4">
                        </div>
                        <div class="brand-block">
                            <img src="<?php echo e(asset('front/assets/media/brands/brand-5.png')); ?>" alt="brand-5">
                        </div>
                        <div class="brand-block">
                            <img src="<?php echo e(asset('front/assets/media/brands/brand-6.png')); ?>" alt="brand-6">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
    <script>
        // Intersection Observer for enhanced animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.animationPlayState = 'running';
                }
            });
        }, observerOptions);

        document.querySelectorAll('.brand-block').forEach(block => {
            observer.observe(block);
        });

        // Add interactive click effects
        document.querySelectorAll('.brand-block').forEach(block => {
            block.addEventListener('click', function(e) {
                // Create ripple effect
                const ripple = document.createElement('div');
                const rect = this.getBoundingClientRect();
                const size = Math.max(rect.width, rect.height);
                const x = e.clientX - rect.left - size / 2;
                const y = e.clientY - rect.top - size / 2;
                
                ripple.style.cssText = `
                    position: absolute;
                    border-radius: 50%;
                    background: rgba(74, 144, 226, 0.3);
                    transform: scale(0);
                    animation: ripple 0.6s linear;
                    width: ${size}px;
                    height: ${size}px;
                    left: ${x}px;
                    top: ${y}px;
                    pointer-events: none;
                    z-index: 10;
                `;
                
                this.appendChild(ripple);
                
                setTimeout(() => {
                    ripple.remove();
                }, 600);
            });
        });

        // Add ripple animation
        const style = document.createElement('style');
        style.textContent = `
            @keyframes ripple {
                to {
                    transform: scale(2);
                    opacity: 0;
                }
            }
        `;
        document.head.appendChild(style);
    </script>
</body>
</html>


<?php /**PATH D:\PROJECT KKN\laravel-travel\resources\views/front/home/sections/brand.blade.php ENDPATH**/ ?>