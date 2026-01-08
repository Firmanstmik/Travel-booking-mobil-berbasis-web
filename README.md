<div align="center">
  <img src="public/assets/images/readme/logo.png" alt="Atlas Transport Logo" width="200" />

  # 🚗 Sistem Informasi Travel & Penyewaan Kendaraan (Atlas Transport)

  <p align="center">
    <b>Platform manajemen bisnis travel dan penyewaan kendaraan yang komprehensif.</b><br>
    Mengintegrasikan pemesanan, manajemen armada, pengaturan supir, dan pelaporan keuangan.
  </p>

  <p align="center">
    <a href="#-fitur-utama">Fitur Utama</a> •
    <a href="#-teknologi">Teknologi</a> •
    <a href="#-screenshot">Screenshot</a> •
    <a href="#-instalasi">Instalasi</a>
  </p>
</div>

---

## 📸 Screenshot Aplikasi

<div align="center">
  <img src="public/assets/images/readme/screenshot.png" alt="Tampilan Aplikasi Atlas Transport" width="100%" style="border-radius: 10px; box-shadow: 0 4px 8px 0 rgba(0,0,0,0.2);" />
  <p><i>Tampilan Beranda Aplikasi Atlas Transport</i></p>
</div>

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

<div align="center">
  <img src="https://img.shields.io/badge/Laravel_11-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel" />
  <img src="https://img.shields.io/badge/PHP_8.2-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP" />
  <img src="https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL" />
  <img src="https://img.shields.io/badge/Midtrans-005EB8?style=for-the-badge&logo=credit-card&logoColor=white" alt="Midtrans" />
  <img src="https://img.shields.io/badge/Pusher-300D4F?style=for-the-badge&logo=pusher&logoColor=white" alt="Pusher" />
  <img src="https://img.shields.io/badge/Bootstrap-563D7C?style=for-the-badge&logo=bootstrap&logoColor=white" alt="Bootstrap" />
  <img src="https://img.shields.io/badge/jQuery-0769AD?style=for-the-badge&logo=jquery&logoColor=white" alt="jQuery" />
</div>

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

---
<div align="center">
  <p>Dikembangkan oleh <b>Firmanstmik</b></p>
</div>
