<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="Mid-client-jmQrgo8tnW4k4c6Z"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Car Rental || E-Learning HTML Template">
    <title><?php echo $__env->yieldContent('title', 'Car Rental'); ?></title>
    
    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="<?php echo e(asset('front/assets/media/user/favicon.png')); ?>">

    <!-- All CSS files -->
    <link rel="stylesheet" href="<?php echo e(asset('front/assets/css/vendor/font-awesome.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('front/assets/css/vendor/bootstrap.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('front/assets/css/vendor/slick.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('front/assets/css/vendor/slick-theme.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('front/assets/css/vendor/smoothScorllbar.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('front/assets/css/vendor/classic.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('front/assets/css/vendor/classic.date.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('front/assets/css/app.css')); ?>">

    <!-- Custom CSS untuk Scroll to Top, WhatsApp Button, Modal & Scroll Animations -->
    <style>
        /* Smooth scrolling behavior */
        html {
            scroll-behavior: smooth;
        }

        /* ===== SCROLL ANIMATIONS ===== */
        /* Fade In from Bottom */
        .fade-in {
            opacity: 0;
            transform: translateY(50px);
            transition: all 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }

        .fade-in.animate {
            opacity: 1;
            transform: translateY(0);
        }

        /* Fade In from Left */
        .fade-in-left {
            opacity: 0;
            transform: translateX(-80px);
            transition: all 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }

        .fade-in-left.animate {
            opacity: 1;
            transform: translateX(0);
        }

        /* Fade In from Right */
        .fade-in-right {
            opacity: 0;
            transform: translateX(80px);
            transition: all 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }

        .fade-in-right.animate {
            opacity: 1;
            transform: translateX(0);
        }

        /* Scale In Animation */
        .scale-in {
            opacity: 0;
            transform: scale(0.8);
            transition: all 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }

        .scale-in.animate {
            opacity: 1;
            transform: scale(1);
        }

        /* Rotate In Animation */
        .rotate-in {
            opacity: 0;
            transform: rotateY(90deg);
            transition: all 1s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }

        .rotate-in.animate {
            opacity: 1;
            transform: rotateY(0deg);
        }

        /* Slide Up Animation */
        .slide-up {
            opacity: 0;
            transform: translateY(100px);
            transition: all 1s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }

        .slide-up.animate {
            opacity: 1;
            transform: translateY(0);
        }

        /* Bounce In Animation */
        .bounce-in {
            opacity: 0;
            transform: scale(0.3);
            transition: all 0.8s cubic-bezier(0.68, -0.55, 0.265, 1.55);
        }

        .bounce-in.animate {
            opacity: 1;
            transform: scale(1);
        }

        /* Flip In Animation */
        .flip-in {
            opacity: 0;
            transform: rotateX(-90deg);
            transition: all 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }

        .flip-in.animate {
            opacity: 1;
            transform: rotateX(0deg);
        }

        /* Staggered animation delays */
        .animate-delay-1 { transition-delay: 0.1s; }
        .animate-delay-2 { transition-delay: 0.2s; }
        .animate-delay-3 { transition-delay: 0.3s; }
        .animate-delay-4 { transition-delay: 0.4s; }
        .animate-delay-5 { transition-delay: 0.5s; }
        .animate-delay-6 { transition-delay: 0.6s; }
        .animate-delay-7 { transition-delay: 0.7s; }
        .animate-delay-8 { transition-delay: 0.8s; }

        /* Special animations for specific elements */
        .navbar-animate {
            transform: translateY(-100%);
            transition: transform 0.3s ease-in-out;
        }

        .navbar-animate.show {
            transform: translateY(0);
        }

        /* Loading animations */
        .loading-shimmer {
            background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
            background-size: 200% 100%;
            animation: shimmer 2s infinite;
        }

        @keyframes shimmer {
            0% { background-position: -200% 0; }
            100% { background-position: 200% 0; }
        }

        /* Scroll to Top Button */
        .scrollToTopBtn {
            position: fixed;
            bottom: 80px;
            right: 20px;
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #007bff, #0056b3);
            color: white;
            border: none;
            border-radius: 50%;
            cursor: pointer;
            font-size: 18px;
            box-shadow: 0 4px 15px rgba(0, 123, 255, 0.3);
            z-index: 1000;
            opacity: 0;
            visibility: hidden;
            transform: translateY(20px);
            transition: all 0.3s ease-in-out;
        }

        .scrollToTopBtn:hover {
            background: linear-gradient(135deg, #0056b3, #004085);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 123, 255, 0.4);
        }

        .scrollToTopBtn.show {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .scrollToTopBtn:active {
            transform: scale(0.95);
        }

        /* WhatsApp Button */
        .whatsapp-btn {
            position: fixed;
            bottom: 20px;
            right: 20px;
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #25d366, #128c7e);
            color: white;
            border: none;
            border-radius: 50%;
            cursor: pointer;
            font-size: 28px;
            box-shadow: 0 4px 15px rgba(37, 211, 102, 0.3);
            z-index: 1001;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            transition: all 0.3s ease-in-out;
            animation: pulse 2s infinite;
        }

        .whatsapp-btn:hover {
            background: linear-gradient(135deg, #128c7e, #075e54);
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(37, 211, 102, 0.4);
            color: white;
            text-decoration: none;
            animation: none;
        }

        .whatsapp-btn:active {
            transform: scale(0.95);
        }

        /* WhatsApp SVG Icon */
        .whatsapp-btn svg {
            width: 36px;
            height: 36px;
        }

        /* Pulse Animation for WhatsApp Button */
        @keyframes pulse {
            0% {
                box-shadow: 0 4px 15px rgba(37, 211, 102, 0.3);
            }
            50% {
                box-shadow: 0 4px 25px rgba(37, 211, 102, 0.5);
            }
            100% {
                box-shadow: 0 4px 15px rgba(37, 211, 102, 0.3);
            }
        }

        /* WhatsApp Confirmation Modal */
        .whatsapp-modal {
            display: none;
            position: fixed;
            z-index: 9999;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            animation: fadeIn 0.3s ease;
        }

        .whatsapp-modal-content {
            background-color: white;
            margin: 15% auto;
            padding: 0;
            border-radius: 15px;
            width: 90%;
            max-width: 400px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            animation: slideIn 0.3s ease;
        }

        .whatsapp-modal-header {
            background: linear-gradient(135deg, #25d366, #128c7e);
            color: white;
            padding: 20px;
            border-radius: 15px 15px 0 0;
            text-align: center;
            position: relative;
            align-items: center;
        }

        .whatsapp-modal-header img {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            margin-bottom: 15px;
            border: 3px solid white;
            object-fit: contain;
        }

        .whatsapp-modal-header h3 {
            margin: 0;
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .whatsapp-modal-header p {
            margin: 0;
            opacity: 0.9;
            font-size: 14px;
        }

        .whatsapp-modal-body {
            padding: 25px 20px;
            text-align: center;
        }

        .whatsapp-modal-body p {
            margin: 0 0 20px 0;
            color: #666;
            line-height: 1.6;
            font-size: 15px;
        }

        .whatsapp-modal-buttons {
            display: flex;
            gap: 12px;
        }

        .whatsapp-modal-btn {
            flex: 1;
            padding: 14px 20px;
            border: none;
            border-radius: 25px;
            cursor: pointer;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        .btn-whatsapp {
            background: linear-gradient(135deg, #25d366, #128c7e);
            color: white;
        }

        .btn-whatsapp:hover {
            background: linear-gradient(135deg, #128c7e, #075e54);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(37, 211, 102, 0.3);
        }

        .btn-cancel {
            background: #f8f9fa;
            color: #666;
            border: 1px solid #e9ecef;
        }

        .btn-cancel:hover {
            background: #e9ecef;
            transform: translateY(-1px);
        }

        .close {
            color: white;
            position: absolute;
            right: 15px;
            top: 15px;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
            line-height: 1;
            width: 35px;
            height: 35px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            transition: all 0.3s ease;
        }

        .close:hover {
            background-color: rgba(255, 255, 255, 0.2);
            transform: rotate(90deg);
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes slideIn {
            from { transform: translateY(-50px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .scrollToTopBtn {
                bottom: 90px;
                right: 15px;
                width: 45px;
                height: 45px;
                font-size: 16px;
            }
            
            .whatsapp-btn {
                bottom: 20px;
                right: 15px;
                width: 55px;
                height: 55px;
                font-size: 24px;
            }
            
            .whatsapp-btn svg {
                width: 28px;
                height: 28px;
            }

            .whatsapp-modal-content {
                margin: 20% auto;
                width: 95%;
            }

            /* Reduce animation distance on mobile */
            .fade-in {
                transform: translateY(30px);
            }

            .fade-in-left {
                transform: translateX(-50px);
            }

            .fade-in-right {
                transform: translateX(50px);
            }

            .slide-up {
                transform: translateY(60px);
            }
        }

        @media (max-width: 480px) {
            .scrollToTopBtn {
                bottom: 85px;
                right: 10px;
                width: 40px;
                height: 40px;
                font-size: 14px;
            }
            
            .whatsapp-btn {
                bottom: 15px;
                right: 10px;
                width: 50px;
                height: 50px;
                font-size: 20px;
            }
            
            .whatsapp-btn svg {
                width: 24px;
                height: 24px;
            }

            .whatsapp-modal-content {
                margin: 25% auto;
            }

            .whatsapp-modal-header {
                padding: 20px 15px;
            }

            .whatsapp-modal-body {
                padding: 20px 15px;
            }
        }

        /* Prefers reduced motion for accessibility */
        @media (prefers-reduced-motion: reduce) {
            .fade-in, .fade-in-left, .fade-in-right, .scale-in, .rotate-in, .slide-up, .bounce-in, .flip-in {
                transition: none;
                opacity: 1;
                transform: none;
            }
            
            html {
                scroll-behavior: auto;
            }
        }

        /* Additional utility classes */
        .animate-on-hover:hover {
            transform: translateY(-5px);
            transition: transform 0.3s ease;
        }

        .animate-on-hover:hover img {
            transform: scale(1.05);
            transition: transform 0.3s ease;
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

<body class="x-hidden">
    <!-- PRELOADER START -->
    <div id="preloader">
        <div class="spinner"></div>
        <div id="content"></div>
    </div>
    <!-- PRELOADER END -->

    <!-- HEADER MENU START -->
    <?php echo $__env->make('partials.header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <!-- HEADER MENU END -->

    <!-- Main Content -->
    <main>
        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <!-- WhatsApp Confirmation Modal -->
    <div id="whatsappModal" class="whatsapp-modal">
        <div class="whatsapp-modal-content">
            <div class="whatsapp-modal-header">
                <span class="close">&times;</span>
                <!-- Ganti src dengan logo perusahaan Anda -->
                <img src="/front/assets/media/user/logoAtlas.png" alt="Atlas Transport">
                <h3>Atlas Transport</h3>
                <p>🚗 Car Rental & Tourism Services</p>
            </div>
            <div class="whatsapp-modal-body">
                <p><strong>Hubungi kami sekarang!</strong><br>
                Dapatkan penawaran terbaik untuk layanan car rental dan paket wisata di Lombok.</p>
                <div class="whatsapp-modal-buttons">
                    <button class="whatsapp-modal-btn btn-cancel" onclick="closeWhatsAppModal()">Nanti Saja</button>
                    <button class="whatsapp-modal-btn btn-whatsapp" onclick="openWhatsApp()">💬 Chat Sekarang</button>
                </div>
            </div>
        </div>
    </div>

    <!-- WhatsApp Floating Button -->
    <a href="#" class="whatsapp-btn" title="Chat via WhatsApp">
        <svg viewBox="0 0 32 32" width="32" height="32">
            <path fill="white" d="M19.11 17.205c-.372 0-1.088 1.39-1.518 1.39a.63.63 0 0 1-.315-.1c-.802-.402-1.504-.817-2.163-1.447-.545-.516-1.146-1.29-1.46-1.963a.426.426 0 0 1-.073-.215c0-.33.99-.945.99-1.49 0-.143-.73-2.09-.832-2.335-.143-.372-.214-.487-.6-.487-.187 0-.36-.043-.53-.043-.302 0-.53.115-.746.315-.688.645-1.032 1.318-1.06 2.264v.114c-.015.99.472 1.977 1.017 2.78 1.23 1.82 2.506 3.41 4.554 4.34.616.287 1.164.23 1.85.043.257-.06.57-.047.855-.134.71-.217 1.567-.53 1.867-1.18.116-.238.145-.602.072-.71-.132-.17-.702-.315-1.05-.49-1.585-.802-1.38-.874-1.565-.874"/>
            <path fill="white" d="M15.867 4.904c-5.423 0-9.837 4.414-9.837 9.837 0 1.773.474 3.432 1.302 4.866L5.438 23.69l4.197-1.86c1.35.73 2.895 1.145 4.532 1.145 5.423 0 9.837-4.414 9.837-9.837S21.29 4.904 15.867 4.904m0 17.83c-1.502 0-2.895-.402-4.083-1.088l-.29-.173-3.013 1.335 1.335-3.013-.173-.29c-.686-1.188-1.088-2.581-1.088-4.083 0-4.4 3.587-7.987 7.987-7.987s7.987 3.587 7.987 7.987-3.587 7.987-7.987 7.987"/>
            <circle cx="15.867" cy="14.741" r="11.5" fill="none" stroke="white" stroke-width="1"/>
        </svg>
    </a>

    <!-- FOOTER START -->
    <?php echo $__env->make('partials.footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <!-- FOOTER END -->
    
    <!-- Scroll to Top Button -->
    <button class="scrollToTopBtn" title="Kembali ke atas"><i class="fa fa-arrow-up"></i></button>

    <!-- All JS files -->
    <script src="<?php echo e(asset('front/assets/js/vendor/bootstrap.min.js')); ?>"></script>
    <script src="<?php echo e(asset('front/assets/js/vendor/jquery-3.6.3.min.js')); ?>"></script>
    <script src="<?php echo e(asset('front/assets/js/vendor/slick.min.js')); ?>"></script>
    <script src="<?php echo e(asset('front/assets/js/vendor/smooth-scrollbar.js')); ?>"></script>
    <script src="<?php echo e(asset('front/assets/js/vendor/picker.js')); ?>"></script>
    <script src="<?php echo e(asset('front/assets/js/vendor/picker.date.js')); ?>"></script>
    <script src="<?php echo e(asset('front/assets/js/date.js')); ?>"></script>
    <script src="<?php echo e(asset('front/assets/js/app.js')); ?>"></script>

    <!-- Custom JavaScript untuk Scroll to Top, WhatsApp Button, Modal & Scroll Animations -->
    <script>
        // ===== ENHANCED SCROLL ANIMATIONS =====
        class ScrollAnimator {
            constructor() {
                this.animatedElements = [];
                this.threshold = 0.15; // 15% of element visible
                this.observer = null;
                this.init();
            }

            init() {
                // Wait for DOM to be fully loaded
                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', () => {
                        this.setupAnimations();
                        this.startObserver();
                        this.setupNavbarAnimation();
                    });
                } else {
                    this.setupAnimations();
                    this.startObserver();
                    this.setupNavbarAnimation();
                }
            }

            setupAnimations() {
                // Auto-detect elements with animation classes
                const animationClasses = [
                    'fade-in', 'fade-in-left', 'fade-in-right', 
                    'scale-in', 'rotate-in', 'slide-up',
                    'bounce-in', 'flip-in'
                ];

                animationClasses.forEach(className => {
                    const elements = document.querySelectorAll(`.${className}`);
                    elements.forEach(el => {
                        if (!this.animatedElements.includes(el)) {
                            this.animatedElements.push(el);
                        }
                    });
                });

                // Auto-add animation classes to common elements if they don't have any
                this.autoAddAnimations();
            }

            autoAddAnimations() {
                const commonSelectors = [
                    { selector: 'section', animation: 'fade-in' },
                    { selector: '.card', animation: 'scale-in' },
                    { selector: '.col-md-4, .col-lg-4, .col-xl-4, .col-sm-6', animation: 'fade-in-left' },
                    { selector: '.col-md-6, .col-lg-6, .col-xl-6', animation: 'fade-in' },
                    { selector: '.col-md-8, .col-lg-8, .col-xl-8', animation: 'fade-in-right' },
                    { selector: 'h1', animation: 'slide-up' },
                    { selector: 'h2, h3', animation: 'fade-in' },
                    { selector: 'h4, h5, h6', animation: 'fade-in-left' },
                    { selector: '.btn, button[type="submit"]', animation: 'bounce-in' },
                    { selector: 'img:not(.navbar-brand img)', animation: 'scale-in' },
                    { selector: '.img-fluid', animation: 'scale-in' },
                    { selector: 'p', animation: 'fade-in' },
                    { selector: '.feature, .service', animation: 'fade-in-left' },
                    { selector: '.testimonial', animation: 'fade-in-right' },
                    { selector: '.price-card, .pricing-card', animation: 'flip-in' },
                    { selector: '.team-member', animation: 'scale-in' },
                    { selector: '.hero-content', animation: 'slide-up' },
                    { selector: '.about-content', animation: 'fade-in-right' },
                    { selector: '.contact-form', animation: 'fade-in-left' },
                    { selector: '.car-item', animation: 'scale-in' },
                    { selector: '.car-grid .col', animation: 'fade-in-left' }
                ];

                let globalDelay = 0;

                commonSelectors.forEach(({ selector, animation }) => {
                    const elements = document.querySelectorAll(selector);
                    elements.forEach((el, index) => {
                        // Skip if element already has animation class
                        if (this.hasAnimationClass(el)) return;
                        
                        // Skip header, navbar and footer elements
                        if (this.isInExcludedArea(el)) return;

                        // Add animation class
                        el.classList.add(animation);
                        
                        // Add staggered delay for elements in the same container
                        const delayIndex = (globalDelay % 8) + 1;
                        if (elements.length > 1) {
                            el.classList.add(`animate-delay-${delayIndex}`);
                        }

                        // Special handling for alternating animations
                        if (animation === 'fade-in-left' && index % 2 === 1) {
                            el.classList.remove('fade-in-left');
                            el.classList.add('fade-in-right');
                        }

                        this.animatedElements.push(el);
                        globalDelay++;
                    });
                });

                // Add hover animations to interactive elements
                this.addHoverAnimations();
            }

            hasAnimationClass(element) {
                const animationClasses = [
                    'fade-in', 'fade-in-left', 'fade-in-right', 
                    'scale-in', 'rotate-in', 'slide-up',
                    'bounce-in', 'flip-in'
                ];
                return animationClasses.some(className => element.classList.contains(className));
            }

            isInExcludedArea(element) {
                return element.closest('header, nav, footer, .navbar, .nav, #preloader') !== null;
            }

            addHoverAnimations() {
                const hoverElements = document.querySelectorAll('.card, .car-item, .team-member, .service, .feature');
                hoverElements.forEach(el => {
                    if (!el.classList.contains('animate-on-hover')) {
                        el.classList.add('animate-on-hover');
                    }
                });
            }

            startObserver() {
                // Use Intersection Observer for better performance
                this.observer = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            const element = entry.target;
                            
                            // Add animate class with slight delay for smoother effect
                            setTimeout(() => {
                                element.classList.add('animate');
                            }, 50);
                            
                            // Stop observing once animated (performance optimization)
                            this.observer.unobserve(element);
                        }
                    });
                }, {
                    threshold: this.threshold,
                    rootMargin: '0px 0px -50px 0px' // Start animation 50px before element is visible
                });

                // Observe all animation elements
                this.animatedElements.forEach(el => {
                    this.observer.observe(el);
                });
            }

            setupNavbarAnimation() {
                // Animate navbar on scroll
                const navbar = document.querySelector('.navbar, nav, header');
                if (navbar) {
                    let lastScrollTop = 0;
                    const navHeight = navbar.offsetHeight;

                    window.addEventListener('scroll', () => {
                        const currentScroll = window.pageYOffset || document.documentElement.scrollTop;
                        
                        if (currentScroll > navHeight) {
                            if (currentScroll > lastScrollTop) {
                                // Scrolling down - hide navbar
                                navbar.style.transform = 'translateY(-100%)';
                            } else {
                                // Scrolling up - show navbar
                                navbar.style.transform = 'translateY(0)';
                            }
                        } else {
                            // At top - always show
                            navbar.style.transform = 'translateY(0)';
                        }

                        lastScrollTop = currentScroll <= 0 ? 0 : currentScroll;
                    });
                }
            }

            // Method to manually animate an element
            animateElement(element) {
                if (element && !element.classList.contains('animate')) {
                    element.classList.add('animate');
                }
            }

            // Method to add new elements for observation
            addElement(element, animationType = 'fade-in') {
                if (!this.hasAnimationClass(element)) {
                    element.classList.add(animationType);
                }
                this.animatedElements.push(element);
                
                // If observer is already running, start observing this element
                if (this.observer) {
                    this.observer.observe(element);
                }
            }

            // Method to animate elements on page load (for hero sections)
            animateHeroElements() {
                const heroElements = document.querySelectorAll('.hero *, .banner *, .jumbotron *');
                heroElements.forEach((el, index) => {
                    setTimeout(() => {
                        this.animateElement(el);
                    }, index * 200);
                });
            }

            // Method to create loading placeholders
            createLoadingShimmer(container) {
                const elements = container.querySelectorAll('img, .card, .content');
                elements.forEach(el => {
                    if (!el.classList.contains('loading-shimmer')) {
                        el.classList.add('loading-shimmer');
                        
                        // Remove shimmer after content loads
                        if (el.tagName === 'IMG') {
                            el.addEventListener('load', () => {
                                el.classList.remove('loading-shimmer');
                            });
                        }
                    }
                });
            }
        }

        // Initialize scroll animator
        const scrollAnimator = new ScrollAnimator();

        // Make it globally available for dynamic content
        window.ScrollAnimator = scrollAnimator;

        // ===== ADDITIONAL ANIMATIONS =====
        // Parallax effect for hero sections
        function initParallax() {
            const parallaxElements = document.querySelectorAll('.parallax, .hero-bg');
            
            window.addEventListener('scroll', () => {
                const scrolled = window.pageYOffset;
                const rate = scrolled * -0.5;
                
                parallaxElements.forEach(el => {
                    el.style.transform = `translateY(${rate}px)`;
                });
            });
        }

        // Counter animation
        function animateCounters() {
            const counters = document.querySelectorAll('.counter, .count');
            
            counters.forEach(counter => {
                const target = parseInt(counter.getAttribute('data-count') || counter.textContent);
                let current = 0;
                const increment = target / 100;
                
                const updateCounter = () => {
                    if (current < target) {
                        current += increment;
                        counter.textContent = Math.ceil(current);
                        setTimeout(updateCounter, 20);
                    } else {
                        counter.textContent = target;
                    }
                };
                
                // Start animation when element is visible
                const observer = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            updateCounter();
                            observer.unobserve(entry.target);
                        }
                    });
                });
                
                observer.observe(counter);
            });
        }

        // Typing animation
        function initTypingAnimation() {
            const typingElements = document.querySelectorAll('.typing-text');
            
            typingElements.forEach(el => {
                const text = el.textContent;
                el.textContent = '';
                
                let i = 0;
                const typeWriter = () => {
                    if (i < text.length) {
                        el.textContent += text.charAt(i);
                        i++;
                        setTimeout(typeWriter, 100);
                    }
                };
                
                // Start typing when element is visible
                const observer = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            typeWriter();
                            observer.unobserve(entry.target);
                        }
                    });
                });
                
                observer.observe(el);
            });
        }

        // Initialize all animations when DOM is loaded
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize additional animations
            initParallax();
            animateCounters();
            initTypingAnimation();
            
            // Animate hero elements immediately
            setTimeout(() => {
                scrollAnimator.animateHeroElements();
            }, 500);
        });

        // Scroll to Top Button Functionality
        document.addEventListener('DOMContentLoaded', function() {
            const scrollToTopBtn = document.querySelector('.scrollToTopBtn');
            
            // Show/hide scroll to top button based on scroll position
            window.addEventListener('scroll', function() {
                if (window.pageYOffset > 300) {
                    scrollToTopBtn.classList.add('show');
                } else {
                    scrollToTopBtn.classList.remove('show');
                }
            });
            
            // Smooth scroll to top when button is clicked
            scrollToTopBtn.addEventListener('click', function() {
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            });
        });

        // WhatsApp Modal Functionality
        document.addEventListener('DOMContentLoaded', function() {
            const whatsappBtn = document.querySelector('.whatsapp-btn');
            const modal = document.getElementById('whatsappModal');
            const closeBtn = document.querySelector('.close');
            
            // Show modal when WhatsApp button clicked
            if (whatsappBtn) {
                whatsappBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    modal.style.display = 'block';
                    document.body.style.overflow = 'hidden'; // Prevent background scrolling
                    
                    // Animate modal content
                    const modalContent = modal.querySelector('.whatsapp-modal-content');
                    modalContent.style.animation = 'slideIn 0.3s ease';
                });
            }

            // Close modal when X clicked
            if (closeBtn) {
                closeBtn.addEventListener('click', function() {
                    closeWhatsAppModal();
                });
            }

            // Close modal when clicking outside
            window.addEventListener('click', function(event) {
                if (event.target === modal) {
                    closeWhatsAppModal();
                }
            });

            // Close modal on ESC key press
            document.addEventListener('keydown', function(event) {
                if (event.key === 'Escape' && modal.style.display === 'block') {
                    closeWhatsAppModal();
                }
            });
        });

        // Function to close WhatsApp modal with animation
        function closeWhatsAppModal() {
            const modal = document.getElementById('whatsappModal');
            const modalContent = modal.querySelector('.whatsapp-modal-content');
            
            // Animate out
            modalContent.style.animation = 'slideOut 0.3s ease';
            
            setTimeout(() => {
                modal.style.display = 'none';
                document.body.style.overflow = 'auto'; // Restore scrolling
                modalContent.style.animation = ''; // Reset animation
            }, 300);
        }

        // Function to open WhatsApp
        function openWhatsApp() {
            // ===== KONFIGURASI WHATSAPP - GANTI SESUAI KEBUTUHAN =====
            const phoneNumber = '6287865312090'; // Ganti dengan nomor WhatsApp Anda (format: 62xxxxx)
            const companyName = 'Atlas Transport'; // Nama perusahaan
            const currentPage = window.location.pathname;
            let pageContext = 'website';
            
            // Detect current page for context
            if (currentPage.includes('cars')) {
                pageContext = 'halaman mobil';
            } else if (currentPage.includes('about')) {
                pageContext = 'halaman tentang kami';
            } else if (currentPage.includes('contact')) {
                pageContext = 'halaman kontak';
            } else if (currentPage.includes('booking')) {
                pageContext = 'halaman booking';
            }
            
            const message = `Halo *${companyName}*! 👋

Saya mengunjungi ${pageContext} Anda dan tertarik dengan layanan car rental yang ditawarkan.

Bisakah Anda memberikan informasi mengenai:
🚗 Harga Booking Mobil
🚙 Jenis mobil yang tersedia  
🗺️ Paket wisata yang ditawarkan
📋 Syarat dan ketentuan rental

Terima kasih! 🙏✨`;
            
            // Menggunakan URL API WhatsApp
            const whatsappUrl = `https://api.whatsapp.com/send?phone=${phoneNumber}&text=${encodeURIComponent(message)}`;
            
            // Close modal and open WhatsApp
            closeWhatsAppModal();
            
            // Small delay to ensure smooth transition
            setTimeout(() => {
                window.open(whatsappUrl, '_blank');
            }, 300);
        }

        // ===== PERFORMANCE OPTIMIZATIONS =====
        // Lazy loading for images
        function initLazyLoading() {
            const images = document.querySelectorAll('img[data-src]');
            
            const imageObserver = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const img = entry.target;
                        img.src = img.dataset.src;
                        img.classList.remove('loading-shimmer');
                        imageObserver.unobserve(img);
                    }
                });
            });
            
            images.forEach(img => {
                img.classList.add('loading-shimmer');
                imageObserver.observe(img);
            });
        }

        // Initialize lazy loading
        document.addEventListener('DOMContentLoaded', initLazyLoading);

        // Smooth scroll for anchor links
        document.addEventListener('DOMContentLoaded', function() {
            const anchorLinks = document.querySelectorAll('a[href^="#"]');
            
            anchorLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    
                    const targetId = this.getAttribute('href');
                    const targetElement = document.querySelector(targetId);
                    
                    if (targetElement) {
                        targetElement.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                });
            });
        });

        // Add slideOut animation for modal
        const additionalStyles = `
            @keyframes slideOut {
                from { transform: translateY(0); opacity: 1; }
                to { transform: translateY(-50px); opacity: 0; }
            }
        `;
        
        // Inject additional styles
        const styleSheet = document.createElement('style');
        styleSheet.textContent = additionalStyles;
        document.head.appendChild(styleSheet);

        // ===== UTILITY FUNCTIONS =====
        // Function to manually trigger animations for dynamic content
        window.triggerScrollAnimations = function() {
            scrollAnimator.setupAnimations();
        };

        // Function to add animation to specific element
        window.addScrollAnimation = function(element, animationType = 'fade-in') {
            scrollAnimator.addElement(element, animationType);
        };

        // Function to create staggered animations for a container
        window.animateContainer = function(containerSelector, animationType = 'fade-in', delay = 100) {
            const container = document.querySelector(containerSelector);
            if (container) {
                const children = container.children;
                Array.from(children).forEach((child, index) => {
                    setTimeout(() => {
                        child.classList.add(animationType, 'animate');
                    }, index * delay);
                });
            }
        };

        console.log('🎨 Atlas Transport - Scroll Animations Initialized!');
        console.log('📱 Available functions: triggerScrollAnimations(), addScrollAnimation(), animateContainer()');
    </script>
</body>
</html><?php /**PATH D:\PROJECT KKN\laravel-travel\resources\views/layouts/front.blade.php ENDPATH**/ ?>