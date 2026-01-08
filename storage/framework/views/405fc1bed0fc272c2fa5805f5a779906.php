<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hubungi Kami - Atlas Transport</title>
    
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
        
        .hero-contentkontak {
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
            margin-top: 55px;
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

        .hero-stats {
            display: flex;
            gap: var(--space-2xl);
            justify-content: center;
            flex-wrap: wrap;
            animation: fadeInUp 0.8s ease 0.8s both;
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
        
        /* Content Section */
        .content-section {
            padding: var(--space-3xl) 0;
        }
        
        .contact-grid {
            display: grid;
            grid-template-columns: 1fr;
            grid-template-columns: 1fr 1fr;
            gap: var(--space-3xl);
            align-items: start;
        }
        
        /* Form Section */
        .form-container {
            background: var(--white);
            border-radius: var(--radius-2xl);
            box-shadow: var(--shadow-xl);
            padding: var(--space-3xl);
            border: 1px solid var(--gray-100);
        }
        
        .form-header {
            text-align: center;
            margin-bottom: var(--space-2xl);
        }
        
        .form-title {
            font-family: var(--font-display);
            font-size: clamp(1.5rem, 4vw, 2.5rem);
            font-weight: 700;
            color: var(--gray-900);
            margin-bottom: var(--space-lg);
        }
        
        .form-subtitle {
            color: var(--gray-600);
            font-size: 1.1rem;
            line-height: 1.6;
        }
        
        /* Topic Selection */
        .topic-section {
            margin-bottom: var(--space-2xl);
        }
        
        .section-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--gray-900);
            margin-bottom: var(--space-lg);
        }
        
        .topic-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: var(--space-md);
        }
        
        .topic-option {
            position: relative;
            cursor: pointer;
        }
        
        .topic-input {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }
        
        .topic-label {
            display: flex;
            align-items: center;
            gap: var(--space-md);
            padding: var(--space-lg);
            background: var(--gray-50);
            border: 2px solid var(--gray-200);
            border-radius: var(--radius-xl);
            color: var(--gray-700);
            font-weight: 500;
            transition: all var(--transition-base);
            cursor: pointer;
        }
        
        .topic-label:hover {
            background: var(--gray-100);
            border-color: var(--secondary);
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }
        
        .topic-input:checked + .topic-label {
            background: var(--gradient-primary);
            border-color: var(--secondary);
            color: var(--white);
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
        }
        
        .topic-icon {
            font-size: 1.2rem;
            min-width: 20px;
        }
        
        /* Form Fields */
        .form-fields {
            margin-bottom: var(--space-2xl);
        }
        
        .field-group {
            margin-bottom: var(--space-lg);
        }
        
        .field-label {
            display: block;
            font-size: 0.875rem;
            font-weight: 600;
            color: var(--gray-700);
            margin-bottom: var(--space-sm);
        }
        
        .field-input {
            width: 100%;
            padding: var(--space-md) var(--space-lg);
            border: 2px solid var(--gray-200);
            border-radius: var(--radius-xl);
            font-size: 1rem;
            color: var(--gray-900);
            background: var(--white);
            transition: all var(--transition-base);
            outline: none;
        }
        
        .field-input:focus {
            border-color: var(--secondary);
            box-shadow: 0 0 0 3px rgba(14, 165, 233, 0.1);
        }
        
        .field-input::placeholder {
            color: var(--gray-400);
        }
        
        .field-textarea {
            resize: vertical;
            min-height: 120px;
        }
        
        /* Submit Button */
        .submit-btn {
            width: 100%;
            background: var(--gradient-whatsapp);
            color: var(--white);
            font-weight: 700;
            padding: var(--space-lg) var(--space-xl);
            border-radius: var(--radius-full);
            border: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: var(--space-sm);
            font-size: 1rem;
            transition: all var(--transition-base);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            box-shadow: var(--shadow-lg);
        }
        
        .submit-btn:hover {
            transform: translateY(-3px) scale(1.02);
            box-shadow: var(--shadow-2xl);
            background: linear-gradient(135deg, #20BA5A 0%, #0F7268 100%);
        }
        
        .submit-btn:disabled {
            opacity: 0.7;
            cursor: not-allowed;
            transform: none;
        }
        
        /* Contact Info */
        .contact-info {
            margin-top: var(--space-2xl);
            padding-top: var(--space-2xl);
            border-top: 1px solid var(--gray-200);
            text-align: center;
        }
        
        .contact-links {
            display: flex;
            flex-direction: column;
            gap: var(--space-md);
            flex-direction: row;
            justify-content: center;
        }
        
        .contact-link {
            display: inline-flex;
            align-items: center;
            gap: var(--space-sm);
            color: var(--secondary);
            text-decoration: none;
            font-weight: 500;
            transition: all var(--transition-base);
            padding: var(--space-sm) var(--space-md);
            border-radius: var(--radius-lg);
        }
        
        .contact-link:hover {
            color: var(--primary);
            background: var(--gray-50);
            transform: translateY(-1px);
        }
        
        /* Info Section */
        .info-container {
            position: relative;
        }
        
        .info-decoration {
            position: absolute;
            inset: 0;
            background: var(--gradient-ocean);
            border-radius: var(--radius-2xl);
            transform: rotate(3deg);
            opacity: 0.1;
        }
        
        .info-content {
            position: relative;
            background: var(--white);
            border-radius: var(--radius-2xl);
            padding: var(--space-3xl);
            box-shadow: var(--shadow-lg);
            text-align: center;
        }
        
        .info-icon {
            width: 120px;
            height: 120px;
            margin: 0 auto var(--space-xl);
            background: var(--gradient-ocean);
            border-radius: var(--radius-full);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white);
            font-size: 3rem;
        }
        
        .info-title {
            font-family: var(--font-display);
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--gray-900);
            margin-bottom: var(--space-lg);
        }
        
        .info-description {
            color: var(--gray-600);
            font-size: 1.1rem;
            line-height: 1.7;
            margin-bottom: var(--space-2xl);
        }
        
        .info-stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: var(--space-lg);
        }
        
        .info-stat {
            text-align: center;
        }
        
        .info-stat-value {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--secondary);
            display: block;
            margin-bottom: var(--space-xs);
        }
        
        .info-stat-label {
            font-size: 0.875rem;
            color: var(--gray-600);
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
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .hero-contentkontak {
                padding: var(--space-xl);
            }

            .hero-badge {
        padding: var(--space-sm) var(--space-xl);  /* agak ramping */
        font-size: 0.55rem;                        /* sedikit lebih kecil */
        gap: var(--space-sm);
        letter-spacing: 0.8px;
    }

    .hero-badge i {
        font-size: 0.8rem;
    }

            .hero-stats {
        gap: var(--space-lg);        /* kurangi jarak antar item */
    }

            
            .stat-item {
                min-width: 100px;
                padding: var(--space-md);
            
            }

            .stat-number {
        font-size: 1.6rem;   /* sedikit lebih kecil */
    }
    .stat-label {
        font-size: 0.9rem;
    }
            
            .contact-grid {
                grid-template-columns: 1fr;
                gap: var(--space-2xl);
            }
            
            .form-container,
            .info-content {
                padding: var(--space-xl);
            }
            
            .topic-grid {
                grid-template-columns: 1fr;
            }
            
            .contact-links {
                flex-direction: column;
                align-items: center;
            }
        }
        
        @media (max-width: 480px) {
            .container {
                padding: 0 var(--space-sm);
            }
            
         

             .hero-stats {
        flex-direction: column;      /* biar turun ke bawah */
        align-items: center;         /* rata tengah */
        gap: var(--space-md);        /* jarak lebih rapat */
    }

    .stat-number {
        font-size: 1.3rem;   /* lebih kecil */
    }
    .stat-label {
        font-size: 0.8rem;   /* lebih kecil */
    }
            .stat-item {
                min-width: 80px;
                padding: var(--space-sm);
            }
            
            .form-container,
            .info-content {
                padding: var(--space-lg);
            }
            
            .info-icon {
                width: 80px;
                height: 80px;
                font-size: 2rem;
            }
            .hero-badge {
        padding: var(--space-xs) var(--space-lg);  /* lebih ramping */
        font-size: 0.5rem;                         /* teks lebih kecil */
        gap: var(--space-xs);                      /* jarak lebih sempit */
        letter-spacing: 0.5px;
    }

    .hero-badge i {
        font-size: 0.7rem;
    }
        }


    </style>
</head>
<body>
    <!-- Enhanced Hero Section -->
    <section class="hero">
        <div class="container">
            <div class="hero-contentkontak">
                <div class="hero-badge">
                    <i class="fas fa-headset"></i>
                    <span>Layanan Pelanggan 24/7</span>
                </div>
                
                <h1 class="hero-title">
                    Hubungi <span class="text-gradient">Atlas Transport</span>
                </h1>
                
                <p class="hero-subtitle">
                    Kami siap membantu Anda kapan saja. Tim customer service profesional kami 
                    akan merespons pertanyaan Anda dengan cepat dan memberikan solusi terbaik.
                </p>

                <div class="hero-stats">
                    <div class="stat-item">
                        <span class="stat-number">24/7</span>
                        <span class="stat-label">Tersedia</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number">&lt; 2 Jam</span>
                        <span class="stat-label">Respons</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number">99%</span>
                        <span class="stat-label">Puas</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Content Section -->
    <section class="content-section">
        <div class="container">
            <div class="contact-grid">
                <!-- Form Section -->
                <div class="form-container">
                    <div class="form-header">
                        <h2 class="form-title">Bagaimana kami bisa membantu?</h2>
                        <p class="form-subtitle">
                            Pilih topik atau ceritakan masalah Anda, dan kami akan memberikan bantuan yang Anda butuhkan.
                        </p>
                    </div>

                    <form id="contactForm">
                        <!-- Topic Selection -->
                        <div class="topic-section">
                            <h3 class="section-title">Pilih Topik Bantuan</h3>
                            <div class="topic-grid">
                                <div class="topic-option">
                                    <input type="radio" name="topic" value="booking" class="topic-input" id="topic-booking" checked>
                                    <label for="topic-booking" class="topic-label">
                                        <i class="fas fa-calendar-alt topic-icon"></i>
                                        <span>Pemesanan Mobil</span>
                                    </label>
                                </div>

                                <div class="topic-option">
                                    <input type="radio" name="topic" value="tour" class="topic-input" id="topic-tour">
                                    <label for="topic-tour" class="topic-label">
                                        <i class="fas fa-map-marked-alt topic-icon"></i>
                                        <span>Paket Wisata</span>
                                    </label>
                                </div>

                                <div class="topic-option">
                                    <input type="radio" name="topic" value="driver" class="topic-input" id="topic-driver">
                                    <label for="topic-driver" class="topic-label">
                                        <i class="fas fa-user-tie topic-icon"></i>
                                        <span>Layanan Supir</span>
                                    </label>
                                </div>

                                <div class="topic-option">
                                    <input type="radio" name="topic" value="complaint" class="topic-input" id="topic-complaint">
                                    <label for="topic-complaint" class="topic-label">
                                        <i class="fas fa-exclamation-triangle topic-icon"></i>
                                        <span>Keluhan/Masalah</span>
                                    </label>
                                </div>

                                <div class="topic-option">
                                    <input type="radio" name="topic" value="partnership" class="topic-input" id="topic-partnership">
                                    <label for="topic-partnership" class="topic-label">
                                        <i class="fas fa-handshake topic-icon"></i>
                                        <span>Kerjasama</span>
                                    </label>
                                </div>

                                <div class="topic-option">
                                    <input type="radio" name="topic" value="other" class="topic-input" id="topic-other">
                                    <label for="topic-other" class="topic-label">
                                        <i class="fas fa-question-circle topic-icon"></i>
                                        <span>Lainnya</span>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Form Fields -->
                        <div class="form-fields">
                            <div class="field-group">
                                <label for="name" class="field-label">Nama Lengkap *</label>
                                <input 
                                    type="text" 
                                    id="name" 
                                    name="name" 
                                    required
                                    class="field-input"
                                    placeholder="Masukkan nama lengkap Anda"
                                >
                            </div>

                            <div class="field-group">
                                <label for="phone" class="field-label">Nomor WhatsApp *</label>
                                <input 
                                    type="tel" 
                                    id="phone" 
                                    name="phone" 
                                    required
                                    class="field-input"
                                    placeholder="Contoh: 0812-3456-7890"
                                >
                            </div>

                            <div class="field-group">
                                <label for="message" class="field-label">Pesan/Pertanyaan</label>
                                <textarea 
                                    id="message" 
                                    name="message" 
                                    class="field-input field-textarea"
                                    placeholder="Jelaskan kebutuhan atau pertanyaan Anda..."
                                    rows="4"
                                ></textarea>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" class="submit-btn" id="submitBtn">
                            <i class="fab fa-whatsapp"></i>
                            <span>Kirim via WhatsApp</span>
                        </button>
                    </form>

                    <!-- Contact Info -->
                    <div class="contact-info">
                        <p style="color: var(--gray-600); margin-bottom: var(--space-md); font-size: 0.875rem;">
                            Butuh bantuan segera?
                        </p>
                        <div class="contact-links">
                            <a href="tel:+6287865312090" class="contact-link">
                                <i class="fas fa-phone"></i>
                                <span>+62 878-6531-2090</span>
                            </a>
                            <a href="mailto:info@atlastransport.com" class="contact-link">
                                <i class="fas fa-envelope"></i>
                                <span>info@atlastransport.com</span>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Info Section -->
                <div class="info-container">
                    <div class="info-decoration"></div>
                    <div class="info-content">
                        <div class="info-icon">
                            <i class="fas fa-comments"></i>
                        </div>
                        <h3 class="info-title">Dukungan 24/7</h3>
                        <p class="info-description">
                            Tim customer service yang berdedikasi siap membantu Anda menyelesaikan masalah dengan 
                            cepat dan efisien. Dapatkan bantuan yang Anda butuhkan, kapan pun Anda memerlukan.
                        </p>
                        
                        <div class="info-stats">
                            <div class="info-stat">
                                <span class="info-stat-value">24/7</span>
                                <span class="info-stat-label">Tersedia</span>
                            </div>
                            <div class="info-stat">
                                <span class="info-stat-value">&lt; 2 Jam</span>
                                <span class="info-stat-label">Respons</span>
                            </div>
                            <div class="info-stat">
                                <span class="info-stat-value">99%</span>
                                <span class="info-stat-label">Puas</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        // Configuration
        const CONFIG = {
            whatsappNumber: "6287865312090",
            businessName: "Atlas Transport"
        };

        // Topic translations for WhatsApp message
        const TOPIC_LABELS = {
            "booking": "Pemesanan Mobil",
            "tour": "Paket Wisata", 
            "driver": "Layanan Supir",
            "complaint": "Keluhan/Masalah",
            "partnership": "Kerjasama",
            "other": "Lainnya"
        };

        // Contact Form Handler
        class ContactFormHandler {
            constructor() {
                this.form = document.getElementById('contactForm');
                this.submitBtn = document.getElementById('submitBtn');
                this.initializeForm();
                this.bindEvents();
            }

            initializeForm() {
                // Add smooth transitions to radio selections
                const radioInputs = document.querySelectorAll('input[type="radio"]');
                radioInputs.forEach(input => {
                    input.addEventListener('change', () => {
                        this.updateTopicSelection();
                    });
                });
            }

            bindEvents() {
                // Handle form submission
                this.form.addEventListener('submit', (e) => {
                    e.preventDefault();
                    this.handleFormSubmission();
                });

                // Real-time validation
                const requiredFields = this.form.querySelectorAll('input[required]');
                requiredFields.forEach(field => {
                    field.addEventListener('input', () => {
                        this.validateField(field);
                    });
                });
            }

            updateTopicSelection() {
                // Add visual feedback when topic changes
                const selectedTopic = document.querySelector('input[name="topic"]:checked');
                if (selectedTopic) {
                    console.log('Selected topic:', selectedTopic.value);
                }
            }

            validateField(field) {
                const isValid = field.value.trim() !== '';
                
                if (isValid) {
                    field.style.borderColor = 'var(--success)';
                    field.style.boxShadow = '0 0 0 3px rgba(16, 185, 129, 0.1)';
                } else {
                    field.style.borderColor = 'var(--danger)';
                    field.style.boxShadow = '0 0 0 3px rgba(239, 68, 68, 0.1)';
                }

                // Reset to normal after 2 seconds
                setTimeout(() => {
                    field.style.borderColor = 'var(--gray-200)';
                    field.style.boxShadow = 'none';
                }, 2000);
            }

            async handleFormSubmission() {
                try {
                    // Get form data
                    const formData = new FormData(this.form);
                    const selectedTopic = formData.get('topic');
                    const name = formData.get('name').trim();
                    const phone = formData.get('phone').trim();
                    const message = formData.get('message').trim();

                    // Validation
                    if (!name) {
                        this.showError('Mohon masukkan nama lengkap Anda');
                        return;
                    }

                    if (!phone) {
                        this.showError('Mohon masukkan nomor WhatsApp Anda');
                        return;
                    }

                    // Phone number validation (Indonesian format)
                    const phoneRegex = /^(\+62|62|0)[0-9]{9,13}$/;
                    if (!phoneRegex.test(phone.replace(/[\s-]/g, ''))) {
                        this.showError('Format nomor WhatsApp tidak valid. Contoh: 0812-3456-7890');
                        return;
                    }

                    // Show loading state
                    this.setLoadingState(true);

                    // Prepare WhatsApp message
                    const topicLabel = TOPIC_LABELS[selectedTopic] || 'Lainnya';
                    const whatsappMessage = this.formatWhatsAppMessage(topicLabel, name, phone, message);

                    // Send to WhatsApp automatically
                    await this.sendToWhatsApp(whatsappMessage);

                    // Show success state
                    this.setSuccessState();

                    // Reset form after 3 seconds
                    setTimeout(() => {
                        this.resetForm();
                    }, 3000);

                } catch (error) {
                    console.error('Error submitting form:', error);
                    this.showError('Terjadi kesalahan. Silakan coba lagi.');
                    this.setLoadingState(false);
                }
            }

            formatWhatsAppMessage(topic, name, phone, message) {
                let whatsappMessage = `Halo ${CONFIG.businessName}!

📝 *PESAN BARU DARI WEBSITE*

👤 *Nama:* ${name}
📱 *WhatsApp:* ${phone}
🏷️ *Topik:* ${topic}`;

                if (message) {
                    whatsappMessage += `

💬 *Pesan:*
${message}`;
                }

                whatsappMessage += `

Mohon dibantu untuk informasi lebih lanjut. Terima kasih! 🙏`;

                return whatsappMessage;
            }

            async sendToWhatsApp(message) {
                return new Promise((resolve, reject) => {
                    try {
                        const whatsappUrl = `https://wa.me/${CONFIG.whatsappNumber}?text=${encodeURIComponent(message)}`;
                        
                        // Try to open in new window first
                        const newWindow = window.open(whatsappUrl, '_blank');
                        
                        if (!newWindow || newWindow.closed || typeof newWindow.closed == 'undefined') {
                            // If popup blocked, redirect current window
                            window.location.href = whatsappUrl;
                        }
                        
                        resolve();
                    } catch (error) {
                        reject(error);
                    }
                });
            }

            setLoadingState(isLoading) {
                if (isLoading) {
                    this.submitBtn.disabled = true;
                    this.submitBtn.innerHTML = `
                        <div style="width: 20px; height: 20px; border: 2px solid rgba(255,255,255,0.3); border-top: 2px solid white; border-radius: 50%; animation: spin 1s linear infinite;"></div>
                        <span>Mengirim...</span>
                    `;
                } else {
                    this.submitBtn.disabled = false;
                    this.submitBtn.innerHTML = `
                        <i class="fab fa-whatsapp"></i>
                        <span>Kirim via WhatsApp</span>
                    `;
                }
            }

            setSuccessState() {
                this.submitBtn.innerHTML = `
                    <i class="fas fa-check-circle"></i>
                    <span>Berhasil Dikirim!</span>
                `;
                this.submitBtn.style.background = 'var(--gradient-primary)';
                
                // Show success message
                this.showSuccess('Pesan berhasil dikirim! Anda akan dialihkan ke WhatsApp.');
            }

            resetForm() {
                this.form.reset();
                this.setLoadingState(false);
                this.submitBtn.style.background = 'var(--gradient-whatsapp)';
                
                // Reset to first topic
                document.getElementById('topic-booking').checked = true;
            }

            showError(message) {
                this.showNotification(message, 'error');
            }

            showSuccess(message) {
                this.showNotification(message, 'success');
            }

            showNotification(message, type) {
                // Remove existing notifications
                const existingNotification = document.querySelector('.notification');
                if (existingNotification) {
                    existingNotification.remove();
                }

                // Create notification
                const notification = document.createElement('div');
                notification.className = 'notification';
                notification.style.cssText = `
                    position: fixed;
                    top: 20px;
                    right: 20px;
                    z-index: 9999;
                    padding: 16px 20px;
                    border-radius: 12px;
                    color: white;
                    font-weight: 600;
                    box-shadow: var(--shadow-xl);
                    transform: translateX(400px);
                    transition: all 0.3s ease;
                    max-width: 350px;
                    background: ${type === 'success' ? 'var(--success)' : 'var(--danger)'};
                `;
                notification.textContent = message;

                // Add to DOM
                document.body.appendChild(notification);

                // Animate in
                setTimeout(() => {
                    notification.style.transform = 'translateX(0)';
                }, 100);

                // Auto remove after 5 seconds
                setTimeout(() => {
                    notification.style.transform = 'translateX(400px)';
                    setTimeout(() => {
                        if (notification.parentNode) {
                            notification.remove();
                        }
                    }, 300);
                }, 5000);
            }
        }

        // Initialize when DOM is ready
        document.addEventListener('DOMContentLoaded', () => {
            new ContactFormHandler();
        });

        // Add smooth animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        // Observe form and info sections for entrance animations
        document.addEventListener('DOMContentLoaded', () => {
            const animatedElements = document.querySelectorAll('.form-container, .info-container');
            animatedElements.forEach((element, index) => {
                element.style.opacity = '0';
                element.style.transform = 'translateY(50px)';
                element.style.transition = `all 0.8s cubic-bezier(0.4, 0, 0.2, 1) ${index * 0.2}s`;
                observer.observe(element);
            });
        });

        // Keyboard navigation support
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' && e.ctrlKey) {
                const form = document.getElementById('contactForm');
                if (form) {
                    form.dispatchEvent(new Event('submit'));
                }
            }
        });
    </script>
</body>
</html><?php /**PATH D:\PROJECT KKN\laravel-travel\resources\views/front/contact/sections/contact.blade.php ENDPATH**/ ?>