# 🚗 Sistem Informasi Travel & Penyewaan Kendaraan (Atlas Transport)

Aplikasi berbasis web yang komprehensif untuk manajemen bisnis travel dan penyewaan kendaraan. Dibangun menggunakan **Laravel 11**, sistem ini memfasilitasi proses pemesanan kendaraan, manajemen armada, pengaturan supir, hingga pelaporan keuangan secara terintegrasi.

## 🌟 Fitur Utama

### 📱 Halaman Publik (Frontend)
*   **Pencarian & Booking Kendaraan:** Antarmuka yang user-friendly untuk mencari dan memesan kendaraan.
*   **Informasi Lengkap:** Halaman Home, Tentang Kami, Blog/Artikel, dan Kontak.
*   **Sistem Review & Rating:** Pelanggan dapat memberikan ulasan layanan.
*   **Multi-bahasa:** Mendukung fitur alih bahasa (ID/EN).

### 🛡️ Panel Admin
*   **Dashboard Interaktif:** Statistik pemesanan, pendapatan, dan notifikasi real-time.
*   **Manajemen Armada (Vehicle):** CRUD data kendaraan, status ketersediaan, dan penetapan unit.
*   **Manajemen Supir (Driver):** Pendaftaran supir, penugasan ke kendaraan/booking, dan fitur AI Driver Automation.
*   **Manajemen Booking:** Kontrol penuh atas status pesanan, cek konflik jadwal supir, dan ekspor data booking.
*   **Laporan Keuangan:** Pemantauan transaksi dan status pembayaran.
*   **CMS:** Pengaturan konten website (Hero, FAQ, Fitur, Artikel).

### 👨‍✈️ Panel Supir & User
*   **Driver Dashboard:** Melihat jadwal penugasan dan profil.
*   **Chat System:** Komunikasi antara admin, supir, dan pelanggan.
*   **Riwayat Transaksi:** Untuk pelanggan melihat status pesanan mereka.

## 🛠️ Teknologi yang Digunakan

*   **Backend:** Laravel 11, PHP 8.2+
*   **Database:** MySQL
*   **Payment Gateway:** Midtrans (Integrasi pembayaran otomatis)
*   **Real-time Features:** Pusher (Notifikasi & Chat)
*   **Authentication:** Laravel Sanctum & Spatie Permission
*   **Frontend:** Blade Templates, Bootstrap/AdminLTE, jQuery

## ⚙️ Cara Instalasi

1.  **Clone Repositori**
    ```bash
    git clone https://github.com/Firmanstmik/Travel-booking-mobil-berbasis-web.git
    cd Travel-booking-mobil-berbasis-web
    ```

2.  **Install Dependensi**
    ```bash
    composer install
    npm install && npm run build
    ```

3.  **Konfigurasi Environment**
    Salin file `.env.example` menjadi `.env` dan sesuaikan konfigurasi database, Midtrans, dan Pusher Anda.
    ```bash
    cp .env.example .env
    php artisan key:generate
    ```

4.  **Database Migration & Seeder**
    ```bash
    php artisan migrate --seed
    ```

5.  **Jalankan Aplikasi**
    ```bash
    php artisan serve
    ```
