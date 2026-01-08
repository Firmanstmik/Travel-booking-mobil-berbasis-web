<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modern Car Rental</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');
        
        * {
            font-family: 'Inter', sans-serif;
        }
        
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        .hover-scale {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .hover-scale:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }
        
        .floating-animation {
            animation: float 6s ease-in-out infinite;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
        
        .gradient-text {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .btn-glow {
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
        }
        
        .btn-glow::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }
        
        .btn-glow:hover::before {
            left: 100%;
        }
        
        .card-shadow {
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }
        
        .card-shadow:hover {
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
        }
        
        .pulse-dot {
            animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }
        
        @keyframes pulse {
            0%, 100% {
                opacity: 1;
            }
            50% {
                opacity: .5;
            }
        }
        
        .rating-star {
            filter: drop-shadow(0 2px 4px rgba(255, 193, 7, 0.3));
        }
        
        .feature-icon {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }
        
        .price-highlight {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .car-image-container {
            position: relative;
            height: auto;
            min-height: 180px;
            background: #f8fafc;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            border-radius: 16px;
            padding: 10px;
        }

        .car-image-container img {
            width: 100%;
            height: auto;
            max-height: none;
            object-fit: contain;
            object-position: center;
            transition: transform 0.3s ease;
        }

        .status-badge {
            position: absolute;
            top: 12px;
            right: 12px;
            color: white;
            padding: 4px 10px;
            border-radius: 16px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            z-index: 10;
        }

        .status-tersedia {
            background: linear-gradient(135deg, #4CAF50, #45a049);
        }

        .status-premium {
            background: linear-gradient(135deg, #FFA726, #FF9800);
        }

        .whatsapp-btn {
            background: linear-gradient(135deg, #25D366 0%, #128C7E 100%);
            box-shadow: 0 3px 12px rgba(37, 211, 102, 0.25);
        }

        .whatsapp-btn:hover {
            background: linear-gradient(135deg, #20BA5A 0%, #0F7268 100%);
            box-shadow: 0 6px 20px rgba(37, 211, 102, 0.35);
        }

        /* Responsive untuk layar mobile */
        @media (max-width: 768px) {
            .main-content {
                padding: 0 5% 3rem;
                margin: -3rem 5% 0;
            }
            
            .cars-grid {
                grid-template-columns: 1fr;
                gap: 1rem;
                width: 90%;
                margin: 0 auto;
            }
            
            .car-card {
                width: 100%;
                max-width: none;
                margin: 0;
            }
            
            .car-image-container {
                min-height: 150px;
                padding: 8px;
            }
            
            .car-content {
                padding: 1rem;
            }
            
            .hero-section {
                padding: 2rem 5% 3rem;
            }
            
            .hero-title {
                font-size: 2.5rem;
            }
            
            .hero-subtitle {
                font-size: 1rem;
                padding: 0 5%;
            }
            
            .search-container {
                width: 90%;
                margin: 0 auto;
            }
        }
        
        @media (max-width: 640px) {
            .main-content {
                padding: 0 5% 2.5rem;
                margin: -2.5rem 5% 0;
            }
            
            .cars-grid {
                width: 90%;
                gap: 0.8rem;
            }
            
            .car-card {
                border-radius: 16px;
            }
            
            .car-image-container {
                min-height: 130px;
                border-radius: 12px;
                padding: 6px;
            }
            
            .car-content {
                padding: 0.8rem;
            }
            
            .car-title {
                font-size: 1.1rem;
                margin-bottom: 0.5rem;
            }
            
            .hero-title {
                font-size: 2rem;
                margin-bottom: 0.5rem;
            }
            
            .hero-subtitle {
                font-size: 0.9rem;
                margin-bottom: 2rem;
            }
            
            .car-features {
                gap: 0.8rem;
                margin-bottom: 1rem;
            }
            
            .feature {
                font-size: 0.8rem;
            }
            
            .feature-icon {
                width: 6px;
                height: 6px;
            }
            
            .price-highlight {
                font-size: 1.1rem;
            }
            
            .search-container {
                width: 90%;
            }
            
            .search-input {
                padding: 0.8rem 1rem 0.8rem 2.8rem;
                font-size: 0.9rem;
            }
        }
        
        @media (max-width: 480px) {
            .cars-grid {
                width: 90%;
            }
            
            .car-image-container {
                min-height: 120px;
                padding: 5px;
            }
            
            .car-content {
                padding: 0.7rem;
            }
            
            .hero-title {
                font-size: 1.8rem;
            }
            
            .hero-subtitle {
                font-size: 0.85rem;
            }
            
            .car-title {
                font-size: 1rem;
            }
            
            .price-highlight {
                font-size: 1rem;
            }
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Main Section -->
    <section class="py-20 px-4 lg:px-8 min-h-screen relative overflow-hidden">
        <!-- Background Decorations -->
        <div class="absolute inset-0 overflow-hidden">
            <div class="absolute -top-40 -right-40 w-80 h-80 bg-purple-300 rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-pulse"></div>
            <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-blue-300 rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-pulse"></div>
        </div>
        
        <div class="max-w-7xl mx-auto relative">
            <!-- Header Section -->
            <div class="text-center mb-16">
                <div class="inline-flex items-center gap-2 bg-gradient-to-r from-purple-100 to-blue-100 px-6 py-3 rounded-full mb-6">
                    <div class="w-2 h-2 bg-green-400 rounded-full pulse-dot"></div>
                    <span class="text-sm font-medium text-gray-700">Live Availability</span>
                </div>
                
                <h2 class="text-4xl lg:text-6xl font-bold mb-6 gradient-text leading-tight">
                    Rekomendasi Mobil Favorit
                </h2>
                
                <p class="text-xl text-gray-600 max-w-2xl mx-auto mb-10 leading-relaxed">
                    Dapatkan pengalaman berkendara yang lebih seru dengan mobil favorit pelanggan kami. 
                    Pilih sesuai kebutuhan Anda dengan harga terbaik!
                </p>
            </div>

            <!-- Car Cards Grid -->
            <div class="main-content">
                <div class="cars-grid grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8" id="carsGrid">
                    <!-- Car cards will be populated by JavaScript -->
                </div>
            </div>

            <!-- Bottom CTA Section -->
            <div class="mt-20 text-center">
                <div class="inline-flex items-center gap-4 bg-white rounded-2xl p-6 shadow-lg">
                    <div class="flex -space-x-2">
                        <img class="w-10 h-10 rounded-full border-2 border-white" src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-1.2.1&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80" alt="">
                        <img class="w-10 h-10 rounded-full border-2 border-white" src="https://images.unsplash.com/photo-1517365830460-955ce3ccd263?ixlib=rb-1.2.1&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80" alt="">
                        <img class="w-10 h-10 rounded-full border-2 border-white" src="https://images.unsplash.com/photo-1438761681033-6461ffad8d80?ixlib=rb-1.2.1&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80" alt="">
                    </div>
                    <div class="text-left">
                        <p class="text-sm text-gray-600">Dipercaya oleh</p>
                        <p class="text-lg font-semibold text-gray-800">1000+ pelanggan puas</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        // Configuration - sama dengan rental.blade.php
        const CONFIG = {
            whatsappNumber: "6287865312090",
            businessName: "Atlas Transport",
            assetPath: "/front/assets/media/cars/"
        };

        // Ambil 4 mobil favorit dari data rental.blade.php
        const favoriteCars = [
            {
                id: 1,
                brand: "Toyota",
                model: "Fortuner",
                type: "SUV",
                status: "Tersedia",
                rating: 4.7,
                seats: 7,
                pricePerHour: 2,
                slug: "toyota-fortuner",
                image: "fortuner.png"
            },
            {
                id: 6,
                brand: "Toyota",
                model: "Innova Reborn Hitam",
                type: "MPV",
                status: "Tersedia",
                rating: 4.7,
                seats: 7,
                pricePerHour: 3,
                slug: "toyota-innova-reborn-hitam",
                image: "InnovaRebornHitam.png"
            },
            {
                id: 7,
                brand: "Toyota",
                model: "Hiace Putih",
                type: "VAN",
                status: "Tersedia",
                rating: 4.8,
                seats: 15,
                pricePerHour: 2,
                slug: "toyota-hiace",
                image: "Hiace Putih.png"
            },
            {
                id: 3,
                brand: "Toyota",
                model: "Avanza Putih",
                type: "MPV",
                status: "Tersedia",
                rating: 4.6,
                seats: 7,
                pricePerHour: 2,
                slug: "toyota-avanza",
                image: "Avanza Putih.png"
            }
        ];

        // WhatsApp booking function - sama dengan rental.blade.php
        function bookViaWhatsApp(brand, model, price) {
            try {
                console.log('WhatsApp booking clicked:', { brand, model});
                
                const message = `Halo ${CONFIG.businessName},

Saya tertarik untuk menyewa mobil:
✨ *${brand} ${model}*

Bisakah saya mendapatkan informasi lebih lanjut mengenai:
- Ketersediaan mobil
- Syarat dan ketentuan sewa
- Jadwal booking
- Paket wisata yang ditawarkan

Terima kasih!`;

                const whatsappUrl = `https://wa.me/${CONFIG.whatsappNumber}?text=${encodeURIComponent(message)}`;
                
                console.log('Opening WhatsApp URL:', whatsappUrl);
                
                // Buka di tab baru
                const newWindow = window.open(whatsappUrl, '_blank');
                
                // Fallback jika popup diblokir
                if (!newWindow) {
                    window.location.href = whatsappUrl;
                }
                
            } catch (error) {
                console.error('Error opening WhatsApp:', error);
                alert('Gagal membuka WhatsApp. Silakan coba lagi.');
            }
        }

        // Render cars function
        function renderFavoriteCars() {
            const carsGrid = document.getElementById('carsGrid');
            
            carsGrid.innerHTML = favoriteCars.map(car => `
                <div class="group bg-white rounded-3xl p-6 card-shadow hover-scale floating-animation car-card">
                    <div class="relative mb-6">
                        <div class="car-image-container">
                            <img src="${CONFIG.assetPath}${car.image}" 
                                 alt="${car.brand} ${car.model}"
                                 onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                            <div style="display: none; font-size: 3rem; opacity: 0.3;">🚗</div>
                        </div>
                        <div class="status-badge status-tersedia">${car.status}</div>
                    </div>
                    
                    <div class="space-y-4 car-content">
                        <h3 class="text-2xl font-bold text-gray-800 car-title">${car.brand} ${car.model}</h3>
                        
                        <!-- Features -->
                        <div class="flex items-center justify-between car-features">
                            <div class="flex items-center gap-2">
                                <div class="flex items-center gap-1">
                                    <svg class="w-5 h-5 text-yellow-400 rating-star" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                    </svg>
                                    <span class="font-semibold text-gray-800">${car.rating}</span>
                                </div>
                            </div>
                            
                            <div class="flex items-center gap-2">
                                <div class="feature-icon w-8 h-8 rounded-lg flex items-center justify-center">
                                    <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                                    </svg>
                                </div>
                                <span class="font-semibold text-gray-700 feature">${car.seats} Seats</span>
                            </div>
                        </div>
                        
                        <!-- Pricing -->
                        <div class="bg-gradient-to-r from-gray-50 to-blue-50 rounded-2xl p-4">
                            <p class="text-sm text-gray-600 mb-1">Jumlah Unit</p>
                            <p class="text-2xl font-bold price-highlight">${car.pricePerHour.toLocaleString('id-ID')}<span class="text-lg text-gray-600"> Unit</span></p>
                        </div>
                        
                        <!-- Book Button -->
                        <button type="button" 
                                class="w-full bg-gradient-to-r from-purple-600 to-blue-600 hover:from-purple-700 hover:to-blue-700 text-white font-medium py-2.5 px-4 rounded-xl transition-all duration-300 hover:shadow-xl btn-glow group whatsapp-btn"
                                onclick="bookViaWhatsApp('${car.brand}', '${car.model}', '${car.pricePerHour}')">
                            <div class="flex items-center justify-center gap-1.5">
                                <svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.488"/>
                                </svg>
                                <span class="text-sm">Book Now</span>
                            </div>
                        </button>
                    </div>
                </div>
            `).join('');
        }

        // Initialize page
        document.addEventListener('DOMContentLoaded', () => {
            console.log('Page loaded, initializing favorite cars...');
            console.log('WhatsApp config:', CONFIG);
            
            renderFavoriteCars();
            
            // Add card animations
            setTimeout(() => {
                const cards = document.querySelectorAll('.car-card');
                cards.forEach((card, index) => {
                    card.style.animationDelay = `${index * 0.2}s`;
                });
            }, 100);
        });
    </script>
</body>
</html><?php /**PATH D:\PROJECT KKN\laravel-travel\resources\views/front/home/sections/top.blade.php ENDPATH**/ ?>