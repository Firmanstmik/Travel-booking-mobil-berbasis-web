

<?php $__env->startSection('title', 'Manajemen Booking'); ?>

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
                                <i class="fas fa-calendar-check text-primary me-3"></i>
                                Manajemen Booking
                            </h1>
                            <p class="text-muted mb-0 fs-6">Kelola dan pantau semua booking kendaraan dengan mudah</p>
                        </div>
                        <div class="d-flex flex-wrap gap-2 align-items-center">
                            <a href="<?php echo e(route('admin.bookings.create')); ?>" class="btn btn-primary btn-lg px-4">
                                <i class="fas fa-plus me-2"></i>Tambah Booking Manual
                            </a>
                            <div class="btn-group" role="group">
                                <button type="button" class="btn btn-success btn-lg px-4 dropdown-toggle" data-bs-toggle="dropdown">
                                    <i class="fas fa-download me-2"></i>Export Data
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li><a class="dropdown-item py-2" href="<?php echo e(route('admin.bookings.export.test', ['format' => 'html'])); ?>">
                                        <i class="fas fa-print me-2 text-primary"></i>Print / Save as PDF
                                    </a></li>
                                    <li><a class="dropdown-item py-2" href="<?php echo e(route('admin.bookings.export.test', ['format' => 'csv'])); ?>">
                                        <i class="fas fa-file-csv me-2 text-success"></i>Download CSV
                                    </a></li>
                                </ul>
                            </div>
                            <?php if(isset($bookings) && $bookings->hasPages()): ?>
                            <div class="text-muted">
                                <small class="fw-bold">
                                    <i class="fas fa-list me-1"></i>
                                    Halaman <?php echo e($bookings->currentPage()); ?> dari <?php echo e($bookings->lastPage()); ?>

                                </small>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 col-sm-6 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <div class="small fw-bold text-primary text-uppercase mb-1">Total Booking</div>
                            <div class="h4 mb-0 fw-bold text-dark"><?php echo e($stats['total'] ?? 0); ?></div>
                        </div>
                        <div class="flex-shrink-0">
                            <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                <i class="fas fa-calendar-alt text-primary"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 col-sm-6 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <div class="small fw-bold text-info text-uppercase mb-1">Pending</div>
                            <div class="h4 mb-0 fw-bold text-dark"><?php echo e($stats['pending'] ?? 0); ?></div>
                        </div>
                        <div class="flex-shrink-0">
                            <div class="bg-info bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                <i class="fas fa-clock text-info"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 col-sm-6 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <div class="small fw-bold text-warning text-uppercase mb-1">Sedang Berlangsung</div>
                            <div class="h4 mb-0 fw-bold text-dark"><?php echo e($stats['in_progress'] ?? 0); ?></div>
                        </div>
                        <div class="flex-shrink-0">
                            <div class="bg-warning bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                <i class="fas fa-car-side text-warning"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 col-sm-6 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <div class="small fw-bold text-success text-uppercase mb-1">Selesai</div>
                            <div class="h4 mb-0 fw-bold text-dark"><?php echo e($stats['completed'] ?? 0); ?></div>
                        </div>
                        <div class="flex-shrink-0">
                            <div class="bg-success bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                <i class="fas fa-check-circle text-success"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <div class="col-xl-3 col-md-6 col-sm-6 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <div class="small fw-bold text-primary text-uppercase mb-1">Hari Ini</div>
                            <div class="h4 mb-0 fw-bold text-dark"><?php echo e($stats['today'] ?? 0); ?></div>
                        </div>
                        <div class="flex-shrink-0">
                            <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                <i class="fas fa-calendar-day text-primary"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header border-0 py-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <h5 class="mb-0 fw-bold text-white">
                        <i class="fas fa-filter me-3 text-warning"></i>Filter & Pencarian
                    </h5>
                </div>
                <div class="card-body p-4">
                    <form method="GET" action="<?php echo e(route('admin.bookings.index')); ?>">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <label for="search" class="form-label fw-bold text-dark">Pencarian</label>
                                <input type="text" name="search" id="search" class="form-control" 
                                       placeholder="Nama, HP, kendaraan..." value="<?php echo e(request('search')); ?>">
                            </div>
                            <div class="col-md-3">
                                <label for="status" class="form-label fw-bold text-dark">Status Booking</label>
                                <select name="status" id="status" class="form-select">
                                    <option value="">Semua Status</option>
                                    <option value="pending" <?php echo e(request('status') == 'pending' ? 'selected' : ''); ?>>
                                        Pending
                                    </option>
                                    <option value="in_progress" <?php echo e(request('status') == 'in_progress' ? 'selected' : ''); ?>>
                                        Sedang Berlangsung
                                    </option>
                                    <option value="completed" <?php echo e(request('status') == 'completed' ? 'selected' : ''); ?>>
                                        Selesai
                                    </option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="car_id" class="form-label fw-bold text-dark">Kendaraan</label>
                                <select name="car_id" id="car_id" class="form-select">
                                    <option value="">Semua Kendaraan</option>
                                    <?php if(isset($cars)): ?>
                                        <?php $__currentLoopData = $cars; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $car): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($car->id); ?>" <?php echo e(request('car_id') == $car->id ? 'selected' : ''); ?>>
                                                <?php echo e($car->brand); ?> <?php echo e($car->model); ?>

                                            </option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    <?php endif; ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="driver_id" class="form-label fw-bold text-dark">Driver</label>
                                <select name="driver_id" id="driver_id" class="form-select">
                                    <option value="">Semua Driver</option>
                                    <?php if(isset($drivers)): ?>
                                        <?php $__currentLoopData = $drivers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $driver): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($driver->id); ?>" <?php echo e(request('driver_id') == $driver->id ? 'selected' : ''); ?>>
                                                <?php echo e($driver->name); ?>

                                            </option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    <?php endif; ?>
                                </select>
                            </div>
                        </div>
                        <div class="row g-3 mt-2">
                            <div class="col-md-2">
                                <label for="date_filter" class="form-label fw-bold text-dark">Filter Tanggal</label>
                                <select name="date_filter" id="date_filter" class="form-select" onchange="updateDateInputs()">
                                    <option value="">Pilih Filter</option>
                                    <option value="today" <?php echo e(request('date_filter') == 'today' ? 'selected' : ''); ?>>Hari Ini</option>
                                    <option value="week" <?php echo e(request('date_filter') == 'week' ? 'selected' : ''); ?>>Minggu Ini</option>
                                    <option value="month" <?php echo e(request('date_filter') == 'month' ? 'selected' : ''); ?>>Bulan Ini</option>
                                    <option value="custom" <?php echo e(request('date_filter') == 'custom' ? 'selected' : ''); ?>>Custom</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label for="date_from" class="form-label fw-bold text-dark">Tanggal Dari</label>
                                <input type="date" name="date_from" id="date_from" class="form-control" 
                                       value="<?php echo e(request('date_from')); ?>">
                            </div>
                            <div class="col-md-2">
                                <label for="date_to" class="form-label fw-bold text-dark">Tanggal Sampai</label>
                                <input type="date" name="date_to" id="date_to" class="form-control" 
                                       value="<?php echo e(request('date_to')); ?>">
                            </div>
                            <div class="col-md-6 d-flex align-items-end">
                                <button type="submit" class="btn btn-primary me-2">
                                    <i class="fas fa-search me-1"></i>Filter
                                </button>
                                <a href="<?php echo e(route('admin.bookings.index')); ?>" class="btn btn-outline-secondary">
                                    <i class="fas fa-times me-1"></i>Reset
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Bookings Table -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header border-0 py-4" style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-bold text-dark">
                            <i class="fas fa-list me-3 text-primary"></i>Daftar Booking
                        </h5>
                        <div class="text-muted">
                            <small>Total: <?php echo e($bookings->total() ?? 0); ?> booking</small>
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="px-4 py-3 text-dark fw-bold border-0">
                                        <i class="fas fa-user text-primary me-2"></i>Customer
                                    </th>
                                    <th class="px-4 py-3 text-dark fw-bold border-0">
                                        <i class="fas fa-car text-primary me-2"></i>Kendaraan
                                    </th>
                                    <th class="px-4 py-3 text-dark fw-bold border-0">
                                        <i class="fas fa-calendar text-primary me-2"></i>Tanggal Jemput
                                    </th>
                                    <th class="px-4 py-3 text-dark fw-bold border-0">
                                        <i class="fas fa-map-marker-alt text-primary me-2"></i>Lokasi
                                    </th>
                                    <th class="px-4 py-3 text-dark fw-bold border-0">
                                        <i class="fas fa-tag text-primary me-2"></i>Paket
                                    </th>
                                    <th class="px-4 py-3 text-dark fw-bold border-0">
                                        <i class="fas fa-dollar-sign text-primary me-2"></i>Total
                                    </th>
                                    <th class="px-4 py-3 text-dark fw-bold border-0">
                                        <i class="fas fa-info-circle text-primary me-2"></i>Status
                                    </th>
                                    <th class="px-4 py-3 text-dark fw-bold border-0">
                                        <i class="fas fa-cogs text-primary me-2"></i>Aksi
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $bookings ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $booking): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr class="border-bottom" data-booking-id="<?php echo e($booking->id); ?>" data-pickup-date="<?php echo e($booking->pickup_date); ?>" data-duration-hours="<?php echo e($booking->duration_hours); ?>">
                                    <!-- Customer Info -->
                                    <td class="px-4 py-3">
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary bg-opacity-10 rounded-circle me-3 p-2">
                                                <i class="fas fa-user text-primary"></i>
                                            </div>
                                            <div>
                                                <div class="fw-bold text-dark"><?php echo e($booking->customer_name); ?></div>
                                                <small class="text-muted"><?php echo e($booking->customer_phone); ?></small>
                                                <?php if($booking->order_id): ?>
                                                    <br><small class="text-primary"><?php echo e($booking->order_id); ?></small>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </td>

                                    <!-- Vehicle Info -->
                                    <td class="px-4 py-3">
                                        <div class="d-flex align-items-center">
                                            <?php if($booking->car && $booking->car->image): ?>
                                                <img src="<?php echo e(asset('storage/' . $booking->car->image)); ?>" 
                                                     alt="<?php echo e($booking->car->brand); ?>" 
                                                     class="rounded me-3" 
                                                     style="width: 50px; height: 35px; object-fit: cover;">
                                            <?php else: ?>
                                                <div class="bg-secondary bg-opacity-10 rounded me-3 p-2">
                                                    <i class="fas fa-car text-secondary"></i>
                                                </div>
                                            <?php endif; ?>
                                            <div>
                                                <div class="fw-bold text-dark">
                                                    <?php echo e($booking->car ? $booking->car->brand . ' ' . $booking->car->model : 'N/A'); ?>

                                                </div>
                                                <?php if($booking->driver): ?>
                                                    <small class="text-success">
                                                        <i class="fas fa-user me-1"></i><?php echo e($booking->driver->name); ?>

                                                    </small>
                                                <?php else: ?>
                                                    <small class="text-warning">
                                                        <i class="fas fa-clock me-1"></i>Belum Ditugaskan
                                                    </small>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </td>

                                    <!-- Pickup Date -->
                                    <td class="px-4 py-3">
                                        <div class="fw-bold text-dark"><?php echo e(\Carbon\Carbon::parse($booking->pickup_date)->format('d M Y')); ?></div>
                                        <small class="text-muted"><?php echo e($booking->pickup_time); ?></small>
                                    </td>

                                    <!-- Pickup Location -->
                                    <td class="px-4 py-3">
                                        <div class="text-dark"><?php echo e(Str::limit($booking->pickup_location, 30)); ?></div>
                                    </td>

                                    <!-- Package -->
                                    <td class="px-4 py-3">
                                        <?php
                                            $packageType = '';
                                            if ($booking->duration_hours == 24) {
                                                $packageType = 'Per Hari';
                                            } elseif ($booking->duration_hours == 168) {
                                                $packageType = 'Per Minggu';
                                            } elseif ($booking->duration_hours == 720) {
                                                $packageType = 'Per Bulan';
                                            } else {
                                                $packageType = $booking->duration_hours . ' Jam';
                                            }
                                        ?>
                                        <span class="badge bg-info bg-opacity-10 text-info border border-info">
                                            <?php echo e($packageType); ?>

                                        </span>
                                    </td>

                                    <!-- Total Price -->
                                    <td class="px-4 py-3">
                                        <div class="fw-bold text-success">Rp <?php echo e(number_format($booking->total_price, 0, ',', '.')); ?></div>
                                        <small class="text-muted"><?php echo e(ucfirst($booking->payment_method)); ?></small>
                                    </td>

                                    <!-- Status -->
                                    <td class="px-4 py-3">
                                        <?php if($booking->status === 'pending'): ?>
                                            <span class="badge bg-info bg-opacity-10 text-info border border-info">
                                                <i class="fas fa-clock me-1"></i>Pending
                                            </span>
                                        <?php elseif($booking->status === 'in_progress'): ?>
                                            <span class="badge bg-primary bg-opacity-10 text-primary border border-primary">
                                                <i class="fas fa-car-side me-1"></i>Berlangsung
                                            </span>
                                        <?php elseif($booking->status === 'completed'): ?>
                                            <span class="badge bg-success bg-opacity-10 text-success border border-success">
                                                <i class="fas fa-check-circle me-1"></i>Selesai
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary">
                                                <i class="fas fa-question-circle me-1"></i><?php echo e(ucfirst($booking->status)); ?>

                                            </span>
                                        <?php endif; ?>
                                    </td>

                                    <!-- Actions -->
                                    <td class="px-4 py-3">
                                        <div class="d-flex gap-1">
                                            <a href="<?php echo e(route('admin.bookings.show', $booking)); ?>" 
                                               class="btn btn-sm btn-outline-primary" 
                                               title="Lihat Detail">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="<?php echo e(route('admin.bookings.edit', $booking)); ?>" 
                                               class="btn btn-sm btn-outline-warning" 
                                               title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <?php if($booking->status === 'pending' || (!$booking->driver && $booking->status !== 'completed')): ?>
                                                <button type="button" 
                                                        class="btn btn-sm btn-outline-success" 
                                                        onclick="assignDriver(<?php echo e($booking->id); ?>)"
                                                        title="Tugaskan Driver">
                                                    <i class="fas fa-user-plus"></i>
                                                </button>
                                            <?php elseif($booking->status === 'in_progress'): ?>
                                                <form action="<?php echo e(route('admin.bookings.complete', $booking)); ?>" 
                                                      method="POST" 
                                                      style="display: inline;"
                                                      onsubmit="return confirm('Konfirmasi booking selesai?')">
                                                    <?php echo csrf_field(); ?>
                                                    <button type="submit" 
                                                            class="btn btn-sm btn-outline-success" 
                                                            title="Selesai">
                                                        <i class="fas fa-check"></i>
                                                    </button>
                                                </form>
                                            <?php endif; ?>
                                            <form action="<?php echo e(route('admin.bookings.destroy', $booking)); ?>" 
                                                  method="POST" 
                                                  style="display: inline;"
                                                  onsubmit="return confirm('Apakah Anda yakin ingin menghapus booking ini?')">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('DELETE'); ?>
                                                <button type="submit" 
                                                        class="btn btn-sm btn-outline-danger" 
                                                        title="Hapus">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="8" class="text-center py-5">
                                        <div class="text-muted">
                                            <i class="fas fa-calendar-times fa-3x mb-3"></i>
                                            <h5>Tidak ada booking ditemukan</h5>
                                            <p>Belum ada data booking yang tersedia.</p>
                                        </div>
                                    </td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <!-- Pagination -->
                <?php if(isset($bookings) && $bookings->hasPages()): ?>
                <div class="card-footer border-0 py-4" style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="text-muted">
                            <small class="fw-bold">
                                <i class="fas fa-info-circle me-1"></i>
                                Menampilkan <?php echo e($bookings->firstItem()); ?> - <?php echo e($bookings->lastItem()); ?> dari <?php echo e($bookings->total()); ?> booking
                            </small>
                        </div>
                        <div class="pagination-wrapper">
                            <?php echo e($bookings->links('pagination::bootstrap-4')); ?>

                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Assign Driver Modal -->
<div class="modal fade" id="assignDriverModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tugaskan Driver</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="assignDriverForm" method="POST">
                    <?php echo csrf_field(); ?>
                    <div class="mb-3">
                        <label for="driver_id" class="form-label">Pilih Driver</label>
                        <select name="driver_id" id="driver_id" class="form-select" required>
                            <option value="">Pilih Driver</option>
                            <?php if(isset($drivers)): ?>
                                <?php $__currentLoopData = $drivers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $driver): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($driver->id); ?>" data-driver-id="<?php echo e($driver->id); ?>">
                                        <?php echo e($driver->name); ?> - <?php echo e($driver->phone); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <?php endif; ?>
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" form="assignDriverForm" class="btn btn-primary">Tugaskan</button>
            </div>
        </div>
    </div>
</div>

<script>
function updateDateInputs() {
    const filter = document.getElementById('date_filter').value;
    const dateFrom = document.getElementById('date_from');
    const dateTo = document.getElementById('date_to');
    
    const today = new Date();
    const startOfWeek = new Date(today.setDate(today.getDate() - today.getDay()));
    const endOfWeek = new Date(today.setDate(today.getDate() - today.getDay() + 6));
    const startOfMonth = new Date(today.getFullYear(), today.getMonth(), 1);
    const endOfMonth = new Date(today.getFullYear(), today.getMonth() + 1, 0);
    
    switch(filter) {
        case 'today':
            dateFrom.value = today.toISOString().split('T')[0];
            dateTo.value = today.toISOString().split('T')[0];
            break;
        case 'week':
            dateFrom.value = startOfWeek.toISOString().split('T')[0];
            dateTo.value = endOfWeek.toISOString().split('T')[0];
            break;
        case 'month':
            dateFrom.value = startOfMonth.toISOString().split('T')[0];
            dateTo.value = endOfMonth.toISOString().split('T')[0];
            break;
        case 'custom':
            dateFrom.value = '';
            dateTo.value = '';
            break;
        default:
            dateFrom.value = '';
            dateTo.value = '';
    }
}

// Auto-complete bookings every 5 minutes
setInterval(function() {
    fetch('/admin/bookings/auto-complete', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success && data.completed_count > 0) {
            console.log(data.message);
            // Optionally show notification
        }
    })
    .catch(error => console.error('Error:', error));
}, 300000); // 5 minutes
</script>

<?php $__env->startPush('scripts'); ?>
<script>
function assignDriver(bookingId) {
    const form = document.getElementById('assignDriverForm');
    form.action = `/admin/bookings/${bookingId}/assign-driver`;
    form.method = 'POST'; // Ensure method is POST
    console.log('Form action:', form.action);
    console.log('Form method:', form.method);
    
    // Get booking data for conflict checking
    const bookingRow = document.querySelector(`[data-booking-id="${bookingId}"]`);
    if (bookingRow) {
        const pickupDate = bookingRow.dataset.pickupDate;
        const durationHours = bookingRow.dataset.durationHours;
        
        console.log('Booking data:', { pickupDate, durationHours });
        
        // Filter drivers based on time conflicts
        filterAvailableDrivers(bookingId, pickupDate, durationHours);
    }
    
    new bootstrap.Modal(document.getElementById('assignDriverModal')).show();
}

function filterAvailableDrivers(bookingId, pickupDate, durationHours) {
    const driverSelect = document.getElementById('driver_id');
    const options = driverSelect.querySelectorAll('option[data-driver-id]');
    
    // Reset all options
    options.forEach(option => {
        option.style.display = 'block';
        option.disabled = false;
    });
    
    // Check each driver for conflicts
    options.forEach(option => {
        const driverId = option.dataset.driverId;
        if (driverId) {
            // Make AJAX call to check conflicts
            fetch(`/admin/bookings/${bookingId}/check-driver-conflicts`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    driver_id: driverId,
                    pickup_date: pickupDate,
                    duration_hours: durationHours
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.has_conflicts) {
                    option.style.display = 'none';
                    option.disabled = true;
                    console.log(`Driver ${driverId} has conflicts`);
                } else {
                    console.log(`Driver ${driverId} is available`);
                }
            })
            .catch(error => {
                console.error('Error checking driver conflicts:', error);
            });
        }
    });
}

// Ensure form method stays POST
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('assignDriverForm');
    if (form) {
        form.method = 'POST';
        console.log('Form method set to POST on load');
        
        // Add event listener for form submission
        form.addEventListener('submit', function(e) {
            console.log('Form submitting with method:', form.method);
            console.log('Form action:', form.action);
            if (form.method !== 'POST') {
                console.error('Form method is not POST!');
                e.preventDefault();
                form.method = 'POST';
                form.submit();
            }
        });
    }
});
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
<style>
/* Custom Pagination Styles */
.pagination-wrapper .pagination {
    margin: 0;
}

.pagination-wrapper .pagination .page-link {
    color: #667eea;
    border: 1px solid #dee2e6;
    padding: 0.5rem 0.75rem;
    margin: 0 2px;
    border-radius: 8px;
    font-weight: 500;
    transition: all 0.3s ease;
}

.pagination-wrapper .pagination .page-link:hover {
    color: #fff;
    background-color: #667eea;
    border-color: #667eea;
    transform: translateY(-1px);
    box-shadow: 0 4px 8px rgba(102, 126, 234, 0.3);
}

.pagination-wrapper .pagination .page-item.active .page-link {
    background-color: #667eea;
    border-color: #667eea;
    color: #fff;
    box-shadow: 0 4px 8px rgba(102, 126, 234, 0.3);
}

.pagination-wrapper .pagination .page-item.disabled .page-link {
    color: #6c757d;
    background-color: #fff;
    border-color: #dee2e6;
    opacity: 0.6;
}

.pagination-wrapper .pagination .page-item.disabled .page-link:hover {
    transform: none;
    box-shadow: none;
}

/* Responsive pagination */
@media (max-width: 768px) {
    .pagination-wrapper .pagination .page-link {
        padding: 0.375rem 0.5rem;
        font-size: 0.875rem;
    }
}
</style>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\PROJECT KKN\laravel-travel\resources\views/admin/bookings/index.blade.php ENDPATH**/ ?>