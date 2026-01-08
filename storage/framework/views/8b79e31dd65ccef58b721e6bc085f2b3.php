<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e(__('rental.page_title')); ?></title>
    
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
        
        .hero-contentrental {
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
        }

 

        .stat-item {
            text-align: center;
            background: var(--glass-bg);
            backdrop-filter: blur(15px);
            padding: var(--space-lg);
            border-radius: var(--radius-xl);
            border: 1px solid var(--glass-border);
            min-width: 120px;
        }

        .stat-number {
            display: block;
            font-size: 2rem;
            font-weight: 800;
            color: var(--accent);
            margin-bottom: var(--space-xs);
        }

        .stat-label {
            font-size: 0.9rem;
            opacity: 0.9;
            text-transform: uppercase;
            letter-spacing: 0.5px;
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
        
        .cars-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: var(--space-2xl);
            margin-top: var(--space-2xl);
        }
        
        .car-card {
            background: var(--white);
            border-radius: var(--radius-2xl);
            overflow: hidden;
            box-shadow: var(--shadow-lg);
            transition: all var(--transition-base);
            cursor: pointer;
            position: relative;
            border: 1px solid var(--gray-100);
        }
        
        .car-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-2xl);
        }
        
        .car-image {
            position: relative;
            height: 240px;
            background: var(--gray-50);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }
        
        .car-image img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            object-position: center;
            transition: transform var(--transition-slow);
        }
        
        .car-card:hover .car-image img {
            transform: scale(1.05);
        }
        
        .car-image-placeholder {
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
        
        .car-content {
            padding: var(--space-2xl);
        }
        
        .car-title {
            font-family: var(--font-display);
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--gray-900);
            margin-bottom: var(--space-lg);
            line-height: 1.3;
        }
        
        .car-features {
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
        
        .car-footer {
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
        
        .booking-btn {
            background: var(--gradient-whatsapp);
            color: var(--white);
            text-decoration: none;
            padding: var(--space-sm) var(--space-md);
            border-radius: var(--radius-full);
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: var(--space-xs);
            transition: all var(--transition-base);
            font-size: 0.75rem;
            border: none;
            cursor: pointer;
            justify-content: center;
        }
        
        .booking-btn:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
            background: linear-gradient(135deg, #20BA5A 0%, #0F7268 100%);
            color: var(--white);
        }
        
        .rate-btn {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            color: var(--white);
            text-decoration: none;
            padding: var(--space-sm) var(--space-md);
            border-radius: var(--radius-full);
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: var(--space-xs);
            transition: all var(--transition-base);
            font-size: 0.75rem;
            border: none;
            cursor: pointer;
            justify-content: center;
        }
        
        .rate-btn:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
            background: linear-gradient(135deg, #d97706 0%, #b45309 100%);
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
            .hero-contentrental {
                padding: var(--space-xl);
            }

            .hero-cta {
                flex-direction: column;
                align-items: center;
            }

            .hero-btn {
                padding: var(--space-sm) var(--space-lg);
            }

            .hero-stats {
                gap: var(--space-lg);
            }

            .stat-item {
                min-width: 100px;
                padding: var(--space-md);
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
            
            .cars-grid {
                grid-template-columns: 1fr;
                gap: var(--space-xl);
            }
            
            .car-footer {
                flex-direction: column;
                align-items: stretch;
                gap: var(--space-md);
            }
            
            .booking-actions {
                flex-direction: row;
                justify-content: space-between;
                min-width: auto;
            }
            
            .booking-btn, .bank-booking-btn {
                flex: 1;
                justify-content: center;
                font-size: 0.75rem;
                padding: var(--space-sm);
            }
            
            .car-features {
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
            
            .car-image {
                height: 200px;
            }
            
            .car-content {
                padding: var(--space-lg);
            }

            .hero-stats {
                gap: var(--space-md);
            }

            .stat-item {
                min-width: 80px;
                padding: var(--space-sm);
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
    <?php
        $rentalTranslations = [
            'search_placeholder' => __('rental.search_placeholder'),
            'filters' => [
                'all' => __('rental.filters.all'),
                'van' => __('rental.filters.van'),
                'suv' => __('rental.filters.suv'),
                'mpv' => __('rental.filters.mpv'),
                'bus' => __('rental.filters.bus'),
            ],
            'loading' => __('rental.loading'),
            'pagination' => [
                'previous' => __('rental.pagination.previous'),
                'next' => __('rental.pagination.next'),
                'info' => __('rental.pagination.info'),
            ],
            'status' => [
                'available' => __('rental.status.available'),
                'unavailable' => __('rental.status.unavailable'),
            ],
            'messages' => [
                'no_results_title' => __('rental.no_results.title'),
                'no_results_description' => __('rental.no_results.description'),
                'load_error_title' => __('rental.load_error.title'),
                'load_error_description' => __('rental.load_error.description'),
            ],
            'rating' => [
                'no_rating' => __('rental.rating.no_rating'),
                'reviews' => __('rental.rating.reviews'),
                'seats' => __('rental.rating.seats'),
                'price_label' => __('rental.rating.price_label'),
                'price_suffix' => __('rental.rating.price_suffix'),
                'units_available' => __('rental.rating.units_available'),
                'units_unavailable' => __('rental.rating.units_unavailable'),
                'book_now' => __('rental.rating.book_now'),
                'rate_car' => __('rental.rating.rate_car'),
                'not_available' => __('rental.rating.not_available'),
                'modal_title' => __('rental.rating.modal_title'),
                'modal_subtitle' => __('rental.rating.modal_subtitle'),
                'modal_placeholder' => __('rental.rating.modal_placeholder'),
                'modal_cancel' => __('rental.rating.modal_cancel'),
                'modal_submit' => __('rental.rating.modal_submit'),
                'modal_select_prompt' => __('rental.rating.modal_select_prompt'),
                'modal_levels' => __('rental.rating.modal_levels'),
                'modal_required' => __('rental.rating.modal_required'),
                'sending' => __('rental.rating.sending'),
                'modal_success_title' => __('rental.rating.modal_success_title'),
                'modal_success_message' => __('rental.rating.modal_success_message'),
                'modal_success_close' => __('rental.rating.modal_success_close'),
                'modal_submit_error' => __('rental.rating.modal_submit_error'),
                'modal_save_error' => __('rental.rating.modal_save_error'),
                'default_username' => __('rental.rating.default_username'),
            ],
            'whatsapp' => [
                'template' => __('rental.whatsapp.template'),
                'error' => __('rental.whatsapp.error'),
            ],
            'booking' => [
                'open_error' => __('rental.booking.open_error'),
            ],
            'rating_alert' => [
                'submit_error' => __('rental.rating_alert.submit_error'),
                'save_error' => __('rental.rating_alert.save_error'),
            ],
        ];
    ?>
    <!-- Enhanced Hero Section -->
    <section class="hero">
        <div class="container">
            <div class="hero-contentrental">
                <div class="hero-badge">
                    <i class="fas fa-car"></i>
                    <span><?php echo e(__('rental.hero.badge')); ?></span>
                </div>
                
                <h1 class="hero-title">
                    <?php echo e(__('rental.hero.title_line')); ?><br>
                    <span class="text-gradient"><?php echo e(__('rental.hero.title_highlight')); ?></span>
                </h1>
                
                <p class="hero-subtitle">
                    <?php echo e(__('rental.hero.subtitle')); ?>

                </p>

                <div class="hero-cta">
                    <a href="#cars" class="hero-btn">
                        <i class="fas fa-search"></i>
                        <span><?php echo e(__('rental.hero.cta')); ?></span>
                    </a>
                </div>

            </div>
        </div>
    </section>

    <!-- Navigation -->
    <section class="nav-section" id="cars">
        <div class="container">
            <div class="nav-container">
                <div class="search-container">
                    <i class="fas fa-search search-icon"></i>
                    <input type="text" class="search-input" placeholder="<?php echo e(__('rental.search_placeholder')); ?>" id="searchInput">
                </div>
                
                <div class="filter-tabs">
                    <a href="#" class="filter-tab active" data-filter="all">
                        <i class="fas fa-car"></i>
                        <span><?php echo e(__('rental.filters.all')); ?></span>
                    </a>
                    <a href="#" class="filter-tab" data-filter="VAN">
                        <i class="fas fa-shuttle-van"></i>
                        <span><?php echo e(__('rental.filters.van')); ?></span>
                    </a>
                    <a href="#" class="filter-tab" data-filter="SUV">
                        <i class="fas fa-truck"></i>
                        <span><?php echo e(__('rental.filters.suv')); ?></span>
                    </a>
                    <a href="#" class="filter-tab" data-filter="MPV">
                        <i class="fas fa-car-side"></i>
                        <span><?php echo e(__('rental.filters.mpv')); ?></span>
                    </a>
                    <a href="#" class="filter-tab" data-filter="BUS">
                        <i class="fas fa-bus"></i>
                        <span><?php echo e(__('rental.filters.bus')); ?></span>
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
                <p><?php echo e(__('rental.loading')); ?></p>
            </div>

            <div class="cars-grid" id="carsGrid">
                <!-- Car cards will be populated by JavaScript -->
            </div>

            <!-- Pagination -->
            <div class="pagination-container" id="paginationContainer" style="display: none;">
                <button class="pagination-btn" id="prevBtn" onclick="carRental.previousPage()">
                    <i class="fas fa-chevron-left"></i>
                    <span><?php echo e(__('rental.pagination.previous')); ?></span>
                </button>
                
                <div class="pagination-numbers" id="paginationNumbers">
                    <!-- Page numbers will be generated by JavaScript -->
                </div>
                
                <button class="pagination-btn" id="nextBtn" onclick="carRental.nextPage()">
                    <span><?php echo e(__('rental.pagination.next')); ?></span>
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
            apiUrl: "/api/cars",
            itemsPerPage: 4 // Show 4 cars per page
        };

        const TRANSLATIONS = <?php echo json_encode($rentalTranslations, JSON_UNESCAPED_UNICODE, 512) ?>;

        // Cars data loaded from API
        let cars = [];

        // WhatsApp booking function
        function bookViaWhatsApp(brand, model) {
            try {
                const messageTemplate = TRANSLATIONS.whatsapp.template
                    .replace(':business', CONFIG.businessName)
                    .replace(':brand', brand)
                    .replace(':model', model);

                const whatsappUrl = `https://wa.me/${CONFIG.whatsappNumber}?text=${encodeURIComponent(messageTemplate)}`;
                
                const newWindow = window.open(whatsappUrl, '_blank');
                if (!newWindow) {
                    window.location.href = whatsappUrl;
                }
                
            } catch (error) {
                console.error('Error opening WhatsApp:', error);
                alert(TRANSLATIONS.whatsapp.error);
            }
        }

        // Bank booking function
        function bookViaBank(carId, brand, model) {
            try {
                // Redirect to booking page
                const bookingUrl = `/rental/booking?car_id=${carId}&brand=${encodeURIComponent(brand)}&model=${encodeURIComponent(model)}`;
                window.location.href = bookingUrl;
                
            } catch (error) {
                console.error('Error opening bank booking:', error);
                alert(TRANSLATIONS.booking.open_error);
            }
        }

        // Enhanced Car Rental class with pagination
        class CarRental {
            constructor() {
                this.currentPage = 1;
                this.itemsPerPage = CONFIG.itemsPerPage;
                this.filteredCars = [];
                this.currentFilter = 'all';
                this.currentSearchTerm = '';
                
                this.initializeElements();
                this.bindEvents();
                this.loadCars();
            }
            
            async loadCars() {
                this.showLoading();
                try {
                    const response = await fetch(CONFIG.apiUrl);
                    const result = await response.json();
                    
                        if (result.data) {
                        // Map API data to our car structure
                        cars = result.data.map(car => {
                            // Get image URL - try image_url first, then build from image path
                            let imageUrl = car.image_url;
                            if (!imageUrl && car.image) {
                                imageUrl = '/storage/' + car.image;
                            }
                            if (!imageUrl) {
                                imageUrl = '/images/car-placeholder.png';
                            }
                            
                            return {
                                id: car.id,
                                brand: car.brand,
                                model: car.model,
                                type: (car.type || '').toUpperCase(),
                                is_available: Boolean(car.is_available),
                                rating: car.rating || 0, // Get from reviews
                                review_count: car.review_count || 0,
                                seats: car.seats,
                                units: car.available_units,
                                slug: car.slug,
                                image_url: imageUrl,
                                image: car.image, // Store original image path
                                available_units: car.available_units,
                                price_per_day: car.price_per_day,
                                price_per_week: car.price_per_week,
                                price_per_month: car.price_per_month
                            };
                        });
                        
                        this.filteredCars = [...cars];
                        this.setupAnimations();
                        this.renderCars();
                        this.updatePagination();
                    }
                } catch (error) {
                    console.error('Error loading cars:', error);
                    this.grid.innerHTML = `
                        <div class="no-results">
                            <h3>${TRANSLATIONS.messages.load_error_title}</h3>
                            <p>${TRANSLATIONS.messages.load_error_description}</p>
                        </div>
                    `;
                } finally {
                    this.hideLoading();
                }
            }

            initializeElements() {
                this.filterTabs = document.querySelectorAll('.filter-tab');
                this.searchInput = document.getElementById('searchInput');
                this.loading = document.querySelector('.loading');
                this.grid = document.getElementById('carsGrid');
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

                // Smooth scroll to cars section when clicking "Lihat Armada"
                document.querySelector('.hero-btn').addEventListener('click', (e) => {
                    e.preventDefault();
                    document.getElementById('cars').scrollIntoView({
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
                        ? [...cars] 
                        : cars.filter(car => car.type === this.currentFilter);

                    // Apply search
                    if (this.currentSearchTerm) {
                        filtered = filtered.filter(car => 
                            car.brand.toLowerCase().includes(this.currentSearchTerm) ||
                            car.model.toLowerCase().includes(this.currentSearchTerm) ||
                            car.type.toLowerCase().includes(this.currentSearchTerm)
                        );
                    }

                    this.filteredCars = filtered;
                    this.renderCars();
                    this.updatePagination();
                    this.hideLoading();
                }, 300);
            }

            getCurrentPageCars() {
                const startIndex = (this.currentPage - 1) * this.itemsPerPage;
                const endIndex = startIndex + this.itemsPerPage;
                return this.filteredCars.slice(startIndex, endIndex);
            }

            getTotalPages() {
                return Math.ceil(this.filteredCars.length / this.itemsPerPage);
            }

            renderCars() {
                const carsToRender = this.getCurrentPageCars();
                
                if (this.filteredCars.length === 0) {
                    this.grid.innerHTML = `
                        <div class="no-results">
                            <h3>${TRANSLATIONS.messages.no_results_title}</h3>
                            <p>${TRANSLATIONS.messages.no_results_description}</p>
                        </div>
                    `;
                    this.paginationContainer.style.display = 'none';
                    return;
                }
                
                this.grid.innerHTML = carsToRender.map((car, index) => {
                    const statusLabel = car.is_available ? TRANSLATIONS.status.available : TRANSLATIONS.status.unavailable;
                    const ratingLabel = car.rating > 0 ? car.rating : TRANSLATIONS.rating.no_rating;
                    const reviewLabel = car.review_count > 0
                        ? TRANSLATIONS.rating.reviews.replace(':count', car.review_count)
                        : '';
                    const seatsLabel = TRANSLATIONS.rating.seats.replace(':count', car.seats);
                    const priceValue = (car.price_per_day / 1000).toFixed(0);
                    const priceSuffix = TRANSLATIONS.rating.price_suffix;
                    const unitsLabel = car.units > 0
                        ? TRANSLATIONS.rating.units_available.replace(':count', car.units)
                        : TRANSLATIONS.rating.units_unavailable;
                    const bookingButtons = car.is_available && car.units > 0 ? `
                        <button type="button" 
                            class="booking-btn" 
                            onclick="window.location.href='/rental/booking?car_id=${car.id}'">
                            <i class="fas fa-calendar-plus"></i>
                            <span>${TRANSLATIONS.rating.book_now}</span>
                        </button>
                        <button type="button" 
                            class="rate-btn" 
                            onclick="openRatingModal('${car.brand}', '${car.model}', ${car.id})">
                            <i class="fas fa-star"></i>
                            <span>${TRANSLATIONS.rating.rate_car}</span>
                        </button>
                    ` : `
                        <button type="button" 
                            class="booking-btn disabled" 
                            disabled>
                            <i class="fas fa-times"></i>
                            <span>${TRANSLATIONS.rating.not_available}</span>
                        </button>
                    `;

                    return `
                        <div class="car-card fade-in" data-type="${car.type}" style="animation-delay: ${index * 0.1}s">
                            <div class="car-image">
                                <img src="${car.image_url}" 
                                     alt="${car.brand} ${car.model}"
                                     onerror="this.style.display='none'; this.nextElementSibling.style.display='block';"
                                     loading="lazy">
                                <div class="car-image-placeholder" style="display: none;">
                                    <i class="fas fa-car"></i>
                                </div>
                                <div class="status-badge">${statusLabel}</div>
                            </div>
                            <div class="car-content">
                                <h3 class="car-title">${car.brand} ${car.model}</h3>
                                
                                <div class="car-features">
                                    <div class="feature">
                                        <i class="fas fa-star feature-icon"></i>
                                        <span>${ratingLabel}</span>
                                        ${car.review_count > 0 ? `<span style="font-size: 0.75rem; color: var(--gray-500); margin-left: 0.25rem;">${reviewLabel}</span>` : ''}
                                    </div>
                                    <div class="feature">
                                        <i class="fas fa-users feature-icon"></i>
                                        <span>${seatsLabel}</span>
                                    </div>
                                </div>
                                
                                <div class="car-footer">
                                    <div class="price-info">
                                        <div class="price-label">${TRANSLATIONS.rating.price_label}</div>
                                        <div class="price-value">
                                            Rp ${priceValue}${priceSuffix}
                                        </div>
                                        <div style="font-size: 0.7rem; color: var(--gray-500); margin-top: 0.25rem;">
                                            ${unitsLabel}
                                        </div>
                                    </div>
                                    
                                    <div class="booking-actions">
                                        ${bookingButtons}
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;
                }).join('');

                this.paginationContainer.style.display = this.getTotalPages() > 1 ? 'flex' : 'none';

                // Add staggered animation
                setTimeout(() => {
                    const cards = this.grid.querySelectorAll('.car-card');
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
                const endItem = Math.min(this.currentPage * this.itemsPerPage, this.filteredCars.length);
                this.paginationInfo.textContent = TRANSLATIONS.pagination.info
                    .replace(':start', startItem)
                    .replace(':end', endItem)
                    .replace(':total', this.filteredCars.length);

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
                                onclick="carRental.goToPage(${page})">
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
                    this.renderCars();
                    this.updatePagination();
                    this.hideLoading();
                    
                    // Smooth scroll to top of cars section
                    document.getElementById('cars').scrollIntoView({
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
                const cards = document.querySelectorAll('.car-card');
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
        let carRental;
        document.addEventListener('DOMContentLoaded', () => {
            carRental = new CarRental();
        });

        // Add performance optimizations
        // Lazy loading for images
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

        // Smooth scroll polyfill for older browsers
        if (!('scrollBehavior' in document.documentElement.style)) {
            const script = document.createElement('script');
            script.src = 'https://cdnjs.cloudflare.com/ajax/libs/smooth-scroll/16.1.3/smooth-scroll.polyfills.min.js';
            document.head.appendChild(script);
        }

        // Add touch support for mobile
        let touchStartY = 0;
        document.addEventListener('touchstart', (e) => {
            touchStartY = e.touches[0].clientY;
        });

        document.addEventListener('touchend', (e) => {
            const touchEndY = e.changedTouches[0].clientY;
            const diff = touchStartY - touchEndY;
            
            // Add subtle feedback for swipe gestures
            if (Math.abs(diff) > 50) {
                document.body.style.transform = `translateY(${diff > 0 ? -2 : 2}px)`;
                setTimeout(() => {
                    document.body.style.transform = 'translateY(0)';
                }, 150);
            }
        });

        // Keyboard navigation support
        document.addEventListener('keydown', (e) => {
            if (e.key === 'ArrowLeft' && carRental) {
                carRental.previousPage();
            } else if (e.key === 'ArrowRight' && carRental) {
                carRental.nextPage();
            }
        });
        // Rating Modal Functions
        function openRatingModal(brand, model, carId) {
            const modalTitle = TRANSLATIONS.rating.modal_title.replace(':brand', brand).replace(':model', model);
            const modalSubtitle = TRANSLATIONS.rating.modal_subtitle;
            const modalPlaceholder = TRANSLATIONS.rating.modal_placeholder;
            const modalCancel = TRANSLATIONS.rating.modal_cancel;
            const modalSubmit = TRANSLATIONS.rating.modal_submit;
            const modalSelectPrompt = TRANSLATIONS.rating.modal_select_prompt;

            // Create modal HTML
            const modalHTML = `
                <div id="ratingModal" style="
                    position: fixed;
                    top: 0;
                    left: 0;
                    width: 100%;
                    height: 100%;
                    background: rgba(0,0,0,0.7);
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    z-index: 9999;
                    animation: fadeIn 0.3s ease;
                ">
                    <div style="
                        background: white;
                        border-radius: 1.5rem;
                        padding: 2.5rem;
                        max-width: 500px;
                        width: 90%;
                        box-shadow: 0 20px 60px rgba(0,0,0,0.3);
                        animation: slideUp 0.3s ease;
                    ">
                        <h2 style="
                            font-family: var(--font-display);
                            font-size: 1.5rem;
                            color: var(--gray-900);
                            margin-bottom: 0.5rem;
                            text-align: center;
                        ">${modalTitle}</h2>
                        
                        <p style="
                            color: var(--gray-600);
                            text-align: center;
                            margin-bottom: 2rem;
                            font-size: 0.9rem;
                        ">${modalSubtitle}</p>
                        
                        <div style="text-align: center; margin-bottom: 1.5rem;">
                            <div id="starRating" style="font-size: 3rem; cursor: pointer;">
                                <i class="far fa-star" data-rating="1"></i>
                                <i class="far fa-star" data-rating="2"></i>
                                <i class="far fa-star" data-rating="3"></i>
                                <i class="far fa-star" data-rating="4"></i>
                                <i class="far fa-star" data-rating="5"></i>
                            </div>
                            <p id="ratingText" style="
                                margin-top: 1rem;
                                color: var(--accent);
                                font-weight: 600;
                                font-size: 1.1rem;
                            ">${modalSelectPrompt}</p>
                        </div>
                        
                        <textarea id="ratingComment" 
                            placeholder="${modalPlaceholder}"
                            style="
                                width: 100%;
                                padding: 1rem;
                                border: 2px solid var(--gray-200);
                                border-radius: 1rem;
                                font-family: var(--font-primary);
                                font-size: 0.9rem;
                                resize: vertical;
                                min-height: 100px;
                                margin-bottom: 1.5rem;
                                outline: none;
                                transition: all 0.3s;
                            "
                            onfocus="this.style.borderColor='var(--secondary)'"
                            onblur="this.style.borderColor='var(--gray-200)'"
                        ></textarea>
                        
                        <div style="display: flex; gap: 1rem;">
                            <button onclick="closeRatingModal()" style="
                                flex: 1;
                                background: var(--gray-200);
                                color: var(--gray-700);
                                padding: 0.875rem 1.5rem;
                                border: none;
                                border-radius: 0.75rem;
                                font-weight: 600;
                                cursor: pointer;
                                transition: all 0.3s;
                                font-size: 0.9rem;
                            " onmouseover="this.style.background='var(--gray-300)'" 
                               onmouseout="this.style.background='var(--gray-200)'">
                                ${modalCancel}
                            </button>
                            <button id="submitRatingBtn" onclick="submitRating(${carId}, '${brand}', '${model}')" style="
                                flex: 1;
                                background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
                                color: white;
                                padding: 0.875rem 1.5rem;
                                border: none;
                                border-radius: 0.75rem;
                                font-weight: 600;
                                cursor: pointer;
                                transition: all 0.3s;
                                font-size: 0.9rem;
                            " onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 10px 25px rgba(245, 158, 11, 0.4)'" 
                               onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none'">
                                ${modalSubmit}
                            </button>
                        </div>
                    </div>
                </div>
            `;
            
            // Add to body
            document.body.insertAdjacentHTML('beforeend', modalHTML);
            
            // Add star rating interaction
            const stars = document.querySelectorAll('#starRating i');
            let selectedRating = 0;
            
            stars.forEach(star => {
                star.addEventListener('mouseenter', function() {
                    const rating = parseInt(this.dataset.rating);
                    highlightStars(rating);
                });
                
                star.addEventListener('click', function() {
                    selectedRating = parseInt(this.dataset.rating);
                    highlightStars(selectedRating);
                    updateRatingText(selectedRating);
                    
                    // Store selected rating
                    document.getElementById('ratingModal').dataset.rating = selectedRating;
                });
            });
            
            document.getElementById('starRating').addEventListener('mouseleave', function() {
                if (selectedRating > 0) {
                    highlightStars(selectedRating);
                } else {
                    highlightStars(0);
                }
            });
            
            function highlightStars(rating) {
                stars.forEach((star, index) => {
                    if (index < rating) {
                        star.className = 'fas fa-star';
                        star.style.color = '#f59e0b';
                    } else {
                        star.className = 'far fa-star';
                        star.style.color = '#cbd5e1';
                    }
                });
            }
            
            function updateRatingText(rating) {
                const texts = TRANSLATIONS.rating.modal_levels;
                document.getElementById('ratingText').textContent = texts[rating] || TRANSLATIONS.rating.modal_select_prompt;
            }
            
            // Prevent body scroll
            document.body.style.overflow = 'hidden';
        }
        
        function closeRatingModal() {
            const modal = document.getElementById('ratingModal');
            if (modal) {
                modal.style.animation = 'fadeOut 0.3s ease';
                setTimeout(() => {
                    modal.remove();
                    document.body.style.overflow = 'auto';
                }, 300);
            }
        }
        
        function submitRating(carId, brand, model) {
            const modal = document.getElementById('ratingModal');
            const rating = parseInt(modal.dataset.rating || 0);
            const comment = document.getElementById('ratingComment').value;
            
            if (rating === 0) {
                alert(TRANSLATIONS.rating.modal_required);
                return;
            }
            
            // Show loading state
            const submitBtn = document.getElementById('submitRatingBtn');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = TRANSLATIONS.rating.sending;
            submitBtn.disabled = true;
            
            // Send rating to server
            fetch('/api/reviews/store', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({
                    car_id: carId,
                    rating: rating,
                    review_text: comment || '',
                    username: TRANSLATIONS.rating.default_username // You can add name input field if needed
                })
            })
            .then(response => {
                console.log('Response status:', response.status);
                if (!response.ok) {
                    return response.json().then(err => {
                        throw new Error(err.message || 'Server error');
                    });
                }
                return response.json();
            })
            .then(data => {
                console.log('Response data:', data);
                if (data.success) {
                    // Success message
                    modal.innerHTML = `
                    <div style="
                        background: white;
                        border-radius: 1.5rem;
                        padding: 3rem 2.5rem;
                        max-width: 500px;
                        width: 90%;
                        text-align: center;
                        box-shadow: 0 20px 60px rgba(0,0,0,0.3);
                    ">
                        <div style="
                            width: 80px;
                            height: 80px;
                            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
                            border-radius: 50%;
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            margin: 0 auto 1.5rem;
                            box-shadow: 0 10px 30px rgba(16, 185, 129, 0.3);
                        ">
                            <i class="fas fa-check" style="font-size: 2.5rem; color: white;"></i>
                        </div>
                        <h2 style="
                            font-family: var(--font-display);
                            font-size: 1.8rem;
                            color: var(--gray-900);
                            margin-bottom: 0.75rem;
                        ">${TRANSLATIONS.rating.modal_success_title}</h2>
                        <p style="
                            color: var(--gray-600);
                            font-size: 1rem;
                            margin-bottom: 2rem;
                            line-height: 1.6;
                        ">${TRANSLATIONS.rating.modal_success_message
                            .replace(':car', `${brand} ${model}`)
                            .replace(':rating', rating)}</p>
                        <button onclick="closeRatingModal()" style="
                            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                            color: white;
                            padding: 0.875rem 2rem;
                            border: none;
                            border-radius: 0.75rem;
                            font-weight: 600;
                            cursor: pointer;
                            font-size: 0.9rem;
                        ">
                            ${TRANSLATIONS.rating.modal_success_close}
                        </button>
                    </div>
                `;
                
                    // Auto close after 3 seconds
                    setTimeout(() => {
                        closeRatingModal();
                        // Reload cars to update rating
                        if (carRental) {
                            carRental.loadCars();
                        }
                    }, 3000);
                } else {
                    alert(data.message || TRANSLATIONS.rating.modal_submit_error);
                    submitBtn.innerHTML = originalText;
                    submitBtn.disabled = false;
                }
            })
            .catch(error => {
                console.error('Error submitting rating:', error);
                alert(TRANSLATIONS.rating.modal_save_error.replace(':message', error.message));
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            });
        }
        
        // Add CSS animations
        const style = document.createElement('style');
        style.textContent = `
            @keyframes fadeIn {
                from { opacity: 0; }
                to { opacity: 1; }
            }
            @keyframes fadeOut {
                from { opacity: 1; }
                to { opacity: 0; }
            }
            @keyframes slideUp {
                from { transform: translateY(50px); opacity: 0; }
                to { transform: translateY(0); opacity: 1; }
            }
        `;
        document.head.appendChild(style);
    </script>
</body>
</html><?php /**PATH D:\PROJECT KKN\laravel-travel\resources\views/front/rental/sections/rental.blade.php ENDPATH**/ ?>