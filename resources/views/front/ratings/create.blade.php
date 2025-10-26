@extends('layouts.app')

@section('title', 'Rate Your Experience')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">
                        <i class="fas fa-star me-2"></i>Rate Your Experience
                    </h4>
                </div>
                <div class="card-body">
                    @if($bookings->count() > 0)
                        <form action="{{ route('ratings.store') }}" method="POST">
                            @csrf
                            
                            <div class="mb-4">
                                <label for="booking_id" class="form-label">Select Booking to Rate</label>
                                <select class="form-select @error('booking_id') is-invalid @enderror" id="booking_id" name="booking_id" required>
                                    <option value="">-- Choose a booking --</option>
                                    @foreach($bookings as $booking)
                                        <option value="{{ $booking->id }}" {{ old('booking_id') == $booking->id ? 'selected' : '' }}>
                                            {{ $booking->car->full_name ?? $booking->tour->title ?? 'Service' }} - 
                                            {{ $booking->formatted_pickup_date }} - 
                                            {{ $booking->status_label }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('booking_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label class="form-label">Overall Rating</label>
                                <div class="rating-input">
                                    <input type="radio" name="rating" value="5" id="star5" {{ old('rating') == '5' ? 'checked' : '' }}>
                                    <label for="star5" class="star-label">★</label>
                                    
                                    <input type="radio" name="rating" value="4" id="star4" {{ old('rating') == '4' ? 'checked' : '' }}>
                                    <label for="star4" class="star-label">★</label>
                                    
                                    <input type="radio" name="rating" value="3" id="star3" {{ old('rating') == '3' ? 'checked' : '' }}>
                                    <label for="star3" class="star-label">★</label>
                                    
                                    <input type="radio" name="rating" value="2" id="star2" {{ old('rating') == '2' ? 'checked' : '' }}>
                                    <label for="star2" class="star-label">★</label>
                                    
                                    <input type="radio" name="rating" value="1" id="star1" {{ old('rating') == '1' ? 'checked' : '' }}>
                                    <label for="star1" class="star-label">★</label>
                                </div>
                                @error('rating')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Detailed Ratings -->
                            <div class="mb-4">
                                <h6>Detailed Ratings</h6>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="service" class="form-label">Service Quality</label>
                                        <select class="form-select" id="service" name="rating_details[service]">
                                            <option value="">Select rating</option>
                                            <option value="5">5 - Excellent</option>
                                            <option value="4">4 - Very Good</option>
                                            <option value="3">3 - Good</option>
                                            <option value="2">2 - Fair</option>
                                            <option value="1">1 - Poor</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="cleanliness" class="form-label">Cleanliness</label>
                                        <select class="form-select" id="cleanliness" name="rating_details[cleanliness]">
                                            <option value="">Select rating</option>
                                            <option value="5">5 - Excellent</option>
                                            <option value="4">4 - Very Good</option>
                                            <option value="3">3 - Good</option>
                                            <option value="2">2 - Fair</option>
                                            <option value="1">1 - Poor</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="punctuality" class="form-label">Punctuality</label>
                                        <select class="form-select" id="punctuality" name="rating_details[punctuality]">
                                            <option value="">Select rating</option>
                                            <option value="5">5 - Excellent</option>
                                            <option value="4">4 - Very Good</option>
                                            <option value="3">3 - Good</option>
                                            <option value="2">2 - Fair</option>
                                            <option value="1">1 - Poor</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="communication" class="form-label">Communication</label>
                                        <select class="form-select" id="communication" name="rating_details[communication]">
                                            <option value="">Select rating</option>
                                            <option value="5">5 - Excellent</option>
                                            <option value="4">4 - Very Good</option>
                                            <option value="3">3 - Good</option>
                                            <option value="2">2 - Fair</option>
                                            <option value="1">1 - Poor</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label for="feedback" class="form-label">Your Feedback</label>
                                <textarea class="form-control @error('feedback') is-invalid @enderror" 
                                          id="feedback" name="feedback" rows="4" 
                                          placeholder="Tell us about your experience...">{{ old('feedback') }}</textarea>
                                @error('feedback')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="is_public" name="is_public" value="1" {{ old('is_public', true) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="is_public">
                                        Make this review public
                                    </label>
                                </div>
                            </div>

                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <a href="{{ route('homepage') }}" class="btn btn-secondary me-md-2">Cancel</a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-star me-2"></i>Submit Rating
                                </button>
                            </div>
                        </form>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-star fa-4x text-muted mb-3"></i>
                            <h4 class="text-muted">No Bookings to Rate</h4>
                            <p class="text-muted">You need to complete a booking before you can rate your experience.</p>
                            <a href="{{ route('homepage') }}" class="btn btn-primary">
                                <i class="fas fa-home me-1"></i>Browse Tours & Cars
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.rating-input {
    display: flex;
    flex-direction: row-reverse;
    justify-content: flex-end;
    gap: 5px;
}

.rating-input input[type="radio"] {
    display: none;
}

.star-label {
    font-size: 2rem;
    color: #ddd;
    cursor: pointer;
    transition: color 0.2s;
}

.rating-input input[type="radio"]:checked ~ .star-label,
.rating-input input[type="radio"]:hover ~ .star-label,
.star-label:hover {
    color: #ffc107;
}

.rating-input input[type="radio"]:checked ~ .star-label {
    color: #ffc107;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const bookingSelect = document.getElementById('booking_id');
    const ratingInputs = document.querySelectorAll('input[name="rating"]');
    
    // Auto-select rating when clicking on stars
    ratingInputs.forEach(input => {
        input.addEventListener('change', function() {
            // Remove checked from all inputs
            ratingInputs.forEach(r => r.checked = false);
            // Check the selected one
            this.checked = true;
        });
    });
    
    // Show star labels on hover
    const starLabels = document.querySelectorAll('.star-label');
    starLabels.forEach((label, index) => {
        label.addEventListener('mouseenter', function() {
            // Highlight stars up to this point
            for (let i = 0; i <= index; i++) {
                starLabels[i].style.color = '#ffc107';
            }
        });
        
        label.addEventListener('mouseleave', function() {
            // Reset to default state
            const checkedInput = document.querySelector('input[name="rating"]:checked');
            if (checkedInput) {
                const checkedIndex = Array.from(ratingInputs).indexOf(checkedInput);
                for (let i = 0; i < starLabels.length; i++) {
                    starLabels[i].style.color = i <= checkedIndex ? '#ffc107' : '#ddd';
                }
            } else {
                starLabels.forEach(star => star.style.color = '#ddd');
            }
        });
    });
});
</script>
@endsection
