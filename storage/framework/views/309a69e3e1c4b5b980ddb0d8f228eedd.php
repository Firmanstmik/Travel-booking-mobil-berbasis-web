

<?php $__env->startSection('title', 'Edit Driver'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h3 mb-0 text-dark fw-bold">
                <i class="fas fa-user-edit text-primary me-2"></i>
                Edit Driver: <?php echo e($driver->name); ?>

            </h1>
            <p class="text-muted mb-0">Perbarui informasi driver</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="<?php echo e(route('admin.drivers.index')); ?>" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i>Kembali
            </a>
            <a href="<?php echo e(route('admin.drivers.show', $driver)); ?>" class="btn btn-outline-info">
                <i class="fas fa-eye me-1"></i>Lihat Detail
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <!-- Form Card -->
            <div class="card border-0 shadow-lg">
                <div class="card-header border-0 py-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <h5 class="mb-0 fw-bold text-white">
                        <i class="fas fa-user-edit me-3 text-warning"></i>Form Edit Driver
                    </h5>
                    <p class="text-white-50 mb-0 mt-1">Perbarui informasi driver dengan benar</p>
                </div>
                <div class="card-body p-4">
                    <form action="<?php echo e(route('admin.drivers.update', $driver)); ?>" method="POST" enctype="multipart/form-data">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('PUT'); ?>
                        
                        <div class="row g-4">
                            <!-- Foto Driver -->
                            <div class="col-12">
                                <label for="photo" class="form-label fw-bold">
                                    <i class="fas fa-camera me-2 text-primary"></i>Foto Driver
                                </label>
                                <input type="file" class="form-control <?php $__errorArgs = ['photo'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                       id="photo" name="photo" accept="image/*">
                                <?php $__errorArgs = ['photo'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                <div class="form-text">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Format: JPG, PNG, GIF. Maksimal 10MB. Kosongkan jika tidak ingin mengubah foto.
                                </div>
                                
                                <?php if($driver->photo && file_exists(public_path('storage/' . $driver->photo))): ?>
                                    <div class="mt-2">
                                        <p class="text-muted mb-2">Foto saat ini:</p>
                                        <img src="<?php echo e(asset('storage/' . $driver->photo)); ?>" 
                                             alt="<?php echo e($driver->name); ?>" 
                                             class="img-thumbnail" 
                                             style="width: 150px; height: 150px; object-fit: cover;">
                                    </div>
                                <?php endif; ?>
                            </div>

                            <!-- Nama -->
                            <div class="col-md-6">
                                <label for="name" class="form-label fw-bold">
                                    <i class="fas fa-user me-2 text-primary"></i>Nama Lengkap <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                       id="name" name="name" value="<?php echo e(old('name', $driver->name)); ?>" 
                                       placeholder="Masukkan nama lengkap driver" required>
                                <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>

                            <!-- Email -->
                            <div class="col-md-6">
                                <label for="email" class="form-label fw-bold">
                                    <i class="fas fa-envelope me-2 text-primary"></i>Email <span class="text-danger">*</span>
                                </label>
                                <input type="email" class="form-control <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                       id="email" name="email" value="<?php echo e(old('email', $driver->email)); ?>" 
                                       placeholder="driver@example.com" required>
                                <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>

                            <!-- Nomor HP -->
                            <div class="col-md-6">
                                <label for="phone" class="form-label fw-bold">
                                    <i class="fas fa-phone me-2 text-primary"></i>Nomor HP <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control <?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                       id="phone" name="phone" value="<?php echo e(old('phone', $driver->phone)); ?>" 
                                       placeholder="081234567890" required>
                                <?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>

                            <!-- Status Driver -->
                            <div class="col-md-6">
                                <label for="status" class="form-label fw-bold">
                                    <i class="fas fa-calendar-check me-2 text-primary"></i>Status Driver <span class="text-danger">*</span>
                                </label>
                                <select class="form-select <?php $__errorArgs = ['status'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                        id="status" name="status" required>
                                    <option value="">Pilih Status</option>
                                    <option value="available" <?php echo e(old('status', $driver->status) == 'available' ? 'selected' : ''); ?>>
                                        Siap Ditugaskan
                                    </option>
                                    <option value="busy" <?php echo e(old('status', $driver->status) == 'busy' ? 'selected' : ''); ?>>
                                        Sedang Mengemudi
                                    </option>
                                </select>
                                <?php $__errorArgs = ['status'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>

                            <!-- Status Aktif -->
                            <div class="col-md-6">
                                <label for="is_active" class="form-label fw-bold">
                                    <i class="fas fa-user-check me-2 text-primary"></i>Status Aktif <span class="text-danger">*</span>
                                </label>
                                <select class="form-select <?php $__errorArgs = ['is_active'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                        id="is_active" name="is_active" required>
                                    <option value="">Pilih Status Aktif</option>
                                    <option value="1" <?php echo e(old('is_active', $driver->is_active ? '1' : '0') == '1' ? 'selected' : ''); ?>>
                                        Aktif (Bisa Ditugaskan)
                                    </option>
                                    <option value="0" <?php echo e(old('is_active', $driver->is_active ? '1' : '0') == '0' ? 'selected' : ''); ?>>
                                        Tidak Aktif (Tidak Bisa Ditugaskan)
                                    </option>
                                </select>
                                <?php $__errorArgs = ['is_active'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="d-flex justify-content-end gap-3 mt-4 pt-4 border-top">
                            <a href="<?php echo e(route('admin.drivers.index')); ?>" class="btn btn-outline-secondary px-4">
                                <i class="fas fa-times me-1"></i>Batal
                            </a>
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="fas fa-save me-1"></i>Perbarui Driver
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Password Change Card -->
            <div class="card border-0 shadow-lg mb-4">
                <div class="card-header border-0 py-4" style="background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);">
                    <h5 class="mb-0 fw-bold text-white">
                        <i class="fas fa-key me-3 text-warning"></i>Ubah Password
                    </h5>
                    <p class="text-white-50 mb-0 mt-1">Ubah password login driver</p>
                </div>
                <div class="card-body p-4">
                    <form action="<?php echo e(route('admin.drivers.updatePassword', $driver)); ?>" method="POST" id="passwordForm">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('PUT'); ?>
                        
                        <div class="mb-3">
                            <label for="new_password" class="form-label fw-bold">
                                <i class="fas fa-lock me-2 text-primary"></i>Password Baru
                            </label>
                            <input type="password" class="form-control <?php $__errorArgs = ['new_password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                   id="new_password" name="new_password" 
                                   placeholder="Masukkan password baru" required>
                            <?php $__errorArgs = ['new_password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <div class="mb-3">
                            <label for="new_password_confirmation" class="form-label fw-bold">
                                <i class="fas fa-lock me-2 text-primary"></i>Konfirmasi Password
                            </label>
                            <input type="password" class="form-control <?php $__errorArgs = ['new_password_confirmation'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                   id="new_password_confirmation" name="new_password_confirmation" 
                                   placeholder="Konfirmasi password baru" required>
                            <?php $__errorArgs = ['new_password_confirmation'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <button type="button" class="btn btn-outline-secondary" onclick="resetPasswordForm()">
                                <i class="fas fa-times me-1"></i>Reset
                            </button>
                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-key me-1"></i>Ubah Password
                            </button>
                        </div>
                    </form>
                </div>
            </div>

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
                    </div>
                </div>
            </div>

            <!-- Driver Stats Card -->
            <div class="card border-0 shadow-lg mt-4">
                <div class="card-header border-0 py-4" style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);">
                    <h5 class="mb-0 fw-bold text-dark">
                        <i class="fas fa-chart-bar me-3 text-primary"></i>Statistik Driver
                    </h5>
                </div>
                <div class="card-body p-4">
                    <div class="d-flex flex-column gap-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted">Status:</span>
                            <?php if($driver->status === 'available'): ?>
                                <span class="badge bg-success bg-opacity-10 text-success border border-success">
                                    <i class="fas fa-check-circle me-1"></i>Siap Ditugaskan
                                </span>
                            <?php else: ?>
                                <span class="badge bg-warning bg-opacity-10 text-warning border border-warning">
                                    <i class="fas fa-car-side me-1"></i>Sedang Mengemudi
                                </span>
                            <?php endif; ?>
                        </div>
                        
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted">Aktif:</span>
                            <?php if($driver->is_active): ?>
                                <span class="badge bg-success bg-opacity-10 text-success border border-success">
                                    <i class="fas fa-check-circle me-1"></i>Aktif
                                </span>
                            <?php else: ?>
                                <span class="badge bg-danger bg-opacity-10 text-danger border border-danger">
                                    <i class="fas fa-times-circle me-1"></i>Tidak Aktif
                                </span>
                            <?php endif; ?>
                        </div>
                        
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted">Bergabung:</span>
                            <span class="fw-bold"><?php echo e($driver->created_at->format('d M Y')); ?></span>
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
                    <div id="photoPlaceholder">
                        <?php if($driver->photo && file_exists(public_path('storage/' . $driver->photo))): ?>
                            <img src="<?php echo e(asset('storage/' . $driver->photo)); ?>" 
                                 alt="<?php echo e($driver->name); ?>" 
                                 class="img-fluid rounded shadow-sm" 
                                 style="max-height: 200px;">
                            <p class="text-muted mt-2 mb-0 small">Foto saat ini</p>
                        <?php else: ?>
                            <div class="bg-light rounded d-flex align-items-center justify-content-center" style="height: 200px;">
                                <div class="text-center">
                                    <i class="fas fa-camera fa-3x text-muted mb-2"></i>
                                    <p class="text-muted mb-0">Belum ada foto</p>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
// Reset password form
function resetPasswordForm() {
    document.getElementById('new_password').value = '';
    document.getElementById('new_password_confirmation').value = '';
}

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
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\PROJECT KKN\laravel-travel\resources\views/admin/drivers/edit.blade.php ENDPATH**/ ?>