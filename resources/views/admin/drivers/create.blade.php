@extends('layouts.admin')

@section('title', 'Tambah Driver')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h3 mb-0 text-dark fw-bold">
                <i class="fas fa-user-plus text-primary me-2"></i>
                Tambah Driver Baru
            </h1>
            <p class="text-muted mb-0">Tambahkan driver baru ke sistem</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin.drivers.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i>Kembali
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <!-- Form Card -->
            <div class="card border-0 shadow-lg">
                <div class="card-header border-0 py-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <h5 class="mb-0 fw-bold text-white">
                        <i class="fas fa-user-plus me-3 text-warning"></i>Form Data Driver
                    </h5>
                    <p class="text-white-50 mb-0 mt-1">Lengkapi informasi driver dengan benar</p>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('admin.drivers.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="row g-4">
                            <!-- Foto Driver -->
                            <div class="col-12">
                                <label for="photo" class="form-label fw-bold">
                                    <i class="fas fa-camera me-2 text-primary"></i>Foto Driver <span class="text-danger">*</span>
                                </label>
                                <input type="file" class="form-control @error('photo') is-invalid @enderror" 
                                       id="photo" name="photo" accept="image/*" required>
                                @error('photo')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Format: JPG, PNG, GIF. Maksimal 10MB. Ukuran yang disarankan: 300x300px
                                </div>
                            </div>

                            <!-- Nama -->
                            <div class="col-md-6">
                                <label for="name" class="form-label fw-bold">
                                    <i class="fas fa-user me-2 text-primary"></i>Nama Lengkap <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                       id="name" name="name" value="{{ old('name') }}" 
                                       placeholder="Masukkan nama lengkap driver" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Email -->
                            <div class="col-md-6">
                                <label for="email" class="form-label fw-bold">
                                    <i class="fas fa-envelope me-2 text-primary"></i>Email <span class="text-danger">*</span>
                                </label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                       id="email" name="email" value="{{ old('email') }}" 
                                       placeholder="driver@example.com" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Nomor HP -->
                            <div class="col-md-6">
                                <label for="phone" class="form-label fw-bold">
                                    <i class="fas fa-phone me-2 text-primary"></i>Nomor HP <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control @error('phone') is-invalid @enderror" 
                                       id="phone" name="phone" value="{{ old('phone') }}" 
                                       placeholder="081234567890" required>
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Status Driver -->
                            <div class="col-md-6">
                                <label for="status" class="form-label fw-bold">
                                    <i class="fas fa-calendar-check me-2 text-primary"></i>Status Driver <span class="text-danger">*</span>
                                </label>
                                <select class="form-select @error('status') is-invalid @enderror" 
                                        id="status" name="status" required>
                                    <option value="">Pilih Status</option>
                                    <option value="available" {{ old('status') == 'available' ? 'selected' : '' }}>
                                        Siap Ditugaskan
                                    </option>
                                    <option value="busy" {{ old('status') == 'busy' ? 'selected' : '' }}>
                                        Sedang Mengemudi
                                    </option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Status Aktif -->
                            <div class="col-md-6">
                                <label for="is_active" class="form-label fw-bold">
                                    <i class="fas fa-user-check me-2 text-primary"></i>Status Aktif <span class="text-danger">*</span>
                                </label>
                                <select class="form-select @error('is_active') is-invalid @enderror" 
                                        id="is_active" name="is_active" required>
                                    <option value="">Pilih Status Aktif</option>
                                    <option value="1" {{ old('is_active', '1') == '1' ? 'selected' : '' }}>
                                        Aktif (Bisa Ditugaskan)
                                    </option>
                                    <option value="0" {{ old('is_active') == '0' ? 'selected' : '' }}>
                                        Tidak Aktif (Tidak Bisa Ditugaskan)
                                    </option>
                                </select>
                                @error('is_active')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="d-flex justify-content-end gap-3 mt-4 pt-4 border-top">
                            <a href="{{ route('admin.drivers.index') }}" class="btn btn-outline-secondary px-4">
                                <i class="fas fa-times me-1"></i>Batal
                            </a>
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="fas fa-save me-1"></i>Simpan Driver
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Info Card -->
            <div class="card border-0 shadow-lg">
                <div class="card-header border-0 py-4" style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);">
                    <h5 class="mb-0 fw-bold text-dark">
                        <i class="fas fa-info-circle me-3 text-primary"></i>Informasi Driver
                    </h5>
                </div>
                <div class="card-body p-4">
                    <div class="d-flex flex-column gap-3">
                        <div class="d-flex align-items-start">
                            <div class="bg-primary bg-opacity-10 rounded-circle p-2 me-3">
                                <i class="fas fa-user text-primary"></i>
                            </div>
                            <div>
                                <h6 class="mb-1 fw-bold">Data Pribadi</h6>
                                <p class="text-muted mb-0 small">Nama lengkap driver yang akan digunakan untuk login dan identifikasi</p>
                            </div>
                        </div>

                        <div class="d-flex align-items-start">
                            <div class="bg-success bg-opacity-10 rounded-circle p-2 me-3">
                                <i class="fas fa-envelope text-success"></i>
                            </div>
                            <div>
                                <h6 class="mb-1 fw-bold">Email Login</h6>
                                <p class="text-muted mb-0 small">Email akan digunakan untuk login ke sistem driver</p>
                            </div>
                        </div>

                        <div class="d-flex align-items-start">
                            <div class="bg-warning bg-opacity-10 rounded-circle p-2 me-3">
                                <i class="fas fa-phone text-warning"></i>
                            </div>
                            <div>
                                <h6 class="mb-1 fw-bold">Kontak</h6>
                                <p class="text-muted mb-0 small">Nomor HP untuk komunikasi dengan customer</p>
                            </div>
                        </div>

                        <div class="d-flex align-items-start">
                            <div class="bg-info bg-opacity-10 rounded-circle p-2 me-3">
                                <i class="fas fa-calendar-check text-info"></i>
                            </div>
                            <div>
                                <h6 class="mb-1 fw-bold">Status Penugasan</h6>
                                <p class="text-muted mb-0 small">
                                    <strong>Siap Ditugaskan:</strong> Driver dapat menerima booking baru<br>
                                    <strong>Sedang Mengemudi:</strong> Driver sedang melayani customer
                                </p>
                            </div>
                        </div>

                        <div class="d-flex align-items-start">
                            <div class="bg-secondary bg-opacity-10 rounded-circle p-2 me-3">
                                <i class="fas fa-key text-secondary"></i>
                            </div>
                            <div>
                                <h6 class="mb-1 fw-bold">Password Default</h6>
                                <p class="text-muted mb-0 small">Password default: <code>driver123</code><br>Driver dapat mengubahnya setelah login</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Preview Card -->
            <div class="card border-0 shadow-lg mt-4">
                <div class="card-header border-0 py-4" style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);">
                    <h5 class="mb-0 fw-bold text-dark">
                        <i class="fas fa-eye me-3 text-primary"></i>Preview Foto
                    </h5>
                </div>
                <div class="card-body p-4 text-center">
                    <div id="photoPreview" class="d-none">
                        <img id="previewImage" src="" alt="Preview" class="img-fluid rounded shadow-sm" style="max-height: 200px;">
                        <p class="text-muted mt-2 mb-0 small">Preview foto yang akan diupload</p>
                    </div>
                    <div id="photoPlaceholder" class="bg-light rounded d-flex align-items-center justify-content-center" style="height: 200px;">
                        <div class="text-center">
                            <i class="fas fa-camera fa-3x text-muted mb-2"></i>
                            <p class="text-muted mb-0">Foto akan muncul di sini</p>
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
    const photoInput = document.getElementById('photo');
    const photoPreview = document.getElementById('photoPreview');
    const photoPlaceholder = document.getElementById('photoPlaceholder');
    const previewImage = document.getElementById('previewImage');

    photoInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                previewImage.src = e.target.result;
                photoPreview.classList.remove('d-none');
                photoPlaceholder.classList.add('d-none');
            };
            reader.readAsDataURL(file);
        } else {
            photoPreview.classList.add('d-none');
            photoPlaceholder.classList.remove('d-none');
        }
    });
});
</script>
@endpush