
<style>
/* ===== MODERN BLOG SECTION STYLES ===== */

.container-fluid {
    margin-bottom: 70px;
}

.blogs {
    background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
    position: relative;
    overflow: hidden;
    padding-bottom: 60px; /* kasih ruang 60px sebelum footer */
}

.blogs::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background:
        radial-gradient(circle at 20% 80%, rgba(45, 116, 186, 0.1) 0%, transparent 50%),
        radial-gradient(circle at 80% 20%, rgba(45, 116, 186, 0.1) 0%, transparent 50%);
    pointer-events: none;
}

.blogs .container-fluid {
    position: relative;
    z-index: 1;
    max-width: 1400px;
    margin: 0 auto;
    padding: 0 20px;
}

/* Header Blog Card */
.blog-card {
    text-align: center;
    margin-bottom: 60px;
    animation: fadeInUp 0.8s ease-out;
}

.blog-card .textt h2 {
    font-size: clamp(2rem, 4vw, 3.5rem);
    font-weight: 700;
    background: linear-gradient(135deg, #2d74ba, #1e5a96);
    background-clip: text;
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    margin-bottom: 24px;
    position: relative;
    margin-top: 50px;
}

.blog-card .textt h2::after {
    content: '';
    position: absolute;
    bottom: -12px;
    left: 50%;
    transform: translateX(-50%);
    width: 80px;
    height: 4px;
    background: linear-gradient(90deg, #2d74ba, #4a9eff);
    border-radius: 2px;
}

.blog-card .textt p {
    font-size: 1.1rem;
    color: #6b7280;
    line-height: 1.7;
    max-width: 800px;
    margin: 0 auto;
    font-weight: 400;
    }

/* Blog Cards Container */
.row {
    display: flex;
    flex-wrap: wrap;
    gap: 30px;
    justify-content: center;
}

.col-xxl-3,
.col-lg-6,
.col-md-6,
.col-sm-6 {
    flex: 0 0 calc(25% - 22.5px);
    max-width: 350px;
    animation: fadeInUp 0.8s ease-out;
    animation-fill-mode: backwards;
}

.col-xxl-3:nth-child(1) {
    animation-delay: 0.1s;
}

.col-xxl-3:nth-child(2) {
    animation-delay: 0.2s;
}

.col-xxl-3:nth-child(3) {
    animation-delay: 0.3s;
}

.col-xxl-3:nth-child(4) {
    animation-delay: 0.4s;
}

/* Blog Card Styling */
.col-xxl-3 {
    background: white;
    border-radius: 20px;
    overflow: hidden;
    box-shadow:
        0 10px 30px rgba(0, 0, 0, 0.1),
        0 1px 8px rgba(0, 0, 0, 0.05);
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    border: 1px solid rgba(255, 255, 255, 0.8);
}

.col-xxl-3::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, #2d74ba, #4a9eff, #2d74ba);
    transform: scaleX(0);
    transition: transform 0.4s ease;
}

.col-xxl-3:hover::before {
    transform: scaleX(1);
}

.col-xxl-3:hover {
    transform: translateY(-12px);
    box-shadow:
        0 25px 50px rgba(45, 116, 186, 0.15),
        0 15px 35px rgba(0, 0, 0, 0.1);
}

/* Image Styling */
.pic {
    position: relative;
    overflow: hidden;
    border-radius: 16px 16px 0 0;
    margin-bottom: 0;
}

.blog-img {
    width: 100%;
    height: 220px;
    object-fit: cover;
    transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
    filter: brightness(0.95);
}

.col-xxl-3:hover .blog-img {
    transform: scale(1.08);
    filter: brightness(1);
}

.pic::after {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(135deg,
            rgba(45, 116, 186, 0.1) 0%,
            rgba(30, 90, 150, 0.1) 100%);
    opacity: 0;
    transition: opacity 0.4s ease;
}

.col-xxl-3:hover .pic::after {
    opacity: 1;
}

/* Text Block Styling */
.text-block {
    padding: 30px 25px;
    position: relative;
}

.text-block p:first-child {
    color: #2d74ba;
    font-weight: 600;
    font-size: 0.9rem;
    
    letter-spacing: 1px;
    margin-bottom: 16px;
    position: relative;
}

.text-block p:first-child::before {
    content: '📅';
    margin-right: 8px;
}

/* tekss Styling */
.tekss {
    display: block;
    font-size: 1.25rem;
    font-weight: 700;
    color: #1f2937;
    text-decoration: none;
    line-height: 1.4;
    margin-bottom: 16px;
    transition: color 0.3s ease;
}

.tekss:hover {
    color: #2d74ba;
    text-decoration: none;
}

/* Description Text with Read More functionality */
.text-content {
    position: relative;
}

.description-text {
    color: #6b7280;
    font-size: 0.95rem;
    line-height: 1.6;
    margin-bottom: 16px;
    transition: all 0.3s ease;
}

.description-text.collapsed {
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.description-text.expanded {
    display: block;
    overflow: visible;
}

/* Read More Button */
.read-more-btn {
    background: none;
    border: none;
    color: #2d74ba;
    font-weight: 600;
    font-size: 0.85rem;
    cursor: pointer;
    padding: 4px 0;
    margin-bottom: 12px;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 4px;
}

.read-more-btn:hover {
    color: #1e5a96;
    transform: translateX(2px);
}

.read-more-btn .arrow {
    transition: transform 0.3s ease;
    font-size: 0.7rem;
}

.read-more-btn.expanded .arrow {
    transform: rotate(180deg);
}

/* Custom Button Styling */
.cus-btn-2 {
    display: inline-flex;
    align-items: center;
    padding: 12px 24px;
    background: linear-gradient(135deg, #2d74ba 0%, #4a9eff 100%);
    color: white;
    text-decoration: none;
    border-radius: 25px;
    font-weight: 600;
    font-size: 0.9rem;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(45, 116, 186, 0.3);
}

.cus-btn-2::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
    transition: left 0.5s ease;
}

.cus-btn-2:hover::before {
    left: 100%;
}

.cus-btn-2 .btn-text {
    display: flex;
    align-items: center;
    gap: 8px;
    transition: transform 0.3s ease;
}

.cus-btn-2:hover .btn-text {
    transform: translateX(4px);
}

.cus-btn-2:hover {
    background: linear-gradient(135deg, #1e5a96 0%, #2d74ba 100%);
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(45, 116, 186, 0.4);
    color: white;
    text-decoration: none;
}

.cus-btn-2 svg {
    width: 18px;
    height: 18px;
    transition: transform 0.3s ease;
}

.cus-btn-2:hover svg {
    transform: translateX(3px);
}

.cus-btn-2 span:nth-child(2) {
    display: none;
}

/* Animations */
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

@keyframes pulse {
    0%, 100% {
        opacity: 1;
    }
    50% {
        opacity: 0.8;
    }
}

/* Responsive Design */
@media (max-width: 1200px) {
    .col-xxl-3 {
        flex: 0 0 calc(50% - 15px);
    }

    .row {
        gap: 20px;
    }
}

@media (max-width: 768px) {
    .blogs {
        padding: 60px 0;
    }

    .blogs .container-fluid {
        padding: 0 15px;
    }

    .col-xxl-3 {
        flex: 0 0 80%; /* Mobile width: 80% of screen */
        max-width: 100%;
        margin: 0 auto;
    }

    .row {
        gap: 25px;
        justify-content: center;
    }

    .blog-card {
        margin-bottom: 40px;
    }

    .blog-card .textt h2 {
        font-size: 2rem;
    }

    .text-block {
        padding: 25px 20px;
    }

    .tekss {
        font-size: 1.1rem;
    }

    .blog-img {
        height: 200px;
    }
}

@media (max-width: 480px) {
    .col-xxl-3 {
        flex: 0 0 75%; /* Smaller mobile width: 75% of screen */
    }

    .text-block {
        padding: 20px 15px 15px 15px;
    }

    .blog-img {
        height: 180px;
    }

    .tekss {
        font-size: 1rem;
    }

    .description-text {
        font-size: 0.9rem;
    }
}

/* Dark Mode Support (Optional) */
@media (prefers-color-scheme: dark) {
    .blogs {
        background: linear-gradient(135deg, #1f2937 0%, #111827 100%);
    }

    .col-xxl-3 {
        background: #374151;
        border-color: rgba(75, 85, 99, 0.3);
    }

    .tekss {
        color: #f9fafb;
    }

    .tekss:hover {
        color: #60a5fa;
    }

    .description-text {
        color: #d1d5db;
    }

    .blog-card .textt h2 {
        background: linear-gradient(135deg, #60a5fa, #93c5fd);
        background-clip: text;
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }
}
</style>

<section class="blogs">
    <div class="container-fluid">
        <div class="blog-card">
            <div class="textt">
                <h2 class="mb-12">Cerita & Inspirasi Perjalanan</h2>
                <p>Temukan kisah menarik, tips wisata, dan rekomendasi destinasi terbaik di sekitar Desa Rembitan. 
                Dari budaya, kuliner, hingga spot wisata favorit, semua kami rangkum untuk menjadi inspirasi liburan Anda.</p>
            </div>
            <br>
            <a href="/blog" class="cus-btn-2">
                <span class="btn-text">
                    Lihat Destinasi Lainnya
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <path d="M17.9199 6.62C17.8185 6.37565 17.6243 6.18147 17.3799 6.08C17.2597 6.02876 17.1306 6.00158 16.9999 6H6.99994C6.73472 6 6.48037 6.10536 6.29283 6.29289C6.1053 6.48043 5.99994 6.73478 5.99994 7C5.99994 7.26522 6.1053 7.51957 6.29283 7.70711C6.48037 7.89464 6.73472 8 6.99994 8H14.5899L6.28994 16.29C6.19621 16.383 6.12182 16.4936 6.07105 16.6154C6.02028 16.7373 5.99414 16.868 5.99414 17C5.99414 17.132 6.02028 17.2627 6.07105 17.3846C6.12182 17.5064 6.19621 17.617 6.28994 17.71C6.3829 17.8037 6.4935 17.8781 6.61536 17.9289C6.73722 17.9797 6.86793 18.0058 6.99994 18.0058C7.13195 18.0058 7.26266 17.9797 7.38452 17.9289C7.50638 17.8781 7.61698 17.8037 7.70994 17.71L15.9999 9.41V17C15.9999 17.2652 16.1053 17.5196 16.2928 17.7071C16.4804 17.8946 16.7347 18 16.9999 18C17.2652 18 17.5195 17.8946 17.707 17.7071C17.8946 17.5196 17.9999 17.2652 17.9999 17V7C17.9984 6.86932 17.9712 6.74022 17.9199 6.62Z" fill="#2D74BA"/>
                    </svg>
                </span>
            </a>
        </div>
        
        <div class="row row-gap-4">
            <div class="col-xxl-3 col-lg-6 col-md-6 col-sm-6">
                <div class="pic mb-24">
                    <a href="/blog">
                        <img 
                        src="<?php echo e(asset('front/assets/media/blogs/1.png')); ?>" 
                        alt="Tradisi Budaya Sasak"
                        class="blog-img"
                        />
                    </a>
                </div>

                <div class="text-block">
                    <p class="mb-12">20 September 2025</p>
                    <a href="/blog" class="tekss mb-16">
                        Dusun Adat Sade
                    </a>
                    <div class="text-content">
                        <p class="description-text collapsed">
                            Desa Adat Sade di Rembitan, Lombok Tengah, merupakan salah satu destinasi wisata budaya yang wajib dikunjungi. 
                            Desa ini dikenal sebagai rumah bagi masyarakat Suku Sasak yang masih menjaga tradisi dan kearifan lokal secara turun-temurun. 
                            Keunikan rumah-rumah adat beratap alang-alang, kehidupan sehari-hari masyarakat, hingga kerajinan tangan khas seperti kain tenun ikat menjadi daya tarik utama. 
                            Berkunjung ke Desa Sade tidak hanya menawarkan pengalaman wisata, tetapi juga perjalanan mengenal lebih dekat budaya Lombok yang autentik.
                        </p>
                        <button class="read-more-btn" onclick="toggleReadMore(this)">
                            <span class="text">Lihat Selengkapnya</span>
                            <span class="arrow">▼</span>
                        </button>
                    </div>
                </div>
            </div>

            <div class="col-xxl-3 col-lg-6 col-md-6 col-sm-6">
                <div class="pic mb-24">
                    <a href="/blog">
                        <img src="<?php echo e(asset('front/assets/media/blogs/2.png')); ?>" alt="blog-2" class="blog-img">
                    </a>
                </div>
                <div class="text-block">
                    <p class="mb-12">20 September 2025</p>
                    <a href="/blog" class="tekss mb-16">Makam Wali Nyatok</a>
                    <div class="text-content">
                        <p class="description-text collapsed">
                            Makam Wali Nyatok di Lombok Tengah merupakan salah satu situs religi yang kerap dikunjungi wisatawan untuk berziarah dan berdoa. 
                            Tempat ini menyimpan nilai sejarah dan spiritual yang tinggi, sekaligus menjadi bukti kuatnya pengaruh Islam di Lombok. 
                            Suasana makam yang tenang dan asri membuat pengunjung dapat merasakan kedamaian sambil mengenang perjalanan dakwah para wali di masa lampau. 
                            Arsitektur makam yang sederhana namun sarat makna menjadi cerminan kesederhanaan para ulama terdahulu.
                        </p>
                        <button class="read-more-btn" onclick="toggleReadMore(this)">
                            <span class="text">Lihat Selengkapnya</span>
                            <span class="arrow">▼</span>
                        </button>
                    </div>
                </div>
            </div>

            <div class="col-xxl-3 col-lg-6 col-md-6 col-sm-6">
                <div class="pic mb-24">
                    <a href="/blog">
                        <img src="<?php echo e(asset('front/assets/media/blogs/3.png')); ?>" alt="blog-3" class="blog-img">
                    </a>
                </div>
                <div class="text-block">
                    <p class="mb-12">20 September 2025</p>
                    <a href="/blog" class="tekss mb-12">Pantai Kuta Mandalika</a>
                    <div class="text-content">
                        <p class="description-text collapsed">
                            Pantai Kuta Mandalika adalah ikon pariwisata Lombok dengan hamparan pasir putih yang lembut seperti butiran merica dan panorama laut biru yang memukau. 
                            Destinasi ini juga menjadi pusat event berskala internasional, termasuk MotoGP Mandalika. 
                            Selain menikmati keindahan alamnya, wisatawan bisa merasakan atmosfer modern kawasan Mandalika yang dipadukan dengan budaya lokal Sasak. 
                            Pantai ini menawarkan berbagai aktivitas menarik seperti surfing, snorkeling, dan menikmati sunset yang spektakuler.
                        </p>
                        <button class="read-more-btn" onclick="toggleReadMore(this)">
                            <span class="text">Lihat Selengkapnya</span>
                            <span class="arrow">▼</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
function toggleReadMore(button) {
    const textContent = button.previousElementSibling;
    const buttonText = button.querySelector('.text');
    const arrow = button.querySelector('.arrow');
    
    if (textContent.classList.contains('collapsed')) {
        // Expand text
        textContent.classList.remove('collapsed');
        textContent.classList.add('expanded');
        buttonText.textContent = 'Lihat Lebih Sedikit';
        button.classList.add('expanded');
    } else {
        // Collapse text
        textContent.classList.remove('expanded');
        textContent.classList.add('collapsed');
        buttonText.textContent = 'Lihat Selengkapnya';
        button.classList.remove('expanded');
        
        // Smooth scroll back to title when collapsing
        const card = button.closest('.col-xxl-3');
        const title = card.querySelector('.tekss');
        title.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
}
</script><?php /**PATH D:\PROJECT KKN\laravel-travel\resources\views/front/home/sections/blog.blade.php ENDPATH**/ ?>