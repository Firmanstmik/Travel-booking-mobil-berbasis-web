<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vision Mission Values - Modern Design</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 2rem 0;
        }

        .catagory {
            position: relative;
            padding: 5rem 0;
            overflow: hidden;
        }

        .catagory::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: 
                radial-gradient(circle at 20% 50%, rgba(120, 119, 198, 0.3) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(255, 118, 117, 0.3) 0%, transparent 50%),
                radial-gradient(circle at 40% 80%, rgba(99, 102, 241, 0.2) 0%, transparent 50%);
            pointer-events: none;
        }

        .container-category {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 2rem;
        }

        .row-category {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 2rem;
            align-items: stretch;
        }

        .col-card {
            position: relative;
            height: 100%;
        }

        .vision-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 24px;
            padding: 2.5rem;
            height: 100%;
            position: relative;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
            box-shadow: 
                0 8px 32px rgba(31, 38, 135, 0.37),
                inset 0 1px 0 rgba(255, 255, 255, 0.1);
        }

        .vision-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.1) 0%, rgba(255, 255, 255, 0.05) 100%);
            opacity: 0;
            transition: opacity 0.3s ease;
            pointer-events: none;
        }

        .vision-card:hover::before {
            opacity: 1;
        }

        .vision-card:hover {
            transform: translateY(-8px);
            box-shadow: 
                0 20px 40px rgba(31, 38, 135, 0.5),
                inset 0 1px 0 rgba(255, 255, 255, 0.2);
            border-color: rgba(255, 255, 255, 0.3);
        }

        .card-header {
            display: flex;
            align-items: center;
            gap: 1.5rem;
            margin-bottom: 2rem;
            position: relative;
            z-index: 2;
        }

        .icon-container {
            width: 70px;
            height: 70px;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .mission-card .icon-container {
            background: linear-gradient(135deg, #FF6B6B, #4ECDC4);
        }

        .vision-card-item:nth-child(2) .icon-container {
            background: linear-gradient(135deg, #4ECDC4, #45B7D1);
        }

        .values-card .icon-container {
            background: linear-gradient(135deg, #96CEB4, #FFEAA7);
        }

        .icon-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(255, 255, 255, 0.2);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .vision-card:hover .icon-container::before {
            opacity: 1;
        }

        .icon-container i {
            font-size: 2rem;
            color: white;
            transition: all 0.3s ease;
        }

        .vision-card:hover .icon-container i {
            transform: scale(1.1);
        }

        .card-ctegory {
            color: white;
            font-size: 1.75rem;
            font-weight: 700;
            margin: 0;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
            position: relative;
        }

        .card-ctegory::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 0;
            width: 0;
            height: 3px;
            background: linear-gradient(90deg, #FF6B6B, #4ECDC4);
            border-radius: 2px;
            transition: width 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .vision-card:hover .card-ctegory::after {
            width: 60px;
        }

        .card-contentcategory {
            position: relative;
            z-index: 2;
        }

        .card-contentcategory ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .card-contentcategory li {
            color: rgba(255, 255, 255, 0.9);
            font-size: 1rem;
            line-height: 1.6;
            padding: 0.75rem 0;
            padding-left: 2rem;
            position: relative;
            opacity: 0;
            transform: translateX(-20px);
            animation: slideInLeft 0.6s ease forwards;
        }

        .card-contentcategory li:nth-child(1) { animation-delay: 0.2s; }
        .card-contentcategory li:nth-child(2) { animation-delay: 0.4s; }
        .card-contentcategory li:nth-child(3) { animation-delay: 0.6s; }

        .card-contentcategory li::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 12px;
            height: 12px;
            background: linear-gradient(135deg, #FF6B6B, #4ECDC4);
            border-radius: 50%;
            transition: all 0.3s ease;
        }

        .vision-card:hover .card-contentcategory li::before {
            transform: translateY(-50%) scale(1.2);
            box-shadow: 0 0 12px rgba(255, 107, 107, 0.6);
        }

        .floating-decoration {
            position: absolute;
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.1), rgba(255, 255, 255, 0.05));
            top: -50px;
            right: -50px;
            pointer-events: none;
            animation: float 6s ease-in-out infinite;
        }

        .floating-decoration:nth-child(2) {
            width: 60px;
            height: 60px;
            top: auto;
            bottom: -30px;
            left: -30px;
            animation-delay: -3s;
        }

        @keyframes slideInLeft {
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0px) rotate(0deg);
            }
            50% {
                transform: translateY(-20px) rotate(180deg);
            }
        }

        @keyframes pulse {
            0%, 100% {
                opacity: 0.6;
            }
            50% {
                opacity: 1;
            }
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .container-category {
                padding: 0 1rem;
            }

            .row-category {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }

            .vision-card {
                padding: 2rem;
            }

            .card-header {
                flex-direction: column;
                text-align: center;
                gap: 1rem;
            }

            .icon-container {
                width: 70px;
                height: 70px;
            }

            .icon-container i {
                font-size: 1.75rem;
            }

            .card-ctegory {
                font-size: 1.5rem;
            }

            .catagory {
                padding: 3rem 0;
            }
        }

        @media (max-width: 480px) {
            .vision-card {
                padding: 1.5rem;
            }

            .card-contentcategory li {
                font-size: 0.9rem;
                padding-left: 1.5rem;
            }

            .card-ctegory {
                font-size: 1.25rem;
            }
        }

        /* Dark mode support */
        @media (prefers-color-scheme: dark) {
            .vision-card {
                background: rgba(0, 0, 0, 0.2);
                border-color: rgba(255, 255, 255, 0.1);
            }
        }

        /* Accessibility improvements */
        .vision-card:focus-visible {
            outline: 2px solid rgba(255, 255, 255, 0.8);
            outline-offset: 4px;
        }

        /* High contrast mode support */
        @media (prefers-contrast: high) {
            .vision-card {
                border-width: 2px;
                border-color: rgba(255, 255, 255, 0.8);
            }
            
            .card-contentcategory li {
                color: white;
            }
        }

        /* Reduced motion support */
        @media (prefers-reduced-motion: reduce) {
            * {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
            
            .vision-card:hover {
                transform: none;
            }
        }
    </style>
</head>
<body>
    <section class="catagory">
        <div class="container-category">
            <div class="row-category">
                <!-- Misi -->
                <div class="col-card">
                    <div class="vision-card vision-card-item mission-card" tabindex="0" role="article" aria-labelledby="mission-title">
                        <div class="floating-decoration"></div>
                        <div class="floating-decoration"></div>
                        
                        <div class="card-header">
                            <div class="icon-container">
                                <i class="fas fa-rocket" aria-hidden="true"></i>
                            </div>
                            <h5 class="card-ctegory" id="mission-title">Misi</h5>
                        </div>
                        
                        <div class="card-contentcategory">
                            <ul>
                                <li>Menyediakan layanan transportasi yang aman, nyaman, dan terpercaya.</li>
                                <li>Mendukung setiap perjalanan pelanggan dengan armada terbaik.</li>
                                <li>Memberikan pelayanan profesional dan ramah.</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Visi -->
                <div class="col-card">
                    <div class="vision-card vision-card-item" tabindex="0" role="article" aria-labelledby="vision-title">
                        <div class="floating-decoration"></div>
                        <div class="floating-decoration"></div>
                        
                        <div class="card-header">
                            <div class="icon-container">
                                <i class="fas fa-eye" aria-hidden="true"></i>
                            </div>
                            <h5 class="card-ctegory" id="vision-title">Visi</h5>
                        </div>
                        
                        <div class="card-contentcategory">
                            <ul>
                                <li>Menjadi penyedia transportasi terpercaya di Indonesia.</li>
                                <li>Menghadirkan standar pelayanan berkualitas dan profesional.</li>
                                <li>Menjadi pilihan utama masyarakat dalam setiap perjalanan.</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Nilai -->
                <div class="col-card">
                    <div class="vision-card vision-card-item values-card" tabindex="0" role="article" aria-labelledby="values-title">
                        <div class="floating-decoration"></div>
                        <div class="floating-decoration"></div>
                        
                        <div class="card-header">
                            <div class="icon-container">
                                <i class="fas fa-heart" aria-hidden="true"></i>
                            </div>
                            <h5 class="card-ctegory" id="values-title">Nilai</h5>
                        </div>
                        
                        <div class="card-contentcategory">
                            <ul>
                                <li>Kepercayaan dan kenyamanan pelanggan adalah prioritas.</li>
                                <li>Integritas dan tanggung jawab dalam setiap layanan.</li>
                                <li>Pelayanan sepenuh hati untuk kepuasan pelanggan.</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</body>
</html><?php /**PATH D:\PROJECT KKN\laravel-travel\resources\views/front/about/sections/category.blade.php ENDPATH**/ ?>