<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Rating Model
 * 
 * Represents a rating and review for bookings,
 * including ratings for drivers, cars, and tours.
 * 
 * @property int $id
 * @property int $booking_id
 * @property int $user_id
 * @property int|null $driver_id
 * @property int|null $car_id
 * @property int|null $tour_id
 * @property int $rating
 * @property string|null $feedback
 * @property array|null $rating_details
 * @property bool $is_public
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 * 
 * @property-read \App\Models\Booking $booking
 * @property-read \App\Models\User $user
 * @property-read \App\Models\Driver|null $driver
 * @property-read \App\Models\Car|null $car
 * @property-read \App\Models\Tour|null $tour
 * @property-read string $rating_stars
 */
class Rating extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_id',
        'user_id',
        'driver_id',
        'car_id',
        'tour_id',
        'rating',
        'feedback',
        'rating_details',
        'is_public'
    ];

    protected $casts = [
        'rating' => 'integer',
        'rating_details' => 'array',
        'is_public' => 'boolean'
    ];

    // Constants for rating values
    const RATING_1 = 1;
    const RATING_2 = 2;
    const RATING_3 = 3;
    const RATING_4 = 4;
    const RATING_5 = 5;

    /**
     * Get the booking that owns the rating.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    /**
     * Get the user that made the rating.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the driver being rated.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }

    /**
     * Get the car being rated.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function car()
    {
        return $this->belongsTo(Car::class);
    }

    /**
     * Get the tour being rated.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function tour()
    {
        return $this->belongsTo(Tour::class);
    }

    /**
     * Scope a query to only include public ratings.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopePublic($query)
    {
        return $query->where('is_public', true);
    }

    /**
     * Scope a query to filter by rating value.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param int $rating
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeByRating($query, $rating)
    {
        return $query->where('rating', $rating);
    }

    /**
     * Scope a query to filter by driver.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param int $driverId
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeForDriver($query, $driverId)
    {
        return $query->where('driver_id', $driverId);
    }

    /**
     * Scope a query to filter by car.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param int $carId
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeForCar($query, $carId)
    {
        return $query->where('car_id', $carId);
    }

    /**
     * Scope a query to filter by tour.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param int $tourId
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeForTour($query, $tourId)
    {
        return $query->where('tour_id', $tourId);
    }

    /**
     * Get the rating stars as HTML.
     *
     * @return string
     */
    public function getRatingStarsAttribute()
    {
        $stars = '';
        for ($i = 1; $i <= 5; $i++) {
            if ($i <= $this->rating) {
                $stars .= '<i class="fas fa-star text-warning"></i>';
            } else {
                $stars .= '<i class="far fa-star text-warning"></i>';
            }
        }
        return $stars;
    }

    /**
     * Get rating labels.
     *
     * @return array
     */
    public static function getRatingLabels()
    {
        return [
            self::RATING_1 => 'Sangat Buruk',
            self::RATING_2 => 'Buruk',
            self::RATING_3 => 'Biasa',
            self::RATING_4 => 'Baik',
            self::RATING_5 => 'Sangat Baik',
        ];
    }

    /**
     * Get rating options for dropdown.
     *
     * @return array
     */
    public static function getRatingOptions()
    {
        return [
            self::RATING_1 => '1 Bintang',
            self::RATING_2 => '2 Bintang',
            self::RATING_3 => '3 Bintang',
            self::RATING_4 => '4 Bintang',
            self::RATING_5 => '5 Bintang',
        ];
    }

    /**
     * Get the rating label.
     *
     * @return string
     */
    public function getRatingLabelAttribute()
    {
        $labels = self::getRatingLabels();
        return $labels[$this->rating] ?? 'Unknown';
    }

    /**
     * Check if rating is for a driver.
     *
     * @return bool
     */
    public function isForDriver()
    {
        return !is_null($this->driver_id);
    }

    /**
     * Check if rating is for a car.
     *
     * @return bool
     */
    public function isForCar()
    {
        return !is_null($this->car_id);
    }

    /**
     * Check if rating is for a tour.
     *
     * @return bool
     */
    public function isForTour()
    {
        return !is_null($this->tour_id);
    }

    /**
     * Get the rated item name.
     *
     * @return string
     */
    public function getRatedItemNameAttribute()
    {
        if ($this->driver) {
            return $this->driver->name;
        } elseif ($this->car) {
            return $this->car->full_name;
        } elseif ($this->tour) {
            return $this->tour->title;
        }
        
        return 'Unknown';
    }

    /**
     * Boot the model.
     *
     * @return void
     */
    protected static function boot()
    {
        parent::boot();
        
        static::created(function ($rating) {
            // Update average ratings for related models
            if ($rating->driver) {
                $rating->driver->calculateAverageRating();
            }
            if ($rating->car) {
                $rating->car->calculateAverageRating();
            }
            if ($rating->tour) {
                $rating->tour->calculateAverageRating();
            }
        });
        
        static::updated(function ($rating) {
            // Update average ratings for related models
            if ($rating->driver) {
                $rating->driver->calculateAverageRating();
            }
            if ($rating->car) {
                $rating->car->calculateAverageRating();
            }
            if ($rating->tour) {
                $rating->tour->calculateAverageRating();
            }
        });
    }
}