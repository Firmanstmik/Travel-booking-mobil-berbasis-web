@extends('layouts.app')

@section('title', 'Tour Packages')

@section('content')
<div class="container-fluid py-4">
    <!-- Hero Section -->
    <div class="row mb-5">
        <div class="col-12">
            <div class="hero-section bg-gradient-primary text-white rounded-3 p-5">
                <div class="row align-items-center">
                    <div class="col-lg-8">
                        <h1 class="display-4 fw-bold mb-3">Discover Amazing Tours</h1>
                        <p class="lead mb-4">Explore beautiful destinations with our carefully curated tour packages. From nature adventures to cultural experiences, we have something for everyone.</p>
                        <div class="d-flex gap-3">
                            <a href="#tours" class="btn btn-light btn-lg">
                                <i class="fas fa-map-marked-alt me-2"></i>Browse Tours
                            </a>
                            <a href="#search" class="btn btn-outline-light btn-lg">
                                <i class="fas fa-search me-2"></i>Search Tours
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-4 text-center">
                        <i class="fas fa-mountain fa-5x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Search and Filter Section -->
    <div class="row mb-4" id="search">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-body">
                    <form method="GET" action="{{ route('tours.search') }}" class="row g-3">
                        <div class="col-md-4">
                            <label for="q" class="form-label">Search Tours</label>
                            <input type="text" class="form-control" id="q" name="q" value="{{ $query ?? '' }}" placeholder="Search by title, location...">
                        </div>
                        <div class="col-md-3">
                            <label for="category" class="form-label">Category</label>
                            <select class="form-select" id="category" name="category">
                                <option value="">All Categories</option>
                                @foreach($categories as $key => $label)
                                    <option value="{{ $key }}" {{ ($category ?? '') === $key ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label for="price_min" class="form-label">Min Price</label>
                            <input type="number" class="form-control" id="price_min" name="price_min" value="{{ $priceMin ?? '' }}" placeholder="0">
                        </div>
                        <div class="col-md-2">
                            <label for="price_max" class="form-label">Max Price</label>
                            <input type="number" class="form-control" id="price_max" name="price_max" value="{{ $priceMax ?? '' }}" placeholder="1000000">
                        </div>
                        <div class="col-md-1">
                            <label class="form-label">&nbsp;</label>
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Tours Grid -->
    <div class="row" id="tours">
        @forelse($tours as $tour)
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="card h-100 tour-card shadow-sm">
                <div class="position-relative">
                    @if($tour->images && count($tour->images) > 0)
                        <img src="{{ asset('storage/' . $tour->images[0]) }}" class="card-img-top" alt="{{ $tour->title }}" style="height: 250px; object-fit: cover;">
                    @else
                        <div class="card-img-top bg-gradient-secondary d-flex align-items-center justify-content-center" style="height: 250px;">
                            <i class="fas fa-mountain fa-3x text-white opacity-75"></i>
                        </div>
                    @endif
                    
                    @if($tour->is_featured)
                        <span class="position-absolute top-0 start-0 badge bg-warning m-2">
                            <i class="fas fa-star me-1"></i>Featured
                        </span>
                    @endif
                    
                    <div class="position-absolute top-0 end-0 m-2">
                        <span class="badge bg-primary">
                            <i class="fas fa-clock me-1"></i>{{ $tour->duration_text }}
                        </span>
                    </div>
                </div>
                
                <div class="card-body d-flex flex-column">
                    <div class="mb-2">
                        <span class="badge bg-info">{{ $categories[$tour->category] ?? $tour->category }}</span>
                    </div>
                    
                    <h5 class="card-title">{{ $tour->title }}</h5>
                    <p class="text-muted mb-2">
                        <i class="fas fa-map-marker-alt me-1"></i>{{ $tour->location }}
                    </p>
                    
                    <p class="card-text text-muted small flex-grow-1">
                        {{ Str::limit($tour->description, 120) }}
                    </p>
                    
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <div class="rating">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fas fa-star {{ $i <= $tour->rating ? 'text-warning' : 'text-muted' }}"></i>
                                @endfor
                                <small class="text-muted ms-1">({{ $tour->total_reviews }})</small>
                            </div>
                        </div>
                        <div class="text-end">
                            <div class="h5 text-primary mb-0">{{ $tour->formatted_price }}</div>
                            <small class="text-muted">per person</small>
                        </div>
                    </div>
                    
                    <div class="d-flex gap-2">
                        <a href="{{ route('tours.show', $tour->slug) }}" class="btn btn-primary flex-grow-1">
                            <i class="fas fa-eye me-1"></i>View Details
                        </a>
                        <a href="{{ $tour->whatsapp_booking_url }}" class="btn btn-success" target="_blank">
                            <i class="fab fa-whatsapp"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="text-center py-5">
                <i class="fas fa-search fa-4x text-muted mb-3"></i>
                <h4 class="text-muted">No Tours Found</h4>
                <p class="text-muted">Try adjusting your search criteria or browse all tours.</p>
                <a href="{{ route('tours.index') }}" class="btn btn-primary">
                    <i class="fas fa-list me-1"></i>View All Tours
                </a>
            </div>
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($tours->hasPages())
    <div class="row">
        <div class="col-12">
            <nav aria-label="Tours pagination">
                {{ $tours->links() }}
            </nav>
        </div>
    </div>
    @endif
</div>

<style>
.hero-section {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.tour-card {
    transition: transform 0.3s, box-shadow 0.3s;
    border: none;
}

.tour-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.1) !important;
}

.rating {
    font-size: 0.9em;
}

.bg-gradient-secondary {
    background: linear-gradient(135deg, #6c757d 0%, #495057 100%);
}

@media (max-width: 768px) {
    .hero-section {
        text-align: center;
    }
    
    .hero-section .display-4 {
        font-size: 2rem;
    }
}
</style>
@endsection
