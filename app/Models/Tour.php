<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * Tour Model
 * 
 * Represents a tour package with details, pricing,
 * and availability.
 * 
 * @property int $id
 * @property string $title
 * @property string $slug
 * @property string $description
 * @property string $location
 * @property string $category
 * @property int $duration_hours
 * @property int $max_participants
 * @property float $price
 * @property array|null $images
 * @property array|null $highlights
 * @property array|null $included
 * @property array|null $excluded
 * @property float $rating
 * @property int $total_reviews
 * @property bool $is_active
 * @property bool $is_featured
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 * 
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\Booking[] $bookings
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\Rating[] $ratings
 * @property-read string $formatted_price
 * @property-read string $duration_text
 * @property-read string $main_image
 */
class Tour extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'location',
        'category',
        'duration_hours',
        'max_participants',
        'price',
        'images',
        'highlights',
        'included',
        'excluded',
        'rating',
        'total_reviews',
        'is_active',
        'is_featured'
    ];

    protected $casts = [
        'duration_hours' => 'integer',
        'max_participants' => 'integer',
        'price' => 'decimal:2',
        'images' => 'array',
        'highlights' => 'array',
        'included' => 'array',
        'excluded' => 'array',
        'rating' => 'decimal:2',
        'total_reviews' => 'integer',
        'is_active' => 'boolean',
        'is_featured' => 'boolean'
    ];

    // Constants for categories
    const CATEGORY_NATURE = 'nature';
    const CATEGORY_CULTURAL = 'cultural';
    const CATEGORY_ADVENTURE = 'adventure';
    const CATEGORY_RELIGIOUS = 'religious';
    const CATEGORY_CULINARY = 'culinary';
    const CATEGORY_HISTORICAL = 'historical';

    /**
     * Get the route key for the model.
     *
     * @return string
     */
    public function getRouteKeyName()
    {
        return 'slug';
    }

    /**
     * Get the bookings for this tour.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    /**
     * Get the ratings for this tour.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function ratings()
    {
        return $this->hasMany(Rating::class);
    }

    /**
     * Scope a query to only include active tours.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope a query to only include featured tours.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    /**
     * Scope a query to filter by category.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $category
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    /**
     * Scope a query to search tours by title, location, or description.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $search
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeSearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('title', 'like', "%{$search}%")
              ->orWhere('location', 'like', "%{$search}%")
              ->orWhere('description', 'like', "%{$search}%");
        });
    }

    /**
     * Get the formatted price with currency.
     *
     * @return string
     */
    public function getFormattedPriceAttribute()
    {
        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }

    /**
     * Get the duration text.
     *
     * @return string
     */
    public function getDurationTextAttribute()
    {
        if ($this->duration_hours < 24) {
            return $this->duration_hours . ' jam';
        } else {
            $days = floor($this->duration_hours / 24);
            $hours = $this->duration_hours % 24;
            return $days . ' hari' . ($hours > 0 ? ' ' . $hours . ' jam' : '');
        }
    }

    /**
     * Get the main image URL.
     *
     * @return string
     */
    public function getMainImageAttribute()
    {
        if ($this->images && count($this->images) > 0) {
            $firstImage = $this->images[0];
            if (file_exists(public_path($firstImage))) {
                return asset($firstImage);
            }
        }
        
        return asset('assets/images/tours/default-tour.png');
    }

    /**
     * Get tour categories for dropdown.
     *
     * @return array
     */
    public static function getCategories()
    {
        return [
            self::CATEGORY_NATURE => 'Nature',
            self::CATEGORY_CULTURAL => 'Cultural',
            self::CATEGORY_ADVENTURE => 'Adventure',
            self::CATEGORY_RELIGIOUS => 'Religious',
            self::CATEGORY_CULINARY => 'Culinary',
            self::CATEGORY_HISTORICAL => 'Historical',
        ];
    }

    /**
     * Check if the tour is available for booking.
     *
     * @return bool
     */
    public function isAvailable()
    {
        return $this->is_active;
    }

    /**
     * Calculate average rating.
     *
     * @return float
     */
    public function calculateAverageRating()
    {
        $averageRating = $this->ratings()->avg('rating');
        $totalReviews = $this->ratings()->count();
        
        $this->update([
            'rating' => round($averageRating, 2),
            'total_reviews' => $totalReviews
        ]);
        
        return $averageRating;
    }

    /**
     * Get WhatsApp booking URL for this tour.
     *
     * @return string
     */
    public function getWhatsappBookingUrlAttribute()
    {
        $phoneNumber = config('app.default_whatsapp_number', '6287778327975');
        $message = "Halo, saya tertarik untuk booking paket tour {$this->title} ";
        $message .= "dengan harga {$this->formatted_price}. ";
        $message .= "Bisakah saya mendapatkan informasi lebih lanjut?";
        
        return "https://wa.me/{$phoneNumber}?text=" . urlencode($message);
    }

    /**
     * Boot the model.
     *
     * @return void
     */
    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($tour) {
            if (empty($tour->slug)) {
                $tour->slug = Str::slug($tour->title);
                
                // Ensure slug is unique
                $originalSlug = $tour->slug;
                $count = 1;
                while (static::where('slug', $tour->slug)->exists()) {
                    $tour->slug = $originalSlug . '-' . $count;
                    $count++;
                }
            }
        });
    }
}