# 🤖 Booking Auto Status Update

## 📋 **Deskripsi**
Fitur ini secara otomatis mengubah status booking dari "Berlangsung" (in_progress) menjadi "Selesai" (completed) ketika waktu booking telah habis berdasarkan durasi yang ditentukan.

## ✅ **Yang Sudah Dibuat**

### **1. Command: `booking:update-status`**
- **Location:** `app/Console/Commands/UpdateBookingStatus.php`
- **Function:** 
  - Mengecek semua booking dengan status `in_progress` (Berlangsung)
  - Menghitung waktu estimasi selesai berdasarkan `pickup_datetime` + `duration_hours`
  - Mengubah status menjadi `completed` (Selesai) jika waktu sudah lewat

### **2. Scheduled Task**
- **Location:** `routes/console.php`
- **Schedule:** Berjalan setiap 1 menit
- **Command:** `Schedule::command('booking:update-status')->everyMinute();`

### **3. Cara Kerja**

```php
// Logic di UpdateBookingStatus.php
foreach ($ongoingBookings as $booking) {
    $pickupDatetime = $booking->pickup_datetime;
    $estimatedReturn = $booking->estimated_return_datetime; // pickup_datetime + duration_hours
    
    // Jika estimasi waktu selesai sudah lewat
    if ($estimatedReturn && now()->isAfter($estimatedReturn)) {
        $booking->update(['status' => 'completed']);
    }
}
```

## 🚀 **Cara Menjalankan**

### **Manual Test:**
```bash
php artisan booking:update-status
```

### **Auto Run (Scheduled):**
```bash
# Jalankan scheduler (harus running di background)
php artisan schedule:work
```

### **Production (Cron Job):**
Tambahkan ke crontab server:
```bash
* * * * * cd /path-to-your-project && php artisan schedule:run >> /dev/null 2>&1
```

## 📊 **Status Flow**

```
Booking Ditugaskan ke Driver
         ↓
Status: "Berlangsung" (in_progress)
         ↓
[SCHEDULED TASK CHECKING EVERY MINUTE]
         ↓
Waktu Habis? 
    ├─ NO  → Tetap "Berlangsung"
    └─ YES → Status: "Selesai" (completed)
```

## 🔍 **Example**

**Scenario:**
- Booking dibuat: 26 Oct 2025 07:30
- Durasi: 1 jam
- Estimasi Selesai: 26 Oct 2025 08:30

**Behavior:**
- 08:00 → Status: Berlangsung
- 08:30 → Status: Berlangsung
- 08:31 → Status: Selesai (auto updated)

## 📝 **Notes**

1. **Schedule Harus Running:**
   - Untuk development: jalankan `php artisan schedule:work`
   - Untuk production: setup cron job

2. **Calculation:**
   - `pickup_datetime` = `pickup_date` + `pickup_time`
   - `estimated_return_datetime` = `pickup_datetime` + `duration_hours`

3. **Status yang Diupdate:**
   - Dari: `in_progress` (Berlangsung)
   - Menjadi: `completed` (Selesai)

## ✅ **Status**
- ✅ Command created
- ✅ Logic implemented
- ✅ Scheduled task configured
- ✅ Tested successfully
- ⚠️ **Remember to run `php artisan schedule:work` for automatic execution**

---

**Last Updated:** January 15, 2025  
**Author:** AI Assistant
