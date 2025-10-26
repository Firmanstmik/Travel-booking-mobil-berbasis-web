@extends('layouts.app')

@section('title', 'Rating Details')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow">
                <div class="card-header bg-success text-white">
                    <h4 class="mb-0">
                        <i class="fas fa-check-circle me-2"></i>Rating Submitted Successfully
                    </h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <h5>Your Rating</h5>
                            <div class="rating-display mb-3">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fas fa-star {{ $i <= $rating->rating ? 'text-warning' : 'text-muted' }}"></i>
                                @endfor
                                <span class="ms-2 fw-bold">{{ $rating->rating }}/5</span>
                            </div>
                            
                            @if($rating->feedback)
                                <div class="mb-3">
                                    <h6>Your Feedback</h6>
                                    <p class="text-muted">{{ $rating->feedback }}</p>
                                </div>
                            @endif
                            
                            @if($rating->rating_details)
                                <div class="mb-3">
                                    <h6>Detailed Ratings</h6>
                                    <div class="row g-2">
                                        @foreach($rating->rating_details as $key => $value)
                                            <div class="col-md-6">
                                                <div class="d-flex justify-content-between">
                                                    <span class="text-capitalize">{{ str_replace('_', ' ', $key) }}:</span>
                                                    <div>
                                                        @for($i = 1; $i <= 5; $i++)
                                                            <i class="fas fa-star {{ $i <= $value ? 'text-warning' : 'text-muted' }}" style="font-size: 0.8rem;"></i>
                                                        @endfor
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                            
                            <div class="mb-3">
                                <h6>Booking Details</h6>
                                <div class="row g-2">
                                    <div class="col-md-6">
                                        <strong>Service:</strong> {{ $rating->booking->car->full_name ?? $rating->booking->tour->title ?? 'N/A' }}
                                    </div>
                                    <div class="col-md-6">
                                        <strong>Date:</strong> {{ $rating->booking->formatted_pickup_date }}
                                    </div>
                                    @if($rating->driver)
                                        <div class="col-md-6">
                                            <strong>Driver:</strong> {{ $rating->driver->name }}
                                        </div>
                                    @endif
                                    <div class="col-md-6">
                                        <strong>Status:</strong> 
                                        <span class="badge bg-{{ $rating->booking->status === 'completed' ? 'success' : 'secondary' }}">
                                            {{ $rating->booking->status_label }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="card bg-light">
                                <div class="card-body text-center">
                                    <i class="fas fa-thumbs-up fa-3x text-success mb-3"></i>
                                    <h6>Thank You!</h6>
                                    <p class="text-muted small">Your feedback helps us improve our services.</p>
                                    
                                    <div class="d-grid gap-2">
                                        <a href="{{ route('ratings.user-ratings') }}" class="btn btn-outline-primary btn-sm">
                                            <i class="fas fa-list me-1"></i>My Ratings
                                        </a>
                                        <a href="{{ route('homepage') }}" class="btn btn-primary btn-sm">
                                            <i class="fas fa-home me-1"></i>Browse More
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-4 pt-3 border-top">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <small class="text-muted">
                                    <i class="fas fa-clock me-1"></i>
                                    Submitted on {{ $rating->created_at->format('M d, Y \a\t H:i') }}
                                </small>
                            </div>
                            <div>
                                <a href="{{ route('ratings.edit', $rating) }}" class="btn btn-outline-secondary btn-sm me-2">
                                    <i class="fas fa-edit me-1"></i>Edit
                                </a>
                                <form action="{{ route('ratings.destroy', $rating) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this rating?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm">
                                        <i class="fas fa-trash me-1"></i>Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.rating-display {
    font-size: 1.2rem;
}

.rating-display .fas {
    font-size: 1.5rem;
}
</style>
@endsection
