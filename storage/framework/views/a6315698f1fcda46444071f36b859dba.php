

<?php $__env->startSection('title', 'Edit Kendaraan'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">Edit Kendaraan</h1>
            <p class="text-muted">Ubah informasi kendaraan</p>
        </div>
        <a href="<?php echo e(route('admin.vehicles.index')); ?>" class="btn btn-secondary">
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
                    <form action="<?php echo e(route('admin.vehicles.update', $vehicle)); ?>" method="POST" enctype="multipart/form-data">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('PUT'); ?>
                        
                        <!-- Current Image -->
                        <?php if($vehicle->image && file_exists(public_path('storage/' . $vehicle->image))): ?>
                        <div class="mb-4">
                            <label class="form-label">Gambar Saat Ini</label>
                            <div class="d-flex align-items-center">
                                <img src="<?php echo e(asset('storage/' . $vehicle->image)); ?>" 
                                     alt="<?php echo e($vehicle->brand); ?> <?php echo e($vehicle->model); ?>" 
                                     class="img-thumbnail rounded me-3" 
                                     style="width: 100px; height: 75px; object-fit: cover;"
                                     onclick="showImageModal('<?php echo e(asset('storage/' . $vehicle->image)); ?>', '<?php echo e($vehicle->brand); ?> <?php echo e($vehicle->model); ?>')">
                                <div>
                                    <div class="text-sm fw-bold"><?php echo e($vehicle->brand); ?> <?php echo e($vehicle->model); ?></div>
                                    <div class="text-xs text-muted">Klik untuk melihat gambar</div>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>

                        <!-- Image Upload -->
                        <div class="mb-4">
                            <label for="image" class="form-label">Gambar Kendaraan Baru (Opsional)</label>
                            <input type="file" class="form-control <?php $__errorArgs = ['image'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                   id="image" name="image" accept="image/*">
                            <div class="form-text">Format: JPG, PNG, GIF. Maksimal 10MB. Kosongkan jika tidak ingin mengubah gambar.</div>
                            <?php $__errorArgs = ['image'];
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

                        <div class="row">
                            <!-- Brand -->
                            <div class="col-md-6 mb-3">
                                <label for="brand" class="form-label">Brand <span class="text-danger">*</span></label>
                                <input type="text" class="form-control <?php $__errorArgs = ['brand'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                       id="brand" name="brand" value="<?php echo e(old('brand', $vehicle->brand)); ?>" required>
                                <?php $__errorArgs = ['brand'];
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

                            <!-- Model -->
                            <div class="col-md-6 mb-3">
                                <label for="model" class="form-label">Model <span class="text-danger">*</span></label>
                                <input type="text" class="form-control <?php $__errorArgs = ['model'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                       id="model" name="model" value="<?php echo e(old('model', $vehicle->model)); ?>" required>
                                <?php $__errorArgs = ['model'];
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

                        <div class="row">
                            <!-- Type -->
                            <div class="col-md-6 mb-3">
                                <label for="type" class="form-label">Tipe <span class="text-danger">*</span></label>
                                <select class="form-select <?php $__errorArgs = ['type'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="type" name="type" required>
                                    <option value="">Pilih Tipe</option>
                                    <option value="van" <?php echo e(old('type', $vehicle->type) == 'van' ? 'selected' : ''); ?>>VAN</option>
                                    <option value="suv" <?php echo e(old('type', $vehicle->type) == 'suv' ? 'selected' : ''); ?>>SUV</option>
                                    <option value="mpv" <?php echo e(old('type', $vehicle->type) == 'mpv' ? 'selected' : ''); ?>>MPV</option>
                                    <option value="bus" <?php echo e(old('type', $vehicle->type) == 'bus' ? 'selected' : ''); ?>>BUS</option>
                                </select>
                                <?php $__errorArgs = ['type'];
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

                            <!-- Seats -->
                            <div class="col-md-6 mb-3">
                                <label for="seats" class="form-label">Jumlah Kursi <span class="text-danger">*</span></label>
                                <input type="number" class="form-control <?php $__errorArgs = ['seats'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                       id="seats" name="seats" value="<?php echo e(old('seats', $vehicle->seats)); ?>" min="1" required>
                                <?php $__errorArgs = ['seats'];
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

                        <!-- Pricing Section -->
                        <hr class="my-4">
                        <h5 class="text-primary mb-3">Paket Harga</h5>

                        <div class="row">
                            <!-- Price Per Hour -->
                            <div class="col-md-3 mb-3">
                                <label for="price_per_hour" class="form-label">Harga Per Jam <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" class="form-control <?php $__errorArgs = ['price_per_hour'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                           id="price_per_hour" name="price_per_hour" value="<?php echo e(old('price_per_hour', $vehicle->price_per_hour)); ?>" 
                                           min="0" step="1000" required>
                                </div>
                                <?php $__errorArgs = ['price_per_hour'];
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

                            <!-- Price Per Day -->
                            <div class="col-md-3 mb-3">
                                <label for="price_per_day" class="form-label">Harga Per Hari <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" class="form-control <?php $__errorArgs = ['price_per_day'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                           id="price_per_day" name="price_per_day" value="<?php echo e(old('price_per_day', $vehicle->price_per_day)); ?>" 
                                           min="0" step="1000" required>
                                </div>
                                <?php $__errorArgs = ['price_per_day'];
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

                            <!-- Price Per Week -->
                            <div class="col-md-3 mb-3">
                                <label for="price_per_week" class="form-label">Harga Per Minggu <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" class="form-control <?php $__errorArgs = ['price_per_week'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                           id="price_per_week" name="price_per_week" value="<?php echo e(old('price_per_week', $vehicle->price_per_week)); ?>" 
                                           min="0" step="1000" required>
                                </div>
                                <?php $__errorArgs = ['price_per_week'];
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

                            <!-- Price Per Month -->
                            <div class="col-md-3 mb-3">
                                <label for="price_per_month" class="form-label">Harga Per Bulan <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" class="form-control <?php $__errorArgs = ['price_per_month'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                           id="price_per_month" name="price_per_month" value="<?php echo e(old('price_per_month', $vehicle->price_per_month)); ?>" 
                                           min="0" step="1000" required>
                                </div>
                                <?php $__errorArgs = ['price_per_month'];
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

                        <!-- Units Section -->
                        <hr class="my-4">
                        <h5 class="text-primary mb-3">Jumlah Unit</h5>

                        <div class="row">
                            <!-- Total Units -->
                            <div class="col-md-6 mb-3">
                                <label for="total_units" class="form-label">Jumlah Unit <span class="text-danger">*</span></label>
                                <input type="number" class="form-control <?php $__errorArgs = ['total_units'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                       id="total_units" name="total_units" value="<?php echo e(old('total_units', $vehicle->total_units)); ?>" 
                                       min="1" required>
                                <div class="form-text">Status booking otomatis menyesuaikan jumlah unit aktif</div>
                                <?php $__errorArgs = ['total_units'];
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

                            <!-- Inactive Units -->
                            <div class="col-md-6 mb-3">
                                <label for="inactive_units" class="form-label">Unit Nonaktif</label>
                                <input type="number" class="form-control <?php $__errorArgs = ['inactive_units'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                       id="inactive_units" name="inactive_units" value="<?php echo e(old('inactive_units', $vehicle->inactive_units ?? 0)); ?>" 
                                       min="0" max="<?php echo e($vehicle->total_units); ?>">
                                <div class="form-text">Unit yang sedang service atau tidak bisa digunakan</div>
                                <?php $__errorArgs = ['inactive_units'];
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

                        <!-- Submit Buttons -->
                        <div class="d-flex justify-content-end gap-2">
                            <a href="<?php echo e(route('admin.vehicles.index')); ?>" class="btn btn-secondary">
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
            <!-- Vehicle Info Card -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Informasi Kendaraan</h6>
                </div>
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <?php if($vehicle->image && file_exists(public_path('storage/' . $vehicle->image))): ?>
                            <img src="<?php echo e(asset('storage/' . $vehicle->image)); ?>" 
                                 alt="<?php echo e($vehicle->brand); ?> <?php echo e($vehicle->model); ?>" 
                                 class="img-thumbnail rounded me-3" 
                                 style="width: 60px; height: 45px; object-fit: cover;">
                        <?php else: ?>
                            <div class="bg-light rounded d-flex align-items-center justify-content-center me-3" 
                                 style="width: 60px; height: 45px;">
                                <i class="fas fa-car text-muted"></i>
                            </div>
                        <?php endif; ?>
                        <div>
                            <div class="fw-bold"><?php echo e($vehicle->brand); ?> <?php echo e($vehicle->model); ?></div>
                            <div class="text-muted small"><?php echo e($vehicle->seats); ?> Kursi</div>
                        </div>
                    </div>
                    
                    <hr>
                    
                    <div class="row text-center">
                        <div class="col-6">
                            <div class="small text-muted">Total Unit</div>
                            <div class="fw-bold"><?php echo e($vehicle->total_units ?? 1); ?></div>
                        </div>
                        <div class="col-6">
                            <div class="small text-muted">Tersedia</div>
                            <div class="fw-bold"><?php echo e($vehicle->available_units ?? $vehicle->total_units ?? 1); ?></div>
                        </div>
                    </div>
                    
                    <hr>
                    
                    <div class="d-grid">
                        <a href="<?php echo e(route('admin.vehicles.show', $vehicle)); ?>" class="btn btn-outline-primary">
                            <i class="fas fa-eye me-1"></i>Lihat Detail
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Image Modal -->
<div class="modal fade" id="imageModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="imageModalTitle">Gambar Kendaraan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <img id="modalImage" src="" alt="" class="img-fluid rounded">
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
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
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
// Show image modal
function showImageModal(imageSrc, title) {
    document.getElementById('modalImage').src = imageSrc;
    document.getElementById('imageModalTitle').textContent = title;
    new bootstrap.Modal(document.getElementById('imageModal')).show();
}
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\PROJECT KKN\laravel-travel\resources\views/admin/vehicles/edit.blade.php ENDPATH**/ ?>