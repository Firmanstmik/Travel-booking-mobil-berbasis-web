@extends('layouts.admin')

@section('title', 'Tambah Kendaraan')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">Tambah Kendaraan Baru</h1>
            <p class="text-muted">Isi form untuk menambahkan kendaraan baru ke sistem</p>
        </div>
        <a href="{{ route('admin.vehicles.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <!-- Vehicle Form -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Informasi Kendaraan</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.vehicles.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <!-- Image Upload -->
                        <div class="mb-4">
                            <label for="image" class="form-label">Gambar Kendaraan <span class="text-danger">*</span></label>
                            <input type="file" class="form-control @error('image') is-invalid @enderror" 
                                   id="image" name="image" accept="image/*" required>
                            <div class="form-text">Format: JPG, PNG, GIF. Maksimal 10MB</div>
                            @error('image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <!-- Brand -->
                            <div class="col-md-6 mb-3">
                                <label for="brand" class="form-label">Brand <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('brand') is-invalid @enderror" 
                                       id="brand" name="brand" value="{{ old('brand') }}" required>
                                @error('brand')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Model -->
                            <div class="col-md-6 mb-3">
                                <label for="model" class="form-label">Model <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('model') is-invalid @enderror" 
                                       id="model" name="model" value="{{ old('model') }}" required>
                                @error('model')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <!-- Type -->
                            <div class="col-md-6 mb-3">
                                <label for="type" class="form-label">Tipe <span class="text-danger">*</span></label>
                                <select class="form-select @error('type') is-invalid @enderror" id="type" name="type" required>
                                    <option value="">Pilih Tipe</option>
                                    <option value="sedan" {{ old('type') == 'sedan' ? 'selected' : '' }}>Sedan</option>
                                    <option value="suv" {{ old('type') == 'suv' ? 'selected' : '' }}>SUV</option>
                                    <option value="mpv" {{ old('type') == 'mpv' ? 'selected' : '' }}>MPV</option>
                                    <option value="hatchback" {{ old('type') == 'hatchback' ? 'selected' : '' }}>Hatchback</option>
                                    <option value="pickup" {{ old('type') == 'pickup' ? 'selected' : '' }}>Pickup</option>
                                    <option value="bus" {{ old('type') == 'bus' ? 'selected' : '' }}>Bus</option>
                                </select>
                                @error('type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Seats -->
                            <div class="col-md-6 mb-3">
                                <label for="seats" class="form-label">Jumlah Kursi <span class="text-danger">*</span></label>
                                <input type="number" class="form-control @error('seats') is-invalid @enderror" 
                                       id="seats" name="seats" value="{{ old('seats') }}" min="1" required>
                                @error('seats')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Pricing Section -->
                        <hr class="my-4">
                        <h5 class="text-primary mb-3">Paket Harga</h5>

                        <div class="row">
                            <!-- Price Per Hour -->
                            <div class="col-md-3 mb-3">
                                <label for="price_per_hour" class="form-label">Harga Per Jam <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" class="form-control @error('price_per_hour') is-invalid @enderror" 
                                           id="price_per_hour" name="price_per_hour" value="{{ old('price_per_hour') }}" 
                                           min="0" step="1000" required>
                                </div>
                                @error('price_per_hour')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Price Per Day -->
                            <div class="col-md-3 mb-3">
                                <label for="price_per_day" class="form-label">Harga Per Hari <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" class="form-control @error('price_per_day') is-invalid @enderror" 
                                           id="price_per_day" name="price_per_day" value="{{ old('price_per_day') }}" 
                                           min="0" step="1000" required>
                                </div>
                                @error('price_per_day')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Price Per Week -->
                            <div class="col-md-3 mb-3">
                                <label for="price_per_week" class="form-label">Harga Per Minggu <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" class="form-control @error('price_per_week') is-invalid @enderror" 
                                           id="price_per_week" name="price_per_week" value="{{ old('price_per_week') }}" 
                                           min="0" step="1000" required>
                                </div>
                                @error('price_per_week')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Price Per Month -->
                            <div class="col-md-3 mb-3">
                                <label for="price_per_month" class="form-label">Harga Per Bulan <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" class="form-control @error('price_per_month') is-invalid @enderror" 
                                           id="price_per_month" name="price_per_month" value="{{ old('price_per_month') }}" 
                                           min="0" step="1000" required>
                                </div>
                                @error('price_per_month')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Units Section -->
                        <hr class="my-4">
                        <h5 class="text-primary mb-3">Jumlah Unit</h5>

                        <div class="row">
                            <!-- Total Units -->
                            <div class="col-md-6 mb-3">
                                <label for="total_units" class="form-label">Jumlah Unit <span class="text-danger">*</span></label>
                                <input type="number" class="form-control @error('total_units') is-invalid @enderror" 
                                       id="total_units" name="total_units" value="{{ old('total_units', 1) }}" 
                                       min="1" required>
                                <div class="form-text">Status booking otomatis menyesuaikan jumlah unit aktif</div>
                                @error('total_units')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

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
                        </div>

                        <!-- Submit Buttons -->
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('admin.vehicles.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Batal
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Simpan Kendaraan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Help Card -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Panduan</h6>
                </div>
                <div class="card-body">
                    <h6 class="text-primary">Informasi Kendaraan</h6>
                    <ul class="small text-muted">
                        <li>Upload gambar kendaraan yang jelas</li>
                        <li>Brand dan model sesuai spesifikasi</li>
                        <li>Tipe kendaraan sesuai kategori</li>
                        <li>Jumlah kursi sesuai kapasitas</li>
                    </ul>

                    <h6 class="text-primary mt-3">Paket Harga</h6>
                    <ul class="small text-muted">
                        <li>Harga per hari untuk rental harian</li>
                        <li>Harga per minggu untuk rental mingguan</li>
                        <li>Harga per bulan untuk rental bulanan</li>
                    </ul>

                    <h6 class="text-primary mt-3">Jumlah Unit</h6>
                    <ul class="small text-muted">
                        <li>Jumlah unit yang tersedia</li>
                        <li>Status booking otomatis update</li>
                        <li>Sistem akan mengatur ketersediaan</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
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
</script>
@endpush