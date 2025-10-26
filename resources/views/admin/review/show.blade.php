@extends('layouts.admin')

@section('title', 'Detail Review')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h3 mb-0 text-dark fw-bold">
                <i class="fas fa-star text-primary me-2"></i>
                Detail Review #{{ $review->id }}
            </h1>
            <p class="text-muted mb-0">{{ $review->username }} - {{ $review->car->brand }} {{ $review->car->model }}</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin.reviews.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i>Kembali
            </a>
            @if($review->status === 'pending')
                <button class="btn btn-success" onclick="approveReview({{ $review->id }})">
                    <i class="fas fa-check me-1"></i>Setujui
                </button>
                <button class="btn btn-danger" onclick="rejectReview({{ $review->id }})">
                    <i class="fas fa-times me-1"></i>Tolak
                </button>
            @endif
            <button class="btn btn-outline-danger" onclick="deleteReview({{ $review->id }})">
                <i class="fas fa-trash me-1"></i>Hapus
            </button>
        </div>
    </div>

    <div class="row g-4">
        <!-- Review Details -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light border-0 py-3">
                    <h6 class="mb-0 fw-bold text-white">
                        <i class="fas fa-star me-2 text-white"></i>Detail Review
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row g-4">
                        <!-- Customer Info -->
                        <div class="col-md-6">
                            <div class="d-flex align-items-center mb-3">
                                <div class="bg-primary bg-opacity-10 rounded-circle me-3 p-3">
                                    <i class="fas fa-user text-primary fa-lg"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1 fw-bold">{{ $review->username }}</h6>
                                    <p class="mb-0 text-muted small">
                                        @if($review->user)
                                            {{ $review->user->email }}
                                        @else
                                            Customer
                                        @endif
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Rating -->
                        <div class="col-md-6">
                            <div class="d-flex align-items-center mb-3">
                                <div class="bg-warning bg-opacity-10 rounded-circle me-3 p-3">
                                    <i class="fas fa-star text-warning fa-lg"></i>
                                </div>
                                <div>
                                    <div class="d-flex align-items-center mb-1">
                                        @for($i = 1; $i <= 5; $i++)
                                            <i class="fas fa-star {{ $i <= $review->rating ? 'text-warning' : 'text-muted' }} me-1"></i>
                                        @endfor
                                        <span class="ms-2 fw-bold">{{ $review->rating }}/5</span>
                                    </div>
                                    <p class="mb-0 text-muted small">
                                        @if($review->rating == 5)
                                            Sangat Puas
                                        @elseif($review->rating == 4)
                                            Puas
                                        @elseif($review->rating == 3)
                                            Cukup Puas
                                        @elseif($review->rating == 2)
                                            Kurang Puas
                                        @else
                                            Tidak Puas
                                        @endif
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Vehicle Info -->
                        <div class="col-md-6">
                            <div class="d-flex align-items-center mb-3">
                                <div class="bg-success bg-opacity-10 rounded-circle me-3 p-3">
                                    <i class="fas fa-car text-success fa-lg"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1 fw-bold">{{ $review->car->brand }} {{ $review->car->model }}</h6>
                                    <p class="mb-0 text-muted small">{{ $review->car->type }} • {{ $review->car->seats }} Kursi</p>
                                </div>
                            </div>
                        </div>

                        <!-- Status -->
                        <div class="col-md-6">
                            <div class="d-flex align-items-center mb-3">
                                <div class="bg-info bg-opacity-10 rounded-circle me-3 p-3">
                                    <i class="fas fa-info-circle text-info fa-lg"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1 fw-bold">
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
                                    </h6>
                                    <p class="mb-0 text-muted small">{{ $review->created_at->format('d M Y, H:i') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Review Text -->
                    <div class="mt-4">
                        <h6 class="fw-bold mb-3">Isi Review:</h6>
                        <div class="bg-light rounded p-4">
                            <p class="mb-0">{{ $review->review_text }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Actions & Info -->
        <div class="col-lg-4">
            <!-- Quick Actions -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-light border-0 py-3">
                    <h6 class="mb-0 fw-bold text-white">
                        <i class="fas fa-bolt me-2 text-white"></i>Aksi Cepat
                    </h6>
                </div>
                <div class="card-body">
                    @if($review->status === 'pending')
                        <div class="d-grid gap-2">
                            <button class="btn btn-success" onclick="approveReview({{ $review->id }})">
                                <i class="fas fa-check me-2"></i>Setujui Review
                            </button>
                            <button class="btn btn-danger" onclick="rejectReview({{ $review->id }})">
                                <i class="fas fa-times me-2"></i>Tolak Review
                            </button>
                        </div>
                    @else
                        <div class="alert alert-info mb-0">
                            <i class="fas fa-info-circle me-2"></i>
                            Review sudah {{ $review->status === 'approved' ? 'disetujui' : 'ditolak' }}
                        </div>
                    @endif
                </div>
            </div>

            <!-- Review Statistics -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-light border-0 py-3">
                    <h6 class="mb-0 fw-bold text-white">
                        <i class="fas fa-chart-bar me-2 text-white"></i>Statistik Kendaraan
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row g-3 text-center">
                        <div class="col-6">
                            <div class="bg-primary bg-opacity-10 rounded p-3">
                                <i class="fas fa-star text-primary fa-lg mb-2"></i>
                                <div class="fw-bold">{{ $review->car->average_rating ?? 0 }}</div>
                                <div class="small text-muted">Rating Rata-rata</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="bg-success bg-opacity-10 rounded p-3">
                                <i class="fas fa-comment text-success fa-lg mb-2"></i>
                                <div class="fw-bold">{{ $review->car->reviews()->where('status', 'approved')->count() }}</div>
                                <div class="small text-muted">Total Review</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Related Reviews -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light border-0 py-3">
                    <h6 class="mb-0 fw-bold text-white">
                        <i class="fas fa-list me-2 text-white"></i>Review Lainnya
                    </h6>
                </div>
                <div class="card-body">
                    @php
                        $relatedReviews = \App\Models\Review::where('car_id', $review->car_id)
                            ->where('id', '!=', $review->id)
                            ->where('status', 'approved')
                            ->orderBy('created_at', 'desc')
                            ->limit(3)
                            ->get();
                    @endphp
                    
                    @if($relatedReviews->count() > 0)
                        @foreach($relatedReviews as $relatedReview)
                            <div class="d-flex align-items-center mb-3 pb-3 border-bottom">
                                <div class="bg-light rounded-circle me-3 p-2">
                                    <i class="fas fa-user text-muted"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <div class="fw-bold small">{{ $relatedReview->username }}</div>
                                    <div class="d-flex align-items-center">
                                        @for($i = 1; $i <= 5; $i++)
                                            <i class="fas fa-star {{ $i <= $relatedReview->rating ? 'text-warning' : 'text-muted' }}" style="font-size: 10px;"></i>
                                        @endfor
                                        <span class="ms-2 small text-muted">{{ $relatedReview->rating }}/5</span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="text-center py-3">
                            <i class="fas fa-comment-slash text-muted fa-2x mb-2"></i>
                            <p class="text-muted small mb-0">Belum ada review lainnya</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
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
                window.location.href = '{{ route("admin.reviews.index") }}';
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
</script>
@endpush
