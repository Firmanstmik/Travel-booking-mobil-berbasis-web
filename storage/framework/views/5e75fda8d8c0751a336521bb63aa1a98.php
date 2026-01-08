

<?php $__env->startSection('title', 'Management Review'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <!-- Header Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-start align-items-lg-center">
                        <div class="mb-3 mb-lg-0">
                            <h1 class="h3 mb-2 fw-bold text-dark">
                                <i class="fas fa-star text-warning me-3"></i>
                                Management Review
                            </h1>
                            <p class="text-muted mb-0 fs-6">Kelola review dan rating dari customer</p>
                        </div>
                        <div class="d-flex flex-wrap gap-2">
                            <a href="<?php echo e(route('admin.bookings.index')); ?>" class="btn btn-info btn-lg px-4">
                                <i class="fas fa-calendar-check me-2"></i>Lihat Bookings
                            </a>
                            <a href="<?php echo e(route('admin.reviews.index')); ?>" class="btn btn-success btn-lg px-4">
                                <i class="fas fa-sync me-2"></i>Refresh Data
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php if(session('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i><?php echo e(session('success')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if(session('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i><?php echo e(session('error')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <!-- Statistics Cards -->
    <div class="row mb-4 g-3">
        <div class="col-xl-3 col-md-6 col-sm-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <div class="small fw-bold text-primary text-uppercase mb-1">Total Review</div>
                            <div class="h4 mb-0 fw-bold text-dark"><?php echo e(number_format($stats['total_reviews'] ?? 0)); ?></div>
                        </div>
                        <div class="flex-shrink-0">
                            <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                <i class="fas fa-star text-primary"></i>
                            </div>
                        </div>
                    </div>
                    <div class="mt-3 d-flex gap-2">
                        <span class="badge bg-success-subtle text-success"><i class="fas fa-check me-1"></i><?php echo e(number_format($stats['approved_reviews'] ?? 0)); ?> disetujui</span>
                        <span class="badge bg-warning-subtle text-warning"><i class="fas fa-hourglass-half me-1"></i><?php echo e(number_format($stats['pending_reviews'] ?? 0)); ?> pending</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 col-sm-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <div class="small fw-bold text-success text-uppercase mb-1">Rating Rata-rata</div>
                            <div class="h4 mb-0 fw-bold text-dark"><?php echo e(number_format($stats['average_rating'] ?? 0, 1)); ?></div>
                        </div>
                        <div class="flex-shrink-0">
                            <div class="bg-success bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                <i class="fas fa-chart-line text-success"></i>
                            </div>
                        </div>
                    </div>
                    <div class="mt-3 text-muted small">
                        <i class="fas fa-info-circle me-1"></i>Hanya review dengan status <strong>disetujui</strong> yang dihitung.
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 col-sm-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <div class="small fw-bold text-info text-uppercase mb-1">Review Hari Ini</div>
                            <div class="h4 mb-0 fw-bold text-dark"><?php echo e(number_format($stats['today_reviews'] ?? 0)); ?></div>
                        </div>
                        <div class="flex-shrink-0">
                            <div class="bg-info bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                <i class="fas fa-calendar-day text-info"></i>
                            </div>
                        </div>
                    </div>
                    <div class="mt-3 text-muted small">
                        <i class="fas fa-star me-1 text-info"></i><?php echo e(number_format($stats['monthly_reviews'] ?? 0)); ?> review bulan ini
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 col-sm-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <div class="small fw-bold text-warning text-uppercase mb-1">Review Ditolak</div>
                            <div class="h4 mb-0 fw-bold text-dark"><?php echo e(number_format($stats['rejected_reviews'] ?? 0)); ?></div>
                        </div>
                        <div class="flex-shrink-0">
                            <div class="bg-warning bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                <i class="fas fa-times-circle text-warning"></i>
                            </div>
                        </div>
                    </div>
                    <div class="mt-3 text-muted small">
                        Review ditolak tidak akan ditampilkan ke publik.
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-primary border-0 py-3">
                    <h5 class="mb-0 fw-bold text-white">
                        <i class="fas fa-filter me-3 text-white"></i>Filter Review
                    </h5>
                </div>
                <div class="card-body p-4">
                    <form method="GET" action="<?php echo e(route('admin.reviews.index')); ?>">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <label class="form-label fw-bold text-dark">Filter Rating</label>
                                <select class="form-select" name="rating">
                                    <option value="">Semua Rating</option>
                                    <?php for($i = 5; $i >= 1; $i--): ?>
                                        <option value="<?php echo e($i); ?>" <?php if((string)$rating === (string)$i): echo 'selected'; endif; ?>><?php echo e($i); ?> Bintang</option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-bold text-dark">Filter Kendaraan</label>
                                <select class="form-select" name="car_id">
                                    <option value="">Semua Kendaraan</option>
                                    <?php $__currentLoopData = $cars; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $car): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($car->id); ?>" <?php if((string)$carId === (string)$car->id): echo 'selected'; endif; ?>">
                                            <?php echo e($car->brand); ?> <?php echo e($car->model); ?>

                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-bold text-dark">Tanggal Mulai</label>
                                <input type="date" class="form-control" name="start_date" value="<?php echo e($startDate); ?>">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-bold text-dark">Tanggal Akhir</label>
                                <input type="date" class="form-control" name="end_date" value="<?php echo e($endDate); ?>">
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-12 d-flex gap-2">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-search me-1"></i>Terapkan Filter
                                </button>
                                <a href="<?php echo e(route('admin.reviews.index')); ?>" class="btn btn-secondary">
                                    <i class="fas fa-times me-1"></i>Reset Filter
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Reviews Table -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-primary border-0 py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-bold text-white">
                            <i class="fas fa-list me-3 text-white"></i>Daftar Review
                        </h5>
                        <div class="text-white">
                            <small>Total: <?php echo e(number_format($reviews instanceof \Illuminate\Pagination\LengthAwarePaginator ? $reviews->total() : $reviews->count())); ?> review</small>
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0" style="border-collapse: separate; border-spacing: 0;">
                            <thead class="bg-primary">
                                <tr>
                                    <th class="px-4 py-3 text-white fw-bold border-0">
                                        <i class="fas fa-user text-white me-2"></i>Nama Customer
                                    </th>
                                    <th class="px-4 py-3 text-white fw-bold border-0">
                                        <i class="fas fa-car text-white me-2"></i>Kendaraan
                                    </th>
                                    <th class="px-4 py-3 text-white fw-bold border-0">
                                        <i class="fas fa-star text-white me-2"></i>Rating & Komentar
                                    </th>
                                    <th class="px-4 py-3 text-white fw-bold border-0">
                                        <i class="fas fa-calendar text-white me-2"></i>Tanggal
                                    </th>
                                    <th class="px-4 py-3 text-white fw-bold border-0 text-center">
                                        <i class="fas fa-cogs text-white me-2"></i>Status & Aksi
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $reviews; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $review): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <tr>
                                        <td class="px-4 py-3 align-middle">
                                            <div class="fw-bold text-dark"><?php echo e($review->username ?? optional($review->user)->name ?? 'Guest'); ?></div>
                                            <?php if(optional($review->user)->email): ?>
                                                <div class="text-muted small"><?php echo e($review->user->email); ?></div>
                                            <?php endif; ?>
                                        </td>
                                        <td class="px-4 py-3 align-middle">
                                            <?php if($review->car): ?>
                                                <div class="fw-bold text-dark"><?php echo e($review->car->brand); ?> <?php echo e($review->car->model); ?></div>
                                                <div class="text-muted small">ID: <?php echo e($review->car->id); ?></div>
                                            <?php else: ?>
                                                <span class="text-muted">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="px-4 py-3 align-middle">
                                            <div class="d-flex align-items-center gap-2 text-warning mb-2">
                                                <?php for($i = 1; $i <= 5; $i++): ?>
                                                    <i class="<?php echo e($i <= $review->rating ? 'fas' : 'far'); ?> fa-star"></i>
                                                <?php endfor; ?>
                                                <span class="text-dark fw-bold"><?php echo e($review->rating); ?>/5</span>
                                            </div>
                                            <?php if($review->review_text): ?>
                                                <p class="mb-0 text-muted small"><?php echo e($review->review_text); ?></p>
                                            <?php else: ?>
                                                <span class="text-muted small fst-italic">Tidak ada komentar.</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="px-4 py-3 align-middle">
                                            <div class="fw-semibold text-dark">
                                                <?php echo e(optional($review->review_date ?? $review->created_at)->format('d M Y')); ?>

                                            </div>
                                            <div class="text-muted small">
                                                <?php echo e(optional($review->review_date ?? $review->created_at)->format('H:i')); ?> WITA
                                            </div>
                                        </td>
                                        <td class="px-4 py-3 align-middle text-center">
                                            <?php
                                                $status = $review->status ?? 'pending';
                                                $statusLabel = [
                                                    'approved' => ['Disetujui', 'success'],
                                                    'pending' => ['Pending', 'warning'],
                                                    'rejected' => ['Ditolak', 'danger'],
                                                ][$status] ?? ['Pending', 'secondary'];
                                            ?>
                                            <span class="badge bg-<?php echo e($statusLabel[1]); ?>"><?php echo e($statusLabel[0]); ?></span>
                                            <div class="d-flex justify-content-center gap-2 mt-3 flex-wrap">
                                                <?php if($status !== 'approved'): ?>
                                                    <form method="POST" action="<?php echo e(route('admin.reviews.approve', $review->id)); ?>">
                                                        <?php echo csrf_field(); ?>
                                                        <button type="submit" class="btn btn-sm btn-outline-success" onclick="return confirm('Setujui review ini?')">
                                                            <i class="fas fa-check me-1"></i>Setujui
                                                        </button>
                                                    </form>
                                                <?php endif; ?>
                                                <?php if($status !== 'rejected'): ?>
                                                    <form method="POST" action="<?php echo e(route('admin.reviews.reject', $review->id)); ?>">
                                                        <?php echo csrf_field(); ?>
                                                        <button type="submit" class="btn btn-sm btn-outline-warning" onclick="return confirm('Tolak review ini?')">
                                                            <i class="fas fa-times me-1"></i>Tolak
                                                        </button>
                                                    </form>
                                                <?php endif; ?>
                                                <form method="POST" action="<?php echo e(route('admin.reviews.destroy', $review->id)); ?>">
                                                    <?php echo csrf_field(); ?>
                                                    <?php echo method_field('DELETE'); ?>
                                                    <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus review ini secara permanen?')">
                                                        <i class="fas fa-trash me-1"></i>Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr>
                                        <td colspan="5" class="text-center py-5">
                                            <div class="text-muted">
                                                <i class="fas fa-star fa-3x mb-3 text-muted"></i>
                                                <h5>Belum ada review</h5>
                                                <p>Review dari customer akan muncul di sini setelah mereka memberikan rating dan komentar.</p>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <?php if($reviews instanceof \Illuminate\Pagination\LengthAwarePaginator): ?>
                    <div class="card-footer bg-white py-3">
                        <div class="d-flex justify-content-between flex-wrap align-items-center">
                            <div class="text-muted small">
                                Menampilkan <?php echo e($reviews->firstItem()); ?> - <?php echo e($reviews->lastItem()); ?> dari <?php echo e($reviews->total()); ?> review
                            </div>
                            <div>
                                <?php echo e($reviews->withQueryString()->links()); ?>

                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <?php if($carReviewStats->isNotEmpty()): ?>
        <div class="row mt-4">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-bold text-dark">
                            <i class="fas fa-car me-2 text-primary"></i>Ringkasan Rating per Kendaraan
                        </h5>
                        <small class="text-muted">Urut berdasarkan jumlah review terbanyak</small>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-striped mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="px-4 py-3">Kendaraan</th>
                                        <th class="px-4 py-3 text-center">Total Review</th>
                                        <th class="px-4 py-3 text-center">Disetujui</th>
                                        <th class="px-4 py-3 text-center">Pending</th>
                                        <th class="px-4 py-3 text-center">Ditolak</th>
                                        <th class="px-4 py-3 text-center">Rating Rata-rata</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $__currentLoopData = $carReviewStats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $summary): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <tr>
                                            <td class="px-4 py-3">
                                                <?php if($summary->car): ?>
                                                    <div class="fw-semibold text-dark"><?php echo e($summary->car->brand); ?> <?php echo e($summary->car->model); ?></div>
                                                    <div class="text-muted small">ID: <?php echo e($summary->car->id); ?></div>
                                                <?php else: ?>
                                                    <span class="text-muted">Kendaraan tidak tersedia</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="px-4 py-3 text-center fw-bold"><?php echo e(number_format($summary->total_reviews)); ?></td>
                                            <td class="px-4 py-3 text-center">
                                                <span class="badge bg-success"><?php echo e(number_format($summary->approved_reviews)); ?></span>
                                            </td>
                                            <td class="px-4 py-3 text-center">
                                                <span class="badge bg-warning text-dark"><?php echo e(number_format($summary->pending_reviews)); ?></span>
                                            </td>
                                            <td class="px-4 py-3 text-center">
                                                <span class="badge bg-danger"><?php echo e(number_format($summary->rejected_reviews)); ?></span>
                                            </td>
                                            <td class="px-4 py-3 text-center">
                                                <span class="fw-bold text-primary"><?php echo e(number_format((float) $summary->average_rating, 2)); ?></span>
                                            </td>
                                        </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- Review Detail Modal -->
<div class="modal fade" id="reviewDetailModal" tabindex="-1" aria-labelledby="reviewDetailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="reviewDetailModalLabel">
                    <i class="fas fa-star text-warning me-2"></i>Detail Review
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="fw-bold text-dark">Informasi Customer</h6>
                        <p class="mb-2"><strong>Nama:</strong> <span id="customerName">-</span></p>
                        <p class="mb-2"><strong>Nomor HP:</strong> <span id="customerPhone">-</span></p>
                        <p class="mb-2"><strong>Email:</strong> <span id="customerEmail">-</span></p>
                    </div>
                    <div class="col-md-6">
                        <h6 class="fw-bold text-dark">Informasi Booking</h6>
                        <p class="mb-2"><strong>Kendaraan:</strong> <span id="vehicleName">-</span></p>
                        <p class="mb-2"><strong>Tanggal Booking:</strong> <span id="bookingDate">-</span></p>
                        <p class="mb-2"><strong>Driver:</strong> <span id="driverName">-</span></p>
                    </div>
                </div>
                <hr>
                <div class="row">
                    <div class="col-12">
                        <h6 class="fw-bold text-dark">Review & Rating</h6>
                        <div class="mb-3">
                            <strong>Rating:</strong>
                            <div id="ratingStars" class="d-inline-block ms-2">
                                <!-- Stars will be generated here -->
                            </div>
                        </div>
                        <div class="mb-3">
                            <strong>Komentar:</strong>
                            <p id="reviewComment" class="mt-2 p-3 bg-light rounded">-</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                <button type="button" class="btn btn-danger" onclick="deleteReview()">
                    <i class="fas fa-trash me-1"></i>Hapus Review
                </button>
            </div>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('styles'); ?>
<style>
/* Card Header Styling */
.card-header.bg-primary {
    background: linear-gradient(135deg, #007bff 0%, #0056b3 100%) !important;
    border-radius: 8px 8px 0 0;
}

.card-header.bg-primary h5 {
    color: white !important;
    text-shadow: 0 1px 2px rgba(0,0,0,0.1);
}

.card-header.bg-primary .text-white {
    color: rgba(255,255,255,0.9) !important;
}

/* Table Header Styling */
.table thead th {
    background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
    border: none;
    position: sticky;
    top: 0;
    z-index: 10;
}

.table thead th:first-child {
    border-top-left-radius: 8px;
}

.table thead th:last-child {
    border-top-right-radius: 8px;
}

.table tbody tr:hover {
    background-color: #f8f9fa;
}

.table tbody td {
    border-top: 1px solid #dee2e6;
    vertical-align: middle;
}

.table tbody tr:last-child td {
    border-bottom: none;
}

/* Card Styling */
.card {
    border-radius: 8px;
    overflow: hidden;
}
</style>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\PROJECT KKN\laravel-travel\resources\views/admin/reviews/index.blade.php ENDPATH**/ ?>