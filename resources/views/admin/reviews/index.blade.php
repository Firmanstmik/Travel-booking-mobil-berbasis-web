@extends('layouts.admin')

@section('title', 'Management Review')

@section('content')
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
                            <a href="{{ route('admin.bookings.index') }}" class="btn btn-info btn-lg px-4">
                                <i class="fas fa-calendar-check me-2"></i>Lihat Bookings
                            </a>
                            <button type="button" class="btn btn-success btn-lg px-4" onclick="exportReviews()">
                                <i class="fas fa-download me-2"></i>Export Data
                            </button>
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
                            <div class="small fw-bold text-primary text-uppercase mb-1">Total Review</div>
                            <div class="h4 mb-0 fw-bold text-dark">0</div>
                        </div>
                        <div class="flex-shrink-0">
                            <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                <i class="fas fa-star text-primary"></i>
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
                            <div class="small fw-bold text-success text-uppercase mb-1">Rating Rata-rata</div>
                            <div class="h4 mb-0 fw-bold text-dark">0.0</div>
                        </div>
                        <div class="flex-shrink-0">
                            <div class="bg-success bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                <i class="fas fa-chart-line text-success"></i>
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
                            <div class="small fw-bold text-info text-uppercase mb-1">Review Hari Ini</div>
                            <div class="h4 mb-0 fw-bold text-dark">0</div>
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
                            <div class="small fw-bold text-warning text-uppercase mb-1">Review Bulan Ini</div>
                            <div class="h4 mb-0 fw-bold text-dark">0</div>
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
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label fw-bold text-dark">Filter Rating</label>
                            <select class="form-select" id="ratingFilter">
                                <option value="">Semua Rating</option>
                                <option value="5">5 Bintang</option>
                                <option value="4">4 Bintang</option>
                                <option value="3">3 Bintang</option>
                                <option value="2">2 Bintang</option>
                                <option value="1">1 Bintang</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold text-dark">Filter Kendaraan</label>
                            <select class="form-select" id="vehicleFilter">
                                <option value="">Semua Kendaraan</option>
                                <!-- Vehicle options will be loaded here -->
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold text-dark">Tanggal Mulai</label>
                            <input type="date" class="form-control" id="startDate">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold text-dark">Tanggal Akhir</label>
                            <input type="date" class="form-control" id="endDate">
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-12">
                            <button type="button" class="btn btn-primary" onclick="applyFilters()">
                                <i class="fas fa-search me-1"></i>Terapkan Filter
                            </button>
                            <button type="button" class="btn btn-secondary ms-2" onclick="clearFilters()">
                                <i class="fas fa-times me-1"></i>Reset Filter
                            </button>
                        </div>
                    </div>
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
                            <small>Total: 0 review</small>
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
                                    <th class="px-4 py-3 text-white fw-bold border-0">
                                        <i class="fas fa-cogs text-white me-2"></i>Aksi
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Empty State -->
                                <tr>
                                    <td colspan="5" class="text-center py-5">
                                        <div class="text-muted">
                                            <i class="fas fa-star fa-3x mb-3 text-muted"></i>
                                            <h5>Belum ada review</h5>
                                            <p>Review dari customer akan muncul di sini setelah mereka memberikan rating dan komentar.</p>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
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

@endsection

@section('styles')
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
@endsection

@section('scripts')
<script>
// Filter functions
function applyFilters() {
    const rating = document.getElementById('ratingFilter').value;
    const vehicle = document.getElementById('vehicleFilter').value;
    const startDate = document.getElementById('startDate').value;
    const endDate = document.getElementById('endDate').value;
    
    console.log('Applying filters:', { rating, vehicle, startDate, endDate });
    // Filter logic will be implemented here
}

function clearFilters() {
    document.getElementById('ratingFilter').value = '';
    document.getElementById('vehicleFilter').value = '';
    document.getElementById('startDate').value = '';
    document.getElementById('endDate').value = '';
    
    console.log('Filters cleared');
    // Reload data without filters
}

// Export function
function exportReviews() {
    console.log('Exporting reviews...');
    // Export logic will be implemented here
}

// Review detail functions
function viewReviewDetail(reviewId) {
    console.log('Viewing review detail:', reviewId);
    // Load review detail data
    $('#reviewDetailModal').modal('show');
}

function deleteReview() {
    if (confirm('Apakah Anda yakin ingin menghapus review ini?')) {
        console.log('Deleting review...');
        // Delete logic will be implemented here
    }
}

// Generate star rating display
function generateStars(rating) {
    let stars = '';
    for (let i = 1; i <= 5; i++) {
        if (i <= rating) {
            stars += '<i class="fas fa-star text-warning"></i>';
        } else {
            stars += '<i class="far fa-star text-muted"></i>';
        }
    }
    return stars;
}

// Initialize page
document.addEventListener('DOMContentLoaded', function() {
    console.log('Review management page loaded');
    
    // Set default date range (last 30 days)
    const today = new Date();
    const thirtyDaysAgo = new Date(today.getTime() - (30 * 24 * 60 * 60 * 1000));
    
    document.getElementById('endDate').value = today.toISOString().split('T')[0];
    document.getElementById('startDate').value = thirtyDaysAgo.toISOString().split('T')[0];
});
</script>
@endsection
