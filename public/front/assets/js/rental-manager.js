// Rental Page JavaScript with Laravel Backend Integration
class RentalManager {
    constructor() {
        this.cars = [];
        this.filteredCars = [];
        this.currentFilter = 'all';
        this.currentSearch = '';
        this.init();
    }

    async init() {
        await this.loadCars();
        this.setupEventListeners();
        this.renderCars();
        this.setupAnimations();
    }

    // Load cars data from Laravel backend
    async loadCars() {
        try {
            const response = await fetch('/api/cars/data');
            const data = await response.json();
            this.cars = data;
            this.filteredCars = [...this.cars];
        } catch (error) {
            console.error('Error loading cars:', error);
            this.showError('Gagal memuat data mobil. Silakan refresh halaman.');
        }
    }

    // Setup event listeners
    setupEventListeners() {
        // Filter tabs
        this.setupFilterTabs();

        // Search functionality
        this.setupSearch();

        // WhatsApp booking buttons
        this.setupWhatsAppButtons();
    }

    setupFilterTabs() {
        const filterTabs = document.querySelectorAll('.filter-tab');

        filterTabs.forEach(tab => {
            tab.addEventListener('click', async (e) => {
                e.preventDefault();

                // Update active tab
                filterTabs.forEach(t => t.classList.remove('active'));
                tab.classList.add('active');

                // Apply filter
                this.currentFilter = tab.dataset.filter;
                await this.applyFilters();
            });
        });
    }

    setupSearch() {
        const searchInput = document.getElementById('searchInput');
        let searchTimeout;

        if (searchInput) {
            searchInput.addEventListener('input', (e) => {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(async () => {
                    this.currentSearch = e.target.value.toLowerCase();
                    await this.applyFilters();
                }, 300);
            });
        }
    }

    setupWhatsAppButtons() {
        // Event delegation for dynamically created WhatsApp buttons
        document.addEventListener('click', async (e) => {
            if (e.target.closest('.whatsapp-btn')) {
                e.preventDefault();
                const button = e.target.closest('.whatsapp-btn');
                const carSlug = button.dataset.carSlug;
                const brand = button.dataset.brand;
                const model = button.dataset.model;
                const price = button.dataset.price;

                await this.handleWhatsAppBooking(carSlug, brand, model, price);
            }
        });
    }

    // Apply filters and search
    async applyFilters() {
        this.showLoading();

        try {
            const params = new URLSearchParams();
            if (this.currentFilter !== 'all') {
                params.append('type', this.currentFilter);
            }
            if (this.currentSearch) {
                params.append('search', this.currentSearch);
            }

            const response = await fetch(`/api/cars/data?${params.toString()}`);
            const data = await response.json();
            this.filteredCars = data;

            setTimeout(() => {
                this.renderCars();
                this.hideLoading();
            }, 200);

        } catch (error) {
            console.error('Error filtering cars:', error);
            this.hideLoading();
            this.showError('Gagal memfilter data mobil.');
        }
    }

    // Render cars to DOM
    renderCars() {
        const carsGrid = document.getElementById('carsGrid');

        if (!carsGrid) return;

        if (this.filteredCars.length === 0) {
            carsGrid.innerHTML = `
                <div style="grid-column: 1 / -1; text-align: center; padding: 3rem; color: #666;">
                    <h3>Tidak ada mobil yang ditemukan</h3>
                    <p>Coba ubah filter atau kata kunci pencarian Anda</p>
                </div>
            `;
            return;
        }

        carsGrid.innerHTML = this.filteredCars.map(car => this.createCarCard(car)).join('');
        this.animateCards();
    }

    // Create car card HTML
    createCarCard(car) {
        return `
            <div class="car-card" data-type="${car.type}">
                <div class="car-image">
                    ${car.image ? `<img src="${car.image}" alt="${car.full_name}" style="width: 100%; height: 100%; object-fit: cover;">` : ''}
                    <div class="status-badge">${car.status}</div>
                </div>
                <div class="car-content">
                    <h3 class="car-title">${car.brand} ${car.model}</h3>
                    
                    <div class="car-features">
                        <div class="feature">
                            <svg class="feature-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976-2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                            </svg>
                            <span>${car.rating}</span>
                        </div>
                        <div class="feature">
                            <svg class="feature-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                            <span>${car.seats} Kursi</span>
                        </div>
                    </div>
                    
                    <div class="car-footer">
                        <div class="price-info">
                            <div class="price-label">Harga mulai dari</div>
                            <div class="price-value">${car.formatted_price}/Jam</div>
                        </div>
                        
                        <div class="booking-buttons">
                            <a href="/booking/${car.slug}" class="book-btn bank-btn">
                                <span>Pesan via Bank</span>
                                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                                </svg>
                            </a>
                            
                            <button class="book-btn whatsapp-btn" 
                                    data-car-slug="${car.slug}"
                                    data-brand="${car.brand}" 
                                    data-model="${car.model}" 
                                    data-price="${car.pricePerHour}">
                                <span>Pesan via WA</span>
                                <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.488"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        `;
    }

    // Handle WhatsApp booking
    async handleWhatsAppBooking(carSlug, brand, model, price) {
        try {
            // Show loading state
            const button = document.querySelector(`[data-car-slug="${carSlug}"]`);
            const originalText = button.querySelector('span').textContent;
            button.querySelector('span').textContent = 'Loading...';
            button.disabled = true;

            // Get WhatsApp URL from backend
            const response = await fetch(`/api/cars/${carSlug}/whatsapp`);
            const data = await response.json();

            if (response.ok) {
                // Open WhatsApp with the generated URL
                window.open(data.whatsapp_url, '_blank');
            } else {
                this.showError(data.error || 'Gagal membuka WhatsApp');
            }

            // Restore button state
            button.querySelector('span').textContent = originalText;
            button.disabled = false;

        } catch (error) {
            console.error('Error with WhatsApp booking:', error);
            this.showError('Gagal membuka WhatsApp. Silakan coba lagi.');

            // Restore button state
            const button = document.querySelector(`[data-car-slug="${carSlug}"]`);
            button.querySelector('span').textContent = 'Pesan via WA';
            button.disabled = false;
        }
    }

    // Animation functions
    setupAnimations() {
        // Add CSS for animations
        const style = document.createElement('style');
        style.textContent = `
            .car-card {
                animation: fadeInUp 0.6s ease-out forwards;
                opacity: 0;
            }
            .booking-buttons {
                display: flex;
                gap: 8px;
                flex-direction: column;
            }
            .booking-buttons .book-btn {
                font-size: 0.85rem;
                padding: 8px 16px;
            }
            @media (min-width: 480px) {
                .booking-buttons {
                    flex-direction: row;
                }
            }
        `;
        document.head.appendChild(style);
    }

    animateCards() {
        setTimeout(() => {
            const cards = document.querySelectorAll('.car-card');
            cards.forEach((card, index) => {
                setTimeout(() => {
                    card.style.opacity = '1';
                }, index * 100);
            });
        }, 100);
    }

    // Utility functions
    showLoading() {
        const carsGrid = document.getElementById('carsGrid');
        if (carsGrid) {
            carsGrid.style.opacity = '0.5';
        }
    }

    hideLoading() {
        const carsGrid = document.getElementById('carsGrid');
        if (carsGrid) {
            carsGrid.style.opacity = '1';
        }
    }

    showError(message) {
        // You can implement a toast notification or modal here
        console.error(message);
        alert(message); // Simple fallback
    }

    showSuccess(message) {
        // You can implement a toast notification here
        console.log(message);
    }
}

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    new RentalManager();
});