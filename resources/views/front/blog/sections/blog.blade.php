<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wisata Lombok Rembitan - Jelajahi Pesona Pulau Seribu Masjid</title>
    
    <!-- Preload critical fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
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
            
            /* Spacing */
            --space-xs: 0.25rem;
            --space-sm: 0.5rem;
            --space-md: 1rem;
            --space-lg: 1.5rem;
            --space-xl: 2rem;
            --space-2xl: 3rem;
            --space-3xl: 4rem;
            
            /* Border radius */
            --radius-sm: 0.375rem;
            --radius-md: 0.5rem;
            --radius-lg: 0.75rem;
            --radius-xl: 1rem;
            --radius-2xl: 1.5rem;
            --radius-full: 9999px;
            
            /* Shadows */
            --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
            --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
            --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1);
            --shadow-xl: 0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1);
            --shadow-2xl: 0 25px 50px -12px rgb(0 0 0 / 0.25);
            
            /* Transitions */
            --transition-fast: 0.15s ease;
            --transition-base: 0.3s ease;
            --transition-slow: 0.5s ease;
        }
        
        /* Reset and base styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        html {
            scroll-behavior: smooth;
            font-size: 16px;
        }
        
        body {
            font-family: var(--font-primary);
            line-height: 1.6;
            color: var(--gray-800);
            background: var(--gray-50);
            overflow-x: hidden;
        }
        
        /* Utility classes */
        .container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 var(--space-md);
        }
        
        .text-gradient {
            background: var(--gradient-primary);
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .glass {
            background: var(--glass-bg);
            backdrop-filter: blur(20px);
            border: 1px solid var(--glass-border);
        }
        
        /* Enhanced Hero Section */
        .hero {
            position: relative;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--gradient-hero);
            overflow: hidden;
        }
        
        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url("data:image/svg+xml,%3Csvg width='80' height='80' viewBox='0 0 80 80' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.08'%3E%3Ccircle cx='40' cy='40' r='2'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E") repeat;
            opacity: 0.3;
            animation: float 20s ease-in-out infinite;
        }

        .hero::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(45deg, transparent 20%, rgba(255, 255, 255, 0.05) 50%, transparent 80%);
            animation: shimmer 3s ease-in-out infinite;
        }
        
        .hero-contentblog {
            text-align: center;
            color: var(--white);
            position: relative;
            z-index: 3;
            max-width: 900px;
            padding: var(--space-3xl);
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            margin-top: 50px;
        }
        
        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: var(--space-sm);
            background: var(--glass-bg);
            backdrop-filter: blur(20px);
            border: 2px solid var(--glass-border);
            padding: var(--space-md) var(--space-2xl);
            border-radius: var(--radius-full);
            font-size: 0.6rem;
            font-weight: 600;
            margin-bottom: var(--space-lg);
            animation: fadeInUp 0.8s ease 0.2s both;
            box-shadow: var(--glass-shadow);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .hero-badge i {
            font-size: 0.9rem;
            color: var(--gray-200);
        }
        
        .hero-title {
            font-family: var(--font-display);
            font-size: clamp(1rem, 7vw, 3.5rem);
            font-weight: 800;
            line-height: 1.1;
            margin-bottom: var(--space-2xl);
            animation: fadeInUp 0.8s ease 0.4s both;
            text-shadow: 0 4px 20px rgba(30, 24, 24, 0.49);
        }
        
        .hero-subtitle {
            font-size: clamp(1rem, 1.5vw, 1.1rem);
            opacity: 0.95;
            margin-bottom: var(--space-3xl);
            animation: fadeInUp 0.8s ease 0.6s both;
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
            line-height: 1.7;
            font-weight: 400;
        }

        .hero-cta {
            display: flex;
            gap: var(--space-lg);
            justify-content: center;
            align-items: center;
            flex-wrap: wrap;
            animation: fadeInUp 0.8s ease 0.8s both;
        }

        .hero-btn {
            background: var(--gradient-whatsapp);
            color: var(--white);
            text-decoration: none;
            padding: var(--space-lg) var(--space-xl);
            border-radius: var(--radius-full);
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: var(--space-sm);
            transition: all var(--transition-base);
            font-size: 0.7rem;
            border: none;
            cursor: pointer;
            text-transform: uppercase;
            letter-spacing: 0.2px;
            box-shadow: var(--shadow-xl);
        }

        .hero-btn:hover {
            transform: translateY(-3px) scale(1.05);
            box-shadow: var(--shadow-2xl);
            background: linear-gradient(135deg, #20BA5A 0%, #0F7268 100%);
            color: var(--white);
        }
        
        /* Navigation */
        .nav-section {
            position: sticky;
            top: 0;
            z-index: 100;
            padding: var(--space-lg) 0;
            background: var(--glass-bg);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--glass-border);
        }
        
        .nav-container {
            display: flex;
            flex-wrap: wrap;
            gap: var(--space-lg);
            align-items: center;
            justify-content: space-between;
        }
        
        .filter-tabs {
            display: flex;
            flex-wrap: wrap;
            gap: var(--space-sm);
            background: var(--white);
            padding: var(--space-xs);
            border-radius: var(--radius-full);
            box-shadow: var(--shadow-md);
        }
        
        .filter-tab {
            background: transparent;
            border: none;
            padding: var(--space-sm) var(--space-lg);
            border-radius: var(--radius-full);
            font-weight: 500;
            color: var(--gray-600);
            cursor: pointer;
            transition: all var(--transition-base);
            font-size: 0.875rem;
            display: flex;
            align-items: center;
            gap: var(--space-xs);
            text-decoration: none;
        }
        
        .filter-tab:hover,
        .filter-tab.active {
            background: var(--gradient-primary);
            color: var(--white);
            transform: translateY(-1px);
            box-shadow: var(--shadow-md);
        }
        
        .search-container {
            position: relative;
            max-width: 400px;
            flex: 1;
        }
        
        .search-input {
            width: 100%;
            padding: var(--space-md) var(--space-lg);
            border: 2px solid var(--gray-200);
            border-radius: var(--radius-full);
            font-size: 1rem;
            outline: none;
            transition: all var(--transition-base);
            background: var(--white);
            padding-left: 3rem;
        }
        
        .search-input:focus {
            border-color: var(--secondary);
            box-shadow: 0 0 0 3px rgba(14, 165, 233, 0.1);
        }
        
        .search-icon {
            position: absolute;
            left: var(--space-md);
            top: 50%;
            transform: translateY(-50%);
            color: var(--gray-400);
            width: 20px;
            height: 20px;
        }
        
        /* Content Grid */
        .content-section {
            padding: var(--space-3xl) 0;
        }
        
        .destinations-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: var(--space-2xl);
            margin-top: var(--space-2xl);
        }
        
        .destination-card {
            background: var(--white);
            border-radius: var(--radius-2xl);
            overflow: hidden;
            box-shadow: var(--shadow-lg);
            transition: all var(--transition-base);
            cursor: pointer;
            position: relative;
            border: 1px solid var(--gray-100);
        }
        
        .destination-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-2xl);
        }
        
        .destination-image {
            position: relative;
            height: 240px;
            background: var(--gray-50);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }
        
        .destination-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            transition: transform var(--transition-slow);
        }
        
        .destination-card:hover .destination-image img {
            transform: scale(1.05);
        }
        
        .destination-image-placeholder {
            font-size: 3.5rem;
            color: var(--gray-300);
            animation: float 3s ease-in-out infinite;
        }
        
        .status-badge {
            position: absolute;
            top: var(--space-sm);
            right: var(--space-sm);
            background: var(--success);
            color: var(--white);
            padding: var(--space-xs) var(--space-sm);
            border-radius: var(--radius-full);
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .card-overlay {
            position: absolute;
            top: var(--space-lg);
            left: var(--space-lg);
            display: flex;
            gap: var(--space-sm);
            flex-wrap: wrap;
        }
        
        .overlay-tag {
            background: var(--glass-bg);
            backdrop-filter: blur(10px);
            border: 1px solid var(--glass-border);
            color: var(--white);
            padding: var(--space-xs) var(--space-md);
            border-radius: var(--radius-full);
            font-size: 0.75rem;
            font-weight: 500;
        }
        
        .rating-badge {
            position: absolute;
            bottom: var(--space-lg);
            right: var(--space-lg);
            background: var(--accent);
            color: var(--white);
            padding: var(--space-sm) var(--space-md);
            border-radius: var(--radius-full);
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: var(--space-xs);
            font-size: 0.875rem;
        }
        
        .destination-content {
            padding: var(--space-2xl);
        }
        
        .destination-location {
            color: var(--secondary);
            font-size: 0.875rem;
            font-weight: 600;
            margin-bottom: var(--space-sm);
            display: flex;
            align-items: center;
            gap: var(--space-xs);
        }
        
        .destination-title {
            font-family: var(--font-display);
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--gray-900);
            margin-bottom: var(--space-lg);
            line-height: 1.3;
        }
        
        .destination-description {
            color: var(--gray-600);
            margin-bottom: var(--space-lg);
            line-height: 1.7;
        }
        
        .destination-features {
            display: flex;
            gap: var(--space-lg);
            margin-bottom: var(--space-lg);
        }
        
        .feature {
            display: flex;
            align-items: center;
            gap: var(--space-xs);
            color: var(--gray-600);
            font-size: 0.875rem;
            font-weight: 500;
        }
        
        .feature-icon {
            width: 16px;
            height: 16px;
            color: var(--secondary);
        }
        
        .destination-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: var(--space-lg);
            border-top: 1px solid var(--gray-100);
        }
        
        .booking-actions {
            display: flex;
            flex-direction: column;
            gap: var(--space-sm);
            min-width: 140px;
        }
        
        .price-info {
            flex: 1;
        }
        
        .price-label {
            font-size: 0.875rem;
            color: var(--gray-500);
            margin-bottom: var(--space-xs);
        }
        
        .price-value {
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--secondary);
        }
        
        .explore-btn {
            background: var(--gradient-whatsapp);
            color: var(--white);
            text-decoration: none;
            padding: var(--space-md) var(--space-lg);
            border-radius: var(--radius-full);
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: var(--space-sm);
            transition: all var(--transition-base);
            font-size: 0.875rem;
            border: none;
            cursor: pointer;
        }
        
        .explore-btn:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
            background: linear-gradient(135deg, #20BA5A 0%, #0F7268 100%);
            color: var(--white);
        }
        
        .bank-booking-btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: var(--white);
            text-decoration: none;
            padding: var(--space-sm) var(--space-md);
            border-radius: var(--radius-full);
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: var(--space-xs);
            transition: all var(--transition-base);
            font-size: 0.8rem;
            border: none;
            cursor: pointer;
            text-align: center;
            justify-content: center;
        }
        
        .bank-booking-btn:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
            background: linear-gradient(135deg, #5a67d8 0%, #6b46c1 100%);
            color: var(--white);
        }

        /* Pagination Styles */
        .pagination-container {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-top: var(--space-3xl);
            gap: var(--space-md);
        }

        .pagination-info {
            color: var(--gray-600);
            font-size: 0.9rem;
            margin: 0 var(--space-lg);
        }

        .pagination-btn {
            background: var(--white);
            border: 2px solid var(--gray-200);
            color: var(--gray-700);
            padding: var(--space-md) var(--space-lg);
            border-radius: var(--radius-xl);
            font-weight: 600;
            cursor: pointer;
            transition: all var(--transition-base);
            display: flex;
            align-items: center;
            gap: var(--space-sm);
            font-size: 0.9rem;
            text-decoration: none;
        }

        .pagination-btn:hover:not(:disabled) {
            background: var(--secondary);
            color: var(--white);
            border-color: var(--secondary);
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        .pagination-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            transform: none;
        }

        .pagination-numbers {
            display: flex;
            gap: var(--space-sm);
        }

        .pagination-number {
            background: var(--white);
            border: 2px solid var(--gray-200);
            color: var(--gray-700);
            padding: var(--space-sm) var(--space-md);
            border-radius: var(--radius-lg);
            font-weight: 600;
            cursor: pointer;
            transition: all var(--transition-base);
            min-width: 40px;
            text-align: center;
            font-size: 0.9rem;
        }

        .pagination-number:hover,
        .pagination-number.active {
            background: var(--secondary);
            color: var(--white);
            border-color: var(--secondary);
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }
        
        /* Loading Animation */
        .loading {
            display: none;
            text-align: center;
            padding: var(--space-3xl);
            color: var(--secondary);
        }
        
        .spinner {
            width: 48px;
            height: 48px;
            border: 3px solid var(--gray-200);
            border-top: 3px solid var(--secondary);
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: 0 auto var(--space-lg);
        }
        
        /* No Results */
        .no-results {
            grid-column: 1 / -1;
            text-align: center;
            padding: var(--space-3xl);
            color: var(--gray-500);
        }
        
        .no-results h3 {
            font-size: 1.5rem;
            margin-bottom: var(--space-sm);
            color: var(--gray-700);
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-8px); }
        }

        @keyframes shimmer {
            0% { transform: translateX(-100%); }
            100% { transform: translateX(100%); }
        }
        
        .fade-in {
            animation: fadeInUp 0.6s ease both;
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .hero-contentblog {
                padding: var(--space-xl);
            }

            .hero-cta {
                flex-direction: column;
                align-items: center;
            }

            .hero-btn {
                padding: var(--space-sm) var(--space-lg);
            }
            
            .nav-container {
                flex-direction: column;
                gap: var(--space-lg);
            }
            
            .filter-tabs {
                order: 2;
                width: 100%;
                justify-content: center;
            }
            
            .search-container {
                order: 1;
                max-width: 100%;
            }
            
            .destinations-grid {
                grid-template-columns: 1fr;
                gap: var(--space-xl);
            }
            
            .destination-footer {
                flex-direction: column;
                align-items: stretch;
                gap: var(--space-md);
            }
            
            .booking-actions {
                flex-direction: row;
                justify-content: space-between;
                min-width: auto;
            }
            
            .explore-btn, .bank-booking-btn {
                flex: 1;
                justify-content: center;
                font-size: 0.75rem;
                padding: var(--space-sm);
            }
            
            .destination-features {
                gap: var(--space-md);
            }

            .pagination-container {
                flex-direction: column;
                gap: var(--space-md);
            }

            .pagination-numbers {
                order: 2;
            }

            .pagination-info {
                order: 1;
                margin: 0;
            }
        }
        
        @media (max-width: 480px) {
            .container {
                padding: 0 var(--space-sm);
            }
            
            .filter-tabs {
                flex-direction: column;
                width: 100%;
            }
            
            .filter-tab {
                justify-content: center;
            }
            
            .destination-image {
                height: 200px;
            }
            
            .destination-content {
                padding: var(--space-lg);
            }

            .pagination-btn {
                padding: var(--space-sm) var(--space-md);
                font-size: 0.8rem;
            }
        }
        
        /* Dark mode support */
        @media (prefers-color-scheme: dark) {
            :root {
                --gray-50: #0f172a;
                --gray-100: #1e293b;
                --white: #1e293b;
                --gray-800: #f1f5f9;
                --gray-900: #f8fafc;
            }
        }
        
        /* High contrast mode */
        @media (prefers-contrast: high) {
            .glass {
                background: var(--white);
                border: 2px solid var(--gray-800);
            }
        }
        
        /* Reduced motion */
        @media (prefers-reduced-motion: reduce) {
            * {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
        }
    </style>
</head>
<body>
    <!-- Enhanced Hero Section -->
    <section class="hero">
        <div class="container">
            <div class="hero-contentblog">
                <div class="hero-badge">
                    <i class="fas fa-map-marked-alt"></i>
                    <span>Eksplorasi Pulau Lombok</span>
                </div>
                
                <h1 class="hero-title">
                    Jelajahi Pesona<br>
                    <span class="text-gradient">Lombok Rembitan</span>
                </h1>
                
                <p class="hero-subtitle">
                    Temukan keajaiban budaya, spiritual, dan alam yang memukau di pulau seribu masjid 
                    dengan pengalaman tak terlupakan bersama pemandu lokal terpercaya.
                </p>

                <div class="hero-cta">
                    <a href="#destinations" class="hero-btn">
                        <i class="fas fa-compass"></i>
                        <span>Mulai Eksplorasi</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Navigation -->
    <section class="nav-section" id="destinations">
        <div class="container">
            <div class="nav-container">
                <div class="search-container">
                    <i class="fas fa-search search-icon"></i>
                    <input type="text" class="search-input" placeholder="Cari destinasi wisata Lombok..." id="searchInput">
                </div>
                
                <div class="filter-tabs">
                    <a href="#" class="filter-tab active" data-filter="all">
                        <i class="fas fa-globe-asia"></i>
                        <span>Semua</span>
                    </a>
                    <a href="#" class="filter-tab" data-filter="religi">
                        <i class="fas fa-mosque"></i>
                        <span>Religi</span>
                    </a>
                    <a href="#" class="filter-tab" data-filter="budaya">
                        <i class="fas fa-landmark"></i>
                        <span>Budaya</span>
                    </a>
                    <a href="#" class="filter-tab" data-filter="pantai">
                        <i class="fas fa-umbrella-beach"></i>
                        <span>Pantai</span>
                    </a>
                    <a href="#" class="filter-tab" data-filter="alam">
                        <i class="fas fa-mountain"></i>
                        <span>Alam</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Content Section -->
    <section class="content-section">
        <div class="container">
            <div class="loading">
                <div class="spinner"></div>
                <p>Memuat destinasi terbaik...</p>
            </div>

            <div class="destinations-grid" id="destinationsGrid">
                <!-- Destination cards will be populated by JavaScript -->
            </div>

            <!-- Pagination -->
            <div class="pagination-container" id="paginationContainer" style="display: none;">
                <button class="pagination-btn" id="prevBtn" onclick="lombokBlog.previousPage()">
                    <i class="fas fa-chevron-left"></i>
                    <span>Previous</span>
                </button>
                
                <div class="pagination-numbers" id="paginationNumbers">
                    <!-- Page numbers will be generated by JavaScript -->
                </div>
                
                <button class="pagination-btn" id="nextBtn" onclick="lombokBlog.nextPage()">
                    <span>Next</span>
                    <i class="fas fa-chevron-right"></i>
                </button>
            </div>

            <div class="pagination-info" id="paginationInfo">
                <!-- Pagination info will be updated by JavaScript -->
            </div>
        </div>
    </section>

    <script>
        // Configuration
        const CONFIG = {
            whatsappNumber: "6287865312090",
            businessName: "Atlas Transport",
            itemsPerPage: 3 // Show 3 destinations per page
        };

        // Destination data
        const destinations = [
            {
                id: 1,
                title: "Masjid Kuno Rembitan",
                location: "Rembitan, Lombok Tengah",
                category: "religi",
                rating: 4.8,
                duration: "2-3 jam",
                visitors: 240,
                description: "Masjid bersejarah dengan arsitektur tradisional Sasak yang unik, menjadi saksi bisu perkembangan Islam di Lombok dengan nilai spiritual yang tinggi dan keindahan arsitektur yang memukau.",
                image: "/front/assets/media/blogs/4.png",
                tags: ["Heritage", "Religi"]
            },
            {
                id: 2,
                title: "Desa Adat Sade",
                location: "Sade, Lombok Tengah",
                category: "budaya",
                rating: 4.9,
                duration: "3-4 jam",
                visitors: 180,
                description: "Desa tradisional Suku Sasak yang masih mempertahankan adat istiadat asli, dengan rumah-rumah bambu tradisional dan kegiatan menenun kain songket yang menakjubkan.",
                image: "/front/assets/media/blogs/1.png",
                tags: ["Tradisi", "Budaya"]
            },
            {
                id: 3,
                title: "Makam Wali Nyatoq",
                location: "Nyatoq, Lombok Tengah",
                category: "religi",
                rating: 4.7,
                duration: "1-2 jam",
                visitors: 320,
                description: "Situs religius bersejarah yang menjadi tempat ziarah dan pembelajaran spiritual, dengan suasana tenang yang memberikan ketenangan jiwa dan refleksi mendalam.",
                image: "/front/assets/media/blogs/2.png",
                tags: ["Spiritual", "Ziarah"]
            },
            {
                id: 4,
                title: "Pantai Kuta Mandalika",
                location: "Kuta, Lombok Tengah",
                category: "pantai",
                rating: 4.9,
                duration: "4-6 jam",
                visitors: 850,
                description: "Pantai eksotis dengan pasir putih seperti merica dan ombak yang tenang, destinasi utama The Mandalika resort dengan fasilitas world-class dan pemandangan menakjubkan.",
                image: "/front/assets/media/blogs/3.png",
                tags: ["Premium", "Pantai"]
            },
            {
                id: 5,
                title: "Bukit Merese",
                location: "Merese, Lombok Tengah",
                category: "alam",
                rating: 4.8,
                duration: "2-3 jam",
                visitors: 420,
                description: "Bukit hijau dengan pemandangan 360 derajat yang menakjubkan, spot terbaik untuk menyaksikan sunset dan sunrise di Lombok Selatan dengan panorama alam yang memesona.",
                image: "/front/assets/media/blogs/7.png",
                tags: ["Sunset", "Hiking"]
            },
            {
                id: 6,
                title: "Pantai Tanjung Aan",
                location: "Tanjung Aan, Lombok Tengah",
                category: "pantai",
                rating: 4.8,
                duration: "3-5 jam",
                visitors: 290,
                description: "Pantai dengan pasir putih unik berbentuk seperti butiran merica, air laut jernih dan terumbu karang yang indah untuk snorkeling dengan keanekaragaman laut yang menakjubkan.",
                image: "/front/assets/media/blogs/6.png",
                tags: ["Hidden Gem", "Snorkeling"]
            },
            {
                id: 7,
                title: "Desa Sukarare",
                location: "Sukarare, Lombok Tengah",
                category: "budaya",
                rating: 4.7,
                duration: "2-4 jam",
                visitors: 150,
                description: "Pusat kerajinan tenun songket tradisional Sasak, tempat para pengrajin wanita menenun kain dengan motif-motif indah turun temurun yang menawan dan penuh makna.",
                image: "/front/assets/media/blogs/8.png",
                tags: ["Tenun", "Kerajinan"]
            },
            {
                id: 8,
                title: "Pantai Selong Belanak",
                location: "Selong Belanak, Lombok Tengah",
                category: "pantai",
                rating: 4.6,
                duration: "4-6 jam",
                visitors: 380,
                description: "Pantai yang sempurna untuk belajar surfing dengan ombak yang ramah pemula, hamparan pasir putih panjang dan pemandangan bukit hijau yang menakjubkan.",
                image: "/front/assets/media/blogs/5.png",
                tags: ["Surfing", "Beginner"]
            }
        ];

        // WhatsApp booking function
        function bookDestination(title) {
            try {
                const message = `Halo ${CONFIG.businessName}!

Saya tertarik untuk mengunjungi:
🏝️ *${title}*

Bisakah saya mendapatkan informasi lebih lanjut mengenai:
• Paket wisata yang tersedia
• Harga dan durasi tour
• Jadwal keberangkatan
• Fasilitas yang disediakan
• Pemandu wisata lokal

Terima kasih!`;

                const whatsappUrl = `https://wa.me/${CONFIG.whatsappNumber}?text=${encodeURIComponent(message)}`;
                
                const newWindow = window.open(whatsappUrl, '_blank');
                if (!newWindow) {
                    window.location.href = whatsappUrl;
                }
                
            } catch (error) {
                console.error('Error opening WhatsApp:', error);
                alert('Gagal membuka WhatsApp. Silakan coba lagi.');
            }
        }

        // Bank booking function for destinations
        function bookDestinationViaBank(destinationId, title) {
            try {
                // Redirect to bank payment form
                const paymentUrl = `/travel/payment/bank/temp?destination_id=${destinationId}&title=${encodeURIComponent(title)}`;
                window.location.href = paymentUrl;
                
            } catch (error) {
                console.error('Error opening bank booking:', error);
                alert('Gagal membuka halaman pembayaran. Silakan coba lagi.');
            }
        }

        // Enhanced Lombok Blog class with pagination
        class LombokBlog {
            constructor() {
                this.currentPage = 1;
                this.itemsPerPage = CONFIG.itemsPerPage;
                this.filteredDestinations = [...destinations];
                this.currentFilter = 'all';
                this.currentSearchTerm = '';
                
                this.initializeElements();
                this.bindEvents();
                this.setupAnimations();
                this.renderDestinations();
                this.updatePagination();
            }

            initializeElements() {
                this.filterTabs = document.querySelectorAll('.filter-tab');
                this.searchInput = document.getElementById('searchInput');
                this.loading = document.querySelector('.loading');
                this.grid = document.getElementById('destinationsGrid');
                this.paginationContainer = document.getElementById('paginationContainer');
                this.paginationNumbers = document.getElementById('paginationNumbers');
                this.paginationInfo = document.getElementById('paginationInfo');
                this.prevBtn = document.getElementById('prevBtn');
                this.nextBtn = document.getElementById('nextBtn');
            }

            bindEvents() {
                // Filter functionality
                this.filterTabs.forEach(tab => {
                    tab.addEventListener('click', (e) => this.handleFilter(e));
                });

                // Search with debouncing
                let searchTimeout;
                this.searchInput.addEventListener('input', (e) => {
                    clearTimeout(searchTimeout);
                    searchTimeout = setTimeout(() => {
                        this.handleSearch(e.target.value);
                    }, 300);
                });

                // Smooth scroll to destinations section when clicking hero button
                document.querySelector('.hero-btn').addEventListener('click', (e) => {
                    e.preventDefault();
                    document.getElementById('destinations').scrollIntoView({
                        behavior: 'smooth'
                    });
                });
            }

            handleFilter(e) {
                e.preventDefault();
                const clickedTab = e.currentTarget;
                const filter = clickedTab.dataset.filter;

                // Update active tab
                this.filterTabs.forEach(tab => tab.classList.remove('active'));
                clickedTab.classList.add('active');

                this.currentFilter = filter;
                this.currentPage = 1;
                this.applyFilters();
            }

            handleSearch(searchTerm) {
                this.currentSearchTerm = searchTerm.toLowerCase().trim();
                this.currentPage = 1;
                this.applyFilters();
            }

            applyFilters() {
                this.showLoading();

                setTimeout(() => {
                    // Apply filter
                    let filtered = this.currentFilter === 'all' 
                        ? [...destinations] 
                        : destinations.filter(dest => dest.category === this.currentFilter);

                    // Apply search
                    if (this.currentSearchTerm) {
                        filtered = filtered.filter(dest => 
                            dest.title.toLowerCase().includes(this.currentSearchTerm) ||
                            dest.location.toLowerCase().includes(this.currentSearchTerm) ||
                            dest.description.toLowerCase().includes(this.currentSearchTerm) ||
                            dest.category.toLowerCase().includes(this.currentSearchTerm)
                        );
                    }

                    this.filteredDestinations = filtered;
                    this.renderDestinations();
                    this.updatePagination();
                    this.hideLoading();
                }, 300);
            }

            getCurrentPageDestinations() {
                const startIndex = (this.currentPage - 1) * this.itemsPerPage;
                const endIndex = startIndex + this.itemsPerPage;
                return this.filteredDestinations.slice(startIndex, endIndex);
            }

            getTotalPages() {
                return Math.ceil(this.filteredDestinations.length / this.itemsPerPage);
            }

            renderDestinations() {
                const destinationsToRender = this.getCurrentPageDestinations();
                
                if (this.filteredDestinations.length === 0) {
                    this.grid.innerHTML = `
                        <div class="no-results">
                            <h3>Tidak ada destinasi yang ditemukan</h3>
                            <p>Coba ubah filter atau kata kunci pencarian Anda</p>
                        </div>
                    `;
                    this.paginationContainer.style.display = 'none';
                    return;
                }
                
                this.grid.innerHTML = destinationsToRender.map((dest, index) => `
                    <div class="destination-card fade-in" data-category="${dest.category}" style="animation-delay: ${index * 0.1}s">
                        <div class="destination-image">
                            <img src="${dest.image}" 
                                 alt="${dest.title}"
                                 onerror="this.style.display='none'; this.nextElementSibling.style.display='block';"
                                 loading="lazy">
                            <div class="destination-image-placeholder" style="display: none;">
                                <i class="fas fa-mountain"></i>
                            </div>
                            <div class="card-overlay">
                                ${dest.tags.map(tag => `<span class="overlay-tag">${tag}</span>`).join('')}
                            </div>
                            <div class="rating-badge">
                                <i class="fas fa-star"></i>
                                <span>${dest.rating}</span>
                            </div>
                        </div>
                        <div class="destination-content">
                            <div class="destination-location">
                                <i class="fas fa-map-marker-alt"></i>
                                <span>${dest.location}</span>
                            </div>
                            <h3 class="destination-title">${dest.title}</h3>
                            
                            <p class="destination-description">${dest.description}</p>
                            
                            <div class="destination-features">
                                <div class="feature">
                                    <i class="fas fa-clock feature-icon"></i>
                                    <span>${dest.duration}</span>
                                </div>
                                <div class="feature">
                                    <i class="fas fa-users feature-icon"></i>
                                    <span>${dest.visitors}+ pengunjung</span>
                                </div>
                            </div>
                            
                            <div class="destination-footer">
                                <div class="price-info">
                                    <div class="price-label">Rating Destinasi</div>
                                    <div class="price-value">${dest.rating}/5.0</div>
                                </div>
                                
                                <div class="booking-actions">
                                    <button type="button" 
                                        class="explore-btn" 
                                        onclick="bookDestination('${dest.title}')">
                                        <i class="fab fa-whatsapp"></i>
                                        <span>Booking Tour</span>
                                    </button>
                                    <button type="button" 
                                        class="bank-booking-btn" 
                                        onclick="bookDestinationViaBank(${dest.id}, '${dest.title}')">
                                        <i class="fas fa-university"></i>
                                        <span>💳 Booking via Bank</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                `).join('');

                this.paginationContainer.style.display = this.getTotalPages() > 1 ? 'flex' : 'none';

                // Add staggered animation
                setTimeout(() => {
                    const cards = this.grid.querySelectorAll('.destination-card');
                    cards.forEach((card, index) => {
                        setTimeout(() => {
                            card.style.opacity = '1';
                            card.style.transform = 'translateY(0)';
                        }, index * 100);
                    });
                }, 100);
            }

            updatePagination() {
                const totalPages = this.getTotalPages();
                
                if (totalPages <= 1) {
                    this.paginationContainer.style.display = 'none';
                    return;
                }

                this.paginationContainer.style.display = 'flex';

                // Update pagination info
                const startItem = (this.currentPage - 1) * this.itemsPerPage + 1;
                const endItem = Math.min(this.currentPage * this.itemsPerPage, this.filteredDestinations.length);
                this.paginationInfo.textContent = `Menampilkan ${startItem}-${endItem} dari ${this.filteredDestinations.length} destinasi`;

                // Update prev/next buttons
                this.prevBtn.disabled = this.currentPage === 1;
                this.nextBtn.disabled = this.currentPage === totalPages;

                // Generate page numbers
                this.generatePageNumbers(totalPages);
            }

            generatePageNumbers(totalPages) {
                let pages = [];
                
                if (totalPages <= 5) {
                    // Show all pages if 5 or fewer
                    for (let i = 1; i <= totalPages; i++) {
                        pages.push(i);
                    }
                } else {
                    // Smart pagination for more than 5 pages
                    if (this.currentPage <= 3) {
                        pages = [1, 2, 3, 4, '...', totalPages];
                    } else if (this.currentPage >= totalPages - 2) {
                        pages = [1, '...', totalPages - 3, totalPages - 2, totalPages - 1, totalPages];
                    } else {
                        pages = [1, '...', this.currentPage - 1, this.currentPage, this.currentPage + 1, '...', totalPages];
                    }
                }

                this.paginationNumbers.innerHTML = pages.map(page => {
                    if (page === '...') {
                        return '<span class="pagination-ellipsis">...</span>';
                    }
                    
                    return `
                        <button class="pagination-number ${page === this.currentPage ? 'active' : ''}" 
                                onclick="lombokBlog.goToPage(${page})">
                            ${page}
                        </button>
                    `;
                }).join('');
            }

            goToPage(page) {
                if (page < 1 || page > this.getTotalPages()) return;
                
                this.currentPage = page;
                this.showLoading();
                
                setTimeout(() => {
                    this.renderDestinations();
                    this.updatePagination();
                    this.hideLoading();
                    
                    // Smooth scroll to top of destinations section
                    document.getElementById('destinations').scrollIntoView({
                        behavior: 'smooth'
                    });
                }, 300);
            }

            nextPage() {
                if (this.currentPage < this.getTotalPages()) {
                    this.goToPage(this.currentPage + 1);
                }
            }

            previousPage() {
                if (this.currentPage > 1) {
                    this.goToPage(this.currentPage - 1);
                }
            }

            setupAnimations() {
                // Intersection Observer for scroll animations
                const observerOptions = {
                    threshold: 0.1,
                    rootMargin: '0px 0px -50px 0px'
                };

                const observer = new IntersectionObserver((entries) => {
                    entries.forEach((entry, index) => {
                        if (entry.isIntersecting) {
                            setTimeout(() => {
                                entry.target.style.opacity = '1';
                                entry.target.style.transform = 'translateY(0)';
                            }, index * 100);
                        }
                    });
                }, observerOptions);

                // Initial setup for cards
                const cards = document.querySelectorAll('.destination-card');
                cards.forEach(card => {
                    card.style.opacity = '0';
                    card.style.transform = 'translateY(50px)';
                    card.style.transition = 'all 0.6s cubic-bezier(0.4, 0, 0.2, 1)';
                    observer.observe(card);
                });
            }

            showLoading() {
                this.loading.style.display = 'block';
                this.loading.style.opacity = '1';
                this.grid.style.opacity = '0.4';
                this.grid.style.pointerEvents = 'none';
            }

            hideLoading() {
                this.loading.style.opacity = '0';
                setTimeout(() => {
                    this.loading.style.display = 'none';
                    this.grid.style.opacity = '1';
                    this.grid.style.pointerEvents = 'auto';
                }, 300);
            }
        }

        // Initialize when DOM is ready
        let lombokBlog;
        document.addEventListener('DOMContentLoaded', () => {
            lombokBlog = new LombokBlog();
        });

        // Performance optimizations
        if ('IntersectionObserver' in window) {
            const imageObserver = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const img = entry.target;
                        if (img.dataset.src) {
                            img.src = img.dataset.src;
                            img.classList.remove('lazy');
                            imageObserver.unobserve(img);
                        }
                    }
                });
            });

            document.querySelectorAll('img[loading="lazy"]').forEach(img => {
                imageObserver.observe(img);
            });
        }

        // Keyboard navigation support
        document.addEventListener('keydown', (e) => {
            if (e.key === 'ArrowLeft' && lombokBlog) {
                lombokBlog.previousPage();
            } else if (e.key === 'ArrowRight' && lombokBlog) {
                lombokBlog.nextPage();
            }
        });
    </script>
</body>
</html>