<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

/**
 * Car Model
 * 
 * Represents a car available for rental with specifications,
 * pricing, and availability status.
 * 
 * @property int $id
 * @property string $brand
 * @property string $model
 * @property string $type
 * @property string $status
 * @property float $rating
 * @property int $seats
 * @property int $price_per_hour
 * @property string $slug
 * @property string|null $image
 * @property string|null $description
 * @property int $year
 * @property string $fuel_type
 * @property string $transmission
 * @property array|null $features
 * @property bool $is_available
 * @property string|null $whatsapp_number
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 * @property \Carbon\Carbon|null $deleted_at
 * 
 * @property-read string $whatsapp_booking_url
 * @property-read string $formatted_price
 * @property-read string $full_name
 * @property-read string $image_url
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\Booking[] $bookings
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\Review[] $reviews
 */
class Car extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'brand',
        'model',
        'type',
        'status',
        'rating',
        'seats',
        'price_per_hour',
        'price_per_day',
        'price_per_week',
        'price_per_month',
        'total_units',
        'available_units',
        'used_units',
        'inactive_units',
        'driver_id',
        'slug',
        'image',
        'description',
        'year',
        'fuel_type',
        'transmission',
        'features',
        'is_available',
        'whatsapp_number'
    ];

    protected $casts = [
        'rating' => 'decimal:1',
        'price_per_hour' => 'integer',
        'price_per_day' => 'decimal:2',
        'price_per_week' => 'decimal:2',
        'price_per_month' => 'decimal:2',
        'seats' => 'integer',
        'total_units' => 'integer',
        'available_units' => 'integer',
        'used_units' => 'integer',
        'inactive_units' => 'integer',
        'year' => 'integer',
        'is_available' => 'boolean',
        'features' => 'array',
    ];

    // Constants untuk car types
    const TYPE_SEDAN = 'sedan';
    const TYPE_SUV = 'suv';
    const TYPE_MPV = 'mpv';
    const TYPE_LUXURY = 'luxury';

    // Constants untuk status
    const STATUS_TERSEDIA = 'Tersedia';
    const STATUS_TIDAK_TERSEDIA = 'Tidak Tersedia';
    const STATUS_DALAM_SERVIS = 'Dalam Servis';

    // Constants untuk fuel type
    const FUEL_PETROL = 'petrol';
    const FUEL_DIESEL = 'diesel';
    const FUEL_HYBRID = 'hybrid';
    const FUEL_ELECTRIC = 'electric';

    // Constants untuk transmission
    const TRANSMISSION_MANUAL = 'manual';
    const TRANSMISSION_AUTOMATIC = 'automatic';
    const TRANSMISSION_CVT = 'cvt';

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
     * Get the WhatsApp booking URL.
     *
     * @return string
     */
    public function getWhatsappBookingUrlAttribute()
    {
        $phoneNumber = $this->whatsapp_number ?: config('app.default_whatsapp_number', '6281234567890');
        $message = $this->generateWhatsappMessage();
        
        return "https://wa.me/{$phoneNumber}?text=" . urlencode($message);
    }

    /**
     * Generate WhatsApp message for booking.
     *
     * @return string
     */
    public function generateWhatsappMessage()
    {
        $message = "Halo, saya tertarik untuk menyewa mobil {$this->brand} {$this->model} ";
        $message .= "dengan harga Rp " . number_format($this->price_per_hour, 0, ',', '.') . "/jam. ";
        $message .= "Bisakah saya mendapatkan informasi lebih lanjut?";
        
        return $message;
    }

    /**
     * Get the formatted price with currency.
     *
     * @return string
     */
    public function getFormattedPriceAttribute()
    {
        return 'Rp ' . number_format($this->price_per_hour, 0, ',', '.');
    }

    /**
     * Get formatted price per day.
     *
     * @return string|null
     */
    public function getFormattedPricePerDayAttribute()
    {
        return $this->price_per_day ? 'Rp ' . number_format($this->price_per_day, 0, ',', '.') : null;
    }

    /**
     * Get formatted price per week.
     *
     * @return string|null
     */
    public function getFormattedPricePerWeekAttribute()
    {
        return $this->price_per_week ? 'Rp ' . number_format($this->price_per_week, 0, ',', '.') : null;
    }

    /**
     * Get formatted price per month.
     *
     * @return string|null
     */
    public function getFormattedPricePerMonthAttribute()
    {
        return $this->price_per_month ? 'Rp ' . number_format($this->price_per_month, 0, ',', '.') : null;
    }

    /**
     * Get available pricing packages.
     *
     * @return array
     */
    public function getAvailablePricingPackages()
    {
        $packages = [];
        
        if ($this->price_per_day) {
            $packages['per_day'] = [
                'label' => 'Per Hari',
                'price' => $this->price_per_day,
                'formatted_price' => $this->formatted_price_per_day
            ];
        }
        
        if ($this->price_per_week) {
            $packages['per_week'] = [
                'label' => 'Per Minggu',
                'price' => $this->price_per_week,
                'formatted_price' => $this->formatted_price_per_week
            ];
        }
        
        if ($this->price_per_month) {
            $packages['per_month'] = [
                'label' => 'Per Bulan',
                'price' => $this->price_per_month,
                'formatted_price' => $this->formatted_price_per_month
            ];
        }
        
        return $packages;
    }

    /**
     * Get the full name (brand + model).
     *
     * @return string
     */
    public function getFullNameAttribute()
    {
        return "{$this->brand} {$this->model}";
    }

    /**
     * Get available units (calculated from total_units - used_units).
     *
     * @return int
     */
    public function getAvailableUnitsAttribute()
    {
        return $this->total_units - $this->used_units;
    }

    /**
     * Get used units (calculated from active bookings).
     *
     * @return int
     */
    public function getUsedUnitsAttribute()
    {
        return $this->bookings()->whereIn('status', ['pending', 'confirmed', 'in_progress'])->count();
    }

    /**
     * Check if car is available for booking.
     *
     * @return bool
     */
    public function isAvailable()
    {
        // Check if car is marked as available and has available units
        if (!$this->is_available || $this->status !== self::STATUS_TERSEDIA) {
            return false;
        }

        // Calculate active units (total - inactive - used)
        $activeBookings = $this->bookings()->whereIn('status', ['pending', 'confirmed', 'in_progress'])->count();
        $activeUnits = $this->total_units - ($this->inactive_units ?? 0);
        
        return $activeBookings < $activeUnits && $activeUnits > 0;
    }

    /**
     * Check if car can be booked.
     *
     * @return bool
     */
    public function isBookable()
    {
        return $this->isAvailable() && $this->getActiveUnits() > 0;
    }

    /**
     * Get the number of active units (total - inactive).
     *
     * @return int
     */
    public function getActiveUnits()
    {
        return $this->total_units - ($this->inactive_units ?? 0);
    }

    /**
     * Get the number of truly available units (active - used).
     *
     * @return int
     */
    public function getTrulyAvailableUnits()
    {
        $activeBookings = $this->bookings()->whereIn('status', ['pending', 'confirmed', 'in_progress'])->count();
        return max(0, $this->getActiveUnits() - $activeBookings);
    }

    /**
     * Scope a query to only include available cars.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeAvailable($query)
    {
        return $query->where('is_available', true)
                    ->where('status', self::STATUS_TERSEDIA);
    }

    /**
     * Scope a query to filter by car type.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $type
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Scope a query to search cars by brand, model, or type.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $search
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeSearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('brand', 'like', "%{$search}%")
              ->orWhere('model', 'like', "%{$search}%")
              ->orWhere('type', 'like', "%{$search}%");
        });
    }

    /**
     * Get car types for dropdown/filter.
     *
     * @return array
     */
    public static function getCarTypes()
    {
        return [
            self::TYPE_SEDAN => 'Sedan',
            self::TYPE_SUV => 'SUV',
            self::TYPE_MPV => 'MPV',
            self::TYPE_LUXURY => 'Luxury',
        ];
    }

    /**
     * Get car statuses for dropdown/filter.
     *
     * @return array
     */
    public static function getStatuses()
    {
        return [
            self::STATUS_TERSEDIA => 'Tersedia',
            self::STATUS_TIDAK_TERSEDIA => 'Tidak Tersedia',
            self::STATUS_DALAM_SERVIS => 'Dalam Servis',
        ];
    }

    /**
     * Get fuel types for dropdown/filter.
     *
     * @return array
     */
    public static function getFuelTypes()
    {
        return [
            self::FUEL_PETROL => 'Bensin',
            self::FUEL_DIESEL => 'Diesel',
            self::FUEL_HYBRID => 'Hybrid',
            self::FUEL_ELECTRIC => 'Listrik',
        ];
    }

    /**
     * Get transmission types for dropdown/filter.
     *
     * @return array
     */
    public static function getTransmissionTypes()
    {
        return [
            self::TRANSMISSION_MANUAL => 'Manual',
            self::TRANSMISSION_AUTOMATIC => 'Automatic',
            self::TRANSMISSION_CVT => 'CVT',
        ];
    }

    /**
     * Get the image URL with fallback to default image.
     *
     * @return string
     */
    public function getImageUrlAttribute()
    {
        if ($this->image && file_exists(public_path($this->image))) {
            return asset($this->image);
        }
        
        // Return default car image based on type
        $defaultImages = [
            self::TYPE_SEDAN => 'assets/images/cars/default-sedan.png',
            self::TYPE_SUV => 'assets/images/cars/default-suv.png',
            self::TYPE_MPV => 'assets/images/cars/default-mpv.png',
            self::TYPE_LUXURY => 'assets/images/cars/default-luxury.png',
        ];
        
        return asset($defaultImages[$this->type] ?? 'assets/images/cars/default-car.png');
    }

    /**
     * Get the bookings for this car.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    /**
     * Get the reviews for this car.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    /**
     * Get the ratings for this car.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function ratings()
    {
        return $this->hasMany(Rating::class);
    }

    /**
     * Get the driver assigned to this car.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }

    /**
     * Calculate average rating.
     *
     * @return float
     */
    public function calculateAverageRating()
    {
        $averageRating = $this->ratings()->avg('rating');
        $this->update(['rating' => round($averageRating, 2)]);
        return $averageRating;
    }

    /**
     * Boot the model.
     *
     * @return void
     */
    protected static function boot()
    {
        parent::boot();
        
        // Auto generate slug when creating
        static::creating(function ($car) {
            if (empty($car->slug)) {
                $car->slug = Str::slug($car->brand . ' ' . $car->model);
                
                // Ensure slug is unique
                $originalSlug = $car->slug;
                $count = 1;
                while (static::where('slug', $car->slug)->exists()) {
                    $car->slug = $originalSlug . '-' . $count;
                    $count++;
                }
            }
        });
    }
}