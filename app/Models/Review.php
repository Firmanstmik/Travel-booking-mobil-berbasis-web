<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    protected $fillable = [
        'car_id',
        'user_id',
        'username',
        'rating',
        'review_date',
        'review_text',
        'status',
    ];
    
    protected $casts = [
        'review_date' => 'datetime',
        'rating' => 'integer',
    ];

    protected static function boot()
    {
        parent::boot();

        $recalculateCarRating = function (Review $review): void {
            if (!$review->car_id) {
                return;
            }

            $car = $review->car()->first();
            if (!$car) {
                return;
            }

            $aggregate = self::where('car_id', $review->car_id)
                ->where('status', 'approved')
                ->selectRaw('COALESCE(AVG(rating), 0) as avg_rating')
                ->first();

            $car->rating = round((float) ($aggregate->avg_rating ?? 0), 2);
            $car->save();
        };

        static::created($recalculateCarRating);
        static::updated($recalculateCarRating);
        static::deleted($recalculateCarRating);
    }

    public function car()
    {
        return $this->belongsTo(Car::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
