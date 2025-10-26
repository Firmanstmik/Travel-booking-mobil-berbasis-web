@extends('layouts.admin')

@section('title', 'Manajemen Review')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h3 mb-0 text-dark fw-bold">
                <i class="fas fa-star text-primary me-2"></i>
                Manajemen Review
            </h1>
            <p class="text-muted mb-0">Kelola review dan rating dari customer</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <button class="btn btn-outline-primary btn-sm" onclick="refreshReviews()">
                <i class="fas fa-sync-alt me-1"></i>Refresh
            </button>
            <button class="btn btn-outline-success btn-sm" onclick="bulkApprove()">
                <i class="fas fa-check-double me-1"></i>Setujui Semua
            </button>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row g-3 mb-4">
        <div class="col-xl-2 col-md-4 col-sm-6 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <div class="small fw-bold text-primary text-uppercase mb-1">Total Review</div>
                            <div class="h4 mb-0 fw-bold text-dark">{{ $stats['total_reviews'] }}</div>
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

        <div class="col-xl-2 col-md-4 col-sm-6 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <div class="small fw-bold text-warning text-uppercase mb-1">Menunggu</div>
                            <div class="h4 mb-0 fw-bold text-dark">{{ $stats['pending_reviews'] }}</div>
                        </div>
                        <div class="flex-shrink-0">
                            <div class="bg-warning bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                <i class="fas fa-clock text-warning"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-md-4 col-sm-6 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <div class="small fw-bold text-success text-uppercase mb-1">Disetujui</div>
                            <div class="h4 mb-0 fw-bold text-dark">{{ $stats['approved_reviews'] }}</div>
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

        <div class="col-xl-2 col-md-4 col-sm-6 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <div class="small fw-bold text-danger text-uppercase mb-1">Ditolak</div>
                            <div class="h4 mb-0 fw-bold text-dark">{{ $stats['rejected_reviews'] }}</div>
                        </div>
                        <div class="flex-shrink-0">
                            <div class="bg-danger bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                <i class="fas fa-times-circle text-danger"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-md-4 col-sm-6 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <div class="small fw-bold text-info text-uppercase mb-1">Rating Rata-rata</div>
                            <div class="h4 mb-0 fw-bold text-dark">{{ number_format($stats['average_rating'], 1) }}</div>
                        </div>
                        <div class="flex-shrink-0">
                            <div class="bg-info bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                <i class="fas fa-star-half-alt text-info"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-md-4 col-sm-6 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <div class="small fw-bold text-secondary text-uppercase mb-1">5 Bintang</div>
                            <div class="h4 mb-0 fw-bold text-dark">{{ $stats['five_star_reviews'] }}</div>
                        </div>
                        <div class="flex-shrink-0">
                            <div class="bg-secondary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                <i class="fas fa-star text-warning"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-light border-0 py-3">
            <h6 class="mb-0 fw-bold text-white">
                <i class="fas fa-filter me-2 text-white"></i>Filter Review
            </h6>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('admin.reviews.index') }}">
                <div class="row g-3">
                    <div class="col-md-2">
                        <label for="status" class="form-label fw-medium">Status</label>
                        <select name="status" id="status" class="form-select">
                            <option value="">Semua Status</option>
                            @foreach($statuses as $statusOption)
                                <option value="{{ $statusOption }}" {{ $status == $statusOption ? 'selected' : '' }}>
                                    {{ ucfirst($statusOption) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="car_id" class="form-label fw-medium">Kendaraan</label>
                        <select name="car_id" id="car_id" class="form-select">
                            <option value="">Semua Kendaraan</option>
                            @foreach($cars as $car)
                                <option value="{{ $car->id }}" {{ $carId == $car->id ? 'selected' : '' }}>
                                    {{ $car->brand }} {{ $car->model }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label for="rating" class="form-label fw-medium">Rating</label>
                        <select name="rating" id="rating" class="form-select">
                            <option value="">Semua Rating</option>
                            @foreach($ratings as $ratingOption)
                                <option value="{{ $ratingOption }}" {{ $rating == $ratingOption ? 'selected' : '' }}>
                                    {{ $ratingOption }} Bintang
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="search" class="form-label fw-medium">Cari</label>
                        <input type="text" name="search" id="search" class="form-control" 
                               placeholder="Cari nama, review..." value="{{ $search }}">
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary me-2">
                            <i class="fas fa-search me-1"></i>Filter
                        </button>
                        <a href="{{ route('admin.reviews.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-times me-1"></i>Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Reviews Table -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-light border-0 py-3">
            <h6 class="mb-0 fw-bold text-white">
                <i class="fas fa-list me-2 text-white"></i>Daftar Review
            </h6>
        </div>
        <div class="card-body p-0">
            @if($reviews->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="border-0 px-3 py-2 text-xs fw-bold text-uppercase">
                                    <input type="checkbox" id="select-all" class="form-check-input">
                                </th>
                                <th class="border-0 px-3 py-2 text-xs fw-bold text-uppercase">ID</th>
                                <th class="border-0 px-3 py-2 text-xs fw-bold text-uppercase">Customer</th>
                                <th class="border-0 px-3 py-2 text-xs fw-bold text-uppercase">Kendaraan</th>
                                <th class="border-0 px-3 py-2 text-xs fw-bold text-uppercase">Rating</th>
                                <th class="border-0 px-3 py-2 text-xs fw-bold text-uppercase">Review</th>
                                <th class="border-0 px-3 py-2 text-xs fw-bold text-uppercase">Status</th>
                                <th class="border-0 px-3 py-2 text-xs fw-bold text-uppercase">Tanggal</th>
                                <th class="border-0 px-3 py-2 text-xs fw-bold text-uppercase">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($reviews as $review)
                                <tr>
                                    <td class="px-3 py-2">
                                        <input type="checkbox" class="form-check-input review-checkbox" value="{{ $review->id }}">
                                    </td>
                                    <td class="px-3 py-2 text-sm fw-medium">#{{ $review->id }}</td>
                                    <td class="px-3 py-2">
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary bg-opacity-10 rounded-circle me-2 p-2">
                                                <i class="fas fa-user text-primary"></i>
                                            </div>
                                            <div>
                                                <div class="text-sm fw-bold">{{ $review->username }}</div>
                                                @if($review->user)
                                                    <div class="text-xs text-muted">{{ $review->user->email }}</div>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-3 py-2">
                                        <div class="d-flex align-items-center">
                                            <div class="bg-success bg-opacity-10 rounded-circle me-2 p-2">
                                                <i class="fas fa-car text-success"></i>
                                            </div>
                                            <div>
                                                <div class="text-sm fw-bold">{{ $review->car->brand }} {{ $review->car->model }}</div>
                                                <div class="text-xs text-muted">{{ $review->car->type }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-3 py-2">
                                        <div class="d-flex align-items-center">
                                            @for($i = 1; $i <= 5; $i++)
                                                <i class="fas fa-star {{ $i <= $review->rating ? 'text-warning' : 'text-muted' }}"></i>
                                            @endfor
                                            <span class="ms-2 text-sm fw-bold">{{ $review->rating }}/5</span>
                                        </div>
                                    </td>
                                    <td class="px-3 py-2">
                                        <div class="text-sm" style="max-width: 200px;">
                                            {{ Str::limit($review->review_text, 80) }}
                                        </div>
                                    </td>
                                    <td class="px-3 py-2">
                                        @if($review->status === 'approved')
                                            <span class="badge bg-success bg-opacity-10 text-success border border-success">
                                                <i class="fas fa-check-circle me-1"></i>Disetujui
                                            </span>
                                        @elseif($review->status === 'rejected')
                                            <span class="badge bg-danger bg-opacity-10 text-danger border border-danger">
                                                <i class="fas fa-times-circle me-1"></i>Ditolak
                                            </span>
                                        @else
                                            <span class="badge bg-warning bg-opacity-10 text-warning border border-warning">
                                                <i class="fas fa-clock me-1"></i>Menunggu
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-3 py-2 text-sm">{{ $review->created_at->format('d M Y, H:i') }}</td>
                                    <td class="px-3 py-2">
                                        <div class="d-flex flex-wrap gap-1">
                                            <a href="{{ route('admin.reviews.show', $review) }}" 
                                               class="btn btn-sm btn-outline-primary" title="Lihat Detail">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            @if($review->status === 'pending')
                                                <button type="button" class="btn btn-sm btn-outline-success" 
                                                        onclick="approveReview({{ $review->id }})" title="Setujui">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                                <button type="button" class="btn btn-sm btn-outline-danger" 
                                                        onclick="rejectReview({{ $review->id }})" title="Tolak">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            @endif
                                            <button type="button" class="btn btn-sm btn-outline-danger" 
                                                    onclick="deleteReview({{ $review->id }})" title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination -->
                @if($reviews->hasPages())
                    <div class="card-footer bg-light border-0 py-3">
                        {{ $reviews->links() }}
                    </div>
                @endif
            @else
                <div class="text-center py-5">
                    <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                        <i class="fas fa-star fa-2x text-muted"></i>
                    </div>
                    <h5 class="mb-2">Belum ada review</h5>
                    <p class="text-muted mb-3">Review akan muncul di sini setelah customer memberikan rating.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Select all checkbox
document.getElementById('select-all').addEventListener('change', function() {
    const checkboxes = document.querySelectorAll('.review-checkbox');
    checkboxes.forEach(checkbox => {
        checkbox.checked = this.checked;
    });
});

// Refresh reviews
function refreshReviews() {
    location.reload();
}

// Approve review
function approveReview(id) {
    if (confirm('Setujui review ini?')) {
        fetch(`/admin/reviews/${id}/approve`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Gagal menyetujui review: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Terjadi kesalahan saat menyetujui review');
        });
    }
}

// Reject review
function rejectReview(id) {
    if (confirm('Tolak review ini?')) {
        fetch(`/admin/reviews/${id}/reject`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Gagal menolak review: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Terjadi kesalahan saat menolak review');
        });
    }
}

// Delete review
function deleteReview(id) {
    if (confirm('Hapus review ini? Tindakan ini tidak dapat dibatalkan.')) {
        fetch(`/admin/reviews/${id}`, {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Gagal menghapus review: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Terjadi kesalahan saat menghapus review');
        });
    }
}

// Bulk approve
function bulkApprove() {
    const selectedIds = Array.from(document.querySelectorAll('.review-checkbox:checked')).map(cb => cb.value);
    
    if (selectedIds.length === 0) {
        alert('Pilih review yang akan disetujui');
        return;
    }
    
    if (confirm(`Setujui ${selectedIds.length} review yang dipilih?`)) {
        fetch('/admin/reviews/bulk-update', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                review_ids: selectedIds,
                status: 'approved'
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Gagal menyetujui review: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Terjadi kesalahan saat menyetujui review');
        });
    }
}
</script>
@endpush
