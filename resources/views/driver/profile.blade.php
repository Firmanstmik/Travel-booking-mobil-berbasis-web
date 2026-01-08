@extends('layouts.driver')

@section('title', 'Driver Profile')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h3 mb-0 text-dark fw-bold">
                <i class="fas fa-user-circle text-primary me-2"></i>
                Driver Profile
            </h1>
            <p class="text-muted mb-0">Kelola informasi profil dan keamanan akun</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('driver.dashboard') }}" class="btn btn-outline-secondary btn-sm">
                <i class="fas fa-arrow-left me-1"></i>Back to Dashboard
            </a>
        </div>
    </div>

    <!-- Error Messages -->
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        <!-- Profile Information -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header border-0 py-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <h5 class="mb-0 fw-bold text-white">
                        <i class="fas fa-user me-3 text-warning"></i>Informasi Profil
                    </h5>
                </div>
                <div class="card-body">
                    <!-- Profile Photo Display -->
                    <div class="profile-photo-section mb-4">
                        <div class="profile-photo-container">
                            <div class="photo-wrapper">
                                @if($driver->image ?? false)
                                    <img src="{{ asset('storage/' . $driver->image) }}" 
                                         alt="{{ $driver->name }}" 
                                         class="profile-photo-display"
                                         id="currentPhoto">
                                @else
                                    <div class="profile-photo-placeholder" id="photoPlaceholder">
                                        {{ substr($driver->name, 0, 2) }}
                                    </div>
                                @endif
                                <label for="photoUpload" class="photo-edit-btn" title="Ubah Foto">
                                    <i class="fas fa-camera"></i>
                                </label>
                            </div>
                        </div>
                        <div class="profile-photo-info">
                            <h4 class="driver-name-display">{{ $driver->name }}</h4>
                            <p class="driver-role-display">
                                <i class="fas fa-id-badge me-2"></i>Driver Profesional
                            </p>
                            <div class="driver-status-display status-{{ $driver->status }}">
                                @if($driver->status === 'available')
                                    <i class="fas fa-check-circle"></i> Siap Ditugaskan
                                @else
                                    <i class="fas fa-car-side"></i> Sedang Mengemudi
                                @endif
                            </div>
                            <p class="text-muted small mt-2 mb-0">
                                <i class="fas fa-camera me-1"></i>
                                Click icon camera untuk mengubah foto
                            </p>
                        </div>
                    </div>
                    
                    <hr class="mb-4">
                    
                    <form method="POST" action="{{ route('driver.profile.update') }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <!-- Hidden File Input -->
                        <input type="file" 
                               id="photoUpload" 
                               name="image" 
                               accept="image/*" 
                               style="display: none;"
                               onchange="previewPhoto(event)">
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label fw-bold">
                                    <i class="fas fa-user text-primary me-2"></i>Nama Lengkap
                                </label>
                                <input type="text" 
                                       class="form-control @error('name') is-invalid @enderror" 
                                       id="name" 
                                       name="name" 
                                       value="{{ old('name', $driver->name ?? '') }}"
                                       required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label fw-bold">
                                    <i class="fas fa-envelope text-primary me-2"></i>Email
                                </label>
                                <input type="email" 
                                       class="form-control @error('email') is-invalid @enderror" 
                                       id="email" 
                                       name="email" 
                                       value="{{ old('email', $driver->email ?? '') }}"
                                       required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="phone" class="form-label fw-bold">
                                    <i class="fas fa-phone text-primary me-2"></i>Nomor Telepon
                                </label>
                                <input type="text" 
                                       class="form-control @error('phone') is-invalid @enderror" 
                                       id="phone" 
                                       name="phone" 
                                       value="{{ old('phone', $driver->phone ?? '') }}"
                                       required>
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="address" class="form-label fw-bold">
                                    <i class="fas fa-map-marker-alt text-primary me-2"></i>Alamat
                                </label>
                                <textarea class="form-control @error('address') is-invalid @enderror" 
                                          id="address" 
                                          name="address" 
                                          rows="3" 
                                          required>{{ old('address', $driver->address ?? '') }}</textarea>
                                @error('address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Update Profil
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Security Settings -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header border-0 py-4" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);">
                    <h5 class="mb-0 fw-bold text-white">
                        <i class="fas fa-shield-alt me-3 text-warning"></i>Keamanan
                    </h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('driver.password.update') }}">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-3">
                            <label for="current_password" class="form-label fw-bold">
                                <i class="fas fa-lock text-warning me-2"></i>Password Saat Ini
                            </label>
                            <input type="password" 
                                   class="form-control @error('current_password') is-invalid @enderror" 
                                   id="current_password" 
                                   name="current_password" 
                                   required>
                            @error('current_password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label for="password" class="form-label fw-bold">
                                <i class="fas fa-key text-warning me-2"></i>Password Baru
                            </label>
                            <input type="password" 
                                   class="form-control @error('password') is-invalid @enderror" 
                                   id="password" 
                                   name="password" 
                                   required>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label for="password_confirmation" class="form-label fw-bold">
                                <i class="fas fa-check-circle text-warning me-2"></i>Konfirmasi Password
                            </label>
                            <input type="password" 
                                   class="form-control" 
                                   id="password_confirmation" 
                                   name="password_confirmation" 
                                   required>
                        </div>
                        
                        <div class="d-grid">
                            <button type="submit" class="btn btn-warning">
                                <i class="fas fa-save me-2"></i>Update Password
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Driver Statistics -->
            <div class="card border-0 shadow-sm">
                <div class="card-header border-0 py-4" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%);">
                    <h5 class="mb-0 fw-bold text-white">
                        <i class="fas fa-chart-bar me-3 text-warning"></i>Statistik Driver
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-6 mb-3">
                            <div class="bg-primary bg-opacity-10 rounded-circle mx-auto mb-2 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                                <i class="fas fa-car text-primary fa-lg"></i>
                            </div>
                            <h6 class="fw-bold mb-1">{{ $stats['assigned_vehicles'] ?? 0 }}</h6>
                            <small class="text-muted">Kendaraan</small>
                        </div>
                        <div class="col-6 mb-3">
                            <div class="bg-success bg-opacity-10 rounded-circle mx-auto mb-2 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                                <i class="fas fa-check-circle text-success fa-lg"></i>
                            </div>
                            <h6 class="fw-bold mb-1">{{ $stats['completed_trips'] ?? 0 }}</h6>
                            <small class="text-muted">Perjalanan</small>
                        </div>
                        <div class="col-6 mb-3">
                            <div class="bg-info bg-opacity-10 rounded-circle mx-auto mb-2 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                                <i class="fas fa-star text-info fa-lg"></i>
                            </div>
                            <h6 class="fw-bold mb-1">{{ number_format($stats['rating'] ?? 0, 1) }}</h6>
                            <small class="text-muted">Rating</small>
                        </div>
                        <div class="col-6 mb-3">
                            <div class="bg-warning bg-opacity-10 rounded-circle mx-auto mb-2 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                                <i class="fas fa-dollar-sign text-warning fa-lg"></i>
                            </div>
                            <h6 class="fw-bold mb-1">Rp {{ number_format($stats['total_earnings'] ?? 0, 0, ',', '.') }}</h6>
                            <small class="text-muted">Pendapatan</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Profile Photo Section */
.profile-photo-section {
    display: flex;
    align-items: center;
    gap: 2rem;
    padding: 1.5rem;
    background: linear-gradient(135deg, #f8fafc 0%, #ffffff 100%);
    border-radius: 15px;
    border: 2px solid #e2e8f0;
}

.profile-photo-container {
    flex-shrink: 0;
}

.photo-wrapper {
    position: relative;
    width: 120px;
    height: 120px;
}

.profile-photo-display {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    object-fit: cover;
    border: 4px solid white;
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    transition: all 0.3s ease;
}

.profile-photo-display:hover {
    transform: scale(1.05);
    box-shadow: 0 12px 35px rgba(0,0,0,0.2);
}

.profile-photo-placeholder {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2.5rem;
    font-weight: 700;
    border: 4px solid white;
    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
    text-transform: uppercase;
}

.photo-edit-btn {
    position: absolute;
    bottom: 0;
    right: 0;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    border: 3px solid white;
    box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
    transition: all 0.3s ease;
}

.photo-edit-btn:hover {
    transform: scale(1.1);
    box-shadow: 0 6px 20px rgba(102, 126, 234, 0.6);
    background: linear-gradient(135deg, #5a67d8 0%, #6b46c1 100%);
}

.photo-edit-btn i {
    font-size: 1rem;
}

.profile-photo-info {
    flex: 1;
}

.driver-name-display {
    color: #1e293b;
    font-size: 1.75rem;
    font-weight: 800;
    margin-bottom: 0.5rem;
}

.driver-role-display {
    color: #64748b;
    font-size: 1rem;
    font-weight: 600;
    margin-bottom: 0.75rem;
    display: flex;
    align-items: center;
}

.driver-status-display {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.5rem 1.25rem;
    border-radius: 50px;
    font-weight: 700;
    font-size: 0.875rem;
}

.driver-status-display.status-available {
    background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
    color: #065f46;
    border: 1px solid #10b981;
}

.driver-status-display.status-busy {
    background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
    color: #92400e;
    border: 1px solid #f59e0b;
}

.driver-status-display.status-offline {
    background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
    color: #475569;
    border: 1px solid #94a3b8;
}

/* Responsive */
@media (max-width: 768px) {
    .profile-photo-section {
        flex-direction: column;
        text-align: center;
        gap: 1.5rem;
    }
    
    .driver-role-display {
        justify-content: center;
    }
    
    .photo-wrapper {
        margin: 0 auto;
    }
}
</style>

<script>
function previewPhoto(event) {
    const file = event.target.files[0];
    
    if (file) {
        // Validate file size (max 10MB)
        if (file.size > 10485760) {
            alert('Ukuran file terlalu besar! Maksimal 10MB.');
            event.target.value = '';
            return;
        }
        
        // Validate file type
        if (!file.type.match('image.*')) {
            alert('File harus berupa gambar (JPG, PNG, GIF)');
            event.target.value = '';
            return;
        }
        
        const reader = new FileReader();
        
        reader.onload = function(e) {
            const photoWrapper = document.querySelector('.photo-wrapper');
            
            // Check if there's existing photo or placeholder
            const existingPhoto = document.getElementById('currentPhoto');
            const placeholder = document.getElementById('photoPlaceholder');
            
            if (existingPhoto) {
                // Update existing image
                existingPhoto.src = e.target.result;
            } else if (placeholder) {
                // Replace placeholder with new image
                const newImg = document.createElement('img');
                newImg.src = e.target.result;
                newImg.alt = 'Preview';
                newImg.className = 'profile-photo-display';
                newImg.id = 'currentPhoto';
                
                placeholder.replaceWith(newImg);
            }
            
            // Show notification
            showPhotoNotification('Foto berhasil dipilih! Klik "Update Profil" untuk menyimpan.');
        };
        
        reader.readAsDataURL(file);
    }
}

function showPhotoNotification(message) {
    const notification = document.createElement('div');
    notification.className = 'photo-notification';
    notification.innerHTML = `
        <i class="fas fa-check-circle me-2"></i>
        ${message}
    `;
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
        padding: 1rem 1.5rem;
        border-radius: 10px;
        box-shadow: 0 8px 25px rgba(16, 185, 129, 0.3);
        z-index: 9999;
        font-weight: 600;
        display: flex;
        align-items: center;
        animation: slideInRight 0.3s ease;
    `;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.style.animation = 'slideOutRight 0.3s ease';
        setTimeout(() => notification.remove(), 300);
    }, 3000);
}
</script>

@endsection
