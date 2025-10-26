<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Travel - Lombok</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        .car-info {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 10px;
            padding: 15px;
            margin: 10px 0;
        }
        .price-highlight {
            font-size: 1.2em;
            font-weight: bold;
            color: #28a745;
        }
        .recommendation-card {
            border: none;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            transition: transform 0.2s;
            cursor: pointer;
        }
        .recommendation-card:hover {
            transform: translateY(-5px);
        }
        .location-input-group {
            position: relative;
        }
        .location-suggestions {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background: white;
            border: 1px solid #ddd;
            border-top: none;
            max-height: 200px;
            overflow-y: auto;
            z-index: 1000;
            display: none;
        }
        .suggestion-item {
            padding: 10px;
            border-bottom: 1px solid #eee;
            cursor: pointer;
        }
        .suggestion-item:hover {
            background-color: #f8f9fa;
        }
        .contact-buttons {
            position: fixed;
            right: 20px;
            bottom: 20px;
            display: flex;
            flex-direction: column;
            gap: 10px;
            z-index: 1000;
        }
        .contact-btn {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-decoration: none;
            box-shadow: 0 2px 10px rgba(0,0,0,0.3);
            transition: transform 0.2s;
        }
        .contact-btn:hover {
            transform: scale(1.1);
            color: white;
        }
        .whatsapp-btn {
            background-color: #25D366;
        }
        .phone-btn {
            background-color: #007bff;
        }
        .category-header {
            background: linear-gradient(45deg, #28a745, #20c997);
            color: white;
            padding: 8px 16px;
            border-radius: 25px;
            font-weight: bold;
            margin: 15px 0 10px 0;
            display: inline-block;
        }
        .info-note {
            background: linear-gradient(45deg, #17a2b8, #138496);
            color: white;
            padding: 15px;
            border-radius: 10px;
            margin: 15px 0;
        }
        .required {
            color: #dc3545;
        }
        .customer-section {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body class="bg-light">
    <!-- Tombol Kontak -->
    <div class="contact-buttons">
        <a href="#" class="contact-btn whatsapp-btn" onclick="chatWhatsApp(); return false;" title="Chat WhatsApp">
            <i class="fab fa-whatsapp fa-lg"></i>
        </a>
        <a href="#" class="contact-btn phone-btn" onclick="callPhone(); return false;" title="Telepon">
            <i class="fas fa-phone fa-lg"></i>
        </a>
    </div>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0"><i class="fas fa-car"></i> Booking Travel Lombok</h4>
                    </div>
                    <div class="card-body">
                        <form id="bookingForm">
                            <!-- Data Pemesan -->
                            <div class="customer-section">
                                <h5 class="mb-3"><i class="fas fa-user"></i> Data Pemesan</h5>
                                <div class="row">
                                    <div class="col-md-4">
                                        <label for="customer_name" class="form-label">Nama Lengkap <span class="required">*</span></label>
                                        <input type="text" class="form-control" name="customer_name" id="customer_name" required>
                                    </div>
                                    <div class="col-md-4">
                                        <label for="customer_phone" class="form-label">Nomor Telepon <span class="required">*</span></label>
                                        <input type="tel" class="form-control" name="customer_phone" id="customer_phone" 
                                               placeholder="08xxxxxxxxxx" required pattern="[0-9]{10,13}">
                                    </div>
                                    <div class="col-md-4">
                                        <label for="customer_email" class="form-label">Email</label>
                                        <input type="email" class="form-control" name="customer_email" id="customer_email">
                                    </div>
                                </div>
                            </div>

                            <!-- Pilih Mobil -->
                            <!-- Pilih Mobil -->
<div class="row mb-4">
    <div class="col-12">
        <label for="car_id" class="form-label">Pilih Mobil <span class="required">*</span></label>
        <select class="form-select @error('car_id') is-invalid @enderror" name="car_id" id="car_id" required onchange="updateCarInfo()">
            <option value="">-- Pilih Mobil --</option>
            @foreach($cars as $car)
                <option value="{{ $car->id }}" 
                        data-brand="{{ $car->brand }}" 
                        data-model="{{ $car->model }}" 
                        data-price="{{ $car->price_per_hour }}"
                        data-capacity="{{ $car->capacity ?? 5 }}"
                        data-transmission="{{ $car->transmission ?? 'Automatic' }}"
                        {{ old('car_id') == $car->id ? 'selected' : '' }}>
                    {{ $car->brand }} {{ $car->model }} - Rp {{ number_format($car->price_per_hour, 0, ',', '.') }}/jam
                </option>
            @endforeach
        </select>
        @error('car_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
        
        <!-- Info Mobil -->
        <div id="carInfo" class="car-info" style="display: none;">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h5 id="carName">-</h5>
                    <p class="mb-0">Kapasitas: <span id="carCapacity">-</span> penumpang | Transmisi: <span id="carTransmission">-</span> | Termasuk Driver</p>
                </div>
                <div class="col-md-4 text-md-end">
                    <div class="price-highlight" id="carPriceDisplay">Rp 0/jam</div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Update JavaScript untuk menggunakan data dari database
    function updateCarInfo() {
        const carSelect = document.getElementById('car_id');
        const carInfo = document.getElementById('carInfo');
        
        if (carSelect.value) {
            const selectedOption = carSelect.selectedOptions[0];
            const price = parseInt(selectedOption.dataset.price);
            const brand = selectedOption.dataset.brand;
            const model = selectedOption.dataset.model;
            const capacity = selectedOption.dataset.capacity;
            const transmission = selectedOption.dataset.transmission;
            
            document.getElementById('carName').textContent = `${brand} ${model}`;
            document.getElementById('carCapacity').textContent = capacity;
            document.getElementById('carTransmission').textContent = transmission;
            document.getElementById('carPriceDisplay').textContent = `Rp ${price.toLocaleString('id-ID')}/jam`;
            
            carInfo.style.display = 'block';
            calculatePrice();
        } else {
            carInfo.style.display = 'none';
        }
    }

    // Hapus object carDetails yang hardcoded dan ganti dengan dynamic data
    function calculatePrice() {
        const carSelect = document.getElementById('car_id');
        const durationHours = document.getElementById('duration_hours').value;
        
        if (carSelect.value && durationHours) {
            const selectedOption = carSelect.selectedOptions[0];
            const pricePerHour = parseInt(selectedOption.dataset.price);
            const totalPrice = pricePerHour * parseInt(durationHours);
            
            document.getElementById('time_price').textContent = `Rp ${totalPrice.toLocaleString('id-ID')}`;
            document.getElementById('total_price').textContent = `Rp ${totalPrice.toLocaleString('id-ID')}`;
            document.getElementById('total_price_input').value = totalPrice;
        } else {
            document.getElementById('time_price').textContent = 'Rp 0';
            document.getElementById('total_price').textContent = 'Rp 0';
            document.getElementById('total_price_input').value = '0';
        }
    }

    // Auto-load car info jika ada old value (setelah validation error)
    document.addEventListener('DOMContentLoaded', function() {
        const carSelect = document.getElementById('car_id');
        if (carSelect.value) {
            updateCarInfo();
        }
    });
</script>

                            <!-- Lokasi -->
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <label for="pickup_location" class="form-label">Lokasi Penjemputan <span class="required">*</span></label>
                                    <div class="location-input-group">
                                        <input type="text" class="form-control" name="pickup_location" id="pickup_location" 
                                               placeholder="Masukkan alamat penjemputan" required autocomplete="off">
                                        <div id="pickupSuggestions" class="location-suggestions"></div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="destination_location" class="form-label">Lokasi Tujuan <span class="required">*</span></label>
                                    <div class="location-input-group">
                                        <input type="text" class="form-control" name="destination_location" id="destination_location" 
                                               placeholder="Masukkan alamat tujuan" required autocomplete="off">
                                        <div id="destinationSuggestions" class="location-suggestions"></div>
                                    </div>
                                </div>
                            </div>

                            <!-- Info Jarak -->
                            <div class="info-note">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-info-circle fa-2x me-3"></i>
                                    <div>
                                        <h6 class="mb-1">Informasi Biaya Jarak</h6>
                                        <p class="mb-0">Biaya tambahan berdasarkan jarak perjalanan akan diinformasikan oleh driver saat di mobil. Tarif standar Rp 5.000 per kilometer.</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Rekomendasi Tempat Tujuan -->
                            <div class="row mb-4">
                                <div class="col-12">
                                    <h6><i class="fas fa-star text-warning"></i> Rekomendasi Tempat Tujuan Populer</h6>
                                    
                                    <!-- Pantai & Alam -->
                                    <div class="category-header">🏖️ Pantai & Wisata Alam</div>
                                    <div class="row">
                                        <div class="col-md-4 mb-3">
                                            <div class="card recommendation-card" onclick="selectDestination('Kuta Beach, Lombok Tengah')">
                                                <div class="card-body text-center">
                                                    <i class="fas fa-umbrella-beach fa-2x text-info mb-2"></i>
                                                    <h6>Pantai Kuta</h6>
                                                    <small class="text-muted">Lombok Tengah</small>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <div class="card recommendation-card" onclick="selectDestination('Pantai Tanjung Aan, Lombok Tengah')">
                                                <div class="card-body text-center">
                                                    <i class="fas fa-water fa-2x text-warning mb-2"></i>
                                                    <h6>Pantai Tanjung Aan</h6>
                                                    <small class="text-muted">Lombok Tengah</small>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <div class="card recommendation-card" onclick="selectDestination('Bukit Merese, Lombok Tengah')">
                                                <div class="card-body text-center">
                                                    <i class="fas fa-mountain fa-2x text-success mb-2"></i>
                                                    <h6>Bukit Merese</h6>
                                                    <small class="text-muted">Lombok Tengah</small>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <div class="card recommendation-card" onclick="selectDestination('Senggigi Beach, Lombok Barat')">
                                                <div class="card-body text-center">
                                                    <i class="fas fa-sun fa-2x text-danger mb-2"></i>
                                                    <h6>Pantai Senggigi</h6>
                                                    <small class="text-muted">Lombok Barat</small>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <div class="card recommendation-card" onclick="selectDestination('Gili Trawangan, Lombok Utara')">
                                                <div class="card-body text-center">
                                                    <i class="fas fa-fish fa-2x text-info mb-2"></i>
                                                    <h6>Gili Trawangan</h6>
                                                    <small class="text-muted">Lombok Utara</small>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <div class="card recommendation-card" onclick="selectDestination('Pantai Selong Belanak, Lombok Tengah')">
                                                <div class="card-body text-center">
                                                    <i class="fas fa-swimmer fa-2x text-primary mb-2"></i>
                                                    <h6>Selong Belanak</h6>
                                                    <small class="text-muted">Lombok Tengah</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Wisata Budaya & Sejarah -->
                                    <div class="category-header">🏛️ Wisata Budaya & Sejarah</div>
                                    <div class="row">
                                        <div class="col-md-4 mb-3">
                                            <div class="card recommendation-card" onclick="selectDestination('Dusun Sade, Rembitan, Lombok Tengah')">
                                                <div class="card-body text-center">
                                                    <i class="fas fa-home fa-2x text-warning mb-2"></i>
                                                    <h6>Dusun Sade</h6>
                                                    <small class="text-muted">Desa adat Sasak</small>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <div class="card recommendation-card" onclick="selectDestination('Masjid Kuno Bayan Beleq, Lombok Utara')">
                                                <div class="card-body text-center">
                                                    <i class="fas fa-mosque fa-2x text-success mb-2"></i>
                                                    <h6>Masjid Bayan Beleq</h6>
                                                    <small class="text-muted">Masjid bersejarah</small>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <div class="card recommendation-card" onclick="selectDestination('Makam Wali Nyatoq, Lombok Tengah')">
                                                <div class="card-body text-center">
                                                    <i class="fas fa-landmark fa-2x text-secondary mb-2"></i>
                                                    <h6>Makam Wali Nyatoq</h6>
                                                    <small class="text-muted">Situs bersejarah</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Transportasi -->
                                    <div class="category-header">✈️ Transportasi</div>
                                    <div class="row">
                                        <div class="col-md-4 mb-3">
                                            <div class="card recommendation-card" onclick="selectDestination('Bandara Internasional Lombok, Lombok Tengah')">
                                                <div class="card-body text-center">
                                                    <i class="fas fa-plane fa-2x text-primary mb-2"></i>
                                                    <h6>Bandara Lombok</h6>
                                                    <small class="text-muted">Lombok Tengah</small>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <div class="card recommendation-card" onclick="selectDestination('Mataram City Center, Lombok Barat')">
                                                <div class="card-body text-center">
                                                    <i class="fas fa-city fa-2x text-info mb-2"></i>
                                                    <h6>Kota Mataram</h6>
                                                    <small class="text-muted">Lombok Barat</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Tanggal, Waktu dan Durasi -->
                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <label for="pickup_date" class="form-label">Tanggal Penjemputan <span class="required">*</span></label>
                                    <input type="date" class="form-control" name="pickup_date" id="pickup_date" required>
                                </div>
                                <div class="col-md-4">
                                    <label for="pickup_time" class="form-label">Waktu Penjemputan <span class="required">*</span></label>
                                    <input type="time" class="form-control" name="pickup_time" id="pickup_time" required>
                                </div>
                                <div class="col-md-4">
                                    <label for="duration_hours" class="form-label">Berapa Jam <span class="required">*</span></label>
                                    <select class="form-select" name="duration_hours" id="duration_hours" required onchange="calculatePrice()">
                                        <option value="">-- Pilih Durasi --</option>
                                        <option value="1">1 Jam</option>
                                        <option value="2">2 Jam</option>
                                        <option value="3">3 Jam</option>
                                        <option value="4">4 Jam</option>
                                        <option value="5">5 Jam</option>
                                        <option value="6">6 Jam</option>
                                        <option value="8">8 Jam (Setengah Hari)</option>
                                        <option value="12">12 Jam (Full Day)</option>
                                        <option value="24">24 Jam (2 Hari 1 Malam)</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Metode Pembayaran -->
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="payment_method" class="form-label">Metode Pembayaran <span class="required">*</span></label>
                                    <select class="form-select" name="payment_method" id="payment_method" required>
                                        <option value="">-- Pilih Metode --</option>
                                        <option value="cash">Tunai</option>
                                        <option value="transfer">Transfer Bank</option>
                                        <option value="qris">QRIS</option>
                                        <option value="ewallet">E-Wallet</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="notes" class="form-label">Catatan Tambahan</label>
                                    <textarea class="form-control" name="notes" id="notes" rows="3" 
                                              placeholder="Catatan khusus untuk booking Anda..."></textarea>
                                </div>
                            </div>

                            <!-- Ringkasan Harga -->
                            <div class="card bg-light mb-3">
                                <div class="card-body">
                                    <h6 class="card-title"><i class="fas fa-calculator"></i> Ringkasan Booking</h6>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <p class="mb-1"><strong>Pemesan:</strong> <span id="customerSummary">-</span></p>
                                            <p class="mb-1"><strong>Mobil:</strong> <span id="selectedCar">-</span></p>
                                            <p class="mb-1"><strong>Dari:</strong> <span id="fromLocation">-</span></p>
                                            <p class="mb-1"><strong>Ke:</strong> <span id="toLocation">-</span></p>
                                            <p class="mb-1"><strong>Durasi:</strong> <span id="durationSummary">-</span></p>
                                        </div>
                                        <div class="col-md-6">
                                            <p class="mb-1"><strong>Biaya Sewa (Waktu):</strong> <span id="time_price">Rp 0</span></p>
                                            <p class="mb-1 text-muted"><small>* Biaya jarak akan dihitung di mobil</small></p>
                                            <hr>
                                            <p class="mb-0"><strong>Total Sementara:</strong> <span id="total_price" class="text-primary h5">Rp 0</span></p>
                                            <!-- Hidden field untuk total price -->
                                            <input type="hidden" name="total_price" id="total_price_input" value="0">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Submit Button -->
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="fas fa-credit-card"></i> Lanjut ke Pembayaran
                                </button>
                                <button type="button" class="btn btn-outline-secondary" onclick="window.history.back()">
                                    <i class="fas fa-arrow-left"></i> Kembali
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
    <script>
        // Data mobil dengan detail lengkap
        const carDetails = {
            "1": { brand: "Toyota", model: "Avanza", capacity: 7, transmission: "Manual" },
            "2": { brand: "Honda", model: "Jazz", capacity: 4, transmission: "Automatic" },
            "3": { brand: "Toyota", model: "Innova", capacity: 7, transmission: "Automatic" },
            "4": { brand: "Mitsubishi", model: "Pajero", capacity: 7, transmission: "Automatic" },
            "5": { brand: "BMW", model: "X3", capacity: 5, transmission: "Automatic" }
        };

        // Data lokasi populer untuk suggestions
        const popularLocations = [
            "Bandara Internasional Lombok, Lombok Tengah",
            "Hotel Kuta Beach Heritage, Kuta Mandalika",
            "Hotel Novotel Lombok Resort, Kuta Mandalika",
            "Kuta Beach, Lombok Tengah",
            "Pantai Tanjung Aan, Lombok Tengah", 
            "Bukit Merese, Lombok Tengah",
            "Dusun Sade, Rembitan, Lombok Tengah",
            "Masjid Kuno Bayan Beleq, Lombok Utara",
            "Makam Wali Nyatoq, Lombok Tengah",
            "Pantai Selong Belanak, Lombok Tengah",
            "Gili Trawangan, Lombok Utara",
            "Senggigi Beach, Lombok Barat",
            "Mataram City Center, Lombok Barat",
            "Pasar Tradisional Rembitan, Lombok Tengah",
            "Hotel Rinjani Lodge, Senaru",
            "Traditional Sasak Village, Sukarare"
        ];

        // Set minimum date to today
        const today = new Date().toISOString().split('T')[0];
        document.getElementById('pickup_date').min = today;
        
        function updateCarInfo() {
            const carSelect = document.getElementById('car_id');
            const carInfo = document.getElementById('carInfo');
            
            if (carSelect.value) {
                const selectedOption = carSelect.selectedOptions[0];
                const carId = carSelect.value;
                const price = parseInt(selectedOption.dataset.price);
                const details = carDetails[carId];
                
                document.getElementById('carName').textContent = `${details.brand} ${details.model}`;
                document.getElementById('carCapacity').textContent = details.capacity;
                document.getElementById('carTransmission').textContent = details.transmission;
                document.getElementById('carPriceDisplay').textContent = `Rp ${price.toLocaleString('id-ID')}/jam`;
                
                carInfo.style.display = 'block';
                calculatePrice();
            } else {
                carInfo.style.display = 'none';
            }
        }

        function selectDestination(destination) {
            document.getElementById('destination_location').value = destination;
            updateSummary();
        }

        function setupLocationSuggestions(inputId, suggestionsId) {
            const input = document.getElementById(inputId);
            const suggestions = document.getElementById(suggestionsId);

            input.addEventListener('input', function() {
                const value = this.value.toLowerCase();
                if (value.length < 2) {
                    suggestions.style.display = 'none';
                    return;
                }

                const filtered = popularLocations.filter(location => 
                    location.toLowerCase().includes(value)
                );

                if (filtered.length > 0) {
                    suggestions.innerHTML = filtered.map(location => 
                        `<div class="suggestion-item" onclick="selectLocation('${inputId}', '${location}')">${location}</div>`
                    ).join('');
                    suggestions.style.display = 'block';
                } else {
                    suggestions.style.display = 'none';
                }
            });

            input.addEventListener('blur', function() {
                setTimeout(() => {
                    suggestions.style.display = 'none';
                }, 200);
            });

            input.addEventListener('focus', function() {
                if (this.value.length >= 2) {
                    const event = new Event('input');
                    this.dispatchEvent(event);
                }
            });
        }

        function selectLocation(inputId, location) {
            document.getElementById(inputId).value = location;
            document.getElementById(inputId.replace('_location', 'Suggestions')).style.display = 'none';
            updateSummary();
        }

        function updateSummary() {
            const customerName = document.getElementById('customer_name').value;
            const customerPhone = document.getElementById('customer_phone').value;
            const carSelect = document.getElementById('car_id');
            const pickupLocation = document.getElementById('pickup_location').value;
            const destinationLocation = document.getElementById('destination_location').value;
            const durationHours = document.getElementById('duration_hours').value;

            // Update customer summary
            if (customerName || customerPhone) {
                document.getElementById('customerSummary').textContent = `${customerName} (${customerPhone})`;
            } else {
                document.getElementById('customerSummary').textContent = '-';
            }

            if (carSelect.value) {
                const selectedOption = carSelect.selectedOptions[0];
                document.getElementById('selectedCar').textContent = selectedOption.textContent.split(' - ')[0];
            }

            document.getElementById('fromLocation').textContent = pickupLocation || '-';
            document.getElementById('toLocation').textContent = destinationLocation || '-';
            document.getElementById('durationSummary').textContent = durationHours ? `${durationHours} Jam` : '-';
        }

        function calculatePrice() {
            const carSelect = document.getElementById('car_id');
            const durationHours = document.getElementById('duration_hours').value;
            
            if (carSelect.value && durationHours) {
                const selectedOption = carSelect.selectedOptions[0];
                const pricePerHour = parseInt(selectedOption.dataset.price);
                const totalPrice = pricePerHour * parseInt(durationHours);
                
                document.getElementById('time_price').textContent = `Rp ${totalPrice.toLocaleString('id-ID')}`;
                document.getElementById('total_price').textContent = `Rp ${totalPrice.toLocaleString('id-ID')}`;
                document.getElementById('total_price_input').value = totalPrice;
            } else {
                document.getElementById('time_price').textContent = 'Rp 0';
                document.getElementById('total_price').textContent = 'Rp 0';
                document.getElementById('total_price_input').value = '0';
            }
        }

        function chatWhatsApp() {
            const customerName = document.getElementById('customer_name').value || 'Calon Customer';
            const carSelect = document.getElementById('car_id');
            const pickupLocation = document.getElementById('pickup_location').value;
            const destinationLocation = document.getElementById('destination_location').value;
            const pickupDate = document.getElementById('pickup_date').value;
            const pickupTime = document.getElementById('pickup_time').value;
            const duration = document.getElementById('duration_hours').value;
            
            let message = `Halo! Saya ${customerName} ingin booking travel Lombok.\n\n`;
            
            if (carSelect.value) {
                message += `🚗 Mobil: ${carSelect.selectedOptions[0].textContent}\n`;
            }
            if (pickupLocation) {
                message += `📍 Dari: ${pickupLocation}\n`;
            }
            if (destinationLocation) {
                message += `🎯 Ke: ${destinationLocation}\n`;
            }
            if (pickupDate && pickupTime) {
                message += `📅 Tanggal: ${pickupDate} ${pickupTime}\n`;
            }
            if (duration) {
                message += `⏰ Durasi: ${duration} jam\n`;
            }
            
            message += `\nMohon informasi lebih lanjut. Terima kasih!`;
            
            const whatsappUrl = `https://wa.me/6281234567890?text=${encodeURIComponent(message)}`;
            window.open(whatsappUrl, '_blank');
        }

        function callPhone() {
            window.open('tel:+6281234567890', '_self');
        }

        // Setup location suggestions
        setupLocationSuggestions('pickup_location', 'pickupSuggestions');
        setupLocationSuggestions('destination_location', 'destinationSuggestions');

        // Event listeners for real-time summary updates
        document.getElementById('customer_name').addEventListener('input', updateSummary);
        document.getElementById('customer_phone').addEventListener('input', updateSummary);
        document.getElementById('pickup_location').addEventListener('input', updateSummary);
        document.getElementById('destination_location').addEventListener('input', updateSummary);
        document.getElementById('duration_hours').addEventListener('change', updateSummary);

        // Form submission handler
        document.getElementById('bookingForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Validasi form
            const requiredFields = ['customer_name', 'customer_phone', 'car_id', 'pickup_location', 'destination_location', 'pickup_date', 'pickup_time', 'duration_hours', 'payment_method'];
            let isValid = true;
            
            requiredFields.forEach(fieldId => {
                const field = document.getElementById(fieldId);
                if (!field.value.trim()) {
                    field.classList.add('is-invalid');
                    isValid = false;
                } else {
                    field.classList.remove('is-invalid');
                }
            });
            
            // Validasi nomor telepon
            const phoneField = document.getElementById('customer_phone');
            const phonePattern = /^[0-9]{10,13}$/;
            if (phoneField.value && !phonePattern.test(phoneField.value)) {
                phoneField.classList.add('is-invalid');
                alert('Nomor telepon harus berupa angka 10-13 digit');
                return;
            }
            
            if (!isValid) {
                alert('Mohon lengkapi semua field yang wajib diisi (*)');
                return;
            }
            
            // Konfirmasi booking
            const customerName = document.getElementById('customer_name').value;
            const carName = document.getElementById('car_id').selectedOptions[0].textContent.split(' - ')[0];
            const totalPrice = document.getElementById('total_price').textContent;
            
            const confirmMessage = `Konfirmasi booking:\n\nNama: ${customerName}\nMobil: ${carName}\nTotal: ${totalPrice}\n\nLanjutkan ke pembayaran?`;
            
            if (confirm(confirmMessage)) {
                // Simulasi pengiriman data - bisa diganti dengan AJAX ke server
                alert('Booking berhasil! Anda akan dihubungi dalam 5 menit untuk konfirmasi pembayaran.');
                
                // Auto WhatsApp dengan data lengkap
                chatWhatsApp();
                
                // Reset form (optional)
                // this.reset();
                // document.getElementById('carInfo').style.display = 'none';
            }
        });

        // Format currency input real-time (jika diperlukan)
        function formatCurrency(num) {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                minimumFractionDigits: 0
            }).format(num);
        }

        // Auto-hide suggestions when clicking outside
        document.addEventListener('click', function(e) {
            if (!e.target.closest('.location-input-group')) {
                document.querySelectorAll('.location-suggestions').forEach(el => {
                    el.style.display = 'none';
                });
            }
        });

        // Prevent form submission on Enter in location inputs to avoid interfering with suggestions
        document.querySelectorAll('.location-input-group input').forEach(input => {
            input.addEventListener('keydown', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                }
            });
        });

        console.log('Booking Travel Lombok - Script loaded successfully');
    </script>
</body>
</html>