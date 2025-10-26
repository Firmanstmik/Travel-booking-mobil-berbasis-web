# 🔒 Booking Availability & Conflict Check System

## 📋 **Deskripsi Fitur**
Sistem ini memastikan driver dan kendaraan tidak bisa ditugaskan pada waktu yang sama (tidak ada duplikasi), serta menampilkan daftar mobil yang tersedia untuk memudahkan admin saat membuat booking.

## ✅ **Yang Sudah Dibuat**

### **1. Pencegahan Duplikasi Driver** ✅
- **Location:** `app/Http/Controllers/Admin/BookingController.php` (method `assignDriver`)
- **Function:** 
  - Mengecek apakah driver sudah memiliki booking aktif pada periode waktu yang sama
  - Mengecek status driver (aktif/tidak aktif)
  - Mengecek konflik waktu dengan booking lain

```php
// Logic:
1. Ambil driver yang akan ditugaskan
2. Cek apakah driver aktif
3. Cek konflik waktu dengan booking lain
4. Jika ada konflik → tampilkan error "Driver sudah memiliki booking aktif pada periode yang sama"
5. Jika tidak ada konflik → assign driver dan update status menjadi 'busy'
```

### **2. Pencegahan Duplikasi Kendaraan** ✅
- **Location:** `app/Http/Controllers/Admin/BookingController.php` (method `assignDriver` & `store`)
- **Function:**
  - Mengecek apakah kendaraan sudah dibooking pada periode waktu yang sama
  - Menghitung estimasi waktu selesai berdasarkan pickup_date + duration_hours
  - Mengecek overlap waktu antar booking

```php
// Logic:
1. Hitung pickupDateTime = pickup_date + pickup_time
2. Hitung endDateTime = pickupDateTime + duration_hours
3. Cek apakah ada booking lain di kendaraan yang sama dengan status 'pending' atau 'in_progress'
4. Cek overlap waktu (booking baru overlap dengan booking lama)
5. Jika ada overlap → tampilkan error "Kendaraan sudah dibooking pada tanggal dan waktu tersebut"
```

### **3. Auto Update Status Booking** ✅
- **Location:** `app/Console/Commands/UpdateBookingStatus.php`
- **Schedule:** `routes/console.php` - Berjalan setiap 1 menit
- **Function:**
  - Mengubah status booking dari "Berlangsung" (in_progress) menjadi "Selesai" (completed) ketika waktu habis
  - Mengubah status driver dari "busy" menjadi "available" otomatis

```php
// Logic:
1. Ambil semua booking dengan status 'in_progress' (Berlangsung)
2. Cek estimated_return_datetime = pickup_datetime + duration_hours
3. Jika waktu saat ini >= estimated_return_datetime → update status menjadi 'completed' (Selesai)
4. Update status driver menjadi 'available' kembali
```

### **4. API Daftar Mobil Tersedia** ✅
- **Location:** `app/Http/Controllers/Admin/BookingController.php` (method `getAvailableCars`)
- **Route:** `GET /admin/bookings/available-cars`
- **Function:**
  - Menampilkan daftar mobil yang TIDAK dibooking pada tanggal dan waktu tertentu
  - Mengecek overlap waktu booking untuk menentukan mobil tersedia
  - Mengembalikan data mobil beserta unit aktif

```php
// Request:
GET /admin/bookings/available-cars?pickup_date=2025-01-15&pickup_time=10:00&duration_hours=5

// Response:
{
    "success": true,
    "available_cars": [
        {
            "id": 1,
            "brand": "Toyota",
            "model": "Avanza",
            "type": "MPV",
            "seats": 7,
            "total_units": 3,
            "active_units": 3,
            "available_status": "Tersedia"
        }
    ],
    "total_available": 1
}
```

### **5. Form Booking Manual** ✅
- **Location:** `resources/views/admin/bookings/create.blade.php`
- **Function:**
  - Form untuk membuat booking manual oleh admin
  - Validasi input (customer name, phone, car, tanggal, waktu, dll)
  - Kalkulator harga otomatis berdasarkan paket (jam/hari/minggu/bulan/custom)
  - Tombol "Gunakan Waktu Sekarang" untuk real-time WITA

## 🚧 **Yang Perlu Ditambahkan (TODO)**

### **1. Tampilkan Daftar Mobil Tersedia di Form Booking**
- [ ] Tambahkan section "Daftar Mobil Tersedia" di form create booking
- [ ] Tampilkan daftar mobil yang TIDAK dibooking berdasarkan tanggal/waktu yang dipilih
- [ ] Update otomatis daftar mobil ketika admin mengubah tanggal/waktu/paket
- [ ] Highlight mobil yang dipilih

### **2. Notifikasi Konflik Waktu**
- [ ] Tampilkan notifikasi warning jika mobil sudah dibooking
- [ ] Tampilkan notifikasi warning jika driver sudah ditugaskan
- [ ] Tampilkan informasi booking yang konflik (jam berapa, customer siapa)

### **3. Status Driver Real-time**
- [ ] Tampilkan status driver saat ini (available/busy)
- [ ] Tampilkan driver yang tersedia berdasarkan jadwal kerja
- [ ] Filter driver yang bisa ditugaskan

## 📊 **Cara Kerja Sistem**

### **Flow Booking dengan Driver Assignment:**

1. **Admin membuat booking manual**
   - Input data customer, pilih mobil, tanggal, waktu, durasi
   - Sistem cek konflik mobil otomatis
   - Jika tidak ada konflik → booking created (status: pending)

2. **Admin menugaskan driver**
   - Pilih driver untuk booking
   - Sistem cek konflik driver otomatis:
     - Cek apakah driver aktif
     - Cek apakah driver punya booking lain di waktu yang sama
     - Cek konflik kendaraan
   - Jika tidak ada konflik → driver ditugaskan, status booking = in_progress, driver status = busy

3. **Auto update status saat waktu habis**
   - Scheduled task berjalan setiap 1 menit
   - Cek semua booking dengan status in_progress
   - Jika waktu selesai sudah lewat → update status = completed, driver status = available

## 🔄 **Lifecycle Status Booking**

```
1. pending (Admin create booking)
   ↓
2. in_progress (Admin assign driver)
   ↓
3. completed (Auto update saat waktu habis)
   ↓
4. Driver kembali available
```

## 📝 **Catatan Penting**

1. **Waktu Real-time WITA:**
   - Form booking menggunakan timezone 'Asia/Makassar' (WITA)
   - Tombol "Gunakan Waktu Sekarang" mengisi waktu real-time WITA

2. **Validasi Konflik:**
   - Sistem cek overlap waktu (tidak hanya tanggal)
   - Durasi booking mempengaruhi hasil cek konflik
   - Status booking yang dicek: 'pending' dan 'in_progress' (completed diabaikan)

3. **Status Driver:**
   - Available → bisa ditugaskan
   - Busy → tidak bisa ditugaskan
   - Otomatis kembali available setelah booking selesai

4. **Status Kendaraan:**
   - Sistem cek unit aktif (total_units - inactive_units)
   - Cek booking aktif pada kendaraan
   - Validasi kendaraan tidak dibooking ganda pada waktu yang sama

## 🎯 **Next Steps**

1. ✅ Sistem konflik driver & kendaraan sudah berfungsi
2. ✅ Auto update status booking sudah berfungsi
3. ✅ API daftar mobil tersedia sudah dibuat
4. ⏳ Tampilkan daftar mobil tersedia di form (perlu update view)
5. ⏳ Notifikasi konflik waktu real-time (perlu JavaScript enhancement)

---

**Status:** ✅ **Core functionality complete** | ⏳ **UI enhancement pending**
