<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * Driver Model
 * 
 * Represents a driver with their information, availability,
 * and assigned vehicles.
 * 
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string $phone
 * @property string $license_number
 * @property \Carbon\Carbon $license_expiry
 * @property string $address
 * @property string $status
 * @property float $rating
 * @property string|null $bio
 * @property string|null $avatar
 * @property array|null $languages
 * @property array|null $specialties
 * @property bool $is_active
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 * 
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\Car[] $assignedCars
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\Booking[] $bookings
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\Chat[] $chats
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\Rating[] $ratings
 */
class Driver extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'license_number',
        'license_expiry',
        'address',
        'status',
        'rating',
        'bio',
        'photo',
        'avatar',
        'languages',
        'specialties',
        'is_active',
        'user_id',
        // AI Driver fields
        'ai_status',
        'ai_activated_at',
        'ai_deactivated_at',
        'ai_last_activity',
        'ai_error_message',
        'ai_work_schedule'
    ];

    protected $casts = [
        'license_expiry' => 'date',
        'rating' => 'decimal:2',
        'languages' => 'array',
        'specialties' => 'array',
        'is_active' => 'boolean',
        // AI Driver casts
        'ai_activated_at' => 'datetime',
        'ai_deactivated_at' => 'datetime',
        'ai_last_activity' => 'datetime',
        'ai_work_schedule' => 'array'
    ];

    // Constants for status
    const STATUS_AVAILABLE = 'available';
    const STATUS_BUSY = 'busy';
    const STATUS_OFFLINE = 'offline';

    // Constants for AI status
    const AI_STATUS_INACTIVE = 'inactive';
    const AI_STATUS_ACTIVATING = 'activating';
    const AI_STATUS_ACTIVE = 'active';
    const AI_STATUS_DEACTIVATING = 'deactivating';
    const AI_STATUS_ERROR = 'error';

    /**
     * Get the cars assigned to this driver.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function assignedCars()
    {
        return $this->hasMany(Car::class);
    }

    /**
     * Get the bookings for this driver.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    /**
     * Get the chats for this driver.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function chats()
    {
        return $this->hasMany(Chat::class, 'sender_id')
                    ->where('sender_type', 'driver');
    }

    /**
     * Get the user account for this driver.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the ratings for this driver.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function ratings()
    {
        return $this->hasMany(Rating::class);
    }

    /**
     * Scope a query to only include available drivers.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeAvailable($query)
    {
        return $query->where('status', self::STATUS_AVAILABLE)
                    ->where('is_active', true);
    }

    /**
     * Get the average rating for this driver.
     *
     * @return float
     */
    public function getAverageRatingAttribute()
    {
        return $this->ratings()->avg('rating') ?? 0;
    }

    /**
     * Scope a query to only include active drivers.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Check if the driver is available.
     *
     * @return bool
     */
    public function isAvailable()
    {
        return $this->status === self::STATUS_AVAILABLE && $this->is_active;
    }

    /**
     * Get the driver's full name.
     *
     * @return string
     */
    public function getFullNameAttribute()
    {
        return $this->name;
    }

    /**
     * Get the driver's photo URL.
     *
     * @return string
     */
    public function getPhotoUrlAttribute()
    {
        // Check for photo field first, then avatar
        $photoPath = $this->photo ?? $this->avatar;
        
        if ($photoPath && file_exists(public_path('storage/' . $photoPath))) {
            return asset('storage/' . $photoPath);
        }
        
        return asset('assets/images/drivers/default-avatar.png');
    }

    /**
     * Get driver statuses for dropdown.
     *
     * @return array
     */
    public static function getStatuses()
    {
        return [
            self::STATUS_AVAILABLE => 'Available',
            self::STATUS_BUSY => 'Busy',
            self::STATUS_OFFLINE => 'Offline',
        ];
    }

    /**
     * Update driver status.
     *
     * @param string $status
     * @return bool
     */
    public function updateStatus($status)
    {
        return $this->update(['status' => $status]);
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
        
        static::creating(function ($driver) {
            // Set default status if not provided
            if (!$driver->status) {
                $driver->status = self::STATUS_AVAILABLE;
            }
            
            // Set default AI status
            if (!$driver->ai_status) {
                $driver->ai_status = self::AI_STATUS_INACTIVE;
            }
            
            // Set default work schedule
            if (!$driver->ai_work_schedule) {
                $driver->ai_work_schedule = self::getDefaultWorkSchedule();
            }
        });
    }

    /**
     * Check if AI is active for this driver
     *
     * @return bool
     */
    public function isAIActive()
    {
        return $this->ai_status === self::AI_STATUS_ACTIVE;
    }

    /**
     * Check if AI is activating for this driver
     *
     * @return bool
     */
    public function isAIActivating()
    {
        return $this->ai_status === self::AI_STATUS_ACTIVATING;
    }

    /**
     * Check if AI is deactivating for this driver
     *
     * @return bool
     */
    public function isAIDeactivating()
    {
        return $this->ai_status === self::AI_STATUS_DEACTIVATING;
    }

    /**
     * Check if AI has error for this driver
     *
     * @return bool
     */
    public function hasAIError()
    {
        return $this->ai_status === self::AI_STATUS_ERROR;
    }

    /**
     * Check if driver is currently working (based on work schedule)
     *
     * @return bool
     */
    public function isWorkingNow()
    {
        $now = now();
        $currentDay = strtolower($now->format('l'));
        $currentTime = $now->format('H:i');

        $workSchedule = $this->ai_work_schedule ?? self::getDefaultWorkSchedule();

        if (isset($workSchedule[$currentDay])) {
            $startTime = $workSchedule[$currentDay]['start'];
            $endTime = $workSchedule[$currentDay]['end'];
            
            return $currentTime >= $startTime && $currentTime <= $endTime;
        }

        return false;
    }

    /**
     * Get default work schedule
     *
     * @return array
     */
    public static function getDefaultWorkSchedule()
    {
        return [
            'monday' => ['start' => '08:00', 'end' => '17:00'],
            'tuesday' => ['start' => '08:00', 'end' => '17:00'],
            'wednesday' => ['start' => '08:00', 'end' => '17:00'],
            'thursday' => ['start' => '08:00', 'end' => '17:00'],
            'friday' => ['start' => '08:00', 'end' => '17:00'],
            'saturday' => ['start' => '08:00', 'end' => '15:00'],
            'sunday' => ['start' => '09:00', 'end' => '14:00']
        ];
    }

    /**
     * Get AI statuses for dropdown
     *
     * @return array
     */
    public static function getAIStatuses()
    {
        return [
            self::AI_STATUS_INACTIVE => 'Nonaktif',
            self::AI_STATUS_ACTIVATING => 'Sedang Mengaktifkan',
            self::AI_STATUS_ACTIVE => 'Aktif',
            self::AI_STATUS_DEACTIVATING => 'Sedang Menonaktifkan',
            self::AI_STATUS_ERROR => 'Error'
        ];
    }

    /**
     * Get AI status badge class
     *
     * @return string
     */
    public function getAIStatusBadgeClass()
    {
        return match($this->ai_status) {
            self::AI_STATUS_INACTIVE => 'badge-secondary',
            self::AI_STATUS_ACTIVATING => 'badge-warning',
            self::AI_STATUS_ACTIVE => 'badge-success',
            self::AI_STATUS_DEACTIVATING => 'badge-warning',
            self::AI_STATUS_ERROR => 'badge-danger',
            default => 'badge-secondary'
        };
    }

    /**
     * Get AI status text
     *
     * @return string
     */
    public function getAIStatusText()
    {
        return self::getAIStatuses()[$this->ai_status] ?? 'Tidak Diketahui';
    }

    /**
     * Scope for active AI drivers
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeAIActive($query)
    {
        return $query->where('ai_status', self::AI_STATUS_ACTIVE);
    }

    /**
     * Scope for drivers with WhatsApp number
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeWithWhatsApp($query)
    {
        return $query->whereNotNull('phone')->where('phone', '!=', '');
    }
}