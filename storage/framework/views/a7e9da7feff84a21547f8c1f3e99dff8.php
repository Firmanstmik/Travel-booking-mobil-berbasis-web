<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Kendaraan - <?php echo e($car->brand); ?> <?php echo e($car->model); ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <?php echo csrf_field(); ?>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #e8ecf0 100%);
            color: #1a202c;
            min-height: 100vh;
        }
        
        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 3rem 1.5rem;
        }
        
        .booking-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 3rem 2.5rem;
            border-radius: 1.5rem;
            margin-bottom: 3rem;
            box-shadow: 0 20px 60px rgba(102, 126, 234, 0.3);
            position: relative;
            overflow: hidden;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .booking-header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            border-radius: 50%;
        }
        
        .booking-header-content {
            position: relative;
            z-index: 1;
            flex: 1;
        }
        
        .booking-header h1 {
            font-size: 2.5rem;
            margin-bottom: 0.75rem;
            font-weight: 700;
            position: relative;
            z-index: 1;
        }
        
        .booking-header p {
            position: relative;
            z-index: 1;
            font-size: 1.15rem;
            opacity: 0.95;
        }
        
        .booking-header-logo {
            position: relative;
            z-index: 1;
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(20px);
            padding: 1rem;
            border-radius: 1rem;
            box-shadow: 0 8px 32px rgba(0,0,0,0.2);
            border: 1px solid rgba(255, 255, 255, 0.3);
            transition: all 0.3s ease;
        }
        
        .booking-header-logo:hover {
            background: rgba(255, 255, 255, 0.25);
            transform: translateY(-2px) scale(1.05);
            box-shadow: 0 12px 40px rgba(0,0,0,0.3);
        }
        
        .booking-header-logo img {
            height: 60px;
            width: auto;
            filter: drop-shadow(0 4px 12px rgba(0,0,0,0.2));
            transition: all 0.3s ease;
        }
        
        .booking-header-logo:hover img {
            filter: drop-shadow(0 6px 16px rgba(0,0,0,0.3));
        }
        
        @media (max-width: 768px) {
            .booking-header {
                flex-direction: column;
                gap: 1.5rem;
            }
            
            .booking-header-logo {
                align-self: flex-end;
            }
        }
        
        .car-info {
            display: grid;
            grid-template-columns: 420px 1fr;
            gap: 0;
            margin-bottom: 3rem;
            background: white;
            padding: 0;
            border-radius: 1.5rem;
            box-shadow: 0 10px 40px rgba(0,0,0,0.08);
            overflow: hidden;
            border: 1px solid #e5e7eb;
        }
        
        .car-image-container {
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
        }
        
        .car-image {
            width: 100%;
            height: auto;
            border-radius: 0.5rem;
            object-fit: contain;
            background: rgba(255,255,255,0.1);
            padding: 1rem;
        }
        
        .car-image-placeholder {
            width: 100%;
            height: 250px;
            border-radius: 0.5rem;
            background: rgba(255,255,255,0.15);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: white;
            backdrop-filter: blur(10px);
        }
        
        .car-image-placeholder i {
            font-size: 4rem;
            margin-bottom: 1rem;
        }
        
        .car-image-placeholder p {
            font-weight: 600;
            font-size: 1.2rem;
        }
        
        .car-details {
            padding: 2.5rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        
        .car-details h2 {
            color: #111827;
            margin-bottom: 1.5rem;
            font-size: 2rem;
            font-weight: 700;
            letter-spacing: -0.02em;
        }
        
        .car-specs {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
            margin-top: 1rem;
        }
        
        .spec-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1.25rem;
            background: linear-gradient(135deg, #f9fafb 0%, #ffffff 100%);
            border-radius: 0.75rem;
            font-size: 0.95rem;
            border: 1px solid #e5e7eb;
            transition: all 0.2s ease;
        }
        
        .spec-item:hover {
            background: linear-gradient(135deg, #f3f4f6 0%, #ffffff 100%);
            border-color: #d1d5db;
        }
        
        .spec-item i {
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 0.5rem;
            font-size: 0.85rem;
        }
        
        .spec-label {
            color: #64748b;
            font-size: 0.875rem;
        }
        
        .spec-value {
            color: #1e293b;
            font-weight: 600;
        }
        
        .booking-form {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
        }
        
        .form-section {
            background: white;
            padding: 2.25rem;
            border-radius: 1.25rem;
            box-shadow: 0 4px 20px rgba(0,0,0,0.06);
            border: 1px solid rgba(229, 231, 235, 0.8);
            transition: all 0.3s ease;
            position: relative;
        }
        
        .form-section:hover {
            box-shadow: 0 8px 30px rgba(0,0,0,0.1);
            transform: translateY(-2px);
        }
        
        .form-section h2 {
            font-size: 1.35rem;
            color: #111827;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 3px solid #f3f4f6;
            font-weight: 700;
            letter-spacing: -0.02em;
        }
        
        .calendar-section {
            grid-row: span 2;
        }
        
        .calendar-container {
            background: white;
            padding: 2rem;
            border-radius: 1.25rem;
            box-shadow: 0 8px 32px rgba(0,0,0,0.08);
            border: 1px solid rgba(229, 231, 235, 0.8);
        }
        
        .calendar-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            padding: 0 0.5rem;
        }
        
        .calendar-header button {
            width: 40px;
            height: 40px;
            border: none;
            background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
            border-radius: 0.75rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            color: #667eea;
            font-size: 1.1rem;
        }
        
        .calendar-header button:hover {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            transform: scale(1.1);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
        }
        
        .calendar-header h3 {
            font-size: 1.35rem;
            font-weight: 700;
            color: #111827;
            letter-spacing: -0.02em;
        }
        
        .calendar-grid {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 0.75rem;
            padding: 1rem;
            background: linear-gradient(135deg, #fafbfc 0%, #ffffff 100%);
            border-radius: 1.25rem;
            box-shadow: inset 0 2px 8px rgba(0,0,0,0.04);
        }
        
        .calendar-day {
            aspect-ratio: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid #e5e7eb;
            border-radius: 0.875rem;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            font-weight: 600;
            font-size: 0.95rem;
            position: relative;
            background: white;
        }
        
        .calendar-day::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(102, 126, 234, 0.1), transparent);
            transform: translate(-50%, -50%);
            transition: width 0.4s, height 0.4s;
        }
        
        .calendar-day:hover::before {
            width: 100%;
            height: 100%;
        }
        
        .calendar-day:hover {
            background: linear-gradient(135deg, #f8f9ff 0%, #ffffff 100%);
            border-color: #667eea;
            transform: translateY(-3px) scale(1.05);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.25);
        }
        
        .calendar-day.selected {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-color: transparent;
            box-shadow: 0 8px 24px rgba(102, 126, 234, 0.45);
            transform: scale(1.1);
            font-weight: 700;
        }
        
        .calendar-day.selected::before {
            display: none;
        }
        
        .calendar-day.disabled {
            background: #f3f4f6;
            color: #cbd5e1;
            cursor: not-allowed;
            opacity: 0.4;
            border-color: #e5e7eb;
        }
        
        .calendar-day.disabled:hover {
            transform: none;
            box-shadow: none;
        }
        
        .calendar-day.available {
            background: linear-gradient(135deg, #dcfce7 0%, #bbf7d0 100%);
            color: #166534;
            border-color: #86efac;
            position: relative;
        }
        
        .calendar-day.available::after {
            content: '';
            position: absolute;
            bottom: 4px;
            left: 50%;
            transform: translateX(-50%);
            width: 6px;
            height: 6px;
            background: #10b981;
            border-radius: 50%;
        }
        
        .calendar-day-name {
            font-weight: 700;
            text-align: center;
            padding: 0.75rem;
            color: #64748b;
            font-size: 0.875rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .form-group {
            margin-bottom: 1.25rem;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: #1e293b;
            font-size: 0.95rem;
        }
        
        .form-group input[type="text"],
        .form-group input[type="email"],
        .form-group input[type="tel"],
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 0.75rem;
            border: 1.5px solid #e2e8f0;
            border-radius: 0.5rem;
            font-size: 0.95rem;
            transition: all 0.2s;
            background: #f8f9fa;
        }
        
        .form-group input[type="radio"] {
            width: 1.25rem;
            height: 1.25rem;
            accent-color: #667eea;
            cursor: pointer;
        }
        
        .form-group input[type="time"] {
            width: 100%;
            padding: 0.75rem;
            border: 1.5px solid #e2e8f0;
            border-radius: 0.5rem;
            font-size: 0.95rem;
            transition: all 0.2s;
            background: #f8f9fa;
        }
        
        .form-group input[type="text"]:focus,
        .form-group input[type="email"]:focus,
        .form-group input[type="tel"]:focus,
        .form-group input[type="time"]:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
            background: white;
        }
        
        .pricing-options {
            margin-bottom: 1.5rem;
        }
        
        .pricing-option {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.5rem;
            border: 2px solid #e5e7eb;
            border-radius: 1rem;
            margin-bottom: 1rem;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            background: linear-gradient(135deg, #ffffff 0%, #f9fafb 100%);
            position: relative;
            overflow: hidden;
        }
        
        .pricing-option::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(102, 126, 234, 0.1), transparent);
            transition: left 0.5s;
        }
        
        .pricing-option:hover::before {
            left: 100%;
        }
        
        .pricing-option:hover {
            border-color: #667eea;
            background: linear-gradient(135deg, #f8f9ff 0%, #ffffff 100%);
            transform: translateX(4px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.15);
        }
        
        .pricing-option.selected {
            border-color: #667eea;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            box-shadow: 0 8px 24px rgba(102, 126, 234, 0.35);
            transform: scale(1.02);
        }
        
        .pricing-option.selected * {
            color: white !important;
        }
        
        .pricing-option input {
            width: auto;
            margin-right: 0.75rem;
        }
        
        .pricing-option label {
            cursor: pointer;
            flex: 1;
            display: flex;
            align-items: center;
            margin: 0;
        }
        
        .btn-submit {
            width: 100%;
            padding: 1.25rem 2.5rem;
            background: linear-gradient(135deg, #25D366 0%, #128C7E 100%);
            color: white;
            border: none;
            border-radius: 1rem;
            font-size: 1.05rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            position: relative;
            overflow: hidden;
        }
        
        .btn-submit::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }
        
        .btn-submit:hover::before {
            left: 100%;
        }
        
        .btn-submit:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 40px rgba(37, 211, 102, 0.4);
        }
        
        .btn-submit:active {
            transform: translateY(-2px);
        }
        
        .payment-methods {
            display: grid;
            gap: 1rem;
        }
        
        .payment-method {
            display: flex;
            align-items: center;
            gap: 1.25rem;
            padding: 1.5rem;
            border: 2px solid #e5e7eb;
            border-radius: 1rem;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            background: linear-gradient(135deg, #ffffff 0%, #f9fafb 100%);
            position: relative;
            overflow: hidden;
        }
        
        .payment-method::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(102, 126, 234, 0.1);
            transform: translate(-50%, -50%);
            transition: width 0.3s, height 0.3s;
        }
        
        .payment-method:hover::after {
            width: 200px;
            height: 200px;
        }
        
        .payment-method:hover {
            border-color: #667eea;
            background: linear-gradient(135deg, #f8f9ff 0%, #ffffff 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.15);
        }
        
        .payment-method.selected {
            border-color: #667eea;
            background: linear-gradient(135deg, #f8f9ff 0%, #ffffff 100%);
            box-shadow: 0 8px 24px rgba(102, 126, 234, 0.25);
            transform: translateY(-4px);
        }
        
        .time-slots {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 0.5rem;
        }
        
        .time-slot {
            padding: 0.875rem;
            border: 2px solid #e5e7eb;
            border-radius: 0.75rem;
            text-align: center;
            cursor: pointer;
            transition: all 0.25s ease;
            background: white;
            font-weight: 500;
            font-size: 0.95rem;
        }
        
        .time-slot:hover {
            border-color: #667eea;
            background: #f8f9ff;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.2);
        }
        
        .time-slot.selected {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-color: transparent;
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.35);
            transform: scale(1.05);
        }
        
        @media (max-width: 768px) {
            .booking-form {
                grid-template-columns: 1fr;
            }
            
            .car-info {
                grid-template-columns: 1fr;
            }
            
            .car-image-container {
                height: 200px;
            }
            
            .car-specs {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <?php if(session('error')): ?>
        <div style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); color: white; padding: 1.5rem 2rem; border-radius: 1rem; margin-bottom: 2rem; box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);">
            <strong><i class="fas fa-exclamation-circle"></i> Error:</strong> <?php echo e(session('error')); ?>

        </div>
        <?php endif; ?>
        
        <?php if($errors->any()): ?>
        <div style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); color: white; padding: 1.5rem 2rem; border-radius: 1rem; margin-bottom: 2rem; box-shadow: 0 4px 12px rgba(245, 158, 11, 0.3);">
            <strong><i class="fas fa-exclamation-triangle"></i> Validasi Error:</strong>
            <ul style="margin: 0.5rem 0 0 1.5rem;">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
        <?php endif; ?>
        
        <div class="booking-header">
            <div class="booking-header-content">
                <h1><i class="fas fa-calendar-check"></i> Formulir Booking</h1>
                <p>Lengkapi data berikut untuk melakukan booking</p>
            </div>
            <div class="booking-header-logo">
                <img src="<?php echo e(asset('front/assets/media/user/Logo_Atlas_Transport.png')); ?>" alt="Atlas Transport">
            </div>
        </div>
        
        <div class="car-info">
            <div class="car-image-container">
                <?php if($car->image): ?>
                    <img src="<?php echo e(asset('storage/' . $car->image)); ?>" alt="<?php echo e($car->brand); ?> <?php echo e($car->model); ?>" class="car-image">
                <?php else: ?>
                    <div class="car-image-placeholder">
                        <i class="fas fa-car"></i>
                        <p><?php echo e($car->brand); ?> <?php echo e($car->model); ?></p>
                    </div>
                <?php endif; ?>
            </div>
            <div class="car-details">
                <h2><?php echo e($car->brand); ?> <?php echo e($car->model); ?></h2>
                <div class="car-specs">
                    <div class="spec-item">
                        <i class="fas fa-car"></i>
                        <div>
                            <div class="spec-label">Tipe Kendaraan</div>
                            <div class="spec-value"><?php echo e(strtoupper($car->type)); ?></div>
                        </div>
                    </div>
                    <div class="spec-item">
                        <i class="fas fa-users"></i>
                        <div>
                            <div class="spec-label">Kapasitas</div>
                            <div class="spec-value"><?php echo e($car->seats); ?> Kursi</div>
                        </div>
                    </div>
                    <div class="spec-item">
                        <i class="fas fa-check-circle"></i>
                        <div>
                            <div class="spec-label">Unit Tersedia</div>
                            <div class="spec-value"><?php echo e($car->getTrulyAvailableUnits()); ?> Unit</div>
                        </div>
                    </div>
                    <div class="spec-item">
                        <i class="fas fa-info-circle"></i>
                        <div>
                            <div class="spec-label">Status</div>
                            <div class="spec-value"><?php echo e($car->is_available ? 'Tersedia' : 'Tidak Tersedia'); ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <form method="POST" action="<?php echo e(route('rental.booking.store')); ?>" class="booking-form">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="car_id" value="<?php echo e($car->id); ?>">
            
            <div class="form-section">
                <h2 style="margin-bottom: 1.5rem;"><i class="fas fa-user"></i> Data Pelanggan</h2>
                
                <div class="form-group">
                    <label>Nama Lengkap *</label>
                    <input type="text" name="customer_name" required>
                </div>
                
                <div class="form-group">
                    <label>Nomor Telepon *</label>
                    <input type="tel" name="customer_phone" placeholder="081234567890" required>
                </div>
                
                <div class="form-group">
                    <label>Lokasi Jemput *</label>
                    <input type="text" name="pickup_location" placeholder="Contoh: Hotel, Alamat lengkap" required>
                </div>
            </div>
            
            <div class="form-section calendar-section">
                <h2 style="margin-bottom: 1.5rem;"><i class="fas fa-calendar"></i> Pilih Tanggal & Waktu</h2>
                
                <div class="calendar-container">
                    <div id="calendar-container">
                        <!-- Calendar will be generated here -->
                    </div>
                </div>
                
                <div class="form-group" style="margin-top: 2rem;">
                    <label>Pilih Waktu Jemput *</label>
                    
                    <div style="margin-bottom: 1rem; display: flex; align-items: center; gap: 1rem;">
                        <label style="font-size: 0.95rem; font-weight: 500; display: flex; align-items: center; gap: 0.75rem; cursor: pointer; padding: 1rem 1.25rem; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 0.75rem; transition: all 0.3s; flex: 1; color: white; box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3); position: relative;">
                            <input type="radio" name="time_choice" value="quick" checked onchange="toggleTimeInput()" style="margin: 0; cursor: pointer;">
                            <span style="display: flex; align-items: center;"><i class="fas fa-list-ul" style="margin-right: 0.5rem;"></i>Pilih dari daftar</span>
                        </label>
                        <label style="font-size: 0.95rem; font-weight: 500; display: flex; align-items: center; gap: 0.75rem; cursor: pointer; padding: 1rem 1.25rem; background: #f8f9fa; border-radius: 0.75rem; transition: all 0.3s; flex: 1; border: 2px solid #e5e7eb;">
                            <input type="radio" name="time_choice" value="custom" onchange="toggleTimeInput()" style="margin: 0; cursor: pointer;">
                            <span style="display: flex; align-items: center;"><i class="fas fa-edit" style="margin-right: 0.5rem;"></i>Input manual</span>
                        </label>
                    </div>
                    
                    <div id="quick-time-slots">
                        <div class="time-slots">
                            <div class="time-slot" data-time="08:00">08:00</div>
                            <div class="time-slot" data-time="09:00">09:00</div>
                            <div class="time-slot" data-time="10:00">10:00</div>
                            <div class="time-slot" data-time="11:00">11:00</div>
                            <div class="time-slot" data-time="12:00">12:00</div>
                            <div class="time-slot" data-time="13:00">13:00</div>
                            <div class="time-slot" data-time="14:00">14:00</div>
                            <div class="time-slot" data-time="15:00">15:00</div>
                            <div class="time-slot" data-time="16:00">16:00</div>
                            <div class="time-slot" data-time="17:00">17:00</div>
                            <div class="time-slot" data-time="18:00">18:00</div>
                            <div class="time-slot" data-time="19:00">19:00</div>
                        </div>
                    </div>
                    
                    <div id="custom-time-input" style="display: none;">
                        <input type="time" name="custom_time" id="custom_time" style="width: 100%;" onchange="updateCustomTime()">
                    </div>
                    
                    <input type="hidden" name="pickup_time" id="selected-time" required>
                </div>
                
                <input type="hidden" name="duration_hours" value="24">
            </div>
            
            <div class="form-section">
                <h2 style="margin-bottom: 1.5rem;"><i class="fas fa-credit-card"></i> Paket Harga</h2>
                
                <div class="pricing-options" id="pricing-options">
                    <?php if($car->price_per_day): ?>
                    <div class="pricing-option selected" data-package="per_day" data-price="<?php echo e($car->price_per_day); ?>">
                        <label style="cursor: pointer; flex-grow: 1;">
                            <input type="radio" name="package_type" value="per_day" checked>
                            <strong>Per Hari</strong> - Rp <?php echo e(number_format($car->price_per_day, 0, ',', '.')); ?>

                        </label>
                    </div>
                    <?php endif; ?>
                    
                    <?php if($car->price_per_week): ?>
                    <div class="pricing-option" data-package="per_week" data-price="<?php echo e($car->price_per_week); ?>">
                        <label style="cursor: pointer; flex-grow: 1;">
                            <input type="radio" name="package_type" value="per_week">
                            <strong>Per Minggu</strong> - Rp <?php echo e(number_format($car->price_per_week, 0, ',', '.')); ?>

                        </label>
                    </div>
                    <?php endif; ?>
                    
                    <?php if($car->price_per_month): ?>
                    <div class="pricing-option" data-package="per_month" data-price="<?php echo e($car->price_per_month); ?>">
                        <label style="cursor: pointer; flex-grow: 1;">
                            <input type="radio" name="package_type" value="per_month">
                            <strong>Per Bulan</strong> - Rp <?php echo e(number_format($car->price_per_month, 0, ',', '.')); ?>

                        </label>
                    </div>
                    <?php endif; ?>
                </div>
                
                <div class="form-group">
                    <h3 style="margin-bottom: 1rem;"><i class="fas fa-money-bill-wave"></i> Metode Pembayaran</h3>
                    
                    <div class="payment-methods">
                        <div class="payment-method selected" data-method="transfer">
                            <input type="radio" name="payment_method" value="transfer" id="transfer" checked>
                            <label for="transfer" style="cursor: pointer; flex-grow: 1;">
                                <i class="fas fa-university"></i> Transfer Bank
                            </label>
                        </div>
                        
                        <div class="payment-method" data-method="ewallet">
                            <input type="radio" name="payment_method" value="ewallet" id="ewallet">
                            <label for="ewallet" style="cursor: pointer; flex-grow: 1;">
                                <i class="fas fa-mobile-alt"></i> E-Wallet (DANA/OVO/GoPay)
                            </label>
                        </div>
                        
                        <div class="payment-method" data-method="cash">
                            <input type="radio" name="payment_method" value="cash" id="cash">
                            <label for="cash" style="cursor: pointer; flex-grow: 1;">
                                <i class="fas fa-hand-holding-usd"></i> Cash (Bayar di Lokasi)
                            </label>
                        </div>
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Catatan Tambahan (Opsional)</label>
                    <textarea name="notes" rows="3" placeholder="Contoh: Ada acara pernikahan, butuh 2 unit"></textarea>
                </div>
                
                <input type="hidden" name="pickup_date" id="selected-date" required>
                
                <button type="submit" class="btn-submit">
                    <i class="fas fa-check-circle"></i> 
                    Konfirmasi Booking
                </button>
            </div>
        </form>
    </div>
    
    <script>
        let currentMonth = new Date().getMonth();
        let currentYear = new Date().getFullYear();
        let selectedDate = null;
        let selectedTime = null;
        let unavailableDates = [];
        
        // Load availability
        async function loadAvailability() {
            try {
                const response = await fetch('<?php echo e($availabilityUrl); ?>');
                const data = await response.json();
                unavailableDates = data.unavailable_dates || [];
                renderCalendar();
            } catch (error) {
                console.error('Error loading availability:', error);
            }
        }
        
        function renderCalendar() {
            const container = document.getElementById('calendar-container');
            const month = currentMonth;
            const year = currentYear;
            
            const firstDay = new Date(year, month, 1).getDay();
            const daysInMonth = new Date(year, month + 1, 0).getDate();
            
            let html = `
                <div class="calendar-header">
                    <button onclick="previousMonth()"><i class="fas fa-chevron-left"></i></button>
                    <h3>${new Date(year, month).toLocaleDateString('id-ID', { month: 'long', year: 'numeric' })}</h3>
                    <button onclick="nextMonth()"><i class="fas fa-chevron-right"></i></button>
                </div>
                <div class="calendar-grid">
                    <div class="calendar-day-name">Min</div>
                    <div class="calendar-day-name">Sen</div>
                    <div class="calendar-day-name">Sel</div>
                    <div class="calendar-day-name">Rab</div>
                    <div class="calendar-day-name">Kam</div>
                    <div class="calendar-day-name">Jum</div>
                    <div class="calendar-day-name">Sab</div>
            `;
            
            // Fill empty days
            for (let i = 0; i < firstDay; i++) {
                html += '<div class="calendar-day disabled"></div>';
            }
            
            // Fill calendar days
            const today = new Date();
            for (let day = 1; day <= daysInMonth; day++) {
                const dateStr = `${year}-${String(month + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
                const dateObj = new Date(year, month, day);
                
                let classNames = 'calendar-day';
                
                if (dateObj < today || unavailableDates.includes(dateStr)) {
                    classNames += ' disabled';
                } else if (dateStr === selectedDate) {
                    classNames += ' selected';
                } else {
                    classNames += ' available';
                }
                
                const onclick = dateObj < today || unavailableDates.includes(dateStr) 
                    ? '' 
                    : `onclick="selectDate('${dateStr}')"`;
                
                html += `<div class="${classNames}" ${onclick}>${day}</div>`;
            }
            
            html += '</div>';
            container.innerHTML = html;
        }
        
        function selectDate(date) {
            selectedDate = date;
            document.getElementById('selected-date').value = date;
            renderCalendar();
        }
        
        function previousMonth() {
            currentMonth--;
            if (currentMonth < 0) {
                currentMonth = 11;
                currentYear--;
            }
            renderCalendar();
        }
        
        function nextMonth() {
            currentMonth++;
            if (currentMonth > 11) {
                currentMonth = 0;
                currentYear++;
            }
            renderCalendar();
        }
        
        // Time slot selection
        document.querySelectorAll('.time-slot').forEach(slot => {
            slot.addEventListener('click', function() {
                document.querySelectorAll('.time-slot').forEach(s => s.classList.remove('selected'));
                this.classList.add('selected');
                selectedTime = this.dataset.time;
                document.getElementById('selected-time').value = selectedTime;
            });
        });
        
        // Toggle between quick slots and custom input
        function toggleTimeInput() {
            const timeChoice = document.querySelector('input[name="time_choice"]:checked').value;
            const quickSlots = document.getElementById('quick-time-slots');
            const customInput = document.getElementById('custom-time-input');
            const labels = document.querySelectorAll('input[name="time_choice"]').forEach(radio => {
                const label = radio.closest('label');
                if (radio.value === timeChoice) {
                    label.style.background = 'linear-gradient(135deg, #667eea 0%, #764ba2 100%)';
                    label.style.color = 'white';
                    label.style.borderColor = 'transparent';
                    label.style.boxShadow = '0 4px 12px rgba(102, 126, 234, 0.3)';
                } else {
                    label.style.background = '#f8f9fa';
                    label.style.color = '#1e293b';
                    label.style.borderColor = '#e5e7eb';
                    label.style.boxShadow = 'none';
                }
            });
            
            if (timeChoice === 'custom') {
                quickSlots.style.display = 'none';
                customInput.style.display = 'block';
            } else {
                quickSlots.style.display = 'block';
                customInput.style.display = 'none';
            }
        }
        
        function updateCustomTime() {
            const customTime = document.getElementById('custom_time').value;
            if (customTime) {
                document.getElementById('selected-time').value = customTime;
            }
        }
        
        // Pricing option selection
        document.querySelectorAll('.pricing-option').forEach(option => {
            option.addEventListener('click', function() {
                document.querySelectorAll('.pricing-option').forEach(o => o.classList.remove('selected'));
                this.classList.add('selected');
                this.querySelector('input[type="radio"]').checked = true;
            });
        });
        
        // Payment method selection
        document.querySelectorAll('.payment-method').forEach(method => {
            method.addEventListener('click', function() {
                document.querySelectorAll('.payment-method').forEach(m => m.classList.remove('selected'));
                this.classList.add('selected');
                this.querySelector('input[type="radio"]').checked = true;
            });
        });
        
        // Initialize
        window.addEventListener('DOMContentLoaded', () => {
            loadAvailability();
            setupFormValidation();
        });
        
        // Setup form validation
        function setupFormValidation() {
            const form = document.querySelector('form[method="POST"]');
            if (form) {
                form.addEventListener('submit', function(e) {
                    // Validate payment method
                    const paymentMethod = document.querySelector('input[name="payment_method"]:checked');
                    
                    if (!paymentMethod) {
                        e.preventDefault();
                        alert('Silakan pilih metode pembayaran');
                        return false;
                    }
                    
                    // Validate date selection
                    const selectedDate = document.getElementById('selected-date').value;
                    if (!selectedDate) {
                        e.preventDefault();
                        alert('Silakan pilih tanggal jemput');
                        return false;
                    }
                    
                    // Validate time selection
                    const selectedTime = document.getElementById('selected-time').value;
                    if (!selectedTime) {
                        e.preventDefault();
                        alert('Silakan pilih waktu jemput');
                        return false;
                    }
                    
                    // Form is valid, submit to server
                    // Controller will handle Midtrans redirect automatically
                    console.log('Form validated, submitting...');
                    console.log('Payment method:', paymentMethod.value);
                });
            }
        }
    </script>
</body>
</html>

<?php /**PATH D:\PROJECT KKN\laravel-travel\resources\views/front/rental/booking.blade.php ENDPATH**/ ?>