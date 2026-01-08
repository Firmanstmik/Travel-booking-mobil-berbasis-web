<?php $__env->startSection('title', __('admin.admin_dashboard.page_title')); ?>

<?php $__env->startSection('content'); ?>
<?php
    $currentMonthName = $chartData['current_month_name'] ?? __('admin.admin_dashboard.this_month');
    $revenueMonthLabel = __('admin.admin_dashboard.revenue_month', ['month' => $currentMonthName]);
?>
<div class="container-fluid px-2 px-md-3">
    <!-- Header Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-start align-items-lg-center">
                        <div class="mb-3 mb-lg-0">
                            <h1 class="h3 mb-2 fw-bold text-dark">
                                <i class="fas fa-tachometer-alt text-primary me-3"></i>
                                <?php echo e(__('admin.admin_dashboard.page_title')); ?>

                            </h1>
                            <p class="text-muted mb-0 fs-6"><?php echo e(__('admin.admin_dashboard.subtitle')); ?></p>
        </div>
                        <div class="real-time-clock-container">
                            <div class="real-time-clock">
                                <i class="fas fa-clock me-2"></i>
                                <span id="currentTime"></span>
                                <div class="small mt-1"><?php echo e(__('admin.admin_dashboard.timezone_label')); ?></div>
    </div>
                        </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


    <!-- Additional Statistics -->
    <div class="row mb-4">
        <div class="col-xl-4 col-md-6 col-sm-6 mb-3">
            <div class="card border-0 shadow-lg h-100 stats-card stats-card-booking">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <div class="small fw-bold text-white-50 text-uppercase mb-1"><?php echo e(__('admin.admin_dashboard.bookings_today')); ?></div>
                            <div class="h4 mb-0 fw-bold text-white"><?php echo e($stats['todayBookings'] ?? 0); ?></div>
                </div>
                        <div class="flex-shrink-0">
                            <div class="stats-icon stats-icon-booking">
                                <i class="fas fa-clipboard-list"></i>
                    </div>
                </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-6 col-sm-6 mb-3">
            <div class="card border-0 shadow-lg h-100 stats-card stats-card-daily-revenue">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <div class="small fw-bold text-white-50 text-uppercase mb-1"><?php echo e(__('admin.admin_dashboard.revenue_today')); ?></div>
                            <div class="h4 mb-0 fw-bold text-white">Rp <?php echo e(number_format($stats['todayRevenue'] ?? 0, 0, ',', '.')); ?></div>
                </div>
                        <div class="flex-shrink-0">
                            <div class="stats-icon stats-icon-daily-revenue">
                                <i class="fas fa-wallet"></i>
                        </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-6 col-sm-6 mb-3">
            <div class="card border-0 shadow-lg h-100 stats-card stats-card-monthly-revenue">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <div class="small fw-bold text-white-50 text-uppercase mb-1"><?php echo e($revenueMonthLabel); ?></div>
                            <div class="h4 mb-0 fw-bold text-white">Rp <?php echo e(number_format($chartData['current_month_revenue'] ?? 0, 0, ',', '.')); ?></div>
                </div>
                        <div class="flex-shrink-0">
                            <div class="stats-icon stats-icon-monthly-revenue">
                                <i class="fas fa-chart-line"></i>
                        </div>
                        </div>
                    </div>
                        </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="row mb-4">
        <!-- Revenue Chart -->
        <div class="col-xl-8 col-lg-7 mb-4">
            <div class="card border-0 shadow-sm h-100 chart-container animate-slide-in-left">
                <div class="card-header border-0 py-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <h5 class="mb-0 fw-bold text-white">
                        <i class="fas fa-chart-line me-3 text-warning"></i><?php echo e(__('admin.admin_dashboard.revenue_chart_title', ['month' => $currentMonthName])); ?>

                    </h5>
                </div>
                <div class="card-body p-4">
                    <div style="height: 300px;">
                        <canvas id="revenueChart"></canvas>
            </div>
        </div>
        </div>
    </div>

        <!-- Booking Status Chart -->
        <div class="col-xl-4 col-lg-5 mb-4">
            <div class="card border-0 shadow-sm h-100 chart-container animate-slide-in-right">
                <div class="card-header border-0 py-4" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                    <h5 class="mb-0 fw-bold text-white">
                        <i class="fas fa-chart-pie me-3 text-warning"></i><?php echo e(__('admin.admin_dashboard.booking_status_today')); ?>

                    </h5>
                </div>
                <div class="card-body p-4">
                    <div style="height: 300px;">
                        <canvas id="bookingStatusChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    <!-- Notifications Container -->
    <div id="notificationsContainer" class="position-fixed" style="bottom: 20px; right: 20px; z-index: 1050; max-width: 320px;">
        <!-- Notifications will be dynamically inserted here -->
    </div>
</div>

<style>
/* Dashboard Animations */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes slideInLeft {
    from {
        opacity: 0;
        transform: translateX(-30px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

@keyframes slideInRight {
    from {
        opacity: 0;
        transform: translateX(30px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

@keyframes pulse {
    0% {
        transform: scale(1);
    }
    50% {
        transform: scale(1.05);
    }
    100% {
        transform: scale(1);
    }
}

@keyframes float {
    0%, 100% {
        transform: translateY(0px);
    }
    50% {
        transform: translateY(-10px);
    }
}

@keyframes glow {
    0%, 100% {
        box-shadow: 0 0 5px rgba(255, 255, 255, 0.2);
    }
    50% {
        box-shadow: 0 0 20px rgba(255, 255, 255, 0.4);
    }
}

/* Animation Classes */
.animate-fade-in-up {
    animation: fadeInUp 0.6s ease-out;
}

.animate-slide-in-left {
    animation: slideInLeft 0.6s ease-out;
}

.animate-slide-in-right {
    animation: slideInRight 0.6s ease-out;
}

.animate-delay-1 {
    animation-delay: 0.1s;
}

.animate-delay-2 {
    animation-delay: 0.2s;
}

.animate-delay-3 {
    animation-delay: 0.3s;
}

.animate-delay-4 {
    animation-delay: 0.4s;
}

.animate-delay-5 {
    animation-delay: 0.5s;
}

.animate-delay-6 {
    animation-delay: 0.6s;
}

.animate-delay-7 {
    animation-delay: 0.7s;
}

/* Stats Card Hover Animations */
.stats-card:hover .stats-icon {
    animation: pulse 0.6s ease-in-out;
}

.stats-card:hover {
    animation: float 2s ease-in-out infinite;
}

.stats-icon:hover {
    animation: glow 1s ease-in-out infinite;
}

/* Chart Container Animations */
.chart-container {
    animation: fadeInUp 0.8s ease-out;
}

/* Notification Animations */
.notification-card {
    animation: slideInUp 0.5s ease-out;
}

/* Real-time Clock Animation */
.real-time-clock-container {
    background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 50%, #1e40af 100%);
    padding: 12px 20px;
    border-radius: 12px;
    box-shadow: 
        0 8px 25px rgba(59, 130, 246, 0.4),
        0 4px 15px rgba(59, 130, 246, 0.2),
        inset 0 1px 0 rgba(255, 255, 255, 0.2);
    animation: fadeInUp 0.6s ease-out;
    border: 1px solid rgba(255, 255, 255, 0.2);
    -webkit-backdrop-filter: blur(10px);
    backdrop-filter: blur(10px);
}

.real-time-clock-container:hover {
    animation: pulse 0.6s ease-in-out;
}

.real-time-clock {
    color: white;
    font-weight: bold;
    font-size: 18px;
    line-height: 1.2;
}

.real-time-clock .small {
    color: rgba(255, 255, 255, 0.7);
    font-size: 12px;
}

/* Professional Stats Cards */
.stats-card {
    position: relative;
    border-radius: 16px;
    overflow: hidden;
    transition: all 0.3s ease;
    background: var(--card-bg) !important;
    color: var(--text-primary) !important;
    border: 1px solid rgba(15, 23, 42, 0.08);
    box-shadow: 0 8px 25px rgba(15, 23, 42, 0.05) !important;
}

.stats-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 14px 32px rgba(15, 23, 42, 0.12) !important;
}

.stats-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, rgba(79, 70, 229, 0.35), rgba(14, 165, 233, 0.35));
}

.stats-card .small,
.stats-card .stats-card-label {
    color: var(--text-secondary) !important;
}

.stats-card .h4,
.stats-card .stats-card-value {
    color: var(--text-primary) !important;
}

.stats-card .stats-icon {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    -webkit-backdrop-filter: blur(10px);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(15, 23, 42, 0.08);
}

.stats-card-booking {
    background: linear-gradient(135deg, rgba(124, 58, 237, 0.15), rgba(139, 92, 246, 0.05)) !important;
    border-color: rgba(124, 58, 237, 0.25) !important;
}

.stats-icon-booking {
    background: rgba(124, 58, 237, 0.15);
    color: #6d28d9;
}

.stats-card-daily-revenue {
    background: linear-gradient(135deg, rgba(13, 148, 136, 0.18), rgba(20, 184, 166, 0.05)) !important;
    border-color: rgba(13, 148, 136, 0.25) !important;
}

.stats-icon-daily-revenue {
    background: rgba(13, 148, 136, 0.18);
    color: #0f766e;
}

.stats-card-monthly-revenue {
    background: linear-gradient(135deg, rgba(220, 38, 38, 0.18), rgba(239, 68, 68, 0.05)) !important;
    border-color: rgba(220, 38, 38, 0.25) !important;
}

.stats-icon-monthly-revenue {
    background: rgba(220, 38, 38, 0.18);
    color: #b91c1c;
}

.stats-card-total-cars {
    background: linear-gradient(135deg, rgba(30, 58, 138, 0.18), rgba(30, 64, 175, 0.05)) !important;
    border-color: rgba(30, 58, 138, 0.25) !important;
}

.stats-icon-total-cars {
    background: rgba(30, 58, 138, 0.18);
    color: #1d4ed8;
}

.stats-card-available-cars {
    background: linear-gradient(135deg, rgba(5, 150, 105, 0.18), rgba(16, 185, 129, 0.05)) !important;
    border-color: rgba(5, 150, 105, 0.25) !important;
}

.stats-icon-available-cars {
    background: rgba(5, 150, 105, 0.18);
    color: #047857;
}

.stats-card-used-cars {
    background: linear-gradient(135deg, rgba(234, 88, 12, 0.18), rgba(249, 115, 22, 0.05)) !important;
    border-color: rgba(234, 88, 12, 0.25) !important;
}

.stats-icon-used-cars {
    background: rgba(234, 88, 12, 0.18);
    color: #c2410c;
}

.stats-card-total-drivers {
    background: linear-gradient(135deg, rgba(67, 56, 202, 0.18), rgba(99, 102, 241, 0.05)) !important;
    border-color: rgba(67, 56, 202, 0.25) !important;
}

.stats-icon-total-drivers {
    background: rgba(67, 56, 202, 0.18);
    color: #4338ca;
}


/* Notification Styles */
.notification-card {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
    border-radius: 12px;
    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
    margin-bottom: 15px;
    overflow: hidden;
    animation: slideInRight 0.5s ease-out;
        position: relative;
}

.notification-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: linear-gradient(90deg, #ffd700, #ffed4e);
}

.notification-header {
    padding: 12px 16px 8px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}

.notification-icon {
    width: 24px;
    height: 24px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 10px;
    font-size: 12px;
}

.notification-title {
    color: white;
    font-weight: 600;
    font-size: 14px;
    margin: 0;
}

.notification-body {
    padding: 12px 16px;
}

.notification-message {
    color: rgba(255, 255, 255, 0.9);
    font-size: 13px;
    line-height: 1.4;
    margin-bottom: 8px;
}

.notification-meta {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 8px;
}

.notification-time {
    color: rgba(255, 255, 255, 0.7);
    font-size: 11px;
}

.notification-count {
    background: rgba(255, 255, 255, 0.2);
    color: white;
    padding: 2px 8px;
    border-radius: 12px;
    font-size: 11px;
    font-weight: 600;
}

.notification-action {
    background: rgba(255, 255, 255, 0.15);
    color: white;
    border: 1px solid rgba(255, 255, 255, 0.3);
    padding: 6px 12px;
    border-radius: 6px;
    font-size: 11px;
    text-decoration: none;
    transition: all 0.3s ease;
}

.notification-action:hover {
    background: rgba(255, 255, 255, 0.25);
    color: white;
    text-decoration: none;
}

.notification-close {
    position: absolute;
    top: 8px;
    right: 8px;
    background: rgba(255, 255, 255, 0.1);
    border: none;
    color: rgba(255, 255, 255, 0.7);
    width: 24px;
    height: 24px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
    cursor: pointer;
    transition: all 0.3s ease;
}

.notification-close:hover {
    background: rgba(255, 255, 255, 0.2);
    color: white;
}

@keyframes slideInUp {
    from {
        transform: translateY(100%);
        opacity: 0;
    }
    to {
        transform: translateY(0);
        opacity: 1;
    }
}

@keyframes slideOutDown {
    from {
        transform: translateY(0);
        opacity: 1;
    }
    to {
        transform: translateY(100%);
        opacity: 0;
    }
}

/* Mobile Responsive */
@media (max-width: 768px) {
    .container-fluid {
        padding-left: 15px !important;
        padding-right: 15px !important;
    }
    
    .card-body {
        padding: 20px !important;
    }
    
    canvas {
        max-height: 250px !important;
        width: 100% !important;
    }
    
    .h4 {
        font-size: 1.5rem !important;
    }
    
    .h5 {
        font-size: 1.2rem !important;
    }
    
    .small {
        font-size: 0.8rem !important;
    }
    
    .card-header {
        padding: 15px !important;
    }
    
    #notificationsContainer {
        bottom: 10px;
        right: 10px;
        max-width: 280px;
    }
    
    .notification-card {
        margin-bottom: 10px;
    }
    
    .notification-header {
        padding: 10px 12px 6px;
    }
    
    .notification-body {
        padding: 10px 12px;
    }
    
    .notification-title {
        font-size: 13px;
    }
    
    .notification-message {
        font-size: 12px;
    }
}

/* Chart Container Enhancements */
.chart-container {
    position: relative;
    background: linear-gradient(135deg, rgba(255, 255, 255, 0.15) 0%, rgba(255, 255, 255, 0.08) 100%);
    border-radius: 20px;
    padding: 25px;
    -webkit-backdrop-filter: blur(15px);
    backdrop-filter: blur(15px);
    border: 2px solid rgba(255, 255, 255, 0.3);
    box-shadow: 
        0 12px 40px rgba(0, 0, 0, 0.12),
        0 4px 20px rgba(0, 0, 0, 0.08),
        inset 0 1px 0 rgba(255, 255, 255, 0.3);
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    overflow: hidden;
}

.chart-container::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: linear-gradient(90deg, #3b82f6, #10b981, #f59e0b);
    z-index: 1;
}

.chart-container:hover {
    transform: translateY(-4px) scale(1.02);
    box-shadow: 
        0 20px 60px rgba(0, 0, 0, 0.18),
        0 8px 30px rgba(0, 0, 0, 0.12),
        inset 0 1px 0 rgba(255, 255, 255, 0.4);
    border-color: rgba(255, 255, 255, 0.5);
}

.chart-container canvas {
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    border-radius: 12px;
}

.chart-container:hover canvas {
    transform: scale(1.05);
    filter: brightness(1.1) contrast(1.05);
}

/* Chart Title Enhancements */
.chart-title {
    font-size: 18px;
    font-weight: 700;
    color: #1f2937;
    margin-bottom: 20px;
    text-align: center;
    position: relative;
}

.chart-title::after {
    content: '';
    position: absolute;
    bottom: -8px;
    left: 50%;
    transform: translateX(-50%);
    width: 60px;
    height: 3px;
    background: linear-gradient(90deg, #3b82f6, #10b981);
    border-radius: 2px;
    }
</style>

<script>
const dashboardLocale = '<?php echo e(app()->getLocale() === 'id' ? 'id-ID' : 'en-US'); ?>';

// Real-time Clock
function updateClock() {
    const now = new Date();
    const locale = dashboardLocale;
    const options = {
        weekday: 'long',
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit',
        timeZone: 'Asia/Makassar'
    };
    
    const timeString = now.toLocaleDateString(locale, options);
    const timeElement = document.getElementById('currentTime');
    if (timeElement) {
        timeElement.textContent = timeString;
    }
}

// Update clock immediately and then every second
updateClock();
setInterval(updateClock, 1000);

// Notification System
let notifications = <?php echo json_encode($notifications ?? [], 15, 512) ?>;
let dismissedNotifications = JSON.parse(localStorage.getItem('dismissedNotifications') || '[]');

function showBookingNotification(notification) {
    // Check if notification was already dismissed
    if (dismissedNotifications.includes(notification.id)) {
        return;
    }

    const container = document.getElementById('notificationsContainer');
    if (!container) return;

    const notificationElement = document.createElement('div');
    notificationElement.className = 'notification-card';
    notificationElement.setAttribute('data-notification-id', notification.id);

    const iconClass = notification.icon || 'fas fa-bell';
    const iconBg = notification.type === 'success' ? '#28a745' : 
                   notification.type === 'warning' ? '#ffc107' : 
                   notification.type === 'error' ? '#dc3545' : '#17a2b8';

    notificationElement.innerHTML = `
        <button class="notification-close" onclick="dismissNotification('${notification.id}')">
            <i class="fas fa-times"></i>
        </button>
        <div class="notification-header">
            <div class="d-flex align-items-center">
                <div class="notification-icon" style="background: ${iconBg};">
                    <i class="${iconClass}"></i>
                </div>
                <h6 class="notification-title">${notification.title}</h6>
            </div>
        </div>
        <div class="notification-body">
            <p class="notification-message">${notification.message}</p>
            <div class="notification-meta">
                <span class="notification-time">${notification.time}</span>
                ${notification.count > 0 ? `<span class="notification-count">${notification.count}</span>` : ''}
            </div>
            ${notification.action ? `<a href="${notification.url}" class="notification-action">${notification.action}</a>` : ''}
        </div>
    `;

    container.appendChild(notificationElement);

    // Auto-dismiss non-persistent notifications after 5 seconds
    if (!notification.persistent) {
        setTimeout(() => {
            dismissNotification(notification.id);
        }, 5000);
    }
}

function dismissNotification(notificationId) {
    const notificationElement = document.querySelector(`[data-notification-id="${notificationId}"]`);
    if (notificationElement) {
        notificationElement.style.animation = 'slideOutDown 0.3s ease-in';
        setTimeout(() => {
            notificationElement.remove();
        }, 300);
    }

    // Add to dismissed list for persistent notifications
    if (!dismissedNotifications.includes(notificationId)) {
        dismissedNotifications.push(notificationId);
        localStorage.setItem('dismissedNotifications', JSON.stringify(dismissedNotifications));
    }
}

// Show notifications on page load
document.addEventListener('DOMContentLoaded', function() {
    // Debug: Log notifications data
    console.log('Notifications data:', notifications);
    
    if (notifications && notifications.length > 0) {
        notifications.forEach(notification => {
            console.log('Showing notification:', notification);
            showBookingNotification(notification);
        });
    } else {
        console.log('No notifications to show');
    }
});

// Chart.js Configuration (Simplified like Finance page)
function initializeCharts() {
    // Chart colors
    const colors = {
        primary: '#667eea',
        success: '#28a745',
        info: '#17a2b8',
        warning: '#ffc107',
        danger: '#dc3545',
        secondary: '#6c757d'
    };

    // Revenue Chart
    const revenueCtx = document.getElementById('revenueChart');
    const revenueTooltipTemplate = `<?php echo e(__('admin.admin_dashboard.revenue_tooltip', ['value' => ':value'])); ?>`;
    const currencyLocale = dashboardLocale;
    const bookingStatusLabels = [
        "<?php echo e(__('admin.admin_dashboard.booking_status_labels.pending')); ?>",
        "<?php echo e(__('admin.admin_dashboard.booking_status_labels.in_progress')); ?>",
        "<?php echo e(__('admin.admin_dashboard.booking_status_labels.completed')); ?>"
    ];
    const legendTemplate = `<?php echo e(__('admin.admin_dashboard.legend_template')); ?>`;
    const tooltipTemplate = `<?php echo e(__('admin.admin_dashboard.tooltip_template')); ?>`;
    const bookingsUnit = '<?php echo e(__('admin.admin_dashboard.bookings_unit')); ?>';

    if (revenueCtx) {
        new Chart(revenueCtx, {
        type: 'bar',
        data: {
                labels: <?php echo json_encode(collect($chartData['revenue'] ?? [])->pluck('date')->toArray(), 15, 512) ?>,
            datasets: [{
                    label: <?php echo json_encode(__('admin.admin_dashboard.revenue_chart_label', ['month' => $currentMonthName]), 512) ?>,
                    data: <?php echo json_encode(collect($chartData['revenue'] ?? [])->pluck('revenue')->toArray(), 15, 512) ?>,
                    backgroundColor: colors.primary + '80',
                    borderColor: colors.primary,
                    borderWidth: 1,
                    borderRadius: 4,
                    borderSkipped: false,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
                animation: {
                    duration: 2500,
                    easing: 'easeInOutElastic',
                    delay: (context) => {
                        let delay = 0;
                        if (context.type === 'data' && context.mode === 'default') {
                            delay = context.dataIndex * 150 + context.datasetIndex * 150;
                        }
                        return delay;
                    },
                    onComplete: function() {
                        // Add modern glow effect
                        this.canvas.style.filter = 'drop-shadow(0 0 15px rgba(59, 130, 246, 0.7))';
                        this.canvas.style.transition = 'filter 0.5s ease';
                    }
                },
            plugins: {
                legend: {
                        display: true,
                        position: 'top',
                        labels: {
                            usePointStyle: true,
                            padding: 20,
                            font: {
                                size: 14,
                                weight: 'bold'
                            }
                        }
                    },
                    tooltip: {
                        backgroundColor: 'rgba(0, 0, 0, 0.8)',
                        titleColor: 'white',
                        bodyColor: 'white',
                        borderColor: '#3b82f6',
                        borderWidth: 2,
                        cornerRadius: 8,
                        displayColors: false,
                        callbacks: {
                            label: function(context) {
                                return revenueTooltipTemplate.replace(':value', context.parsed.y.toLocaleString(currencyLocale));
                            }
                        }
                }
            },
            scales: {
                y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return 'Rp ' + value.toLocaleString(currencyLocale);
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
                            maxTicksLimit: 15
                        }
                    }
            }
        }
    });
    }

    // Booking Status Chart
    const statusCtx = document.getElementById('bookingStatusChart');
    if (statusCtx) {
        // Debug: Log booking status data
        console.log('Booking Status Data:', {
            pending: <?php echo e($chartData['booking_status']['pending'] ?? 0); ?>,
            in_progress: <?php echo e($chartData['booking_status']['in_progress'] ?? 0); ?>,
            completed: <?php echo e($chartData['booking_status']['completed'] ?? 0); ?>

        });
        new Chart(statusCtx, {
        type: 'doughnut',
        data: {
                labels: bookingStatusLabels,
            datasets: [{
                    data: [
                        <?php echo e($chartData['booking_status']['pending'] ?? 0); ?>, 
                        <?php echo e($chartData['booking_status']['in_progress'] ?? 0); ?>, 
                        <?php echo e($chartData['booking_status']['completed'] ?? 0); ?>

                    ],
                backgroundColor: [
                        '#f59e0b',  // Amber for pending
                        '#3b82f6',  // Blue for in progress
                        '#10b981'   // Green for completed
                    ],
                    borderWidth: 3,
                    borderColor: '#ffffff',
                    hoverBorderWidth: 5,
                    hoverBorderColor: '#ffffff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
                animation: {
                    duration: 3000,
                    easing: 'easeInOutElastic',
                    delay: (context) => {
                        let delay = 0;
                        if (context.type === 'data' && context.mode === 'default') {
                            delay = context.dataIndex * 300 + context.datasetIndex * 300;
                        }
                        return delay;
                    },
                    onComplete: function() {
                        // Add modern glow effect
                        this.canvas.style.filter = 'drop-shadow(0 0 20px rgba(16, 185, 129, 0.6))';
                        this.canvas.style.transition = 'filter 0.5s ease';
                    }
                },
            plugins: {
                legend: {
                        position: 'bottom',
                        labels: {
                            padding: 25,
                            usePointStyle: true,
                            font: {
                                size: 14,
                                weight: 'bold',
                                family: "'Inter', sans-serif"
                            },
                            color: '#374151',
                            generateLabels: function(chart) {
                                const data = chart.data;
                                if (data.labels.length && data.datasets.length) {
                                    return data.labels.map((label, i) => {
                                        const dataset = data.datasets[0];
                                        const value = dataset.data[i];
                                        const total = dataset.data.reduce((a, b) => a + b, 0);
                                        const percentage = total > 0 ? ((value / total) * 100).toFixed(1) : 0;
                                        
                            const legendText = legendTemplate
                                .replace(':status', label)
                                .replace(':count', value)
                                .replace(':percentage', percentage)
                                .replace(':unit', bookingsUnit);

                            return {
                                text: legendText,
                                            fillStyle: dataset.backgroundColor[i],
                                            strokeStyle: dataset.borderColor,
                                            lineWidth: dataset.borderWidth,
                                            pointStyle: 'circle',
                                            hidden: false,
                                            index: i
                                        };
                                    });
                                }
                                return [];
                            }
                        }
                    },
                    tooltip: {
                        backgroundColor: 'rgba(0, 0, 0, 0.9)',
                        titleColor: '#ffffff',
                        bodyColor: '#ffffff',
                        borderColor: '#10b981',
                        borderWidth: 2,
                        cornerRadius: 12,
                        displayColors: true,
                        titleFont: {
                            size: 16,
                            weight: 'bold'
                        },
                        bodyFont: {
                            size: 14
                        },
                        callbacks: {
                            label: function(context) {
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const percentage = total > 0 ? ((context.parsed / total) * 100).toFixed(1) : 0;
                                return tooltipTemplate
                                    .replace(':status', context.label)
                                    .replace(':count', context.parsed)
                                    .replace(':percentage', percentage)
                                    .replace(':unit', bookingsUnit);
                            }
                        }
                    }
                },
                cutout: '60%',
                elements: {
                    arc: {
                        borderWidth: 3,
                        borderColor: '#ffffff'
                    }
                }
            }
            });
        }
    }

// Real-time clock function
function updateClock() {
    const now = new Date();
    const localeSetting = dashboardLocale;
    const options = {
        timeZone: 'Asia/Makassar', // WITA (Waktu Indonesia Tengah)
        weekday: 'long',
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit',
        hour12: false
    };
    
    const timeString = now.toLocaleString(localeSetting, options);
    const timeElement = document.getElementById('currentTime');
    
    if (timeElement) {
        timeElement.textContent = timeString;
    }
}

// Initialize charts when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    // Initialize charts
    initializeCharts();
    
    // Initialize real-time clock
    updateClock();
    setInterval(updateClock, 1000); // Update every second
});
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\PROJECT KKN\laravel-travel\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>