<?php
    use Illuminate\Support\Facades\Storage;
?>

<?php $__env->startSection('title', 'Driver Dashboard'); ?>

<?php $__env->startSection('content'); ?>
<div class="driver-dashboard">
    <!-- Welcome Header -->
    <div class="welcome-header">
        <div class="welcome-content">
            <div class="welcome-text">
                <h1 class="welcome-title">
                    <span class="greeting-time"></span>, <?php echo e($driver->name); ?>! 👋
            </h1>
                <p class="welcome-subtitle">Siap melayani customer hari ini</p>
        </div>
            <div class="welcome-actions">
                <div class="time-widget">
                    <i class="fas fa-clock"></i>
                    <span id="currentTime"></span>
                </div>
                <button class="refresh-btn" onclick="refreshDashboard()">
                    <i class="fas fa-sync-alt"></i>
            </button>
        </div>
    </div>
        </div>

    <!-- Stats Overview -->
    <div class="stats-grid">
        <div class="stat-card stat-total">
            <div class="stat-icon">
                <i class="fas fa-clipboard-list"></i>
        </div>
            <div class="stat-content">
                <div class="stat-label">Total Booking</div>
                <div class="stat-value"><?php echo e($stats['total_bookings'] ?? 0); ?></div>
                <div class="stat-trend positive">
                    <i class="fas fa-arrow-up"></i>
                    <span>Sepanjang waktu</span>
                        </div>
                            </div>
                        </div>

        <div class="stat-card stat-active">
            <div class="stat-icon">
                <i class="fas fa-car-side"></i>
                    </div>
            <div class="stat-content">
                <div class="stat-label">Sedang Berlangsung</div>
                <div class="stat-value"><?php echo e($stats['active_bookings'] ?? 0); ?></div>
                <div class="stat-trend warning">
                    <i class="fas fa-circle"></i>
                    <span>Aktif sekarang</span>
                </div>
            </div>
        </div>

        <div class="stat-card stat-completed">
            <div class="stat-icon">
                <i class="fas fa-check-double"></i>
                        </div>
            <div class="stat-content">
                <div class="stat-label">Selesai</div>
                <div class="stat-value"><?php echo e($stats['completed_bookings'] ?? 0); ?></div>
                <div class="stat-trend success">
                    <i class="fas fa-trophy"></i>
                    <span>Penugasan sukses</span>
                </div>
            </div>
        </div>

        <div class="stat-card stat-earnings">
            <div class="stat-icon">
                <i class="fas fa-wallet"></i>
                        </div>
            <div class="stat-content">
                <div class="stat-label">Pendapatan Hari Ini</div>
                <div class="stat-value">Rp <?php echo e(number_format($stats['today_earnings'] ?? 0, 0, ',', '.')); ?></div>
                <div class="stat-trend info">
                    <i class="fas fa-calendar-day"></i>
                    <span><?php echo e(\Carbon\Carbon::now()->format('d M Y')); ?></span>
                            </div>
                        </div>
                    </div>
                </div>

    <!-- Main Content Grid -->
    <div class="dashboard-grid">
        <!-- Active Bookings -->
        <div class="dashboard-card bookings-card">
            <div class="card-header-modern">
                <div class="header-content">
                    <h2 class="card-title-modern">
                        <i class="fas fa-tasks"></i>
                        Penugasan Aktif
                    </h2>
                    <span class="badge-count"><?php echo e(count($recentBookings ?? [])); ?></span>
            </div>
                <button class="btn-icon-modern" onclick="location.reload()">
                    <i class="fas fa-sync-alt"></i>
                </button>
        </div>

            <div class="card-body-modern">
                <?php if($recentBookings && count($recentBookings) > 0): ?>
                    <div class="bookings-list">
                        <?php $__currentLoopData = $recentBookings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $booking): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="booking-item">
                            <div class="booking-header">
                                <div class="booking-info">
                                    <div class="customer-avatar">
                                        <?php echo e(substr($booking['customer_name'] ?? 'C', 0, 1)); ?>

                        </div>
                                    <div class="customer-details">
                                        <div class="customer-name"><?php echo e($booking['customer_name'] ?? 'N/A'); ?></div>
                                        <div class="customer-phone">
                                            <i class="fas fa-phone"></i>
                                            <?php echo e($booking['customer_phone'] ?? 'N/A'); ?>

                            </div>
                        </div>
                    </div>
                                <div class="booking-status-badge status-<?php echo e($booking['status']); ?>">
                                    <?php if($booking['status'] === 'pending'): ?>
                                        <i class="fas fa-clock"></i> Pending
                                    <?php elseif($booking['status'] === 'confirmed'): ?>
                                        <i class="fas fa-check"></i> Confirmed
                                    <?php elseif($booking['status'] === 'in_progress'): ?>
                                        <i class="fas fa-car-side"></i> Berlangsung
                                    <?php elseif($booking['status'] === 'completed'): ?>
                                        <i class="fas fa-check-circle"></i> Selesai
                                    <?php else: ?>
                                        <i class="fas fa-info-circle"></i> <?php echo e(ucfirst($booking['status'])); ?>

                                    <?php endif; ?>
                </div>
            </div>

                            <div class="booking-details">
                                <div class="detail-row">
                                    <div class="detail-item">
                                        <i class="fas fa-car"></i>
                                        <span><?php echo e($booking['car']['brand'] ?? 'N/A'); ?> <?php echo e($booking['car']['model'] ?? ''); ?></span>
        </div>
                                    <div class="detail-item">
                                        <i class="fas fa-calendar-alt"></i>
                                        <span><?php echo e(\Carbon\Carbon::parse($booking['pickup_date'])->format('d M Y')); ?></span>
    </div>
                </div>
                                <div class="detail-row">
                                    <div class="detail-item">
                                        <i class="fas fa-clock"></i>
                                        <span><?php echo e($booking['pickup_time']); ?></span>
                    </div>
                                    <div class="detail-item">
                                        <i class="fas fa-map-marker-alt"></i>
                                        <span><?php echo e(\Illuminate\Support\Str::limit($booking['pickup_location'], 30)); ?></span>
                </div>
                                                    </div>
                            </div>

                            <div class="booking-actions">
                                <?php if($booking['status'] === 'confirmed'): ?>
                                    <button class="btn-action btn-start" onclick="updateBookingStatus(<?php echo e($booking['id']); ?>, 'in_progress')">
                                        <i class="fas fa-play"></i>
                                        Mulai Perjalanan
                                                    </button>
                                <?php elseif($booking['status'] === 'in_progress'): ?>
                                    <button class="btn-action btn-complete" onclick="updateBookingStatus(<?php echo e($booking['id']); ?>, 'completed')">
                                                        <i class="fas fa-check"></i>
                                        Selesaikan
                                                    </button>
                                                <?php endif; ?>
                                
                                <button class="btn-action btn-chat" onclick="window.open('https://wa.me/62<?php echo e(ltrim($booking['customer_phone'], '0')); ?>', '_blank')">
                                    <i class="fab fa-whatsapp"></i>
                                    Chat WA
                                </button>
                                
                                <button class="btn-action btn-details" onclick="showBookingDetails(<?php echo e($booking['id']); ?>)">
                                    <i class="fas fa-info-circle"></i>
                                    Detail
                                </button>
                                                </div>
                        </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                </div>
                <?php else: ?>
                    <div class="empty-state">
                        <div class="empty-icon">
                            <i class="fas fa-calendar-times"></i>
                                            </div>
                        <h3>Tidak Ada Penugasan</h3>
                        <p>Belum ada booking yang ditugaskan kepada Anda saat ini</p>
                                        </div>
                <?php endif; ?>
                                    </div>
                        </div>

        <!-- Driver Info Sidebar -->
        <div class="dashboard-sidebar">
            <!-- Driver Profile Card -->
            <div class="dashboard-card profile-card">
                <div class="profile-header">
                    <div class="profile-avatar">
                        <?php if($driver->image && Storage::disk('public')->exists($driver->image)): ?>
                            <img src="<?php echo e(asset('storage/' . $driver->image)); ?>" alt="<?php echo e($driver->name); ?>" class="avatar-image">
                        <?php else: ?>
                            <div class="avatar-placeholder">
                                <?php echo e(substr($driver->name, 0, 2)); ?>

                            </div>
                        <?php endif; ?>
                        <div class="status-indicator status-<?php echo e($driver->status); ?>"></div>
                    </div>
                    <div class="profile-info">
                        <h3 class="profile-name"><?php echo e($driver->name); ?></h3>
                        <p class="profile-role">
                            <i class="fas fa-id-badge"></i>
                            Driver Profesional
                        </p>
                                                    </div>
                                                </div>

                <div class="profile-stats">
                    <div class="profile-stat">
                        <div class="stat-icon-small">⭐</div>
                        <div class="stat-details">
                            <div class="stat-label-small">Rating</div>
                            <div class="stat-value-small"><?php echo e(number_format($driver->rating ?? 0, 1)); ?></div>
                                                    </div>
                                                    </div>
                    <div class="profile-stat">
                        <div class="stat-icon-small">🚗</div>
                        <div class="stat-details">
                            <div class="stat-label-small">Trip Completed</div>
                            <div class="stat-value-small"><?php echo e($stats['completed_bookings'] ?? 0); ?></div>
                                                </div>
                                                </div>
                                                </div>

                <div class="profile-actions">
                    <a href="<?php echo e(route('driver.profile')); ?>" class="btn-profile-action">
                        <i class="fas fa-user-edit"></i>
                        Edit Profil
                    </a>
                                                    </div>
                                                </div>

            <!-- Status Toggle Card -->
            <div class="dashboard-card status-card">
                <div class="status-header">
                    <h3 class="status-title">
                        <i class="fas fa-toggle-on"></i>
                        Status Ketersediaan
                    </h3>
                        </div>
                <div class="status-body">
                    <div class="status-toggle-container">
                        <div class="status-info">
                            <div class="status-label">Saya Sedang:</div>
                            <div class="status-current status-<?php echo e($driver->status); ?>">
                                <?php if($driver->status === 'available'): ?>
                                    <i class="fas fa-check-circle"></i> Siap Ditugaskan
                    <?php else: ?>
                                    <i class="fas fa-car-side"></i> Sedang Mengemudi
                    <?php endif; ?>
                </div>
            </div>
                        <label class="toggle-switch">
                            <input type="checkbox" 
                                   <?php echo e($driver->status === 'available' ? 'checked' : ''); ?>

                                   onchange="toggleDriverStatus(this.checked)">
                            <span class="toggle-slider"></span>
                        </label>
        </div>
                    <p class="status-description">
                        <i class="fas fa-info-circle"></i>
                        Nonaktifkan saat tidak tersedia untuk penugasan
                    </p>
                </div>
                        </div>
                        
            <!-- Earnings Card -->
            <div class="dashboard-card earnings-card">
                <div class="earnings-header">
                    <h3 class="earnings-title">
                        <i class="fas fa-chart-line"></i>
                        Pendapatan
                    </h3>
                        </div>
                <div class="earnings-body">
                    <div class="earnings-item">
                        <div class="earnings-label">
                            <i class="fas fa-calendar-day"></i>
                            Hari Ini
                        </div>
                        <div class="earnings-amount primary">
                            Rp <?php echo e(number_format($stats['today_earnings'] ?? 0, 0, ',', '.')); ?>

    </div>
                    </div>
                    <div class="earnings-divider"></div>
                    <div class="earnings-item">
                        <div class="earnings-label">
                            <i class="fas fa-calendar-week"></i>
                            Minggu Ini
                        </div>
                        <div class="earnings-amount success">
                            Rp <?php echo e(number_format($stats['weekly_earnings'] ?? 0, 0, ',', '.')); ?>

                        </div>
                    </div>
                    <div class="earnings-divider"></div>
                    <div class="earnings-item">
                        <div class="earnings-label">
                            <i class="fas fa-chart-bar"></i>
                            Total Pendapatan
                        </div>
                        <div class="earnings-amount info">
                            Rp <?php echo e(number_format($stats['total_earnings'] ?? 0, 0, ',', '.')); ?>

                        </div>
                </div>
                            </div>
                        </div>

            <!-- Quick Actions Card -->
            <div class="dashboard-card quick-actions-card">
                <div class="quick-actions-header">
                    <h3 class="quick-actions-title">
                        <i class="fas fa-bolt"></i>
                        Aksi Cepat
                    </h3>
                </div>
                <div class="quick-actions-body">
                    <a href="<?php echo e(route('driver.chat.index')); ?>" class="quick-action-btn chat">
                        <i class="fas fa-comments"></i>
                        <span>Chat Customer</span>
                        <?php if(($stats['unread_chats'] ?? 0) > 0): ?>
                            <span class="notification-badge"><?php echo e($stats['unread_chats']); ?></span>
                        <?php endif; ?>
                    </a>
                    <a href="<?php echo e(route('driver.profile')); ?>" class="quick-action-btn profile">
                        <i class="fas fa-user-edit"></i>
                        <span>Edit Profil</span>
                    </a>
                    <form action="<?php echo e(route('driver.logout')); ?>" method="POST" style="margin: 0;">
                            <?php echo csrf_field(); ?>
                        <button type="submit" class="quick-action-btn logout">
                            <i class="fas fa-sign-out-alt"></i>
                            <span>Logout</span>
                            </button>
                        </form>
                </div>
                    </div>
                            </div>
                        </div>

    <!-- Assigned Vehicles (if any) -->
    <?php if($assignedVehicles && count($assignedVehicles) > 0): ?>
    <div class="vehicles-section">
        <div class="section-header">
            <h2 class="section-title">
                <i class="fas fa-car"></i>
                Kendaraan Ditugaskan
            </h2>
                </div>
        <div class="vehicles-grid">
            <?php $__currentLoopData = $assignedVehicles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $vehicle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="vehicle-card">
                <div class="vehicle-image">
                    <img src="<?php echo e($vehicle['image']); ?>" alt="<?php echo e($vehicle['brand']); ?>">
                    <div class="vehicle-status-badge <?php echo e($vehicle['is_available'] ? 'available' : 'busy'); ?>">
                        <?php echo e($vehicle['is_available'] ? 'Tersedia' : 'Sedang Digunakan'); ?>

                            </div>
                        </div>
                <div class="vehicle-info">
                    <h3 class="vehicle-name"><?php echo e($vehicle['brand']); ?> <?php echo e($vehicle['model']); ?></h3>
                    <div class="vehicle-specs">
                        <span class="spec-item">
                            <i class="fas fa-tag"></i>
                            <?php echo e(strtoupper($vehicle['type'])); ?>

                        </span>
                        <span class="spec-item">
                            <i class="fas fa-users"></i>
                            <?php echo e($vehicle['seats']); ?> Kursi
                        </span>
                        </div>
                    <div class="vehicle-price">
                        <i class="fas fa-money-bill-wave"></i>
                        Rp <?php echo e(number_format($vehicle['price_per_day'] ?? 0, 0, ',', '.')); ?>/hari
                    </div>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
    <?php endif; ?>
</div>

<style>
/* Modern Driver Dashboard Styles */
:root {
    --primary: #667eea;
    --primary-dark: #5a67d8;
    --secondary: #764ba2;
    --success: #10b981;
    --warning: #f59e0b;
    --danger: #ef4444;
    --info: #0ea5e9;
    --dark: #1e293b;
    --light: #f8fafc;
    --gray: #64748b;
    --white: #ffffff;
}

.driver-dashboard {
    padding: 1.5rem;
    background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
    min-height: 100vh;
}

/* Welcome Header */
.welcome-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 20px;
    padding: 2rem;
    margin-bottom: 2rem;
    box-shadow: 0 10px 40px rgba(102, 126, 234, 0.3);
    position: relative;
    overflow: hidden;
}

.welcome-header::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -20%;
    width: 400px;
    height: 400px;
    background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
    border-radius: 50%;
}

.welcome-content {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 1.5rem;
    position: relative;
    z-index: 1;
}

.welcome-title {
    color: white;
    font-size: 2rem;
    font-weight: 800;
    margin-bottom: 0.5rem;
    text-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.welcome-subtitle {
    color: rgba(255,255,255,0.9);
    font-size: 1.1rem;
    margin: 0;
}

.welcome-actions {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.time-widget {
    background: rgba(255,255,255,0.2);
    backdrop-filter: blur(10px);
    padding: 0.75rem 1.5rem;
    border-radius: 50px;
    color: white;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 0.75rem;
    border: 1px solid rgba(255,255,255,0.3);
}

.refresh-btn {
    background: rgba(255,255,255,0.2);
    backdrop-filter: blur(10px);
    width: 45px;
    height: 45px;
    border-radius: 50%;
    border: 1px solid rgba(255,255,255,0.3);
    color: white;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
}

.refresh-btn:hover {
    background: rgba(255,255,255,0.3);
    transform: rotate(180deg);
}

/* Stats Grid */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 1.5rem;
    margin-bottom: 2rem;
}

.stat-card {
    background: white;
    border-radius: 16px;
    padding: 1.75rem;
    display: flex;
    align-items: center;
    gap: 1.25rem;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

.stat-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 4px;
    height: 100%;
    transition: width 0.3s ease;
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 30px rgba(0,0,0,0.12);
}

.stat-card:hover::before {
    width: 100%;
    opacity: 0.05;
}

.stat-total::before { background: var(--primary); }
.stat-active::before { background: var(--warning); }
.stat-completed::before { background: var(--success); }
.stat-earnings::before { background: var(--info); }

.stat-icon {
    width: 60px;
    height: 60px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.75rem;
    flex-shrink: 0;
}

.stat-total .stat-icon {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
}

.stat-active .stat-icon {
    background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
    color: white;
}

.stat-completed .stat-icon {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    color: white;
}

.stat-earnings .stat-icon {
    background: linear-gradient(135deg, #0ea5e9 0%, #0284c7 100%);
    color: white;
}

.stat-content {
    flex: 1;
}

.stat-label {
    color: var(--gray);
    font-size: 0.875rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 0.5rem;
}

.stat-value {
    color: var(--dark);
    font-size: 2rem;
    font-weight: 800;
    line-height: 1;
    margin-bottom: 0.5rem;
}

.stat-trend {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.8rem;
    font-weight: 600;
}

.stat-trend.positive { color: var(--success); }
.stat-trend.warning { color: var(--warning); }
.stat-trend.success { color: var(--success); }
.stat-trend.info { color: var(--info); }

/* Dashboard Grid */
.dashboard-grid {
    display: grid;
    grid-template-columns: 1fr 380px;
    gap: 2rem;
}

/* Modern Card */
.dashboard-card {
    background: white;
    border-radius: 20px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    overflow: hidden;
}

.card-header-modern {
    padding: 1.5rem 2rem;
    background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
    border-bottom: 1px solid #e2e8f0;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.header-content {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.card-title-modern {
    font-size: 1.25rem;
    font-weight: 700;
    color: var(--dark);
    margin: 0;
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.badge-count {
    background: var(--primary);
    color: white;
    padding: 0.25rem 0.75rem;
    border-radius: 50px;
    font-size: 0.875rem;
    font-weight: 700;
}

.btn-icon-modern {
    width: 38px;
    height: 38px;
    border-radius: 10px;
    border: none;
    background: var(--primary);
    color: white;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
}

.btn-icon-modern:hover {
    background: var(--primary-dark);
    transform: rotate(180deg);
}

.card-body-modern {
    padding: 2rem;
}

/* Bookings List */
.bookings-list {
    display: flex;
    flex-direction: column;
    gap: 1.25rem;
}

.booking-item {
    background: linear-gradient(135deg, #f8fafc 0%, #ffffff 100%);
    border: 2px solid #e2e8f0;
    border-radius: 16px;
    padding: 1.5rem;
    transition: all 0.3s ease;
}

.booking-item:hover {
    border-color: var(--primary);
    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.15);
    transform: translateY(-2px);
}

.booking-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1rem;
}

.booking-info {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.customer-avatar {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.25rem;
    font-weight: 700;
    flex-shrink: 0;
}

.customer-name {
    font-size: 1.1rem;
    font-weight: 700;
    color: var(--dark);
    margin-bottom: 0.25rem;
}

.customer-phone {
    color: var(--gray);
    font-size: 0.875rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.booking-status-badge {
    padding: 0.5rem 1rem;
    border-radius: 50px;
    font-size: 0.8rem;
    font-weight: 700;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.status-pending {
    background: #fef3c7;
    color: #92400e;
    border: 1px solid #fbbf24;
}

.status-confirmed {
    background: #dbeafe;
    color: #1e40af;
    border: 1px solid #60a5fa;
}

.status-in_progress {
    background: #ddd6fe;
    color: #5b21b6;
    border: 1px solid #a78bfa;
}

.status-completed {
    background: #d1fae5;
    color: #065f46;
    border: 1px solid #10b981;
}

.booking-details {
    margin: 1rem 0;
}

.detail-row {
    display: flex;
    gap: 2rem;
    margin-bottom: 0.75rem;
}

.detail-item {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: var(--gray);
    font-size: 0.875rem;
}

.detail-item i {
    color: var(--primary);
    width: 18px;
}

.detail-item span {
    font-weight: 600;
    color: var(--dark);
}

/* Booking Actions */
.booking-actions {
    display: flex;
    gap: 0.75rem;
    flex-wrap: wrap;
    padding-top: 1rem;
    border-top: 1px solid #e2e8f0;
}

.btn-action {
    flex: 1;
    min-width: 120px;
    padding: 0.75rem 1.25rem;
    border-radius: 10px;
    border: none;
    font-weight: 600;
    font-size: 0.875rem;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
}

.btn-start {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
}

.btn-start:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
}

.btn-complete {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    color: white;
}

.btn-complete:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(16, 185, 129, 0.3);
}

.btn-chat {
    background: linear-gradient(135deg, #25D366 0%, #128C7E 100%);
    color: white;
}

.btn-chat:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(37, 211, 102, 0.3);
}

.btn-details {
    background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
    color: var(--dark);
    border: 1px solid #cbd5e1;
}

.btn-details:hover {
    background: linear-gradient(135deg, #e2e8f0 0%, #cbd5e1 100%);
    transform: translateY(-2px);
}

/* Empty State */
.empty-state {
    text-align: center;
    padding: 4rem 2rem;
}

.empty-icon {
    width: 120px;
    height: 120px;
    margin: 0 auto 1.5rem;
    border-radius: 50%;
    background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
    display: flex;
    align-items: center;
    justify-content: center;
}

.empty-icon i {
    font-size: 3.5rem;
    color: var(--gray);
}

.empty-state h3 {
    color: var(--dark);
    font-weight: 700;
    margin-bottom: 0.5rem;
}

.empty-state p {
    color: var(--gray);
    font-size: 1rem;
}

/* Profile Card */
.profile-card {
    margin-bottom: 1.5rem;
}

.profile-header {
    padding: 2rem;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    text-align: center;
    position: relative;
}

.profile-avatar {
    width: 100px;
    height: 100px;
    margin: 0 auto 1rem;
    position: relative;
}

.profile-avatar img,
.profile-avatar .avatar-image,
.avatar-placeholder {
    width: 100%;
    height: 100%;
    border-radius: 50%;
    object-fit: cover;
    border: 4px solid white;
    box-shadow: 0 8px 20px rgba(0,0,0,0.2);
}

.profile-avatar .avatar-image {
    display: block;
}

.avatar-placeholder {
    background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
    font-weight: 700;
}

.status-indicator {
    position: absolute;
    bottom: 5px;
    right: 5px;
    width: 20px;
    height: 20px;
    border-radius: 50%;
    border: 3px solid white;
}

.status-indicator.status-available {
    background: var(--success);
    box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.3);
}

.status-indicator.status-busy {
    background: var(--warning);
    box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.3);
}

.profile-name {
    color: white;
    font-size: 1.5rem;
    font-weight: 700;
    margin-bottom: 0.5rem;
}

.profile-role {
    color: rgba(255,255,255,0.9);
    font-size: 0.875rem;
    margin: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
}

.profile-stats {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
    padding: 1.5rem;
    background: #f8fafc;
}

.profile-stat {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.stat-icon-small {
    font-size: 1.75rem;
}

.stat-label-small {
    color: var(--gray);
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
}

.stat-value-small {
    color: var(--dark);
    font-size: 1.25rem;
    font-weight: 700;
}

.profile-actions {
    padding: 1.5rem;
}

.btn-profile-action {
    width: 100%;
    padding: 0.875rem;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border-radius: 10px;
    border: none;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.75rem;
    text-decoration: none;
}

.btn-profile-action:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
    color: white;
}

/* Status Card */
.status-card {
    margin-bottom: 1.5rem;
}

.status-header,
.earnings-header,
.quick-actions-header {
    padding: 1.25rem 1.5rem;
    background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
    border-bottom: 1px solid #e2e8f0;
}

.status-title,
.earnings-title,
.quick-actions-title {
    font-size: 1.1rem;
    font-weight: 700;
    color: var(--dark);
    margin: 0;
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.status-body,
.earnings-body,
.quick-actions-body {
    padding: 1.5rem;
}

.status-toggle-container {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1rem;
}

.status-label {
    color: var(--gray);
    font-size: 0.875rem;
    font-weight: 600;
    margin-bottom: 0.5rem;
}

.status-current {
    font-size: 1.1rem;
    font-weight: 700;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.status-current.status-available {
    color: var(--success);
}

.status-current.status-busy {
    color: var(--warning);
}

/* Toggle Switch */
.toggle-switch {
    position: relative;
    display: inline-block;
    width: 60px;
    height: 32px;
}

.toggle-switch input {
    opacity: 0;
    width: 0;
    height: 0;
}

.toggle-slider {
    position: absolute;
    cursor: pointer;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: #cbd5e1;
    transition: 0.4s;
    border-radius: 50px;
}

.toggle-slider:before {
    position: absolute;
    content: "";
    height: 24px;
    width: 24px;
    left: 4px;
    bottom: 4px;
    background: white;
    transition: 0.4s;
    border-radius: 50%;
    box-shadow: 0 2px 5px rgba(0,0,0,0.2);
}

input:checked + .toggle-slider {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
}

input:checked + .toggle-slider:before {
    transform: translateX(28px);
}

.status-description {
    color: var(--gray);
    font-size: 0.8rem;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

/* Earnings Card */
.earnings-item {
    padding: 1rem 0;
}

.earnings-label {
    color: var(--gray);
    font-size: 0.875rem;
    font-weight: 600;
    margin-bottom: 0.5rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.earnings-amount {
    font-size: 1.5rem;
    font-weight: 800;
}

.earnings-amount.primary { color: var(--primary); }
.earnings-amount.success { color: var(--success); }
.earnings-amount.info { color: var(--info); }

.earnings-divider {
    height: 1px;
    background: #e2e8f0;
    margin: 0.5rem 0;
}

/* Quick Actions */
.quick-actions-body {
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
}

.quick-action-btn {
    padding: 1rem 1.25rem;
    border-radius: 10px;
    border: 2px solid #e2e8f0;
    background: white;
    color: var(--dark);
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 0.75rem;
    text-decoration: none;
    position: relative;
    width: 100%;
    justify-content: flex-start;
}

.quick-action-btn i {
    width: 20px;
    text-align: center;
}

.quick-action-btn:hover {
    transform: translateX(5px);
    border-color: var(--primary);
    background: linear-gradient(135deg, #f8fafc 0%, #ffffff 100%);
    color: var(--dark);
}

.quick-action-btn.chat:hover {
    border-color: #25D366;
}

.quick-action-btn.profile:hover {
    border-color: var(--warning);
}

.quick-action-btn.logout {
    border-color: #fecaca;
    color: var(--danger);
}

.quick-action-btn.logout:hover {
    border-color: var(--danger);
    background: #fef2f2;
}

.notification-badge {
    position: absolute;
    right: 15px;
    background: var(--danger);
    color: white;
    padding: 0.25rem 0.5rem;
    border-radius: 50px;
    font-size: 0.75rem;
    font-weight: 700;
}

/* Vehicles Section */
.vehicles-section {
    margin-top: 2rem;
}

.section-header {
    margin-bottom: 1.5rem;
}

.section-title {
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--dark);
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.vehicles-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 1.5rem;
}

.vehicle-card {
    background: white;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    transition: all 0.3s ease;
}

.vehicle-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 30px rgba(0,0,0,0.15);
}

.vehicle-image {
    position: relative;
    height: 180px;
    background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
}

.vehicle-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.vehicle-status-badge {
    position: absolute;
    top: 10px;
    right: 10px;
    padding: 0.5rem 1rem;
    border-radius: 50px;
    font-size: 0.75rem;
    font-weight: 700;
    backdrop-filter: blur(10px);
}

.vehicle-status-badge.available {
    background: rgba(16, 185, 129, 0.9);
    color: white;
}

.vehicle-status-badge.busy {
    background: rgba(245, 158, 11, 0.9);
    color: white;
}

.vehicle-info {
    padding: 1.25rem;
}

.vehicle-name {
    font-size: 1.1rem;
    font-weight: 700;
    color: var(--dark);
    margin-bottom: 0.75rem;
}

.vehicle-specs {
    display: flex;
    gap: 1rem;
    margin-bottom: 0.75rem;
}

.spec-item {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: var(--gray);
    font-size: 0.8rem;
    font-weight: 600;
}

.spec-item i {
    color: var(--primary);
}

.vehicle-price {
    color: var(--primary);
    font-size: 1.1rem;
    font-weight: 700;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

/* Responsive */
@media (max-width: 1200px) {
    .dashboard-grid {
        grid-template-columns: 1fr;
    }
    
    .dashboard-sidebar {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 1.5rem;
    }
}

@media (max-width: 768px) {
    .driver-dashboard {
        padding: 1rem;
    }
    
    .welcome-header {
        padding: 1.5rem;
    }
    
    .welcome-title {
        font-size: 1.5rem;
    }
    
    .stats-grid {
        grid-template-columns: 1fr;
    }
    
    .stat-card {
        padding: 1.25rem;
    }
    
    .stat-value {
        font-size: 1.75rem;
    }
    
    .detail-row {
        flex-direction: column;
        gap: 0.5rem;
    }
    
    .booking-actions {
        flex-direction: column;
    }
    
    .btn-action {
        width: 100%;
    }
    
    .dashboard-sidebar {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 480px) {
    .welcome-content {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .time-widget {
        font-size: 0.875rem;
        padding: 0.5rem 1rem;
    }
    
    .stat-icon {
        width: 50px;
        height: 50px;
        font-size: 1.5rem;
    }
    
    .stat-value {
        font-size: 1.5rem;
    }
}
</style>

<script>
// Update clock
function updateClock() {
    const now = new Date();
    const hours = now.getHours();
    const minutes = String(now.getMinutes()).padStart(2, '0');
    const seconds = String(now.getSeconds()).padStart(2, '0');
    
    document.getElementById('currentTime').textContent = `${hours}:${minutes}:${seconds}`;
    
    // Update greeting
    const greetingEl = document.querySelector('.greeting-time');
    if (greetingEl) {
        if (hours < 12) {
            greetingEl.textContent = 'Selamat Pagi';
        } else if (hours < 15) {
            greetingEl.textContent = 'Selamat Siang';
        } else if (hours < 18) {
            greetingEl.textContent = 'Selamat Sore';
        } else {
            greetingEl.textContent = 'Selamat Malam';
        }
    }
}

setInterval(updateClock, 1000);
updateClock();

// Refresh dashboard
function refreshDashboard() {
    location.reload();
}

        // Update booking status
function updateBookingStatus(bookingId, status) {
    if (confirm('Apakah Anda yakin ingin mengubah status booking ini?')) {
        fetch(`/driver/bookings/${bookingId}/update-status`, {
            method: 'PATCH',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ status: status })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showNotification('success', data.message || 'Status booking berhasil diubah');
                setTimeout(() => location.reload(), 1500);
            } else {
                showNotification('error', data.message || 'Gagal mengubah status');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('error', 'Terjadi kesalahan');
        });
    }
}

// Toggle driver status
function toggleDriverStatus(isAvailable) {
    const status = isAvailable ? 'available' : 'busy';
    
    fetch('/driver/status', {
        method: 'PATCH',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
        },
        body: JSON.stringify({ status: status })
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Network response was not ok');
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            showNotification('success', data.message || 'Status berhasil diubah');
            setTimeout(() => location.reload(), 1500);
        } else {
            showNotification('error', data.message || 'Gagal mengubah status');
            // Revert toggle jika gagal
            const toggle = document.querySelector('.toggle-switch input');
            if (toggle) {
                toggle.checked = !isAvailable;
            }
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('error', 'Terjadi kesalahan saat mengubah status');
        // Revert toggle jika error
        const toggle = document.querySelector('.toggle-switch input');
        if (toggle) {
            toggle.checked = !isAvailable;
        }
    });
}

// Show notification
function showNotification(type, message) {
    const notification = document.createElement('div');
    notification.className = `notification-toast notification-${type}`;
    notification.innerHTML = `
        <div class="notification-content">
            <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'}"></i>
            <span>${message}</span>
            </div>
    `;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.classList.add('show');
    }, 100);
    
    setTimeout(() => {
        notification.classList.remove('show');
        setTimeout(() => notification.remove(), 300);
    }, 3000);
}

// Show booking details
function showBookingDetails(bookingId) {
    // Redirect ke halaman chat dengan booking ID
    window.location.href = `/driver/chat/${bookingId}`;
}
</script>

<style>
/* Notification Toast */
.notification-toast {
    position: fixed;
    top: 20px;
    right: 20px;
    background: white;
    padding: 1rem 1.5rem;
    border-radius: 10px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.2);
    z-index: 9999;
    transform: translateX(400px);
    transition: transform 0.3s ease;
}

.notification-toast.show {
    transform: translateX(0);
}

.notification-content {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    font-weight: 600;
}

.notification-success {
    border-left: 4px solid var(--success);
}

.notification-success i {
    color: var(--success);
}

.notification-error {
    border-left: 4px solid var(--danger);
}

.notification-error i {
    color: var(--danger);
}
</style>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.driver', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\PROJECT KKN\laravel-travel\resources\views/driver/dashboard.blade.php ENDPATH**/ ?>