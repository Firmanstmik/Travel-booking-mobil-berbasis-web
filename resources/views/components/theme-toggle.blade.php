{{-- =====================================
     THEME TOGGLE BUTTON COMPONENT
     Dark & Light Mode Switcher
     ===================================== --}}

<style>
    /* Theme Toggle Button Styles */
    .theme-toggle-wrapper {
        position: relative;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .theme-toggle-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 45px;
        height: 45px;
        background-color: var(--card-bg);
        border: 2px solid var(--border-primary);
        border-radius: 12px;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 2px 8px var(--card-shadow);
        position: relative;
        overflow: hidden;
    }

    .theme-toggle-btn:hover {
        border-color: var(--primary-color);
        box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
        transform: translateY(-2px);
    }

    .theme-toggle-btn:active {
        transform: scale(0.95) translateY(0);
    }

    .theme-toggle-btn i {
        font-size: 18px;
        transition: all 0.3s ease;
        z-index: 1;
    }

    /* Sun icon (shows in dark mode) */
    [data-theme-state="dark"] .theme-toggle-btn i {
        color: #fbbf24;
        text-shadow: 0 0 10px rgba(251, 191, 36, 0.5);
        animation: sunRotate 10s linear infinite;
    }

    /* Moon icon (shows in light mode) */
    [data-theme-state="light"] .theme-toggle-btn i {
        color: #64748b;
    }

    /* Hover effects */
    .theme-toggle-btn:hover i {
        transform: scale(1.2);
    }

    [data-theme-state="dark"] .theme-toggle-btn:hover {
        background: linear-gradient(135deg, rgba(251, 191, 36, 0.1), rgba(245, 158, 11, 0.1));
    }

    [data-theme-state="light"] .theme-toggle-btn:hover {
        background: linear-gradient(135deg, rgba(79, 70, 229, 0.05), rgba(99, 102, 241, 0.05));
    }

    /* Background animation */
    .theme-toggle-btn::before {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        width: 0;
        height: 0;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(79, 70, 229, 0.3), transparent);
        transform: translate(-50%, -50%);
        transition: width 0.3s ease, height 0.3s ease;
    }

    .theme-toggle-btn:hover::before {
        width: 100px;
        height: 100px;
    }

    /* Rotation animation for sun */
    @keyframes sunRotate {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }

    /* Click ripple effect */
    .theme-toggle-btn::after {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        width: 5px;
        height: 5px;
        background: rgba(79, 70, 229, 0.5);
        border-radius: 50%;
        transform: translate(-50%, -50%) scale(0);
        opacity: 0;
    }

    .theme-toggle-clicked .theme-toggle-btn::after {
        animation: ripple 0.6s ease-out;
    }

    @keyframes ripple {
        to {
            width: 100px;
            height: 100px;
            opacity: 0;
            transform: translate(-50%, -50%) scale(1);
        }
    }

    /* Optional: Compact version for mobile */
    @media (max-width: 768px) {
        .theme-toggle-btn {
            width: 40px;
            height: 40px;
        }

        .theme-toggle-btn i {
            font-size: 16px;
        }
    }

    /* Tooltip style (optional) */
    .theme-toggle-tooltip {
        position: absolute;
        bottom: -35px;
        left: 50%;
        transform: translateX(-50%) scale(0);
        background-color: var(--card-bg);
        color: var(--text-primary);
        padding: 6px 12px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 500;
        white-space: nowrap;
        box-shadow: 0 4px 12px var(--card-shadow);
        opacity: 0;
        transition: all 0.2s ease;
        pointer-events: none;
        z-index: 1000;
        border: 1px solid var(--border-primary);
    }

    .theme-toggle-wrapper:hover .theme-toggle-tooltip {
        transform: translateX(-50%) scale(1);
        opacity: 1;
    }

    .theme-toggle-tooltip::before {
        content: '';
        position: absolute;
        top: -6px;
        left: 50%;
        transform: translateX(-50%);
        width: 0;
        height: 0;
        border-left: 6px solid transparent;
        border-right: 6px solid transparent;
        border-bottom: 6px solid var(--border-primary);
    }

    /* Alternative: Switch style (can be toggled via variant prop) */
    .theme-toggle-switch {
        width: 60px;
        height: 30px;
        background-color: var(--toggle-bg);
        border-radius: 30px;
        position: relative;
        cursor: pointer;
        transition: all 0.3s ease;
        border: 2px solid var(--border-primary);
    }

    .theme-toggle-switch-slider {
        position: absolute;
        top: 2px;
        left: 2px;
        width: 22px;
        height: 22px;
        background-color: var(--toggle-slider);
        border-radius: 50%;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
    }

    .theme-toggle-switch-slider i {
        font-size: 12px;
        color: #64748b;
    }

    [data-theme-state="dark"] .theme-toggle-switch {
        background-color: var(--primary-color);
    }

    [data-theme-state="dark"] .theme-toggle-switch-slider {
        transform: translateX(30px);
    }

    [data-theme-state="dark"] .theme-toggle-switch-slider i {
        color: #fbbf24;
    }

    .theme-toggle-switch:hover {
        border-color: var(--primary-color);
    }

    /* Accessibility: Focus state */
    .theme-toggle-btn:focus,
    .theme-toggle-switch:focus {
        outline: 2px solid var(--primary-color);
        outline-offset: 2px;
    }

    /* Reduced motion support */
    @media (prefers-reduced-motion: reduce) {
        .theme-toggle-btn,
        .theme-toggle-btn i,
        .theme-toggle-btn::before,
        .theme-toggle-switch,
        .theme-toggle-switch-slider {
            transition: none !important;
            animation: none !important;
        }
    }
</style>

{{-- Default Button Style --}}
@if(!isset($variant) || $variant === 'button')
<div class="theme-toggle-wrapper">
    <button 
        type="button" 
        class="theme-toggle-btn"
        data-theme-toggle
        data-theme-state="light"
        title="Toggle Theme"
        aria-label="Toggle Dark Mode"
    >
        <i class="fas fa-moon"></i>
    </button>
    @if(isset($showTooltip) && $showTooltip)
    <div class="theme-toggle-tooltip">Switch Theme</div>
    @endif
</div>
@endif

{{-- Switch Style --}}
@if(isset($variant) && $variant === 'switch')
<div class="theme-toggle-wrapper">
    <div 
        class="theme-toggle-switch"
        data-theme-toggle
        data-theme-state="light"
        title="Toggle Theme"
        aria-label="Toggle Dark Mode"
        tabindex="0"
        role="switch"
        aria-checked="false"
    >
        <div class="theme-toggle-switch-slider">
            <i class="fas fa-moon"></i>
        </div>
    </div>
</div>
@endif

{{-- Dropdown Item Style (for use in dropdown menus) --}}
@if(isset($variant) && $variant === 'dropdown')
<a 
    href="#" 
    class="dropdown-item d-flex align-items-center gap-2"
    data-theme-toggle
    data-theme-state="light"
>
    <i class="fas fa-moon" style="width: 20px;"></i>
    <span class="theme-toggle-text">Dark Mode</span>
</a>
@endif

{{-- Simple Icon Button (minimal) --}}
@if(isset($variant) && $variant === 'icon')
<button 
    type="button" 
    class="btn btn-link p-2"
    data-theme-toggle
    data-theme-state="light"
    title="Toggle Theme"
    aria-label="Toggle Dark Mode"
    style="text-decoration: none;"
>
    <i class="fas fa-moon fs-5"></i>
</button>
@endif


