<?php $__env->startSection('title', 'Management Kendaraan'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .filter-card {
        background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 50%, #312e81 100%);
        color: #ffffff;
        border-radius: 20px;
        overflow: hidden;
        position: relative;
        box-shadow: 0 20px 45px rgba(15, 23, 42, 0.25);
    }

    .filter-card::before {
        content: '';
        position: absolute;
        inset: 0;
        background: radial-gradient(circle at top right, rgba(255, 255, 255, 0.18), transparent 55%);
        pointer-events: none;
    }

    .filter-card .card-header {
        background: rgba(15, 23, 42, 0.35);
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        backdrop-filter: blur(12px);
    }

    .filter-card .card-body {
        background: rgba(15, 23, 42, 0.82);
        border-top: 1px solid rgba(255, 255, 255, 0.05);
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
        background: rgba(255, 255, 255, 0.96);
        border: 1px solid rgba(15, 23, 42, 0.12);
        color: #1f2937;
        box-shadow: 0 10px 25px rgba(15, 23, 42, 0.12);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .filter-card .form-control:focus,
    .filter-card .form-select:focus {
        border-color: rgba(59, 130, 246, 0.6);
        box-shadow: 0 15px 30px rgba(59, 130, 246, 0.25);
        transform: translateY(-1px);
    }

    .filter-card .input-group-text {
        background: rgba(255, 255, 255, 0.92);
        border: 1px solid rgba(15, 23, 42, 0.12);
        color: #1f2937;
    }

    .filter-card .btn-warning {
        border: none;
        box-shadow: 0 12px 28px rgba(245, 158, 11, 0.35);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        color: #1f2937;
    }

    .filter-card .btn-warning:hover {
        transform: translateY(-2px);
        box-shadow: 0 18px 34px rgba(245, 158, 11, 0.45);
    }

    .filter-card .btn-reset {
        background: rgba(255, 255, 255, 0.2);
        border: 1px solid rgba(255, 255, 255, 0.35);
        color: #ffffff;
        transition: transform 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
        box-shadow: 0 10px 24px rgba(15, 23, 42, 0.25);
    }

    .filter-card .btn-reset:hover {
        background: rgba(255, 255, 255, 0.3);
        transform: translateY(-2px);
        box-shadow: 0 16px 32px rgba(15, 23, 42, 0.35);
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h3 mb-0 text-dark fw-bold">
                <i class="fas fa-car text-primary me-2"></i>
                Management Kendaraan
            </h1>
            <p class="text-muted mb-0">Kelola data kendaraan dan paket harga</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="<?php echo e(route('admin.vehicles.create')); ?>" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i>Tambah Kendaraan
            </a>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row g-3 mb-4">
        <div class="col-xl-3 col-md-6 col-sm-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <div class="small fw-bold text-primary text-uppercase mb-1">
                                Total Kendaraan
                            </div>
                            <div class="h4 mb-0 fw-bold text-dark"><?php echo e($stats['total']); ?></div>
                            <div class="text-xs text-muted">
                                <i class="fas fa-car me-1"></i>
                                Semua kendaraan
                            </div>
                        </div>
                        <div class="flex-shrink-0">
                            <div class="bg-primary bg-opacity-10 rounded-circle p-3">
                                <i class="fas fa-car text-primary fa-lg"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 col-sm-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <div class="small fw-bold text-success text-uppercase mb-1">
                                Tersedia
                            </div>
                            <div class="h4 mb-0 fw-bold text-dark"><?php echo e($stats['available']); ?></div>
                            <div class="text-xs text-muted">
                                <i class="fas fa-check-circle me-1"></i>
                                Siap digunakan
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

        <div class="col-xl-3 col-md-6 col-sm-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <div class="small fw-bold text-warning text-uppercase mb-1">
                                Sedang Digunakan
                            </div>
                            <div class="h4 mb-0 fw-bold text-dark"><?php echo e($stats['in_use']); ?></div>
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
                <i class="fas fa-search me-3 text-warning"></i>Filter & Pencarian Kendaraan
            </h5>
            <p class="text-white-50 mb-0 mt-1">Temukan kendaraan yang Anda cari dengan mudah</p>
        </div>
        <div class="card-body p-4">
            <form method="GET" action="<?php echo e(route('admin.vehicles.index')); ?>" class="row g-4">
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
                               value="<?php echo e(request('search')); ?>" placeholder="Cari brand, model, atau tipe kendaraan..."
                               style="border-radius: 0 8px 8px 0;">
                    </div>
                </div>

                <!-- Filter by Type -->
                <div class="col-lg-2 col-md-6">
                    <label for="type" class="form-label text-white fw-bold mb-2">
                        <i class="fas fa-car me-2 text-warning"></i>Tipe Kendaraan
                    </label>
                    <select class="form-select border-0 shadow-sm" id="type" name="type" style="border-radius: 8px;">
                        <option value="">Semua Tipe</option>
                        <?php $__currentLoopData = $carTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($type); ?>" <?php echo e(request('type') == $type ? 'selected' : ''); ?>>
                                <?php echo e(ucfirst($type)); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>

                <!-- Filter by Availability -->
                <div class="col-lg-2 col-md-6">
                    <label for="availability" class="form-label text-white fw-bold mb-2">
                        <i class="fas fa-check-circle me-2 text-warning"></i>Ketersediaan
                    </label>
                    <select class="form-select border-0 shadow-sm" id="availability" name="availability" style="border-radius: 8px;">
                        <option value="">Semua Status</option>
                        <option value="available" <?php echo e(request('availability') == 'available' ? 'selected' : ''); ?>>
                            Tersedia
                        </option>
                        <option value="unavailable" <?php echo e(request('availability') == 'unavailable' ? 'selected' : ''); ?>>
                            Tidak Tersedia
                        </option>
                    </select>
                </div>

                <!-- Filter by Status -->
                <div class="col-lg-2 col-md-6">
                    <label for="status" class="form-label text-white fw-bold mb-2">
                        <i class="fas fa-calendar-check me-2 text-warning"></i>Status Booking
                    </label>
                    <select class="form-select border-0 shadow-sm" id="status" name="status" style="border-radius: 8px;">
                        <option value="">Semua Status</option>
                        <option value="with_bookings" <?php echo e(request('status') == 'with_bookings' ? 'selected' : ''); ?>>
                            Ada Booking
                        </option>
                        <option value="no_bookings" <?php echo e(request('status') == 'no_bookings' ? 'selected' : ''); ?>>
                            Tidak Ada Booking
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
                        <option value="brand" <?php echo e(request('sort_by') == 'brand' ? 'selected' : ''); ?>>
                            Brand A-Z
                        </option>
                        <option value="seats" <?php echo e(request('sort_by') == 'seats' ? 'selected' : ''); ?>>
                            Jumlah Kursi
                        </option>
                        <option value="total_units" <?php echo e(request('sort_by') == 'total_units' ? 'selected' : ''); ?>>
                            Jumlah Unit
                        </option>
                    </select>
                </div>

                <!-- Action Buttons -->
                <div class="col-lg-12 d-flex justify-content-end mt-3">
                    <div class="d-flex gap-3">
                        <button type="submit" class="btn btn-warning btn-lg px-4 py-2 shadow-sm" style="border-radius: 8px;">
                            <i class="fas fa-search me-2"></i>Cari Kendaraan
                        </button>
                        <a href="<?php echo e(route('admin.vehicles.index')); ?>" class="btn btn-reset btn-lg px-4 py-2"
                           title="Reset Filter" style="border-radius: 8px;">
                            <i class="fas fa-refresh me-2"></i>Reset Filter
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Vehicles Table -->
    <div class="card border-0 shadow-lg">
        <div class="card-header border-0 py-4" style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);">
            <h5 class="mb-0 fw-bold text-dark">
                <i class="fas fa-list me-3 text-primary"></i>Daftar Kendaraan
            </h5>
            <p class="text-muted mb-0 mt-1">Kelola semua kendaraan dengan mudah</p>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);">
                        <tr>
                            <th class="border-0 px-4 py-3 text-sm fw-bold text-dark text-uppercase">
                                <i class="fas fa-image me-2 text-primary"></i>Gambar
                            </th>
                            <th class="border-0 px-4 py-3 text-sm fw-bold text-dark text-uppercase">
                                <i class="fas fa-car me-2 text-primary"></i>Nama Kendaraan
                            </th>
                            <th class="border-0 px-4 py-3 text-sm fw-bold text-dark text-uppercase">
                                <i class="fas fa-tag me-2 text-primary"></i>Jenis
                            </th>
                            <th class="border-0 px-4 py-3 text-sm fw-bold text-dark text-uppercase">
                                <i class="fas fa-layer-group me-2 text-primary"></i>Jumlah Unit
                            </th>
                            <th class="border-0 px-4 py-3 text-sm fw-bold text-dark text-uppercase">
                                <i class="fas fa-calendar-check me-2 text-primary"></i>Status Booking
                            </th>
                            <th class="border-0 px-4 py-3 text-sm fw-bold text-dark text-uppercase">
                                <i class="fas fa-cogs me-2 text-primary"></i>Aksi
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $vehicles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $vehicle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <!-- Gambar -->
                            <td class="px-3 py-3">
                                <?php if($vehicle->image && file_exists(public_path('storage/' . $vehicle->image))): ?>
                                    <img src="<?php echo e(asset('storage/' . $vehicle->image)); ?>" 
                                         alt="<?php echo e($vehicle->brand); ?> <?php echo e($vehicle->model); ?>" 
                                         class="img-thumbnail rounded shadow-sm" 
                                         style="width: 100px; height: 75px; object-fit: cover; cursor: pointer;"
                                         onclick="showImageModal('<?php echo e(asset('storage/' . $vehicle->image)); ?>', '<?php echo e($vehicle->brand); ?> <?php echo e($vehicle->model); ?>')"
                                         title="Klik untuk melihat gambar penuh">
                                <?php else: ?>
                                    <div class="bg-light rounded d-flex align-items-center justify-content-center shadow-sm" 
                                         style="width: 100px; height: 75px;">
                                        <i class="fas fa-car text-muted fa-lg"></i>
                                    </div>
                                <?php endif; ?>
                            </td>
                            
                            <!-- Nama Kendaraan -->
                            <td class="px-3 py-3">
                                <div class="d-flex align-items-center">
                                    <div class="bg-primary bg-opacity-10 rounded-circle me-2 p-2">
                                        <i class="fas fa-car text-primary"></i>
                                    </div>
                                    <div>
                                        <div class="text-sm fw-bold"><?php echo e($vehicle->brand); ?> <?php echo e($vehicle->model); ?></div>
                                        <div class="text-xs text-muted"><?php echo e($vehicle->seats); ?> Kursi</div>
                                    </div>
                                </div>
                            </td>
                            
                            <!-- Jenis -->
                            <td class="px-3 py-3">
                                <span class="badge bg-info bg-opacity-10 text-info border border-info">
                                    <?php echo e(strtoupper($vehicle->type)); ?>

                                </span>
                            </td>
                            
                            <!-- Jumlah Unit -->
                            <td class="px-3 py-3">
                                <div class="d-flex flex-column gap-1">
                                    <span class="badge bg-success bg-opacity-10 text-success border border-success text-xs">
                                        Total: <?php echo e($vehicle->total_units ?? 1); ?>

                                    </span>
                                    <span class="badge bg-primary bg-opacity-10 text-primary border border-primary text-xs">
                                        Aktif: <?php echo e($vehicle->getActiveUnits()); ?>

                                    </span>
                                    <?php if(($vehicle->inactive_units ?? 0) > 0): ?>
                                        <span class="badge bg-warning bg-opacity-10 text-warning border border-warning text-xs">
                                            Nonaktif: <?php echo e($vehicle->inactive_units); ?>

                                        </span>
                                    <?php endif; ?>
                                    <?php if(($vehicle->used_units ?? 0) > 0): ?>
                                        <span class="badge bg-info bg-opacity-10 text-info border border-info text-xs">
                                            Digunakan: <?php echo e($vehicle->used_units); ?>

                                        </span>
                                    <?php endif; ?>
                                    <span class="badge bg-success bg-opacity-10 text-success border border-success text-xs">
                                        Tersedia: <?php echo e($vehicle->getTrulyAvailableUnits()); ?>

                                    </span>
                                </div>
                            </td>
                            
                            <!-- Status Booking -->
                            <td class="px-3 py-3">
                                <div class="d-flex flex-column gap-1">
                                    <?php if($vehicle->getActiveUnits() > 0): ?>
                                        <?php if($vehicle->getTrulyAvailableUnits() > 0): ?>
                                            <span class="badge bg-success bg-opacity-10 text-success border border-success text-xs">
                                                <i class="fas fa-check-circle me-1"></i>Tersedia
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-warning bg-opacity-10 text-warning border border-warning text-xs">
                                                <i class="fas fa-car-side me-1"></i>Semua Sedang Digunakan
                                            </span>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <span class="badge bg-danger bg-opacity-10 text-danger border border-danger text-xs">
                                            <i class="fas fa-times-circle me-1"></i>Tidak Tersedia
                                        </span>
                                    <?php endif; ?>
                                    
                                    <?php
                                        $activeBookings = $vehicle->bookings()->whereIn('status', ['pending', 'confirmed', 'in_progress'])->count();
                                    ?>
                                    
                                    <?php if($activeBookings > 0): ?>
                                        <span class="badge bg-info bg-opacity-10 text-info border border-info text-xs">
                                            <i class="fas fa-car me-1"></i><?php echo e($activeBookings); ?> Booking Aktif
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
                                    <a href="<?php echo e(route('admin.vehicles.show', $vehicle)); ?>" 
                                       class="btn btn-sm btn-outline-primary" title="Lihat Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="<?php echo e(route('admin.vehicles.edit', $vehicle)); ?>" 
                                       class="btn btn-sm btn-outline-warning" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="<?php echo e(route('admin.vehicles.destroy', $vehicle)); ?>" method="POST" class="d-inline" 
                                          onsubmit="return confirmDeleteVehicle('<?php echo e($vehicle->brand); ?> <?php echo e($vehicle->model); ?>')">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <div class="text-center">
                                    <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                                        <i class="fas fa-car fa-2x text-muted"></i>
                                    </div>
                                    <h5 class="mb-2">Belum ada kendaraan</h5>
                                    <p class="text-muted mb-3">Mulai dengan menambahkan kendaraan baru</p>
                                    <a href="<?php echo e(route('admin.vehicles.create')); ?>" class="btn btn-primary">
                                        <i class="fas fa-plus me-1"></i>Tambah Kendaraan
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
                    <?php if(request()->hasAny(['search', 'type', 'availability', 'status'])): ?>
                        <i class="fas fa-info-circle me-2 text-primary"></i>
                        Menampilkan <?php echo e($vehicles->count()); ?> dari <?php echo e($vehicles->total()); ?> kendaraan
                        <?php if(request('search')): ?>
                            untuk pencarian "<span class="text-primary fw-bold">"<?php echo e(request('search')); ?>"</span>"
                        <?php endif; ?>
                    <?php else: ?>
                        <i class="fas fa-list me-2 text-primary"></i>
                        Menampilkan <?php echo e($vehicles->count()); ?> dari <?php echo e($vehicles->total()); ?> kendaraan
                    <?php endif; ?>
                </div>
                <div>
                    <?php echo e($vehicles->links()); ?>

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
// Show image modal
function showImageModal(imageSrc, title) {
    document.getElementById('modalImage').src = imageSrc;
    document.getElementById('imageModalTitle').textContent = title;
    new bootstrap.Modal(document.getElementById('imageModal')).show();
}

// Custom confirmation function for vehicle deletion
function confirmDeleteVehicle(vehicleName) {
    return confirm(`⚠️ KONFIRMASI HAPUS KENDARAAN ⚠️\n\nApakah Anda yakin ingin menghapus kendaraan:\n"${vehicleName}"\n\n⚠️ PERINGATAN:\n• Tindakan ini tidak dapat dibatalkan\n• Semua data kendaraan terkait akan dihapus\n• Kendaraan dengan booking aktif tidak dapat dihapus\n\nKlik "OK" untuk melanjutkan atau "Cancel" untuk membatalkan.`);
}

// Auto-submit form when filter changes
document.addEventListener('DOMContentLoaded', function() {
    const filterForm = document.querySelector('form[method="GET"]');
    const filterSelects = filterForm.querySelectorAll('select[name="type"], select[name="availability"], select[name="status"], select[name="sort_by"]');
    
    filterSelects.forEach(select => {
        select.addEventListener('change', function() {
            filterForm.submit();
        });
    });
});
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\PROJECT KKN\laravel-travel\resources\views/admin/vehicles/index.blade.php ENDPATH**/ ?>