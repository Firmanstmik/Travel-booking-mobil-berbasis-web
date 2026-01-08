

<?php $__env->startSection('title', 'Management Driver'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .filter-card {
        background: linear-gradient(135deg, #1e3a8a 0%, #312e81 50%, #1e40af 100%);
        color: #ffffff;
        border-radius: 20px;
        overflow: hidden;
        position: relative;
    }

    .filter-card::before {
        content: '';
        position: absolute;
        inset: 0;
        background: radial-gradient(circle at top left, rgba(255, 255, 255, 0.15), transparent 55%);
        pointer-events: none;
    }

    .filter-card .card-header {
        background: rgba(17, 24, 39, 0.35);
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(8px);
    }

    .filter-card .card-body {
        background: rgba(15, 23, 42, 0.85);
        border-top: 1px solid rgba(255, 255, 255, 0.08);
        color: #ffffff;
    }

    .filter-card .card-body label,
    .filter-card .card-body .form-label,
    .filter-card .card-body .fw-bold,
    .filter-card .card-body .text-white {
        color: #f8fafc !important;
    }

    .filter-card .card-body .text-white-50 {
        color: rgba(255, 255, 255, 0.75) !important;
    }

    .filter-card .form-control,
    .filter-card .form-select {
        background: rgba(255, 255, 255, 0.95);
        border: 1px solid rgba(15, 23, 42, 0.15);
        color: #1f2937;
        box-shadow: 0 10px 25px rgba(15, 23, 42, 0.08);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .filter-card .form-control:focus,
    .filter-card .form-select:focus {
        border-color: rgba(59, 130, 246, 0.6);
        box-shadow: 0 12px 28px rgba(59, 130, 246, 0.18);
        transform: translateY(-1px);
    }

    .filter-card .input-group-text {
        background: rgba(255, 255, 255, 0.92);
        border: 1px solid rgba(15, 23, 42, 0.08);
        color: #1f2937;
    }

    .filter-card .btn-warning {
        border: none;
        box-shadow: 0 12px 25px rgba(234, 179, 8, 0.35);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .filter-card .btn-warning:hover {
        transform: translateY(-2px);
        box-shadow: 0 16px 30px rgba(234, 179, 8, 0.45);
    }

    .filter-card .btn-outline-light {
        border-color: rgba(255, 255, 255, 0.6);
        color: #ffffff;
    }

    .filter-card .btn-outline-light:hover {
        background: rgba(255, 255, 255, 0.2);
        color: #ffffff;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h3 mb-0 text-dark fw-bold">
                <i class="fas fa-user-tie text-primary me-2"></i>
                Management Driver
            </h1>
            <p class="text-muted mb-0">Kelola data driver dan status penugasan</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="<?php echo e(route('admin.drivers.create')); ?>" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i>Tambah Driver
            </a>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row g-3 mb-4">
        <div class="col-xl-4 col-md-6 col-sm-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <div class="small fw-bold text-primary text-uppercase mb-1">
                                Total Driver
                            </div>
                            <div class="h4 mb-0 fw-bold text-dark"><?php echo e($drivers->total()); ?></div>
                            <div class="text-xs text-muted">
                                <i class="fas fa-user-tie me-1"></i>
                                Semua driver
                            </div>
                        </div>
                        <div class="flex-shrink-0">
                            <div class="bg-primary bg-opacity-10 rounded-circle p-3">
                                <i class="fas fa-user-tie text-primary fa-lg"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-6 col-sm-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <div class="small fw-bold text-success text-uppercase mb-1">
                                Siap Ditugaskan
                            </div>
                            <div class="h4 mb-0 fw-bold text-dark"><?php echo e($stats['available']); ?></div>
                            <div class="text-xs text-muted">
                                <i class="fas fa-check-circle me-1"></i>
                                Driver tersedia
                            </div>
                        </div>
                        <div class="flex-shrink-0">
                            <div class="bg-success bg-opacity-10 rounded-circle p-3">
                                <i class="fas fa-check-circle text-success fa-lg"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-6 col-sm-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <div class="small fw-bold text-warning text-uppercase mb-1">
                                Sedang Mengemudi
                            </div>
                            <div class="h4 mb-0 fw-bold text-dark"><?php echo e($stats['busy']); ?></div>
                            <div class="text-xs text-muted">
                                <i class="fas fa-car-side me-1"></i>
                                Dalam perjalanan
                            </div>
                        </div>
                        <div class="flex-shrink-0">
                            <div class="bg-warning bg-opacity-10 rounded-circle p-3">
                                <i class="fas fa-car-side text-warning fa-lg"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Section -->
    <div class="card border-0 shadow-lg mb-4 filter-card">
        <div class="card-header border-0 py-4">
            <h5 class="mb-0 fw-bold text-white">
                <i class="fas fa-search me-3 text-warning"></i>Filter & Pencarian Driver
            </h5>
            <p class="text-white-50 mb-0 mt-1">Temukan driver yang Anda cari dengan mudah</p>
        </div>
        <div class="card-body p-4">
            <form method="GET" action="<?php echo e(route('admin.drivers.index')); ?>" class="row g-4">
                <!-- Search -->
                <div class="col-lg-4 col-md-6">
                    <label for="search" class="form-label text-white fw-bold mb-2">
                        <i class="fas fa-search me-2 text-warning"></i>Pencarian
                    </label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-0">
                            <i class="fas fa-search text-primary"></i>
                        </span>
                        <input type="text" class="form-control border-0 shadow-sm" id="search" name="search" 
                               value="<?php echo e(request('search')); ?>" placeholder="Cari nama, email, atau nomor HP driver..."
                               style="border-radius: 0 8px 8px 0;">
                    </div>
                </div>

                <!-- Filter by Status -->
                <div class="col-lg-2 col-md-6">
                    <label for="status" class="form-label text-white fw-bold mb-2">
                        <i class="fas fa-calendar-check me-2 text-warning"></i>Status Driver
                    </label>
                    <select class="form-select border-0 shadow-sm" id="status" name="status" style="border-radius: 8px;">
                        <option value="">Semua Status</option>
                        <option value="available" <?php echo e(request('status') == 'available' ? 'selected' : ''); ?>>
                            Siap Ditugaskan
                        </option>
                        <option value="busy" <?php echo e(request('status') == 'busy' ? 'selected' : ''); ?>>
                            Sedang Mengemudi
                        </option>
                    </select>
                </div>

                <!-- Filter by Active Status -->
                <div class="col-lg-2 col-md-6">
                    <label for="active" class="form-label text-white fw-bold mb-2">
                        <i class="fas fa-user-check me-2 text-warning"></i>Status Aktif
                    </label>
                    <select class="form-select border-0 shadow-sm" id="active" name="active" style="border-radius: 8px;">
                        <option value="">Semua Status</option>
                        <option value="active" <?php echo e(request('active') == 'active' ? 'selected' : ''); ?>>
                            Aktif
                        </option>
                        <option value="inactive" <?php echo e(request('active') == 'inactive' ? 'selected' : ''); ?>>
                            Tidak Aktif
                        </option>
                    </select>
                </div>

                <!-- Sort -->
                <div class="col-lg-2 col-md-6">
                    <label for="sort_by" class="form-label text-white fw-bold mb-2">
                        <i class="fas fa-sort me-2 text-warning"></i>Urutkan
                    </label>
                    <select class="form-select border-0 shadow-sm" id="sort_by" name="sort_by" style="border-radius: 8px;">
                        <option value="created_at" <?php echo e(request('sort_by') == 'created_at' ? 'selected' : ''); ?>>
                            Terbaru
                        </option>
                        <option value="name" <?php echo e(request('sort_by') == 'name' ? 'selected' : ''); ?>>
                            Nama A-Z
                        </option>
                        <option value="rating" <?php echo e(request('sort_by') == 'rating' ? 'selected' : ''); ?>>
                            Rating Tertinggi
                        </option>
                        <option value="status" <?php echo e(request('sort_by') == 'status' ? 'selected' : ''); ?>>
                            Status
                        </option>
                    </select>
                </div>

                <!-- Action Buttons -->
                <div class="col-lg-2 col-md-6 d-flex align-items-end">
                    <div class="d-flex gap-2 w-100">
                        <button type="submit" class="btn btn-warning btn-sm flex-fill" style="border-radius: 8px;">
                            <i class="fas fa-search"></i>
                        </button>
                        <a href="<?php echo e(route('admin.drivers.index')); ?>" class="btn btn-outline-light btn-sm" 
                           title="Reset Filter" style="border-radius: 8px;">
                            <i class="fas fa-times"></i>
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Drivers Table -->
    <div class="card border-0 shadow-lg">
        <div class="card-header border-0 py-4" style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);">
            <h5 class="mb-0 fw-bold text-dark">
                <i class="fas fa-list me-3 text-primary"></i>Daftar Driver
            </h5>
            <p class="text-muted mb-0 mt-1">Kelola semua driver dengan mudah</p>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);">
                        <tr>
                            <th class="border-0 px-4 py-3 text-sm fw-bold text-dark text-uppercase">
                                <i class="fas fa-image me-2 text-primary"></i>Foto
                            </th>
                            <th class="border-0 px-4 py-3 text-sm fw-bold text-dark text-uppercase">
                                <i class="fas fa-user me-2 text-primary"></i>Nama Driver
                            </th>
                            <th class="border-0 px-4 py-3 text-sm fw-bold text-dark text-uppercase">
                                <i class="fas fa-envelope me-2 text-primary"></i>Email
                            </th>
                            <th class="border-0 px-4 py-3 text-sm fw-bold text-dark text-uppercase">
                                <i class="fas fa-phone me-2 text-primary"></i>Nomor HP
                            </th>
                            <th class="border-0 px-4 py-3 text-sm fw-bold text-dark text-uppercase">
                                <i class="fas fa-calendar-check me-2 text-primary"></i>Status
                            </th>
                            <th class="border-0 px-4 py-3 text-sm fw-bold text-dark text-uppercase">
                                <i class="fas fa-cogs me-2 text-primary"></i>Aksi
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $drivers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $driver): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <!-- Foto -->
                            <td class="px-3 py-3">
                                <?php if($driver->photo && file_exists(public_path('storage/' . $driver->photo))): ?>
                                    <img src="<?php echo e(asset('storage/' . $driver->photo)); ?>" 
                                         alt="<?php echo e($driver->name); ?>" 
                                         class="img-thumbnail rounded shadow-sm" 
                                         style="width: 100px; height: 75px; object-fit: cover; cursor: pointer;"
                                         onclick="showImageModal('<?php echo e(asset('storage/' . $driver->photo)); ?>', '<?php echo e($driver->name); ?>')"
                                         title="Klik untuk melihat foto penuh">
                                <?php else: ?>
                                    <div class="bg-light rounded d-flex align-items-center justify-content-center shadow-sm" 
                                         style="width: 100px; height: 75px;">
                                        <i class="fas fa-user text-muted fa-lg"></i>
                                    </div>
                                <?php endif; ?>
                            </td>
                            
                            <!-- Nama Driver -->
                            <td class="px-3 py-3">
                                <div class="d-flex align-items-center">
                                    <div class="bg-primary bg-opacity-10 rounded-circle me-2 p-2">
                                        <i class="fas fa-user-tie text-primary"></i>
                                    </div>
                                    <div>
                                        <div class="text-sm fw-bold"><?php echo e($driver->name); ?></div>
                                        <div class="text-xs text-muted">Driver ID: <?php echo e($driver->id); ?></div>
                                    </div>
                                </div>
                            </td>
                            
                            <!-- Email -->
                            <td class="px-3 py-3">
                                <div class="text-sm"><?php echo e($driver->email); ?></div>
                            </td>
                            
                            <!-- Nomor HP -->
                            <td class="px-3 py-3">
                                <div class="text-sm fw-bold"><?php echo e($driver->phone); ?></div>
                            </td>
                            
                            <!-- Status -->
                            <td class="px-3 py-3">
                                <div class="d-flex flex-column gap-1">
                                    <!-- Status Aktif Driver -->
                                    <?php if($driver->is_active): ?>
                                        <span class="badge bg-success bg-opacity-10 text-success border border-success text-xs">
                                            <i class="fas fa-check-circle me-1"></i>Aktif
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-danger bg-opacity-10 text-danger border border-danger text-xs">
                                            <i class="fas fa-times-circle me-1"></i>Tidak Aktif
                                        </span>
                                    <?php endif; ?>
                                    
                                    <!-- Status Penugasan -->
                                    <?php if($driver->is_active): ?>
                                        <?php if($driver->status === 'available'): ?>
                                            <span class="badge bg-success bg-opacity-10 text-success border border-success text-xs">
                                                <i class="fas fa-check-circle me-1"></i>Siap Ditugaskan
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-warning bg-opacity-10 text-warning border border-warning text-xs">
                                                <i class="fas fa-car-side me-1"></i>Sedang Mengemudi
                                            </span>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary text-xs">
                                            <i class="fas fa-ban me-1"></i>Tidak Bisa Ditugaskan
                                        </span>
                                    <?php endif; ?>
                                    
                                    <?php
                                        $activeBookings = $driver->bookings()->whereIn('status', ['pending', 'confirmed', 'in_progress'])->count();
                                    ?>
                                    
                                    <?php if($activeBookings > 0): ?>
                                        <span class="badge bg-info bg-opacity-10 text-info border border-info text-xs">
                                            <i class="fas fa-calendar me-1"></i><?php echo e($activeBookings); ?> Booking Aktif
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-success bg-opacity-10 text-success border border-success text-xs">
                                            <i class="fas fa-check-circle me-1"></i>Tidak Ada Booking
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </td>
                            
                            <!-- Aksi -->
                            <td class="px-3 py-3">
                                <div class="d-flex flex-wrap gap-1">
                                    <a href="<?php echo e(route('admin.drivers.show', $driver)); ?>" 
                                       class="btn btn-sm btn-outline-primary" title="Lihat Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="<?php echo e(route('admin.drivers.edit', $driver)); ?>" 
                                       class="btn btn-sm btn-outline-warning" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <button type="button" class="btn btn-sm btn-outline-danger" 
                                            onclick="deleteDriver(<?php echo e($driver->id); ?>, '<?php echo e($driver->name); ?>')" 
                                            title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <div class="text-center">
                                    <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                                        <i class="fas fa-user-tie fa-2x text-muted"></i>
                                    </div>
                                    <h5 class="mb-2">Belum ada driver</h5>
                                    <p class="text-muted mb-3">Mulai dengan menambahkan driver baru</p>
                                    <a href="<?php echo e(route('admin.drivers.create')); ?>" class="btn btn-primary">
                                        <i class="fas fa-plus me-1"></i>Tambah Driver
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            
            <!-- Results Info & Pagination -->
            <div class="d-flex justify-content-between align-items-center p-4 border-top" style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);">
                <div class="text-muted fw-bold">
                    <?php if(request()->hasAny(['search', 'status', 'active'])): ?>
                        <i class="fas fa-info-circle me-2 text-primary"></i>
                        Menampilkan <?php echo e($drivers->count()); ?> dari <?php echo e($drivers->total()); ?> driver
                        <?php if(request('search')): ?>
                            untuk pencarian "<span class="text-primary fw-bold">"<?php echo e(request('search')); ?>"</span>"
                        <?php endif; ?>
                    <?php else: ?>
                        <i class="fas fa-list me-2 text-primary"></i>
                        Menampilkan <?php echo e($drivers->count()); ?> dari <?php echo e($drivers->total()); ?> driver
                    <?php endif; ?>
                </div>
                <div>
                    <?php echo e($drivers->links()); ?>

                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Driver Modal -->
<div class="modal fade" id="deleteDriverModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">
                    <i class="fas fa-exclamation-triangle me-2"></i>Konfirmasi Hapus Driver
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-3">
                    <i class="fas fa-trash-alt text-danger" style="font-size: 3rem;"></i>
                </div>
                <p class="text-center mb-3">
                    Apakah Anda yakin ingin menghapus driver <strong id="driverName"></strong>?
                </p>
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong>Peringatan:</strong> Tindakan ini tidak dapat dibatalkan dan akan menghapus semua data driver terkait.
                    <br><small class="text-muted">Driver dengan booking aktif tidak dapat dihapus.</small>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i>Batal
                </button>
                <form id="deleteDriverForm" method="POST" class="d-inline">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('DELETE'); ?>
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash me-1"></i>Ya, Hapus Driver
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Image Modal -->
<div class="modal fade" id="imageModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="imageModalTitle">Foto Driver</h5>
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
// Show image modal
function showImageModal(imageSrc, title) {
    document.getElementById('modalImage').src = imageSrc;
    document.getElementById('imageModalTitle').textContent = title;
    new bootstrap.Modal(document.getElementById('imageModal')).show();
}

function deleteDriver(driverId, driverName) {
    // Set driver name in modal
    document.getElementById('driverName').textContent = driverName;
    
    // Set form action using Laravel route
    const form = document.getElementById('deleteDriverForm');
    form.action = `<?php echo e(url('/admin/drivers')); ?>/${driverId}`;
    
    // Show modal
    new bootstrap.Modal(document.getElementById('deleteDriverModal')).show();
}

// Auto-submit form when filter changes
document.addEventListener('DOMContentLoaded', function() {
    const filterForm = document.querySelector('form[method="GET"]');
    const filterSelects = filterForm.querySelectorAll('select[name="status"], select[name="active"], select[name="sort_by"]');
    
    filterSelects.forEach(select => {
        select.addEventListener('change', function() {
            filterForm.submit();
        });
    });
});
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\PROJECT KKN\laravel-travel\resources\views/admin/drivers/index.blade.php ENDPATH**/ ?>