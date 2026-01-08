<?php $__env->startSection('title', 'Management Keuangan'); ?>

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
                                <i class="fas fa-chart-line text-primary me-3"></i>
                Management Keuangan
            </h1>
                            <p class="text-muted mb-0 fs-6">Monitor pendapatan dan kelola pembayaran dari booking</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
                            <a href="<?php echo e(route('admin.bookings.index')); ?>" class="btn btn-info btn-lg px-4">
                                <i class="fas fa-calendar-check me-2"></i>Lihat Bookings
                            </a>
                            <a href="<?php echo e(route('admin.finance.export')); ?>" class="btn btn-success btn-lg px-4">
                                <i class="fas fa-download me-2"></i>Export CSV
                            </a>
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
                            <div class="small fw-bold text-primary text-uppercase mb-1">Total Pendapatan</div>
                            <div class="h4 mb-0 fw-bold text-dark">Rp <?php echo e(number_format($stats['total_revenue'] ?? 0, 0, ',', '.')); ?></div>
                        </div>
                        <div class="flex-shrink-0">
                            <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                <i class="fas fa-dollar-sign text-primary"></i>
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
                            <div class="small fw-bold text-success text-uppercase mb-1">Pendapatan Bulan Ini</div>
                            <div class="h4 mb-0 fw-bold text-dark">Rp <?php echo e(number_format($stats['monthly_revenue'] ?? 0, 0, ',', '.')); ?></div>
                        </div>
                        <div class="flex-shrink-0">
                            <div class="bg-success bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                <i class="fas fa-chart-bar text-success"></i>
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
                            <div class="small fw-bold text-info text-uppercase mb-1">Pendapatan Hari Ini</div>
                            <div class="h4 mb-0 fw-bold text-dark">Rp <?php echo e(number_format($stats['today_revenue'] ?? 0, 0, ',', '.')); ?></div>
                        </div>
                        <div class="flex-shrink-0">
                            <div class="bg-info bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                <i class="fas fa-calendar-day text-info"></i>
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
                            <div class="small fw-bold text-warning text-uppercase mb-1">Total Booking</div>
                            <div class="h4 mb-0 fw-bold text-dark"><?php echo e($stats['total_bookings'] ?? 0); ?></div>
                        </div>
                        <div class="flex-shrink-0">
                            <div class="bg-warning bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                <i class="fas fa-calendar-alt text-warning"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Chart Filter Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header border-0 py-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <h5 class="mb-0 fw-bold text-white">
                        <i class="fas fa-filter me-3 text-warning"></i>Filter Grafik & Real-time Updates
                    </h5>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label for="chartType" class="form-label fw-bold text-dark">Jenis Grafik</label>
                            <select name="chartType" id="chartType" class="form-select">
                                <option value="monthly">Pendapatan Bulanan</option>
                                <option value="weekly">Pendapatan Mingguan</option>
                                <option value="daily">Pendapatan Harian</option>
                                <option value="payment_method">Metode Pembayaran</option>
                                <option value="status">Status Booking</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="dateRange" class="form-label fw-bold text-dark">Rentang Waktu</label>
                            <select name="dateRange" id="dateRange" class="form-select">
                                <option value="12">12 Bulan Terakhir</option>
                                <option value="6">6 Bulan Terakhir</option>
                                <option value="3">3 Bulan Terakhir</option>
                                <option value="30">30 Hari Terakhir</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="autoRefresh" class="form-label fw-bold text-dark">Auto Refresh</label>
                            <select name="autoRefresh" id="autoRefresh" class="form-select">
                                <option value="0">Tidak Ada</option>
                                <option value="30">30 Detik</option>
                                <option value="60">1 Menit</option>
                                <option value="300">5 Menit</option>
                            </select>
                        </div>
                        <div class="col-md-3 d-flex align-items-end">
                            <button type="button" id="refreshCharts" class="btn btn-primary me-2">
                                <i class="fas fa-sync-alt me-1"></i>Refresh
                            </button>
                            <button type="button" id="exportCharts" class="btn btn-success">
                                <i class="fas fa-download me-1"></i>Export
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="row mb-4">
        <!-- Main Chart -->
        <div class="col-xl-8 col-lg-7 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header border-0 py-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <h5 class="mb-0 fw-bold text-white">
                        <i class="fas fa-chart-line me-3 text-warning"></i><span id="mainChartTitle">Pendapatan Per Bulan</span>
                    </h5>
                </div>
                <div class="card-body p-4">
                    <canvas id="mainChart" height="100"></canvas>
                </div>
            </div>
        </div>

        <!-- Payment Method Chart -->
        <div class="col-xl-4 col-lg-5 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header border-0 py-4" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                    <h5 class="mb-0 fw-bold text-white">
                        <i class="fas fa-chart-pie me-3 text-warning"></i>Pendapatan per Metode Pembayaran
                    </h5>
                </div>
                <div class="card-body p-4">
                    <canvas id="paymentMethodChart" height="200"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Daily Revenue Chart -->
    <div class="row mb-4">
        <div class="col-12">
    <div class="card border-0 shadow-sm">
                <div class="card-header border-0 py-4" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                    <h5 class="mb-0 fw-bold text-white">
                        <i class="fas fa-chart-area me-3 text-warning"></i>Pendapatan Harian (30 Hari Terakhir)
                    </h5>
                </div>
                <div class="card-body p-4">
                    <canvas id="dailyRevenueChart" height="80"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Payments Table -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header border-0 py-4" style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-bold text-dark">
                            <i class="fas fa-list me-3 text-primary"></i>Daftar Pembayaran Terbaru
                        </h5>
                        <div class="text-muted">
                            <small>Total: <?php echo e($bookings->count() ?? 0); ?> pembayaran</small>
                        </div>
                    </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                                    <th class="px-4 py-3 text-dark fw-bold border-0">
                                        <i class="fas fa-calendar text-primary me-2"></i>Tanggal
                                    </th>
                                    <th class="px-4 py-3 text-dark fw-bold border-0">
                                        <i class="fas fa-user text-primary me-2"></i>Customer
                                    </th>
                                    <th class="px-4 py-3 text-dark fw-bold border-0">
                                        <i class="fas fa-car text-primary me-2"></i>Kendaraan
                                    </th>
                                    <th class="px-4 py-3 text-dark fw-bold border-0">
                                        <i class="fas fa-tag text-primary me-2"></i>Paket
                                    </th>
                                    <th class="px-4 py-3 text-dark fw-bold border-0">
                                        <i class="fas fa-dollar-sign text-primary me-2"></i>Total
                                    </th>
                                    <th class="px-4 py-3 text-dark fw-bold border-0">
                                        <i class="fas fa-credit-card text-primary me-2"></i>Metode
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
                                <tr class="border-bottom">
                                    <!-- Date -->
                                    <td class="px-4 py-3">
                                        <div class="fw-bold text-dark"><?php echo e($booking->created_at->format('d M Y')); ?></div>
                                        <small class="text-muted"><?php echo e($booking->created_at->format('H:i')); ?></small>
                                    </td>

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
                            </td>

                                    <!-- Payment Method -->
                                    <td class="px-4 py-3">
                                        <span class="badge bg-primary bg-opacity-10 text-primary border border-primary">
                                    <?php echo e(ucfirst($booking->payment_method)); ?>

                                </span>
                            </td>

                                    <!-- Status -->
                                    <td class="px-4 py-3">
                                        <?php if($booking->status === 'in_progress'): ?>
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
                                            <a href="<?php echo e(route('admin.bookings.show', $booking->id)); ?>" 
                                               class="btn btn-sm btn-outline-primary" 
                                               title="Lihat Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                            <a href="<?php echo e(route('admin.bookings.edit', $booking->id)); ?>" 
                                               class="btn btn-sm btn-outline-warning" 
                                               title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="8" class="text-center py-5">
                                        <div class="text-muted">
                                            <i class="fas fa-chart-line fa-3x mb-3"></i>
                                            <h5>Tidak ada data pembayaran ditemukan</h5>
                                            <p>Belum ada data pembayaran yang tersedia.</p>
                                </div>
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Chart colors
    const colors = {
        primary: '#667eea',
        success: '#28a745',
        info: '#17a2b8',
        warning: '#ffc107',
        danger: '#dc3545',
        secondary: '#6c757d'
    };

    // Global chart variables
    let mainChart = null;
    let paymentMethodChart = null;
    let dailyChart = null;
    let autoRefreshInterval = null;

    // Initialize charts
    initializeCharts();

    // Chart type change handler
    document.getElementById('chartType').addEventListener('change', function() {
        updateMainChart();
    });

    // Auto refresh handler
    document.getElementById('autoRefresh').addEventListener('change', function() {
        const interval = parseInt(this.value);
        if (autoRefreshInterval) {
            clearInterval(autoRefreshInterval);
        }
        if (interval > 0) {
            autoRefreshInterval = setInterval(updateAllCharts, interval * 1000);
        }
    });

    // Refresh button handler
    document.getElementById('refreshCharts').addEventListener('click', function() {
        updateAllCharts();
    });

    // Export button handler
    document.getElementById('exportCharts').addEventListener('click', function() {
        exportCharts();
    });

    function initializeCharts() {
        // Initialize main chart
        const mainCtx = document.getElementById('mainChart').getContext('2d');
        mainChart = new Chart(mainCtx, {
    type: 'line',
    data: {
                labels: <?php echo json_encode($stats['monthly_chart_labels'] ?? [], 15, 512) ?>,
        datasets: [{
                    label: 'Pendapatan (Rp)',
                    data: <?php echo json_encode($stats['monthly_chart_data'] ?? [], 15, 512) ?>,
                    borderColor: colors.primary,
                    backgroundColor: colors.primary + '20',
                    borderWidth: 3,
                    fill: true,
            tension: 0.4,
                    pointBackgroundColor: colors.primary,
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 6,
                    pointHoverRadius: 8
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: false
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return 'Pendapatan: Rp ' + context.parsed.y.toLocaleString('id-ID');
                            }
                        }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: function(value) {
                                return 'Rp ' + value.toLocaleString('id-ID');
                            }
                        },
                        grid: {
                            color: 'rgba(0,0,0,0.1)'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
            }
        }
    }
});

        // Initialize payment method chart
        const paymentMethodCtx = document.getElementById('paymentMethodChart').getContext('2d');
        paymentMethodChart = new Chart(paymentMethodCtx, {
    type: 'doughnut',
    data: {
                labels: <?php echo json_encode($stats['payment_method_chart_labels'] ?? [], 15, 512) ?>,
        datasets: [{
                    data: <?php echo json_encode($stats['payment_method_chart_data'] ?? [], 15, 512) ?>,
            backgroundColor: [
                        colors.primary,
                        colors.success,
                        colors.info,
                        colors.warning,
                        colors.danger
                    ],
                    borderWidth: 2,
                    borderColor: '#fff'
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                        position: 'bottom',
                        labels: {
                            padding: 20,
                            usePointStyle: true
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const percentage = ((context.parsed / total) * 100).toFixed(1);
                                return context.label + ': Rp ' + context.parsed.toLocaleString('id-ID') + ' (' + percentage + '%)';
                            }
                        }
            }
        }
    }
});

        // Initialize daily revenue chart
        const dailyCtx = document.getElementById('dailyRevenueChart').getContext('2d');
        dailyChart = new Chart(dailyCtx, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode($stats['daily_chart_labels'] ?? [], 15, 512) ?>,
                datasets: [{
                    label: 'Pendapatan Harian',
                    data: <?php echo json_encode($stats['daily_chart_data'] ?? [], 15, 512) ?>,
                    backgroundColor: colors.info + '80',
                    borderColor: colors.info,
                    borderWidth: 1,
                    borderRadius: 4,
                    borderSkipped: false
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return 'Pendapatan: Rp ' + context.parsed.y.toLocaleString('id-ID');
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return 'Rp ' + value.toLocaleString('id-ID');
                            }
                        },
                        grid: {
                            color: 'rgba(0,0,0,0.1)'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            maxTicksLimit: 10
                        }
                    }
                }
            }
        });
    }

    function updateMainChart() {
        const chartType = document.getElementById('chartType').value;
        const chartTitles = {
            'monthly': 'Pendapatan Per Bulan',
            'weekly': 'Pendapatan Per Minggu',
            'daily': 'Pendapatan Per Hari',
            'payment_method': 'Metode Pembayaran',
            'status': 'Status Booking'
        };

        document.getElementById('mainChartTitle').textContent = chartTitles[chartType];

        fetch(`<?php echo e(route('admin.finance.chart-data')); ?>?type=${chartType}`)
            .then(response => response.json())
            .then(data => {
                if (data.error) {
                    console.error('Error fetching chart data:', data.error);
                    return;
                }

                // Update chart type based on data
                let chartTypeConfig = 'line';
                if (chartType === 'payment_method' || chartType === 'status') {
                    chartTypeConfig = 'doughnut';
                } else if (chartType === 'daily') {
                    chartTypeConfig = 'bar';
                }

                // Destroy existing chart
                mainChart.destroy();

                // Create new chart
                const mainCtx = document.getElementById('mainChart').getContext('2d');
                const chartConfig = getChartConfig(chartTypeConfig, data, chartType);
                mainChart = new Chart(mainCtx, chartConfig);
            })
            .catch(error => {
                console.error('Error updating chart:', error);
            });
    }

    function updateAllCharts() {
        updateMainChart();
        updatePaymentMethodChart();
        updateDailyChart();
    }

    function updatePaymentMethodChart() {
        fetch(`<?php echo e(route('admin.finance.chart-data')); ?>?type=payment_method`)
            .then(response => response.json())
            .then(data => {
                if (data.error) {
                    console.error('Error fetching payment method data:', data.error);
                    return;
                }

                paymentMethodChart.data.labels = data.labels;
                paymentMethodChart.data.datasets[0].data = data.data;
                paymentMethodChart.update();
            })
            .catch(error => {
                console.error('Error updating payment method chart:', error);
            });
    }

    function updateDailyChart() {
        fetch(`<?php echo e(route('admin.finance.chart-data')); ?>?type=daily`)
        .then(response => response.json())
        .then(data => {
                if (data.error) {
                    console.error('Error fetching daily data:', data.error);
                    return;
                }

                dailyChart.data.labels = data.labels;
                dailyChart.data.datasets[0].data = data.data;
                dailyChart.update();
        })
        .catch(error => {
                console.error('Error updating daily chart:', error);
            });
    }

    function getChartConfig(type, data, chartType) {
        const baseConfig = {
            type: type,
            data: {
                labels: data.labels,
                datasets: []
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: type === 'doughnut'
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                if (type === 'doughnut') {
                                    const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                    const percentage = ((context.parsed / total) * 100).toFixed(1);
                                    return context.label + ': Rp ' + context.parsed.toLocaleString('id-ID') + ' (' + percentage + '%)';
                                } else {
                                    return 'Pendapatan: Rp ' + context.parsed.y.toLocaleString('id-ID');
                                }
                            }
                        }
                    }
                }
            }
        };

        if (type === 'line') {
            baseConfig.data.datasets = [{
                label: 'Pendapatan (Rp)',
                data: data.data,
                borderColor: colors.primary,
                backgroundColor: colors.primary + '20',
                borderWidth: 3,
                fill: true,
                tension: 0.4,
                pointBackgroundColor: colors.primary,
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointRadius: 6,
                pointHoverRadius: 8
            }];
            baseConfig.options.scales = {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'Rp ' + value.toLocaleString('id-ID');
                        }
                    },
                    grid: {
                        color: 'rgba(0,0,0,0.1)'
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            };
        } else if (type === 'bar') {
            baseConfig.data.datasets = [{
                label: 'Pendapatan Harian',
                data: data.data,
                backgroundColor: colors.info + '80',
                borderColor: colors.info,
                borderWidth: 1,
                borderRadius: 4,
                borderSkipped: false
            }];
            baseConfig.options.scales = {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'Rp ' + value.toLocaleString('id-ID');
                        }
                    },
                    grid: {
                        color: 'rgba(0,0,0,0.1)'
                    }
                },
                x: {
                    grid: {
                        display: false
                    },
                    ticks: {
                        maxTicksLimit: 10
                    }
                }
            };
        } else if (type === 'doughnut') {
            baseConfig.data.datasets = [{
                data: data.data,
                backgroundColor: [
                    colors.primary,
                    colors.success,
                    colors.info,
                    colors.warning,
                    colors.danger
                ],
                borderWidth: 2,
                borderColor: '#fff'
            }];
            baseConfig.options.plugins.legend = {
                position: 'bottom',
                labels: {
                    padding: 20,
                    usePointStyle: true
                }
            };
        }

        return baseConfig;
    }

    function exportCharts() {
        // Export main chart as image
        const mainChartCanvas = document.getElementById('mainChart');
        const mainChartLink = document.createElement('a');
        mainChartLink.download = 'main_chart.png';
        mainChartLink.href = mainChartCanvas.toDataURL();
        mainChartLink.click();

        // Export payment method chart as image
        const paymentChartCanvas = document.getElementById('paymentMethodChart');
        const paymentChartLink = document.createElement('a');
        paymentChartLink.download = 'payment_method_chart.png';
        paymentChartLink.href = paymentChartCanvas.toDataURL();
        paymentChartLink.click();

        // Export daily chart as image
        const dailyChartCanvas = document.getElementById('dailyRevenueChart');
        const dailyChartLink = document.createElement('a');
        dailyChartLink.download = 'daily_revenue_chart.png';
        dailyChartLink.href = dailyChartCanvas.toDataURL();
        dailyChartLink.click();
    }

    // Initialize auto refresh if set
    const autoRefreshValue = document.getElementById('autoRefresh').value;
    if (autoRefreshValue > 0) {
        autoRefreshInterval = setInterval(updateAllCharts, autoRefreshValue * 1000);
    }
});
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\PROJECT KKN\laravel-travel\resources\views/admin/finance/index.blade.php ENDPATH**/ ?>