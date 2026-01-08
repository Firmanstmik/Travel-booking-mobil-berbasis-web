/**
 * =====================================
 * THEME TOGGLE SYSTEM
 * Dark & Light Mode Handler
 * Atlas Transport Travel Mobil
 * =====================================
 */

(function() {
    'use strict';

    class ThemeManager {
        constructor() {
            this.STORAGE_KEY = 'atlas-transport-theme';
            this.THEME_LIGHT = 'light';
            this.THEME_DARK = 'dark';
            this.currentTheme = this.THEME_LIGHT;
            
            this.init();
        }

        /**
         * Initialize theme system
         */
        init() {
            // Load saved theme or use system preference
            this.loadTheme();
            
            // Apply theme immediately to prevent flash
            this.applyTheme(this.currentTheme, false);
            
            // Wait for DOM to be fully loaded
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', () => {
                    this.setupToggleButtons();
                    this.setupSystemThemeDetection();
                });
            } else {
                this.setupToggleButtons();
                this.setupSystemThemeDetection();
            }
        }

        /**
         * Load theme from localStorage or system preference
         */
        loadTheme() {
            // First, check localStorage
            const savedTheme = localStorage.getItem(this.STORAGE_KEY);
            
            if (savedTheme) {
                this.currentTheme = savedTheme;
            } else {
                // Check system preference
                if (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) {
                    this.currentTheme = this.THEME_DARK;
                } else {
                    this.currentTheme = this.THEME_LIGHT;
                }
                
                // Save detected theme
                this.saveTheme(this.currentTheme);
            }
        }

        /**
         * Save theme to localStorage
         */
        saveTheme(theme) {
            localStorage.setItem(this.STORAGE_KEY, theme);
        }

        /**
         * Apply theme to document
         */
        applyTheme(theme, animate = true) {
            this.currentTheme = theme;
            
            // Add transition class for smooth animation
            if (animate) {
                document.documentElement.classList.add('theme-transitioning');
            }
            
            // Apply theme
            if (theme === this.THEME_DARK) {
                document.documentElement.setAttribute('data-theme', 'dark');
            } else {
                document.documentElement.removeAttribute('data-theme');
            }
            
            // Save to localStorage
            this.saveTheme(theme);
            
            // Update toggle buttons state
            this.updateToggleButtons();
            
            // Remove transition class after animation
            if (animate) {
                setTimeout(() => {
                    document.documentElement.classList.remove('theme-transitioning');
                }, 300);
            }
            
            // Dispatch custom event for other scripts to listen
            window.dispatchEvent(new CustomEvent('themeChanged', { 
                detail: { theme: theme } 
            }));
            
            console.log(`🎨 Theme switched to: ${theme}`);
        }

        /**
         * Toggle between light and dark theme
         */
        toggleTheme() {
            const newTheme = this.currentTheme === this.THEME_LIGHT 
                ? this.THEME_DARK 
                : this.THEME_LIGHT;
            
            this.applyTheme(newTheme);
        }

        /**
         * Setup toggle button event listeners
         */
        setupToggleButtons() {
            const toggleButtons = document.querySelectorAll('[data-theme-toggle]');
            
            toggleButtons.forEach(button => {
                // Remove any existing listeners
                button.removeEventListener('click', this.handleToggleClick);
                
                // Add click listener
                button.addEventListener('click', (e) => {
                    e.preventDefault();
                    this.toggleTheme();
                    
                    // Add click animation
                    button.classList.add('theme-toggle-clicked');
                    setTimeout(() => {
                        button.classList.remove('theme-toggle-clicked');
                    }, 300);
                });
            });
            
            // Update initial state
            this.updateToggleButtons();
        }

        /**
         * Update toggle buttons visual state
         */
        updateToggleButtons() {
            const toggleButtons = document.querySelectorAll('[data-theme-toggle]');
            
            toggleButtons.forEach(button => {
                const icon = button.querySelector('i');
                const text = button.querySelector('.theme-toggle-text');
                
                if (this.currentTheme === this.THEME_DARK) {
                    // Dark mode active
                    button.setAttribute('data-theme-state', 'dark');
                    button.setAttribute('title', 'Switch to Light Mode');
                    button.setAttribute('aria-label', 'Switch to Light Mode');
                    
                    if (icon) {
                        icon.className = 'fas fa-sun';
                    }
                    
                    if (text) {
                        text.textContent = 'Light Mode';
                    }
                } else {
                    // Light mode active
                    button.setAttribute('data-theme-state', 'light');
                    button.setAttribute('title', 'Switch to Dark Mode');
                    button.setAttribute('aria-label', 'Switch to Dark Mode');
                    
                    if (icon) {
                        icon.className = 'fas fa-moon';
                    }
                    
                    if (text) {
                        text.textContent = 'Dark Mode';
                    }
                }
            });
        }

        /**
         * Setup system theme detection (auto-update when system theme changes)
         */
        setupSystemThemeDetection() {
            if (window.matchMedia) {
                const darkModeQuery = window.matchMedia('(prefers-color-scheme: dark)');
                
                // Listen for system theme changes
                darkModeQuery.addEventListener('change', (e) => {
                    // Only auto-switch if user hasn't manually set a preference
                    const savedTheme = localStorage.getItem(this.STORAGE_KEY);
                    
                    if (!savedTheme) {
                        const newTheme = e.matches ? this.THEME_DARK : this.THEME_LIGHT;
                        this.applyTheme(newTheme);
                    }
                });
            }
        }

        /**
         * Get current theme
         */
        getTheme() {
            return this.currentTheme;
        }

        /**
         * Check if dark mode is active
         */
        isDarkMode() {
            return this.currentTheme === this.THEME_DARK;
        }

        /**
         * Force set theme (useful for theme selectors)
         */
        setTheme(theme) {
            if (theme === this.THEME_DARK || theme === this.THEME_LIGHT) {
                this.applyTheme(theme);
            } else {
                console.error(`Invalid theme: ${theme}. Use '${this.THEME_LIGHT}' or '${this.THEME_DARK}'.`);
            }
        }
    }

    // Initialize Theme Manager
    window.themeManager = new ThemeManager();

    // Global helper functions
    window.toggleTheme = function() {
        window.themeManager.toggleTheme();
    };

    window.getTheme = function() {
        return window.themeManager.getTheme();
    };

    window.setTheme = function(theme) {
        window.themeManager.setTheme(theme);
    };

    window.isDarkMode = function() {
        return window.themeManager.isDarkMode();
    };

    // Auto-initialize on page load
    console.log('🌓 Theme Manager initialized');
    console.log(`Current theme: ${window.themeManager.getTheme()}`);
    console.log('Available functions: toggleTheme(), getTheme(), setTheme(theme), isDarkMode()');

})();

/**
 * Additional CSS for theme toggle animation
 * This will be injected into the page
 */
const themeToggleStyles = `
    /* Theme transition animation */
    .theme-transitioning,
    .theme-transitioning * {
        transition: background-color 0.3s ease, 
                    color 0.3s ease, 
                    border-color 0.3s ease,
                    box-shadow 0.3s ease !important;
    }

    /* Toggle button click animation */
    .theme-toggle-clicked {
        transform: scale(0.95) rotate(180deg);
        transition: transform 0.3s ease;
    }

    /* Toggle button base styles */
    [data-theme-toggle] {
        cursor: pointer;
        transition: all 0.3s ease;
    }

    [data-theme-toggle]:hover {
        transform: scale(1.05);
    }

    [data-theme-toggle]:active {
        transform: scale(0.95);
    }

    /* Icon animation */
    [data-theme-toggle] i {
        transition: transform 0.3s ease;
    }

    [data-theme-toggle]:hover i {
        transform: rotate(15deg);
    }

    [data-theme-state="dark"] i {
        color: #fbbf24;
    }

    [data-theme-state="light"] i {
        color: #64748b;
    }
`;

// Inject styles
const styleSheet = document.createElement('style');
styleSheet.textContent = themeToggleStyles;
document.head.appendChild(styleSheet);


