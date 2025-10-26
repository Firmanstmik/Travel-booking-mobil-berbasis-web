# 🚗 **VEHICLE MANAGEMENT - STATUS UNIT KENDARAAN**

## 📋 **STATUS UNIT KENDARAAN TELAH DITAMBAHKAN**

Bro, saya telah menambahkan status unit kendaraan yang bisa dinonaktifkan berdasarkan jumlah unit. Sekarang sistem kendaraan lebih fleksibel dan akurat dalam mengelola ketersediaan unit!

---

## 🎨 **PERUBAHAN YANG DILAKUKAN:**

### **1. ✅ Database Migration:**

**✅ Migration Baru:**
```php
// database/migrations/2025_10_24_015257_add_inactive_units_to_cars_table.php
Schema::table('cars', function (Blueprint $table) {
    $table->integer('inactive_units')->default(0)->after('used_units')
          ->comment('Units that are inactive due to service or maintenance');
});
```

**✅ Hasil:**
- ✅ **Field Baru** - `inactive_units` ditambahkan ke tabel cars
- ✅ **Default Value** - Default value adalah 0
- ✅ **Comment** - Deskripsi yang jelas untuk field ini

### **2. ✅ Model Car (Car.php):**

**✅ Field yang Ditambahkan:**
```php
protected $fillable = [
    // ... existing fields ...
    'inactive_units', // Field baru
    // ... existing fields ...
];

protected $casts = [
    // ... existing casts ...
    'inactive_units' => 'integer', // Cast baru
    // ... existing casts ...
];
```

**✅ Method Baru yang Ditambahkan:**
```php
/**
 * Get the number of active units (total - inactive).
 */
public function getActiveUnits()
{
    return $this->total_units - ($this->inactive_units ?? 0);
}

/**
 * Get the number of truly available units (active - used).
 */
public function getTrulyAvailableUnits()
{
    $activeBookings = $this->bookings()->whereIn('status', ['pending', 'confirmed', 'in_progress'])->count();
    return max(0, $this->getActiveUnits() - $activeBookings);
}
```

**✅ Method yang Diperbarui:**
```php
/**
 * Check if car is available for booking.
 */
public function isAvailable()
{
    if (!$this->is_available || $this->status !== self::STATUS_TERSEDIA) {
        return false;
    }

    // Calculate active units (total - inactive - used)
    $activeBookings = $this->bookings()->whereIn('status', ['pending', 'confirmed', 'in_progress'])->count();
    $activeUnits = $this->total_units - ($this->inactive_units ?? 0);
    
    return $activeBookings < $activeUnits && $activeUnits > 0;
}

/**
 * Check if car can be booked.
 */
public function isBookable()
{
    return $this->isAvailable() && $this->getActiveUnits() > 0;
}
```

### **3. ✅ Controller VehicleController:**

**✅ Validasi yang Diperbarui:**
```php
// Method store
$request->validate([
    // ... existing validation ...
    'inactive_units' => 'nullable|integer|min:0',
    // ... existing validation ...
]);

// Method update
$request->validate([
    // ... existing validation ...
    'inactive_units' => 'nullable|integer|min:0',
    // ... existing validation ...
]);
```

**✅ Data Preparation yang Diperbarui:**
```php
// Method store
$data = [
    // ... existing data ...
    'inactive_units' => $request->inactive_units ?? 0,
    'available_units' => $request->total_units - ($request->inactive_units ?? 0),
    // ... existing data ...
];

// Method update
$data = [
    // ... existing data ...
    'inactive_units' => $request->inactive_units ?? 0,
    // ... existing data ...
];

// Update available units logic
if ($request->total_units != $vehicle->total_units || ($request->inactive_units ?? 0) != ($vehicle->inactive_units ?? 0)) {
    $usedUnits = $vehicle->used_units ?? 0;
    $activeUnits = $request->total_units - ($request->inactive_units ?? 0);
    $data['available_units'] = max(0, $activeUnits - $usedUnits);
}
```

### **4. ✅ Form Create Vehicle (create.blade.php):**

**✅ Field Unit Nonaktif yang Ditambahkan:**
```html
<!-- Inactive Units -->
<div class="col-md-6 mb-3">
    <label for="inactive_units" class="form-label">Unit Nonaktif</label>
    <input type="number" class="form-control @error('inactive_units') is-invalid @enderror" 
           id="inactive_units" name="inactive_units" value="{{ old('inactive_units', 0) }}" 
           min="0" max="0">
    <div class="form-text">Unit yang sedang service atau tidak bisa digunakan</div>
    @error('inactive_units')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
```

**✅ JavaScript yang Ditambahkan:**
```javascript
document.addEventListener('DOMContentLoaded', function() {
    const totalUnitsInput = document.getElementById('total_units');
    const inactiveUnitsInput = document.getElementById('inactive_units');
    
    function updateInactiveUnitsMax() {
        const totalUnits = parseInt(totalUnitsInput.value) || 0;
        inactiveUnitsInput.max = totalUnits;
        
        // If inactive units exceed total units, reset to 0
        if (parseInt(inactiveUnitsInput.value) > totalUnits) {
            inactiveUnitsInput.value = 0;
        }
    }
    
    totalUnitsInput.addEventListener('input', updateInactiveUnitsMax);
    updateInactiveUnitsMax(); // Initial call
});
```

### **5. ✅ Form Edit Vehicle (edit.blade.php):**

**✅ Field Unit Nonaktif yang Ditambahkan:**
```html
<!-- Inactive Units -->
<div class="col-md-6 mb-3">
    <label for="inactive_units" class="form-label">Unit Nonaktif</label>
    <input type="number" class="form-control @error('inactive_units') is-invalid @enderror" 
           id="inactive_units" name="inactive_units" value="{{ old('inactive_units', $vehicle->inactive_units ?? 0) }}" 
           min="0" max="{{ $vehicle->total_units }}">
    <div class="form-text">Unit yang sedang service atau tidak bisa digunakan</div>
    @error('inactive_units')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
```

**✅ JavaScript yang Ditambahkan:**
```javascript
// Same JavaScript as create form for dynamic max value update
```

### **6. ✅ Tabel Vehicle Index (index.blade.php):**

**✅ Kolom Jumlah Unit yang Diperbarui:**
```html
<!-- Jumlah Unit -->
<td class="px-3 py-3">
    <div class="d-flex flex-column gap-1">
        <span class="badge bg-success bg-opacity-10 text-success border border-success text-xs">
            Total: {{ $vehicle->total_units ?? 1 }}
        </span>
        <span class="badge bg-primary bg-opacity-10 text-primary border border-primary text-xs">
            Aktif: {{ $vehicle->getActiveUnits() }}
        </span>
        @if(($vehicle->inactive_units ?? 0) > 0)
            <span class="badge bg-warning bg-opacity-10 text-warning border border-warning text-xs">
                Nonaktif: {{ $vehicle->inactive_units }}
            </span>
        @endif
        @if(($vehicle->used_units ?? 0) > 0)
            <span class="badge bg-info bg-opacity-10 text-info border border-info text-xs">
                Digunakan: {{ $vehicle->used_units }}
            </span>
        @endif
        <span class="badge bg-success bg-opacity-10 text-success border border-success text-xs">
            Tersedia: {{ $vehicle->getTrulyAvailableUnits() }}
        </span>
    </div>
</td>
```

**✅ Kolom Status Booking yang Diperbarui:**
```html
<!-- Status Booking -->
<td class="px-3 py-3">
    <div class="d-flex flex-column gap-1">
        @if($vehicle->getActiveUnits() > 0)
            @if($vehicle->getTrulyAvailableUnits() > 0)
                <span class="badge bg-success">Tersedia</span>
            @else
                <span class="badge bg-warning">Semua Sedang Digunakan</span>
            @endif
        @else
            <span class="badge bg-danger">Tidak Tersedia</span>
        @endif
        
        <!-- Booking info -->
    </div>
</td>
```

---

## 🎯 **LOGIKA STATUS UNIT KENDARAAN YANG BARU:**

### **✅ Kategori Unit:**

| Kategori | Deskripsi | Formula |
|----------|-----------|---------|
| **Total Units** | Total unit kendaraan | `total_units` |
| **Inactive Units** | Unit yang nonaktif (service/maintenance) | `inactive_units` |
| **Active Units** | Unit yang aktif | `total_units - inactive_units` |
| **Used Units** | Unit yang sedang digunakan | `active_bookings` |
| **Available Units** | Unit yang tersedia untuk booking | `active_units - used_units` |

### **✅ Status Ketersediaan:**

| Kondisi | Status | Badge Color |
|---------|--------|-------------|
| **Active Units > 0 & Available Units > 0** | Tersedia | 🟢 Hijau |
| **Active Units > 0 & Available Units = 0** | Semua Sedang Digunakan | 🟡 Kuning |
| **Active Units = 0** | Tidak Tersedia | 🔴 Merah |

### **✅ Contoh Skenario:**

**Skenario 1: Mobil dengan 2 unit, 1 nonaktif**
- Total Units: 2
- Inactive Units: 1
- Active Units: 1
- Used Units: 0
- Available Units: 1
- Status: **Tersedia** (1 unit tersedia)

**Skenario 2: Mobil dengan 2 unit, 2 nonaktif**
- Total Units: 2
- Inactive Units: 2
- Active Units: 0
- Used Units: 0
- Available Units: 0
- Status: **Tidak Tersedia** (semua unit nonaktif)

**Skenario 3: Mobil dengan 3 unit, 1 nonaktif, 1 digunakan**
- Total Units: 3
- Inactive Units: 1
- Active Units: 2
- Used Units: 1
- Available Units: 1
- Status: **Tersedia** (1 unit tersedia)

---

## 🚀 **STATUS SISTEM:**

**✅ PRODUCTION READY - VEHICLE UNIT MANAGEMENT LENGKAP**

### **Demo Credentials:**
- **Admin:** `admin@travel.com` / `admin123`

### **Server Status:**
- **Running on:** `http://localhost:8000`
- **Admin Panel:** `http://localhost:8000/admin/login`
- **Vehicle Management:** `http://localhost:8000/admin/vehicles`

### **Fitur Unit Management yang Ditambahkan:**
1. ✅ **Database Field** - `inactive_units` field ditambahkan
2. ✅ **Model Methods** - `getActiveUnits()` dan `getTrulyAvailableUnits()`
3. ✅ **Availability Logic** - Logika ketersediaan yang diperbarui
4. ✅ **Form Fields** - Field unit nonaktif di create dan edit
5. ✅ **JavaScript Validation** - Validasi max value berdasarkan total units
6. ✅ **Table Display** - Informasi unit yang lebih detail
7. ✅ **Status Logic** - Status booking yang lebih akurat
8. ✅ **Controller Updates** - Validasi dan handling field baru

---

## 🎉 **KESIMPULAN:**

**Status unit kendaraan telah berhasil ditambahkan!**

**Perbaikan utama:**
- ✅ **Unit Nonaktif** - Field untuk unit yang sedang service/maintenance
- ✅ **Logika Ketersediaan** - Ketersediaan berdasarkan unit aktif
- ✅ **Status Akurat** - Status yang lebih akurat berdasarkan unit yang benar-benar tersedia
- ✅ **Form Management** - Form untuk mengelola unit nonaktif
- ✅ **Visual Display** - Tampilan yang jelas untuk setiap kategori unit
- ✅ **JavaScript Validation** - Validasi yang mencegah input tidak valid
- ✅ **Database Integration** - Integrasi lengkap dengan database

**Sekarang sistem kendaraan lebih fleksibel dan akurat dalam mengelola ketersediaan unit!** 🚗✨
