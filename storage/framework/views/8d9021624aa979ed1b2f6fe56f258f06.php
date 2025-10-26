<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modern Professional Header</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#f0f9ff',
                            100: '#e0f2fe',
                            200: '#bae6fd',
                            300: '#7dd3fc',
                            400: '#38bdf8',
                            500: '#0ea5e9',
                            600: '#0284c7',
                            700: '#0369a1',
                            800: '#075985',
                            900: '#0c4a6e'
                        }
                    },
                    animation: {
                        'fade-in': 'fadeIn 0.5s ease-in-out',
                        'slide-down': 'slideDown 0.3s ease-out',
                        'slide-in-right': 'slideInRight 0.4s ease-out',
                        'bounce-subtle': 'bounceSubtle 2s infinite',
                        'glow': 'glow 2s ease-in-out infinite alternate'
                    },
                    keyframes: {
                        fadeIn: {
                            '0%': { opacity: '0', transform: 'translateY(-10px)' },
                            '100%': { opacity: '1', transform: 'translateY(0)' }
                        },
                        slideDown: {
                            '0%': { opacity: '0', transform: 'translateY(-20px)' },
                            '100%': { opacity: '1', transform: 'translateY(0)' }
                        },
                        slideInRight: {
                            '0%': { opacity: '0', transform: 'translateX(100%)' },
                            '100%': { opacity: '1', transform: 'translateX(0)' }
                        },
                        bounceSubtle: {
                            '0%, 100%': { transform: 'translateY(0px)' },
                            '50%': { transform: 'translateY(-5px)' }
                        },
                        glow: {
                            '0%': { boxShadow: '0 0 5px rgba(59, 130, 246, 0.5)' },
                            '100%': { boxShadow: '0 0 20px rgba(59, 130, 246, 0.8), 0 0 30px rgba(59, 130, 246, 0.4)' }
                        }
                    }
                }
            }
        }
    </script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');
        
        body {
            font-family: 'Inter', sans-serif;
        }
        
        /* Force remove all text decorations globally untuk nav links */
        a.nav-link, a.nav-link:hover, a.nav-link:focus, a.nav-link:active, a.nav-link:visited {
            text-decoration: none !important;
            border-bottom: none !important;
            text-underline-offset: none !important;
            text-decoration-line: none !important;
        }
        
        .glass-effect {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .nav-link {
            position: relative;
            overflow: hidden;
            text-decoration: none !important;
        }
        
        .nav-link::before {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, #3b82f6, #8b5cf6);
            transition: width 0.3s ease-in-out;
        }
        
        /* Reset semua underline */
        .nav-link, .nav-link:hover, .nav-link:focus, .nav-link:active, .nav-link:visited {
            text-decoration: none !important;
        }
        
        /* HANYA tampilkan garis bawah kustom saat hover untuk non-active links */
        .nav-link:not(.active):hover::before {
            width: 100%;
        }
        
        /* Tampilkan garis bawah kustom untuk halaman aktif saja */
        .nav-link.active::before {
            width: 100% !important;
        }
        
        /* Reset untuk memastikan tidak ada underline default */
        .nav-link.active {
            text-decoration: none !important;
        }
        
        /* Modern Hamburger Menu Styles */
        .hamburger {
            cursor: pointer;
            width: 24px;
            height: 24px;
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-around;
            padding: 4px 0;
        }
        
        .hamburger-line {
            width: 100%;
            height: 2px;
            background-color: #374151;
            border-radius: 2px;
            transition: all 0.3s cubic-bezier(0.68, -0.55, 0.265, 1.55);
        }
        
        .hamburger.active .hamburger-line:nth-child(1) {
            transform: rotate(45deg) translate(5px, 5px);
        }
        
        .hamburger.active .hamburger-line:nth-child(2) {
            opacity: 0;
            transform: translateX(20px);
        }
        
        .hamburger.active .hamburger-line:nth-child(3) {
            transform: rotate(-45deg) translate(7px, -6px);
        }
        
        /* Mobile Menu Overlay */
        .mobile-overlay {
            position: fixed;
            top: 0;
            right: 0;
            width: 100vw;
            height: 100vh;
            background: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(8px);
            z-index: 40;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }
        
        .mobile-overlay.active {
            opacity: 1;
            visibility: visible;
        }
        
        /* Ukuran sidebar diperkecil dari 280px ke 240px */
        .mobile-menu {
            position: fixed;
            top: 0;
            right: 0;
            width: 240px;
            height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            z-index: 50;
            transform: translateX(100%);
            transition: transform 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            overflow-y: auto;
        }
        
        .mobile-menu.active {
            transform: translateX(0);
        }
        
        .btn-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            background-size: 200% 200%;
            animation: gradient 3s ease infinite;
        }
        
        .btn-gradient:hover {
            animation-duration: 0.5s;
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
        }
        
        @keyframes gradient {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        
        .logo-glow {
            filter: drop-shadow(0 0 10px rgba(59, 130, 246, 0.3));
        }
        
        .notification-dot {
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }
        
        /* Mobile Menu Items Animation */
        .mobile-menu-item {
            opacity: 0;
            transform: translateX(30px);
            transition: all 0.3s ease;
            /* Pastikan semua item memiliki tinggi yang sama */
            min-height: 60px;
            display: flex;
            align-items: center;
            text-decoration: none !important;
        }
        
        /* Untuk text yang panjang, buat bisa wrap tapi tetap rapi */
        .mobile-menu-item .mobile-nav-text {
            line-height: 1.3;
            word-wrap: break-word;
            hyphens: auto;
            text-decoration: none !important;
        }
        
        /* Pastikan icon container tetap konsisten */
        .mobile-menu-item .w-8 {
            flex-shrink: 0; /* Prevent icon from shrinking */
        }
        
        .mobile-menu.active .mobile-menu-item {
            opacity: 1;
            transform: translateX(0);
            text-decoration: none !important;
        }
        
        .mobile-menu.active .mobile-menu-item:nth-child(1) { transition-delay: 0.1s; }
        .mobile-menu.active .mobile-menu-item:nth-child(2) { transition-delay: 0.15s; }
        .mobile-menu.active .mobile-menu-item:nth-child(3) { transition-delay: 0.2s; }
        .mobile-menu.active .mobile-menu-item:nth-child(4) { transition-delay: 0.25s; }
        .mobile-menu.active .mobile-menu-item:nth-child(5) { transition-delay: 0.3s; }
        .mobile-menu.active .mobile-menu-item:nth-child(6) { transition-delay: 0.35s; }
        
        /* Language selector styles */
        .language-btn.active {
            background: rgba(59, 130, 246, 0.2);
            border-color: rgba(59, 130, 246, 0.3);
        }
        
       
        
        .sidebar a[href="<?php echo e(url('/')); ?>"] {
    text-decoration: none !important;
}

    </style>
</head>
<body class="bg-gradient-to-br from-slate-50 to-blue-50 min-h-screen">
    <!-- Header -->
    <header class="fixed top-0 left-0 right-0 z-30 transition-all duration-300" id="header">
        <div class="glass-effect shadow-lg">
            <div class="container mx-auto px-4 lg:px-8">
                <nav class="flex items-center justify-between h-16 sm:h-20">
                    <!-- Logo - Fixed positioning -->
                    <div class="logo-container space-x-3 animate-fade-in">
                        <div class="relative">
                            <img src="/front/assets/media/user/Logo_Atlas_Transport.png" 
                                 alt="Atlas Transport Logo" 
                                 class="h-8 sm:h-12 w-auto logo-glow transition-transform hover:scale-105">
                            <div class="absolute -top-1 -right-1 w-2 h-2 sm:w-3 sm:h-3 bg-green-500 rounded-full notification-dot"></div>
                        </div>
                    </div>

                    <!-- Desktop Navigation -->
                    <div class="hidden xl:flex items-center space-x-8">
                        <a href="/" class="nav-link text-gray-700 hover:text-blue-600 font-medium transition-all duration-300 py-2 px-1" data-page="home">
                            <i class="fas fa-home mr-2 text-sm"></i><span class="nav-text">Home</span>
                        </a>
                        <a href="/about" class="nav-link text-gray-700 hover:text-blue-600 font-medium transition-all duration-300 py-2 px-1" data-page="about">
                            <i class="fas fa-info-circle mr-2 text-sm"></i><span class="nav-text">Tentang Kami</span>
                        </a>
                        <div class="relative group">
                            <a href="/rental" class="nav-link text-gray-700 hover:text-blue-600 font-medium transition-all duration-300 py-2 px-1" data-page="rental">
                                <i class="fas fa-car mr-2 text-sm"></i><span class="nav-text">Booking Mobil</span>
                            </a>
                        </div>
                        <a href="/blogs" class="nav-link text-gray-700 hover:text-blue-600 font-medium transition-all duration-300 py-2 px-1" data-page="blogs">
                            <i class="fas fa-blog mr-2 text-sm"></i><span class="nav-text">Rekomendasi Destinasi</span>
                        </a>
                        <a href="/contact" class="nav-link text-gray-700 hover:text-blue-600 font-medium transition-all duration-300 py-2 px-1" data-page="contact">
                            <i class="fas fa-phone mr-2 text-sm"></i><span class="nav-text">Kontak</span>
                        </a>
                    </div>

                    <!-- Right Side Actions -->
                    <div class="flex items-center space-x-4">
                        <!-- Language Selector Desktop -->
                        <div class="hidden xl:flex items-center space-x-2">
                            <button class="language-btn flex items-center space-x-2 px-3 py-2 rounded-lg border transition-all duration-300" data-lang="id" onclick="switchLanguage('id')">
                                <img src="https://flagcdn.com/w20/id.png" alt="ID" class="w-4 h-4">
                                <span class="text-sm font-medium">ID</span>
                            </button>
                            <button class="language-btn flex items-center space-x-2 px-3 py-2 rounded-lg border transition-all duration-300" data-lang="en" onclick="switchLanguage('en')">
                                <img src="https://flagcdn.com/w20/us.png" alt="EN" class="w-4 h-4">
                                <span class="text-sm font-medium">EN</span>
                            </button>
                        </div>
                        
                        <!-- Modern Mobile Menu Button -->
                        <button class="xl:hidden flex items-center justify-center w-10 h-10 rounded-lg hover:bg-gray-100 transition-colors" onclick="toggleMobileMenu()" id="mobileMenuButton">
                            <div class="hamburger" id="hamburger">
                                <div class="hamburger-line"></div>
                                <div class="hamburger-line"></div>
                                <div class="hamburger-line"></div>
                            </div>
                        </button>
                    </div>
                </nav>
            </div>
        </div>
    </header>

    <!-- Mobile Menu Overlay -->
    <div class="mobile-overlay xl:hidden" id="mobileOverlay" onclick="toggleMobileMenu()"></div>

    <!-- Modern Mobile Menu -->
    <div class="mobile-menu xl:hidden" id="mobileMenu">
        <div class="p-5 pt-16">
            <!-- Close Button -->
            <div class="absolute top-5 right-5">
                <button onclick="toggleMobileMenu()" class="w-8 h-8 rounded-full bg-white/20 flex items-center justify-center text-white hover:bg-white/30 transition-colors">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <!-- Logo Section -->
            <div class="flex flex-col items-center mb-6 pb-5 border-b border-white/20">
                <div class="relative mb-3">
                    <img src="/front/assets/media/user/Logo_Atlas_Transport.png" 
                         alt="Atlas Transport Logo" 
                         class="h-12 w-auto filter brightness-0 invert transition-transform hover:scale-105">
                    <div class="absolute -top-1 -right-1 w-2 h-2 bg-green-400 rounded-full animate-pulse"></div>
                </div>
                <h2 class="text-white font-bold text-lg">Atlas Transport</h2>
                <p class="text-white/70 text-xs text-center mt-1">Your Premium Transport Solution</p>
            </div>

            <!-- Mobile Navigation Items -->
            <div class="space-y-1">
                <a href="/" class="mobile-menu-item flex items-center px-3 py-4 text-white hover:bg-white/10 rounded-xl transition-all duration-300 min-h-[60px]" data-page="home">
                    <div class="w-8 h-8 rounded-lg bg-white/20 flex items-center justify-center mr-3 flex-shrink-0">
                        <i class="fas fa-home text-white text-sm"></i>
                    </div>
                    <span class="font-medium text-sm mobile-nav-text">Home</span>
                </a>
                
                <a href="/about" class="mobile-menu-item flex items-center px-3 py-4 text-white hover:bg-white/10 rounded-xl transition-all duration-300 min-h-[60px]" data-page="about">
                    <div class="w-8 h-8 rounded-lg bg-white/20 flex items-center justify-center mr-3 flex-shrink-0">
                        <i class="fas fa-info-circle text-white text-sm"></i>
                    </div>
                    <span class="font-medium text-sm mobile-nav-text">Tentang Kami</span>
                </a>
                
                <a href="/rental" class="mobile-menu-item flex items-center px-3 py-4 text-white hover:bg-white/10 rounded-xl transition-all duration-300 min-h-[60px]" data-page="rental">
                    <div class="w-8 h-8 rounded-lg bg-white/20 flex items-center justify-center mr-3 flex-shrink-0">
                        <i class="fas fa-car text-white text-sm"></i>
                    </div>
                    <span class="font-medium text-sm mobile-nav-text">Booking Mobil</span>
                </a>
                
                <a href="/blogs" class="mobile-menu-item flex items-center px-3 py-4 text-white hover:bg-white/10 rounded-xl transition-all duration-300 min-h-[60px]" data-page="blogs">
                    <div class="w-8 h-8 rounded-lg bg-white/20 flex items-center justify-center mr-3 flex-shrink-0">
                        <i class="fas fa-blog text-white text-sm"></i>
                    </div>
                    <span class="font-medium text-sm mobile-nav-text line-clamp-2">Destinasi</span>
                </a>
                
                <a href="/contact" class="mobile-menu-item flex items-center px-3 py-4 text-white hover:bg-white/10 rounded-xl transition-all duration-300 min-h-[60px]" data-page="contact">
                    <div class="w-8 h-8 rounded-lg bg-white/20 flex items-center justify-center mr-3 flex-shrink-0">
                        <i class="fas fa-phone text-white text-sm"></i>
                    </div>
                    <span class="font-medium text-sm mobile-nav-text">Kontak</span>
                </a>
            </div>

            <!-- Language Selector Mobile -->
            <div class="mt-5 pt-4 border-t border-white/20">
                <p class="text-white/70 text-xs mb-2 text-center">Language</p>
                <div class="flex items-center justify-center space-x-3">
                    <button class="mobile-lang-btn flex items-center space-x-2 px-3 py-2 rounded-lg bg-white/20 text-white transition-all" data-lang="id" onclick="switchLanguage('id')">
                        <img src="https://flagcdn.com/w20/id.png" alt="ID" class="w-4 h-4">
                        <span class="text-sm">ID</span>
                    </button>
                    <button class="mobile-lang-btn flex items-center space-x-2 px-3 py-2 rounded-lg bg-white/10 text-white/70 transition-all" data-lang="en" onclick="switchLanguage('en')">
                        <img src="https://flagcdn.com/w20/us.png" alt="EN" class="w-4 h-4">
                        <span class="text-sm">EN</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Search Overlay -->
    <div class="fixed inset-0 bg-black/50 backdrop-blur-sm z-50 opacity-0 invisible transition-all duration-300" id="searchOverlay">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl transform scale-95 transition-transform duration-300" id="searchModal">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-xl font-semibold text-gray-800">Search</h3>
                        <button class="w-8 h-8 rounded-full bg-gray-100 hover:bg-gray-200 flex items-center justify-center transition-colors" onclick="toggleSearch()">
                            <i class="fas fa-times text-gray-600"></i>
                        </button>
                    </div>
                    <div class="relative">
                        <input type="text" placeholder="What are you looking for?" class="w-full px-4 py-4 pl-12 text-lg rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none">
                        <i class="fas fa-search absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400 text-lg"></i>
                    </div>
                    <div class="mt-6">
                        <p class="text-sm text-gray-500 mb-3">Popular searches:</p>
                        <div class="flex flex-wrap gap-2">
                            <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-sm cursor-pointer hover:bg-blue-200 transition-colors">Car Rental</span>
                            <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-sm cursor-pointer hover:bg-blue-200 transition-colors">Driver Service</span>
                            <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-sm cursor-pointer hover:bg-blue-200 transition-colors">Airport Transfer</span>
                            <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-sm cursor-pointer hover:bg-blue-200 transition-colors">Wedding Car</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Language translations
        const translations = {
            id: {
                home: "Home",
                about: "Tentang Kami",
                booking: "Booking Mobil",
                destination: "Rekomendasi Destinasi",
                contact: "Kontak"
            },
            en: {
                home: "Home",
                about: "About Us", 
                booking: "Car Booking",
                destination: "Destination Recommendations",
                contact: "Contact"
            }
        };

        let currentLanguage = 'id';

        // Switch Language Function
        function switchLanguage(lang) {
            currentLanguage = lang;
            
            // Update desktop language buttons
            document.querySelectorAll('.language-btn').forEach(btn => {
                btn.classList.remove('active');
                if (btn.dataset.lang === lang) {
                    btn.classList.add('active');
                }
            });
            
            // Update mobile language buttons
            document.querySelectorAll('.mobile-lang-btn').forEach(btn => {
                btn.classList.remove('bg-white/20');
                btn.classList.add('bg-white/10');
                btn.classList.remove('text-white');
                btn.classList.add('text-white/70');
                
                if (btn.dataset.lang === lang) {
                    btn.classList.add('bg-white/20');
                    btn.classList.remove('bg-white/10');
                    btn.classList.add('text-white');
                    btn.classList.remove('text-white/70');
                }
            });
            
            // Update navigation text
            document.querySelectorAll('.nav-text').forEach((element, index) => {
                const keys = ['home', 'about', 'booking', 'destination', 'contact'];
                element.textContent = translations[lang][keys[index]];
            });
            
            // Update mobile navigation text
            document.querySelectorAll('.mobile-nav-text').forEach((element, index) => {
                const keys = ['home', 'about', 'booking', 'destination', 'contact'];
                element.textContent = translations[lang][keys[index]];
            });
        }

        // Set active navigation
        function setActiveNavigation() {
            const currentPath = window.location.pathname;
            
            // Remove active class from all nav links first
            document.querySelectorAll('.nav-link').forEach(link => {
                link.classList.remove('active');
                // Explicitly remove any text decoration
                link.style.textDecoration = 'none';
            });
            
            // Add active class based on current path
            if (currentPath === '/' || currentPath === '/home') {
                const homeLink = document.querySelector('a[href="/"]');
                if (homeLink) {
                    homeLink.classList.add('active');
                    homeLink.style.textDecoration = 'none'; // Force remove underline
                }
            } else if (currentPath.includes('/about')) {
                const aboutLink = document.querySelector('a[href="/about"]');
                if (aboutLink) {
                    aboutLink.classList.add('active');
                    aboutLink.style.textDecoration = 'none';
                }
            } else if (currentPath.includes('/rental')) {
                const rentalLink = document.querySelector('a[href="/rental"]');
                if (rentalLink) {
                    rentalLink.classList.add('active');
                    rentalLink.style.textDecoration = 'none';
                }
            } else if (currentPath.includes('/blogs')) {
                const blogsLink = document.querySelector('a[href="/blogs"]');
                if (blogsLink) {
                    blogsLink.classList.add('active');
                    blogsLink.style.textDecoration = 'none';
                }
            } else if (currentPath.includes('/contact')) {
                const contactLink = document.querySelector('a[href="/contact"]');
                if (contactLink) {
                    contactLink.classList.add('active');
                    contactLink.style.textDecoration = 'none';
                }
            }
        }

        // Modern Mobile Menu Toggle
        function toggleMobileMenu() {
            const mobileMenu = document.getElementById('mobileMenu');
            const mobileOverlay = document.getElementById('mobileOverlay');
            const hamburger = document.getElementById('hamburger');
            
            const isActive = mobileMenu.classList.contains('active');
            
            if (isActive) {
                // Close menu
                mobileMenu.classList.remove('active');
                mobileOverlay.classList.remove('active');
                hamburger.classList.remove('active');
                document.body.style.overflow = 'auto';
            } else {
                // Open menu
                mobileMenu.classList.add('active');
                mobileOverlay.classList.add('active');
                hamburger.classList.add('active');
                document.body.style.overflow = 'hidden';
            }
        }

        // Search Toggle
        function toggleSearch() {
            const overlay = document.getElementById('searchOverlay');
            const modal = document.getElementById('searchModal');
            
            if (overlay.classList.contains('opacity-0')) {
                overlay.classList.remove('opacity-0', 'invisible');
                overlay.classList.add('opacity-100', 'visible');
                modal.classList.remove('scale-95');
                modal.classList.add('scale-100');
                document.body.style.overflow = 'hidden';
            } else {
                overlay.classList.add('opacity-0', 'invisible');
                overlay.classList.remove('opacity-100', 'visible');
                modal.classList.add('scale-95');
                modal.classList.remove('scale-100');
                document.body.style.overflow = 'auto';
            }
        }

        // Header Scroll Effect
        window.addEventListener('scroll', function() {
            const header = document.getElementById('header');
            if (window.scrollY > 50) {
                header.classList.add('shadow-xl');
            } else {
                header.classList.remove('shadow-xl');
            }
        });

        // Close menu when clicking on menu links
        document.querySelectorAll('.mobile-menu-item').forEach(link => {
            link.addEventListener('click', function() {
                toggleMobileMenu();
            });
        });

        // Close search when pressing Escape
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                const overlay = document.getElementById('searchOverlay');
                const mobileMenu = document.getElementById('mobileMenu');
                
                if (!overlay.classList.contains('opacity-0')) {
                    toggleSearch();
                }
                
                if (mobileMenu.classList.contains('active')) {
                    toggleMobileMenu();
                }
            }
        });

        // Initialize on load
        window.addEventListener('load', function() {
            document.body.classList.add('loaded');
            setActiveNavigation();
            switchLanguage('id'); // Set default language
            
            // Force remove all text decorations dari nav links
            setTimeout(() => {
                document.querySelectorAll('.nav-link').forEach(link => {
                    link.style.textDecoration = 'none';
                    
                    // Remove any existing underlines from browser default
                    link.addEventListener('mouseenter', function() {
                        this.style.textDecoration = 'none';
                    });
                    
                    link.addEventListener('mouseleave', function() {
                        this.style.textDecoration = 'none';
                    });
                });
            }, 100);
        });

        // Prevent menu close when clicking inside menu
        document.getElementById('mobileMenu').addEventListener('click', function(e) {
            e.stopPropagation();
        });

        // Update active navigation on page change (for SPA)
        window.addEventListener('popstate', setActiveNavigation);
    </script>
</body>
</html><?php /**PATH D:\PROJECT KKN\laravel-travel\resources\views/partials/header.blade.php ENDPATH**/ ?>