@extends('layouts.app')

@section('title', $tour->title)

@section('content')
<div class="container-fluid py-4">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('homepage') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('tours.index') }}">Tours</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $tour->title }}</li>
        </ol>
    </nav>

    <div class="row">
        <!-- Main Content -->
        <div class="col-lg-8">
            <!-- Tour Images -->
            <div class="card mb-4">
                <div class="card-body p-0">
                    @if($tour->images && count($tour->images) > 0)
                        <div id="tourCarousel" class="carousel slide" data-bs-ride="carousel">
                            <div class="carousel-inner">
                                @foreach($tour->images as $index => $image)
                                <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                                    <img src="{{ asset('storage/' . $image) }}" class="d-block w-100" alt="{{ $tour->title }}" style="height: 400px; object-fit: cover;">
                                </div>
                                @endforeach
                            </div>
                            @if(count($tour->images) > 1)
                            <button class="carousel-control-prev" type="button" data-bs-target="#tourCarousel" data-bs-slide="prev">
                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Previous</span>
                            </button>
                            <button class="carousel-control-next" type="button" data-bs-target="#tourCarousel" data-bs-slide="next">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Next</span>
                            </button>
                            @endif
                        </div>
                    @else
                        <div class="bg-gradient-secondary d-flex align-items-center justify-content-center" style="height: 400px;">
                            <i class="fas fa-mountain fa-4x text-white opacity-75"></i>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Tour Details -->
            <div class="card mb-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h1 class="h3 mb-2">{{ $tour->title }}</h1>
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-map-marker-alt text-primary me-2"></i>
                                <span class="text-muted">{{ $tour->location }}</span>
                            </div>
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-clock text-primary me-2"></i>
                                <span class="text-muted">{{ $tour->duration_text }}</span>
                            </div>
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-users text-primary me-2"></i>
                                <span class="text-muted">Max {{ $tour->max_participants }} participants</span>
                            </div>
                        </div>
                        <div class="text-end">
                            <div class="h4 text-primary mb-1">{{ $tour->formatted_price }}</div>
                            <small class="text-muted">per person</small>
                        </div>
                    </div>

                    <div class="rating mb-3">
                        @for($i = 1; $i <= 5; $i++)
                            <i class="fas fa-star {{ $i <= $tour->rating ? 'text-warning' : 'text-muted' }}"></i>
                        @endfor
                        <span class="ms-2 text-muted">({{ $tour->total_reviews }} reviews)</span>
                    </div>

                    <div class="mb-4">
                        <h5>Description</h5>
                        <p class="text-muted">{{ $tour->description }}</p>
                    </div>

                    @if($tour->highlights && count($tour->highlights) > 0)
                    <div class="mb-4">
                        <h5>Highlights</h5>
                        <ul class="list-unstyled">
                            @foreach($tour->highlights as $highlight)
                            <li class="mb-2">
                                <i class="fas fa-check-circle text-success me-2"></i>
                                {{ $highlight }}
                            </li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    @if($tour->included && count($tour->included) > 0)
                    <div class="mb-4">
                        <h5>What's Included</h5>
                        <ul class="list-unstyled">
                            @foreach($tour->included as $item)
                            <li class="mb-2">
                                <i class="fas fa-check text-success me-2"></i>
                                {{ $item }}
                            </li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    @if($tour->excluded && count($tour->excluded) > 0)
                    <div class="mb-4">
                        <h5>What's Not Included</h5>
                        <ul class="list-unstyled">
                            @foreach($tour->excluded as $item)
                            <li class="mb-2">
                                <i class="fas fa-times text-danger me-2"></i>
                                {{ $item }}
                            </li>
                            @endforeach
                        </ul>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Reviews Section -->
            @if($tour->ratings->count() > 0)
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Reviews ({{ $tour->total_reviews }})</h5>
                </div>
                <div class="card-body">
                    @foreach($tour->ratings->take(5) as $rating)
                    <div class="border-bottom pb-3 mb-3">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <strong>{{ $rating->user->name ?? 'Anonymous' }}</strong>
                                <div class="rating">
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="fas fa-star {{ $i <= $rating->rating ? 'text-warning' : 'text-muted' }}"></i>
                                    @endfor
                                </div>
                            </div>
                            <small class="text-muted">{{ $rating->created_at->diffForHumans() }}</small>
                        </div>
                        @if($rating->feedback)
                            <p class="mt-2 mb-0">{{ $rating->feedback }}</p>
                        @endif
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Booking Card -->
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Book This Tour</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('tours.book', $tour->slug) }}" method="GET">
                        <div class="mb-3">
                            <label for="participants" class="form-label">Number of Participants</label>
                            <select class="form-select" id="participants" name="participants" required>
                                @for($i = 1; $i <= $tour->max_participants; $i++)
                                    <option value="{{ $i }}">{{ $i }} {{ $i === 1 ? 'person' : 'people' }}</option>
                                @endfor
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label for="tour_date" class="form-label">Tour Date</label>
                            <input type="date" class="form-control" id="tour_date" name="tour_date" min="{{ date('Y-m-d', strtotime('+1 day')) }}" required>
                        </div>
                        
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-calendar-check me-2"></i>Book Now
                            </button>
                            <a href="{{ $tour->whatsapp_booking_url }}" class="btn btn-success" target="_blank">
                                <i class="fab fa-whatsapp me-2"></i>Quick Booking via WhatsApp
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Tour Info -->
            <div class="card mb-4">
                <div class="card-header">
                    <h6 class="mb-0">Tour Information</h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="text-center">
                                <i class="fas fa-clock fa-2x text-primary mb-2"></i>
                                <div class="fw-bold">{{ $tour->duration_text }}</div>
                                <small class="text-muted">Duration</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="text-center">
                                <i class="fas fa-users fa-2x text-primary mb-2"></i>
                                <div class="fw-bold">{{ $tour->max_participants }}</div>
                                <small class="text-muted">Max Group</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Related Tours -->
            @if($relatedTours->count() > 0)
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0">Related Tours</h6>
                </div>
                <div class="card-body">
                    @foreach($relatedTours as $relatedTour)
                    <div class="d-flex mb-3">
                        <img src="{{ $relatedTour->main_image }}" alt="{{ $relatedTour->title }}" class="rounded me-3" style="width: 60px; height: 60px; object-fit: cover;">
                        <div class="flex-grow-1">
                            <h6 class="mb-1">
                                <a href="{{ route('tours.show', $relatedTour->slug) }}" class="text-decoration-none">{{ $relatedTour->title }}</a>
                            </h6>
                            <small class="text-muted">{{ $relatedTour->location }}</small>
                            <div class="text-primary fw-bold">{{ $relatedTour->formatted_price }}</div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<style>
.bg-gradient-secondary {
    background: linear-gradient(135deg, #6c757d 0%, #495057 100%);
}

.rating {
    font-size: 0.9em;
}

@media (max-width: 768px) {
    .card-body {
        padding: 1rem;
    }
}
</style>
@endsection
