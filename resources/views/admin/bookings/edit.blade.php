@extends('layouts.admin')

@section('title', 'Edit Booking')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h3 mb-0 text-dark fw-bold">
                <i class="fas fa-edit text-primary me-2"></i>
                Edit Booking: {{ $booking->customer_name }}
            </h1>
            <p class="text-muted mb-0">Edit informasi booking kendaraan</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin.bookings.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i>Kembali
            </a>
            <a href="{{ route('admin.bookings.show', $booking) }}" class="btn btn-outline-info">
                <i class="fas fa-eye me-1"></i>Lihat Detail
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <!-- Booking Form -->
            <div class="card border-0 shadow-lg">
                <div class="card-header border-0 py-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <h5 class="mb-0 fw-bold text-white">
                        <i class="fas fa-edit me-3 text-warning"></i>Form Edit Booking
                    </h5>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('admin.bookings.update', $booking) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                            <!-- Customer Information -->
                        <div class="mb-4">
                            <h6 class="text-primary fw-bold mb-3">
                                <i class="fas fa-user me-2"></i>Informasi Customer
                            </h6>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="customer_name" class="form-label fw-bold">
                                        <i class="fas fa-user me-2 text-primary"></i>Nama Customer <span class="text-danger">*</span>
                                    </label>
                                <input type="text" class="form-control @error('customer_name') is-invalid @enderror" 
                                           id="customer_name" name="customer_name" value="{{ old('customer_name', $booking->customer_name) }}" 
                                           placeholder="Masukkan nama lengkap customer" required>
                                @error('customer_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                                <div class="col-md-6">
                                    <label for="customer_phone" class="form-label fw-bold">
                                        <i class="fas fa-phone me-2 text-primary"></i>Nomor HP <span class="text-danger">*</span>
                                    </label>
                                <input type="text" class="form-control @error('customer_phone') is-invalid @enderror" 
                                           id="customer_phone" name="customer_phone" value="{{ old('customer_phone', $booking->customer_phone) }}" 
                                           placeholder="08xxxxxxxxxx" required>
                                @error('customer_phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>
                            </div>

                        <!-- Vehicle Selection -->
                        <div class="mb-4">
                            <h6 class="text-primary fw-bold mb-3">
                                <i class="fas fa-car me-2"></i>Pilih Kendaraan
                            </h6>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="car_id" class="form-label fw-bold">
                                        <i class="fas fa-car me-2 text-primary"></i>Kendaraan <span class="text-danger">*</span>
                                    </label>
                                    <select class="form-select @error('car_id') is-invalid @enderror" 
                                            id="car_id" name="car_id" required>
                                    <option value="">Pilih Kendaraan</option>
                                    @foreach($cars as $car)
                                            <option value="{{ $car->id }}" 
                                                    data-price-hour="{{ $car->price_per_hour }}"
                                                    data-price-day="{{ $car->price_per_day }}"
                                                    data-price-week="{{ $car->price_per_week }}"
                                                    data-price-month="{{ $car->price_per_month }}"
                                                    {{ old('car_id', $booking->car_id) == $car->id ? 'selected' : '' }}>
                                                {{ $car->brand }} {{ $car->model }} - {{ $car->type }} ({{ $car->seats }} Kursi)
                                                - Total Unit: {{ $car->total_units }}, Aktif: {{ $car->getActiveUnits() }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('car_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                        </div>

                                <div class="col-md-6">
                                    <label for="package_type" class="form-label fw-bold">
                                        <i class="fas fa-tag me-2 text-primary"></i>Paket Harga <span class="text-danger">*</span>
                                    </label>
                                    <select class="form-select @error('package_type') is-invalid @enderror" 
                                            id="package_type" name="package_type" required>
                                        <option value="">Pilih Paket</option>
                                        <option value="hour" {{ old('package_type', $booking->duration_hours == 1 ? 'hour' : ($booking->duration_hours == 24 ? 'day' : ($booking->duration_hours == 168 ? 'week' : ($booking->duration_hours == 720 ? 'month' : 'custom')))) == 'hour' ? 'selected' : '' }}>Per Jam</option>
                                        <option value="day" {{ old('package_type', $booking->duration_hours == 1 ? 'hour' : ($booking->duration_hours == 24 ? 'day' : ($booking->duration_hours == 168 ? 'week' : ($booking->duration_hours == 720 ? 'month' : 'custom')))) == 'day' ? 'selected' : '' }}>Per Hari</option>
                                        <option value="week" {{ old('package_type', $booking->duration_hours == 1 ? 'hour' : ($booking->duration_hours == 24 ? 'day' : ($booking->duration_hours == 168 ? 'week' : ($booking->duration_hours == 720 ? 'month' : 'custom')))) == 'week' ? 'selected' : '' }}>Per Minggu</option>
                                        <option value="month" {{ old('package_type', $booking->duration_hours == 1 ? 'hour' : ($booking->duration_hours == 24 ? 'day' : ($booking->duration_hours == 168 ? 'week' : ($booking->duration_hours == 720 ? 'month' : 'custom')))) == 'month' ? 'selected' : '' }}>Per Bulan</option>
                                        <option value="custom" {{ old('package_type', $booking->duration_hours == 1 ? 'hour' : ($booking->duration_hours == 24 ? 'day' : ($booking->duration_hours == 168 ? 'week' : ($booking->duration_hours == 720 ? 'month' : 'custom')))) == 'custom' ? 'selected' : '' }}>Custom (Jam)</option>
                                    </select>
                                    @error('package_type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                                <!-- Custom Duration Field -->
                                <div class="col-md-6" id="custom_duration_field" style="display: none;">
                                    <label class="form-label fw-bold">
                                        <i class="fas fa-clock me-2 text-primary"></i>Durasi Custom <span class="text-danger">*</span>
                                    </label>
                                    <div class="row g-2">
                                        <div class="col-4">
                                            <label class="form-label small">Bulan</label>
                                            <input type="number" class="form-control @error('custom_months') is-invalid @enderror" 
                                                   id="custom_months" name="custom_months" value="{{ old('custom_months', 0) }}" 
                                                   min="0" max="12" placeholder="0">
                                            @error('custom_months')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="col-4">
                                            <label class="form-label small">Hari</label>
                                            <input type="number" class="form-control @error('custom_days') is-invalid @enderror" 
                                                   id="custom_days" name="custom_days" value="{{ old('custom_days', 0) }}" 
                                                   min="0" max="30" placeholder="0">
                                            @error('custom_days')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="col-4">
                                            <label class="form-label small">Jam</label>
                                            <input type="number" class="form-control @error('custom_hours') is-invalid @enderror" 
                                                   id="custom_hours" name="custom_hours" value="{{ old('custom_hours', 0) }}" 
                                                   min="0" max="23" placeholder="0">
                                            @error('custom_hours')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                        </div>
                                    </div>
                                    <div class="form-text">
                                        <i class="fas fa-info-circle me-1"></i>
                                        Minimal 1 jam, maksimal 1 tahun
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Pickup Information -->
                        <div class="mb-4">
                            <h6 class="text-primary fw-bold mb-3">
                                <i class="fas fa-map-marker-alt me-2"></i>Informasi Penjemputan
                            </h6>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="pickup_date" class="form-label fw-bold">
                                        <i class="fas fa-calendar me-2 text-primary"></i>Tanggal Jemput <span class="text-danger">*</span>
                                    </label>
                                <input type="date" class="form-control @error('pickup_date') is-invalid @enderror" 
                                           id="pickup_date" name="pickup_date" value="{{ old('pickup_date', \Carbon\Carbon::parse($booking->pickup_date)->format('Y-m-d')) }}" 
                                           min="{{ \Carbon\Carbon::now('Asia/Makassar')->format('Y-m-d') }}" required>
                                @error('pickup_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                    <div class="form-text">
                                        <i class="fas fa-info-circle me-1"></i>
                                        <span id="date-range-info">
                                            @php
                                                $packageType = '';
                                                if ($booking->duration_hours == 24) {
                                                    $packageType = 'day';
                                                } elseif ($booking->duration_hours == 168) {
                                                    $packageType = 'week';
                                                } elseif ($booking->duration_hours == 720) {
                                                    $packageType = 'month';
                                                }
                                                
                                                $endDate = \Carbon\Carbon::parse($booking->pickup_date);
                                                switch($packageType) {
                                                    case 'day':
                                                        $endDate->addDay();
                                                        break;
                                                    case 'week':
                                                        $endDate->addWeek();
                                                        break;
                                                    case 'month':
                                                        $endDate->addMonth();
                                                        break;
                                                }
                                            @endphp
                                            Durasi: {{ \Carbon\Carbon::parse($booking->pickup_date)->format('d M Y') }} - {{ $endDate->format('d M Y') }}
                                        </span>
                                    </div>
                            </div>

                                <div class="col-md-6">
                                    <label for="pickup_time" class="form-label fw-bold">
                                        <i class="fas fa-clock me-2 text-primary"></i>Waktu Jemput <span class="text-danger">*</span>
                                    </label>
                                <div class="input-group">
                                    <input type="time" class="form-control @error('pickup_time') is-invalid @enderror" 
                                               id="pickup_time" name="pickup_time" value="{{ old('pickup_time', $booking->pickup_time) }}" required>
                                    <button type="button" class="btn btn-outline-primary" id="set-current-time-btn" title="Gunakan waktu sekarang (WITA)">
                                        <i class="fas fa-clock"></i>
                                    </button>
                                    @error('pickup_time')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                    <div class="form-text">
                                        <i class="fas fa-info-circle me-1"></i>
                                        Waktu Indonesia Tengah (WITA) - Saat ini: <span id="current-wita-time">Loading...</span>
                                    </div>
                            </div>

                                <div class="col-12">
                                    <label for="pickup_location" class="form-label fw-bold">
                                        <i class="fas fa-map-marker-alt me-2 text-primary"></i>Lokasi Jemput <span class="text-danger">*</span>
                                    </label>
                                    <textarea class="form-control @error('pickup_location') is-invalid @enderror" 
                                              id="pickup_location" name="pickup_location" rows="3" 
                                              placeholder="Masukkan alamat lengkap lokasi penjemputan" required>{{ old('pickup_location', $booking->pickup_location) }}</textarea>
                                    @error('pickup_location')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                            </div>

                        <!-- Payment Information -->
                        <div class="mb-4">
                            <h6 class="text-primary fw-bold mb-3">
                                <i class="fas fa-credit-card me-2"></i>Informasi Pembayaran
                            </h6>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="payment_method" class="form-label fw-bold">
                                        <i class="fas fa-payment me-2 text-primary"></i>Metode Pembayaran <span class="text-danger">*</span>
                                    </label>
                                    <select class="form-select @error('payment_method') is-invalid @enderror" 
                                            id="payment_method" name="payment_method" required>
                                        <option value="">Pilih Metode Pembayaran</option>
                                        <option value="transfer" {{ old('payment_method', $booking->payment_method) == 'transfer' ? 'selected' : '' }}>Transfer Bank</option>
                                        <option value="qris" {{ old('payment_method', $booking->payment_method) == 'qris' ? 'selected' : '' }}>QRIS</option>
                                        <option value="ewallet" {{ old('payment_method', $booking->payment_method) == 'ewallet' ? 'selected' : '' }}>E-Wallet (DANA/OVO/Gopay)</option>
                                        <option value="cash" {{ old('payment_method', $booking->payment_method) == 'cash' ? 'selected' : '' }}>Cash</option>
                                </select>
                                @error('payment_method')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="total_price" class="form-label fw-bold">
                                        <i class="fas fa-dollar-sign me-2 text-primary"></i>Total Harga <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text">Rp</span>
                                        <input type="number" class="form-control @error('total_price') is-invalid @enderror" 
                                               id="total_price" name="total_price" value="{{ old('total_price', $booking->total_price) }}" 
                                               min="0" step="1000" placeholder="0" required>
                                    </div>
                                    @error('total_price')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text">
                                        <i class="fas fa-info-circle me-1"></i>
                                        Harga akan otomatis terisi saat memilih kendaraan dan paket
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Status Information -->
                        <div class="mb-4">
                            <h6 class="text-primary fw-bold mb-3">
                                <i class="fas fa-info-circle me-2"></i>Status Booking
                            </h6>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="status" class="form-label fw-bold">
                                        <i class="fas fa-info-circle me-2 text-primary"></i>Status Booking <span class="text-danger">*</span>
                                    </label>
                                    <select class="form-select @error('status') is-invalid @enderror" 
                                            id="status" name="status" required>
                                        <option value="">Pilih Status</option>
                                        <option value="pending" {{ old('status', $booking->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="in_progress" {{ old('status', $booking->status) == 'in_progress' ? 'selected' : '' }}>Sedang Berlangsung</option>
                                        <option value="completed" {{ old('status', $booking->status) == 'completed' ? 'selected' : '' }}>Selesai</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                    <div class="form-text">
                                        <i class="fas fa-info-circle me-1"></i>
                                        Status pembayaran otomatis "Lunas" karena booking sudah terdaftar
                                    </div>
                            </div>
                            </div>
                        </div>

                        <!-- Driver Assignment -->
                        <div class="mb-4">
                            <h6 class="text-primary fw-bold mb-3">
                                <i class="fas fa-user-tie me-2"></i>Penugasan Driver
                            </h6>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="driver_id" class="form-label fw-bold">
                                        <i class="fas fa-user-tie me-2 text-primary"></i>Driver yang Ditugaskan
                                    </label>
                                    <select class="form-select @error('driver_id') is-invalid @enderror" 
                                            id="driver_id" name="driver_id">
                                    <option value="">Pilih Driver</option>
                                        @foreach(\App\Models\Driver::where('is_active', true)->get() as $driver)
                                            <option value="{{ $driver->id }}" 
                                                    {{ old('driver_id', $booking->driver_id) == $driver->id ? 'selected' : '' }}>
                                                {{ $driver->name }} - {{ $driver->phone }}
                                                @if($driver->status == 'busy')
                                                    (Sedang Mengemudi)
                                                @else
                                                    (Siap Ditugaskan)
                                                @endif
                                        </option>
                                    @endforeach
                                </select>
                                @error('driver_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                    <div class="form-text">
                                        <i class="fas fa-info-circle me-1"></i>
                                        Hanya driver yang aktif dan siap ditugaskan yang akan muncul
                                    </div>
                                </div>
                                
                                @if($booking->driver)
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">
                                        <i class="fas fa-info-circle me-2 text-primary"></i>Driver Saat Ini
                                    </label>
                                    <div class="p-3 bg-light rounded">
                                        <div class="d-flex align-items-center">
                                            @if($booking->driver->photo)
                                                <img src="{{ asset('storage/' . $booking->driver->photo) }}" 
                                                     alt="{{ $booking->driver->name }}" 
                                                     class="rounded-circle me-3" 
                                                     style="width: 50px; height: 50px; object-fit: cover;">
                                            @else
                                                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" 
                                                     style="width: 50px; height: 50px;">
                                                    <i class="fas fa-user"></i>
                                                </div>
                                            @endif
                                            <div>
                                                <div class="fw-bold">{{ $booking->driver->name }}</div>
                                                <div class="small text-muted">{{ $booking->driver->phone }}</div>
                                                <div class="small">
                                                    @if($booking->driver->status == 'busy')
                                                        <span class="badge bg-warning">Sedang Mengemudi</span>
                                                    @else
                                                        <span class="badge bg-success">Siap Ditugaskan</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>

                        <!-- Additional Information -->
                        <div class="mb-4">
                            <h6 class="text-primary fw-bold mb-3">
                                <i class="fas fa-sticky-note me-2"></i>Informasi Tambahan
                            </h6>
                            <div class="row g-3">
                                <div class="col-12">
                                    <label for="notes" class="form-label fw-bold">
                                        <i class="fas fa-comment me-2 text-primary"></i>Catatan
                                    </label>
                                    <textarea class="form-control @error('notes') is-invalid @enderror" 
                                              id="notes" name="notes" rows="3" 
                                              placeholder="Catatan tambahan dari customer (opsional)">{{ old('notes', $booking->notes) }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Submit Buttons -->
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('admin.bookings.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Batal
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Price Calculator -->
            <div class="card border-0 shadow-lg">
                <div class="card-header border-0 py-4" style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);">
                    <h5 class="mb-0 fw-bold text-dark">
                        <i class="fas fa-calculator me-3 text-primary"></i>Kalkulator Harga
                    </h5>
                </div>
                <div class="card-body p-4">
                    <div class="d-flex flex-column gap-3">
                        <div class="text-center p-3 bg-light rounded">
                            <div class="h4 text-primary mb-1" id="selected-car">{{ $booking->car->brand ?? 'Pilih Kendaraan' }} {{ $booking->car->model ?? '' }}</div>
                            <div class="small text-muted">Kendaraan yang dipilih</div>
                </div>
                        
                        <div class="text-center p-3 bg-light rounded">
                            <div class="h4 text-success mb-1" id="selected-package">
                                @php
                                    $packageType = '';
                                    if ($booking->duration_hours == 24) {
                                        $packageType = 'Per Hari';
                                    } elseif ($booking->duration_hours == 168) {
                                        $packageType = 'Per Minggu';
                                    } elseif ($booking->duration_hours == 720) {
                                        $packageType = 'Per Bulan';
                                    } else {
                                        $packageType = 'Pilih Paket';
                                    }
                                @endphp
                                {{ $packageType }}
                            </div>
                            <div class="small text-muted">Paket yang dipilih</div>
                    </div>
                    
                        <div class="text-center p-3 bg-light rounded">
                            <div class="h4 text-warning mb-1" id="calculated-price">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</div>
                            <div class="small text-muted">Total Harga</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Booking Info -->
            <div class="card border-0 shadow-lg mt-4">
                <div class="card-header border-0 py-4" style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);">
                    <h5 class="mb-0 fw-bold text-dark">
                        <i class="fas fa-info-circle me-3 text-primary"></i>Informasi Booking
                    </h5>
                </div>
                <div class="card-body p-4">
                    <div class="d-flex flex-column gap-2">
                        <div class="d-flex align-items-center p-2 bg-info bg-opacity-10 rounded">
                            <i class="fas fa-info-circle text-info me-2"></i>
                            <small class="text-info">Status pembayaran otomatis "Lunas"</small>
            </div>

                        <div class="d-flex align-items-center p-2 bg-warning bg-opacity-10 rounded">
                            <i class="fas fa-exclamation-triangle text-warning me-2"></i>
                            <small class="text-warning">Pastikan data yang diubah sudah benar</small>
                </div>
                        
                        <div class="d-flex align-items-center p-2 bg-success bg-opacity-10 rounded">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            <small class="text-success">Perubahan akan tersimpan setelah submit</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const carSelect = document.getElementById('car_id');
    const packageSelect = document.getElementById('package_type');
    const customDurationField = document.getElementById('custom_duration_field');
    const customMonthsInput = document.getElementById('custom_months');
    const customDaysInput = document.getElementById('custom_days');
    const customHoursInput = document.getElementById('custom_hours');
    const totalPriceInput = document.getElementById('total_price');
    const selectedCarDiv = document.getElementById('selected-car');
    const selectedPackageDiv = document.getElementById('selected-package');
    const calculatedPriceDiv = document.getElementById('calculated-price');
    const pickupDateInput = document.getElementById('pickup_date');
    const dateRangeInfo = document.getElementById('date-range-info');
    
    function updatePrice() {
        const selectedOption = carSelect.options[carSelect.selectedIndex];
        const packageType = packageSelect.value;
        
        if (selectedOption.value && packageType) {
            let price = 0;
            let packageText = '';
            
            switch(packageType) {
                case 'hour':
                    price = parseInt(selectedOption.dataset.priceHour) || 0;
                    packageText = 'Per Jam';
                    break;
                case 'day':
                    price = parseInt(selectedOption.dataset.priceDay) || 0;
                    packageText = 'Per Hari';
                    break;
                case 'week':
                    price = parseInt(selectedOption.dataset.priceWeek) || 0;
                    packageText = 'Per Minggu';
                    break;
                case 'month':
                    price = parseInt(selectedOption.dataset.priceMonth) || 0;
                    packageText = 'Per Bulan';
                    break;
                case 'custom':
                    const customMonths = parseInt(customMonthsInput.value) || 0;
                    const customDays = parseInt(customDaysInput.value) || 0;
                    const customHours = parseInt(customHoursInput.value) || 0;
                    const totalCustomHours = (customMonths * 30 * 24) + (customDays * 24) + customHours;
                    const hourlyRate = parseInt(selectedOption.dataset.priceHour) || (parseInt(selectedOption.dataset.priceDay) / 24) || 0;
                    price = hourlyRate * totalCustomHours;
                    
                    let durationText = '';
                    if (customMonths > 0) durationText += `${customMonths} bulan `;
                    if (customDays > 0) durationText += `${customDays} hari `;
                    if (customHours > 0) durationText += `${customHours} jam`;
                    packageText = `Custom (${durationText.trim()})`;
                    break;
            }
            
            // Update displays
            selectedCarDiv.textContent = selectedOption.textContent.split(' - ')[0];
            selectedPackageDiv.textContent = packageText;
            calculatedPriceDiv.textContent = 'Rp ' + price.toLocaleString('id-ID');
            totalPriceInput.value = price;
        } else {
            // Don't reset to default if we have existing data
            if (selectedOption.value) {
                selectedCarDiv.textContent = selectedOption.textContent.split(' - ')[0];
            }
            if (packageType) {
                let packageText = '';
                switch(packageType) {
                    case 'hour': packageText = 'Per Jam'; break;
                    case 'day': packageText = 'Per Hari'; break;
                    case 'week': packageText = 'Per Minggu'; break;
                    case 'month': packageText = 'Per Bulan'; break;
                    case 'custom': packageText = 'Custom'; break;
                }
                selectedPackageDiv.textContent = packageText;
            }
        }
        
        updateDateRange();
    }
    
    function updateDateRange() {
        const pickupDate = pickupDateInput.value;
        const packageType = packageSelect.value;
        
        if (pickupDate && packageType) {
            const startDate = new Date(pickupDate);
            let endDate = new Date(startDate);
            
            switch(packageType) {
                case 'hour':
                    endDate.setHours(startDate.getHours() + 1);
                    break;
                case 'day':
                    endDate.setDate(startDate.getDate() + 1);
                    break;
                case 'week':
                    endDate.setDate(startDate.getDate() + 7);
                    break;
                case 'month':
                    endDate.setMonth(startDate.getMonth() + 1);
                    break;
                case 'custom':
                    const customMonths = parseInt(customMonthsInput.value) || 0;
                    const customDays = parseInt(customDaysInput.value) || 0;
                    const customHours = parseInt(customHoursInput.value) || 0;
                    const totalCustomHours = (customMonths * 30 * 24) + (customDays * 24) + customHours;
                    endDate.setHours(startDate.getHours() + totalCustomHours);
                    break;
            }
            
            const startFormatted = startDate.toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' });
            const endFormatted = endDate.toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' });
            
            dateRangeInfo.textContent = `Durasi: ${startFormatted} - ${endFormatted}`;
        } else {
            dateRangeInfo.textContent = 'Pilih tanggal dan paket untuk melihat durasi';
        }
    }
    
    function toggleCustomDurationField() {
        if (packageSelect.value === 'custom') {
            customDurationField.style.display = 'block';
            customMonthsInput.required = true;
            customDaysInput.required = true;
            customHoursInput.required = true;
        } else {
            customDurationField.style.display = 'none';
            customMonthsInput.required = false;
            customDaysInput.required = false;
            customHoursInput.required = false;
        }
    }
    
    carSelect.addEventListener('change', updatePrice);
    packageSelect.addEventListener('change', function() {
        updatePrice();
        toggleCustomDurationField();
    });
    customMonthsInput.addEventListener('input', updatePrice);
    customDaysInput.addEventListener('input', updatePrice);
    customHoursInput.addEventListener('input', updatePrice);
    pickupDateInput.addEventListener('change', updateDateRange);
    
    // Initial call - only update if both car and package are selected
    if (carSelect.value && packageSelect.value) {
        updatePrice();
    }
    toggleCustomDurationField();
    
    // Display current WITA time
    function updateWITATime() {
        const now = new Date();
        const options = {
            timeZone: 'Asia/Makassar', // WITA (Waktu Indonesia Tengah)
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
            hour12: false // Use 24-hour format
        };
        
        const timeString = now.toLocaleTimeString('id-ID', options);
        
        const timeDisplay = document.getElementById('current-wita-time');
        if (timeDisplay) {
            timeDisplay.textContent = timeString;
            console.log('Edit form WITA time updated:', timeString);
        } else {
            console.error('Edit form time display element not found!');
        }
    }

    // Function to set current time to time input
    function setCurrentTimeToInput() {
        const now = new Date();
        const options = {
            timeZone: 'Asia/Makassar', // WITA
            hour: '2-digit',
            minute: '2-digit',
            hour12: false
        };
        
        const timeString = now.toLocaleTimeString('id-ID', options);
        // Format: HH:MM
        const timeParts = timeString.split(':');
        const formattedTime = `${timeParts[0]}:${timeParts[1]}`;
        
        const timeInput = document.getElementById('pickup_time');
        if (timeInput) {
            timeInput.value = formattedTime;
            console.log('Set current time to input:', formattedTime);
        }
    }

    // Button to set current time
    const setCurrentTimeBtn = document.getElementById('set-current-time-btn');
    if (setCurrentTimeBtn) {
        setCurrentTimeBtn.addEventListener('click', setCurrentTimeToInput);
    }

    // Update WITA time immediately and then every second
    console.log('Starting edit form WITA time updates...');
    updateWITATime();
    setInterval(updateWITATime, 1000);
});
</script>
@endpush
