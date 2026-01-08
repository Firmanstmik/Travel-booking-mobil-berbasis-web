<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Booking Model
 * 
 * Represents a car rental booking with customer information,
 * pickup details, and payment status.
 * 
 * @property int $id
 * @property int $car_id
 * @property string $customer_name
 * @property string $customer_phone
 * @property string|null $customer_email
 * @property string $pickup_location
 * @property string $destination_location
 * @property \Carbon\Carbon $pickup_date
 * @property string $pickup_time
 * @property int $duration_hours
 * @property string|null $notes
 * @property string $payment_method
 * @property int $total_price
 * @property string $status
 * @property string $order_id
 * @property string|null $snap_token
 * @property string $payment_status
 * @property \Carbon\Carbon|null $paid_at
 * @property string|null $payment_type
 * @property string|null $bank
 * @property string|null $va_number
 * @property array|null $payment_details
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 * 
 * @property-read \App\Models\Car $car
 * @property-read \Carbon\Carbon|null $pickup_datetime
 * @property-read \Carbon\Carbon|null $estimated_return_datetime
 * @property-read string $formatted_total_price
 * @property-read string $formatted_pickup_date
 * @property-read string $formatted_pickup_time
 * @property-read string $formatted_pickup_datetime
 * @property-read string $formatted_estimated_return
 * @property-read string $duration_text
 * @property-read string $payment_status_badge_class
 * @property-read string $payment_status_label
 * @property-read string $status_badge_class
 * @property-read string $status_label
 * @property-read string $payment_method_label
 * @property-read bool $is_expired
 * @property-read bool $is_active
 * @property-read bool $can_be_paid
 */
class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'car_id',
        'user_id',
        'driver_id',
        'customer_name',
        'customer_phone', 
        'customer_email',
        'pickup_location',
        'destination_location',
        'pickup_date',
        'pickup_time',
        'duration_hours',
        'package_type',
        'notes',
        'payment_method',
        'total_price',
        'status',
        // Payment fields
        'order_id',
        'snap_token',
        'payment_status',
        'paid_at',
        'payment_type',
        'bank',
        'va_number',
        'payment_details',
        // Travel-specific fields
        'departure_city',
        'destination_city',
        'departure_date'
    ];

    protected $casts = [
        'pickup_date' => 'date',
        'pickup_time' => 'string',
        'duration_hours' => 'integer',
        'total_price' => 'integer',
        'paid_at' => 'datetime',
        'payment_details' => 'array'
    ];

    // Default values
    protected $attributes = [
        'status' => 'pending',
        'payment_method' => 'cash',
        'payment_status' => 'unpaid'
    ];

    /**
     * Get the user that owns the booking.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the car that owns the booking.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function car()
    {
        return $this->belongsTo(Car::class);
    }

    /**
     * Get the payment for this booking.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    /**
     * Get the chats for this booking.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function chats()
    {
        return $this->hasMany(Chat::class);
    }

    /**
     * Get the ratings for this booking.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function ratings()
    {
        return $this->hasMany(Rating::class);
    }

    /**
     * Get the driver for this booking.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }

    /**
     * Get the tour for this booking.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function tour()
    {
        return $this->belongsTo(Tour::class);
    }

    /**
     * Scope a query to only include bookings with a specific status.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $status
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope a query to only include bookings with a specific payment status.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $paymentStatus
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeByPaymentStatus($query, $paymentStatus)
    {
        return $query->where('payment_status', $paymentStatus);
    }

    /**
     * Scope a query to only include bookings that need payment.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeNeedPayment($query)
    {
        return $query->where('payment_status', 'unpaid')
                     ->where('status', 'pending');
    }

    /**
     * Scope a query to only include paid bookings.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopePaid($query)
    {
        return $query->where('payment_status', 'paid');
    }

    /**
     * Scope a query to only include active bookings.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeActive($query)
    {
        return $query->whereIn('status', ['confirmed', 'in_progress']);
    }

    /**
     * Scope a query to only include bookings for today.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeToday($query)
    {
        return $query->whereDate('pickup_date', today());
    }

    /**
     * Get the pickup datetime as a Carbon instance.
     *
     * @return \Carbon\Carbon|null
     */
    public function getPickupDatetimeAttribute()
    {
        if ($this->pickup_date && $this->pickup_time) {
            return Carbon::parse($this->pickup_date->format('Y-m-d') . ' ' . $this->pickup_time);
        }
        return null;
    }

    /**
     * Get the estimated return datetime.
     *
     * @return \Carbon\Carbon|null
     */
    public function getEstimatedReturnDatetimeAttribute()
    {
        $pickup = $this->pickup_datetime;
        if ($pickup && $this->duration_hours) {
            return $pickup->addHours($this->duration_hours);
        }
        return null;
    }

    /**
     * Get the formatted total price with currency.
     *
     * @return string
     */
    public function getFormattedTotalPriceAttribute()
    {
        return 'Rp ' . number_format($this->total_price, 0, ',', '.');
    }

    /**
     * Get the formatted pickup date.
     *
     * @return string
     */
    public function getFormattedPickupDateAttribute()
    {
        if ($this->pickup_date) {
            return $this->pickup_date->format('d M Y');
        }
        return '-';
    }

    /**
     * Get the formatted pickup time.
     *
     * @return string
     */
    public function getFormattedPickupTimeAttribute()
    {
        return $this->pickup_time ? Carbon::parse($this->pickup_time)->format('H:i') : '-';
    }

    /**
     * Get the formatted pickup datetime.
     *
     * @return string
     */
    public function getFormattedPickupDatetimeAttribute()
    {
        $pickup = $this->pickup_datetime;
        return $pickup ? $pickup->format('d M Y H:i') : '-';
    }

    /**
     * Get the formatted estimated return datetime.
     *
     * @return string
     */
    public function getFormattedEstimatedReturnAttribute()
    {
        $return = $this->estimated_return_datetime;
        return $return ? $return->format('d M Y H:i') : '-';
    }

    // Accessor untuk duration text
    public function getDurationTextAttribute()
    {
        if (!$this->duration_hours) return '-';
        
        if ($this->duration_hours == 1) {
            return '1 jam';
        } elseif ($this->duration_hours < 24) {
            return $this->duration_hours . ' jam';
        } elseif ($this->duration_hours == 24) {
            return '1 hari (24 jam)';
        } else {
            $days = floor($this->duration_hours / 24);
            $hours = $this->duration_hours % 24;
            return $days . ' hari' . ($hours > 0 ? ' ' . $hours . ' jam' : '');
        }
    }

    // Accessor untuk package type label
    public function getPackageTypeLabelAttribute()
    {
        $labels = [
            'per_day' => 'Per Hari',
            'per_week' => 'Per Minggu',
            'per_month' => 'Per Bulan',
        ];

        return $labels[$this->package_type] ?? 'Per Hari';
    }

    // Accessor untuk tanggal berakhir/selesai
    public function getEndDateAttribute()
    {
        if (!$this->pickup_date || !$this->duration_hours) return null;
        
        $pickup = $this->pickup_date instanceof Carbon 
            ? $this->pickup_date->copy() 
            : Carbon::parse($this->pickup_date);
        
        if ($this->pickup_time) {
            $pickup = Carbon::parse($pickup->format('Y-m-d') . ' ' . $this->pickup_time);
        }
        
        return $pickup->addHours($this->duration_hours);
    }

    // Accessor untuk formatted end date
    public function getFormattedEndDateAttribute()
    {
        $endDate = $this->end_date;
        return $endDate ? $endDate->format('d M Y') : '-';
    }

    // Accessor untuk formatted end datetime
    public function getFormattedEndDatetimeAttribute()
    {
        $endDate = $this->end_date;
        return $endDate ? $endDate->format('d M Y H:i') : '-';
    }

    // Accessor untuk payment status badge class
    public function getPaymentStatusBadgeClassAttribute()
    {
        // Jika ada relasi payment, gunakan status dari payment
        if ($this->payment) {
            $classes = [
                'success' => 'bg-success text-white',
                'paid' => 'bg-success text-white',
                'pending' => 'bg-warning text-dark',
                'failed' => 'bg-danger text-white',
                'cancelled' => 'bg-danger text-white',
                'expired' => 'bg-secondary text-white',
                'challenge' => 'bg-info text-white'
            ];
            return $classes[$this->payment->payment_status] ?? 'bg-secondary text-white';
        }
        
        // Fallback ke field booking jika tidak ada relasi payment
        $classes = [
            'unpaid' => 'bg-secondary text-white',
            'pending' => 'bg-warning text-dark',
            'paid' => 'bg-success text-white',
            'failed' => 'bg-danger text-white',
            'cancelled' => 'bg-danger text-white',
            'expired' => 'bg-dark text-white',
            'challenge' => 'bg-info text-white'
        ];

        return $classes[$this->payment_status] ?? 'bg-secondary text-white';
    }

    // Accessor untuk payment status label
    public function getPaymentStatusLabelAttribute()
    {
        // Jika ada relasi payment, gunakan status dari payment
        if ($this->payment) {
            $labels = [
                'success' => 'Sudah Dibayar',
                'paid' => 'Sudah Dibayar',
                'pending' => 'Menunggu Pembayaran',
                'failed' => 'Gagal',
                'cancelled' => 'Dibatalkan', 
                'expired' => 'Kadaluarsa',
                'challenge' => 'Perlu Verifikasi'
            ];
            return $labels[$this->payment->payment_status] ?? 'Unknown';
        }
        
        // Fallback ke field booking jika tidak ada relasi payment
        $labels = [
            'unpaid' => 'Belum Dibayar',
            'pending' => 'Menunggu Pembayaran',
            'paid' => 'Sudah Dibayar',
            'failed' => 'Gagal',
            'cancelled' => 'Dibatalkan', 
            'expired' => 'Kadaluarsa',
            'challenge' => 'Perlu Verifikasi'
        ];

        return $labels[$this->payment_status] ?? 'Unknown';
    }

    // Method untuk get status badge class
    public function getStatusBadgeClassAttribute()
    {
        $classes = [
            'pending' => 'bg-warning text-dark',
            'confirmed' => 'bg-primary text-white', 
            'in_progress' => 'bg-success text-white',
            'completed' => 'bg-secondary text-white',
            'cancelled' => 'bg-danger text-white'
        ];

        return $classes[$this->status] ?? 'bg-secondary text-white';
    }

    // Method untuk get status label
    public function getStatusLabelAttribute()
    {
        $labels = [
            'pending' => 'Menunggu Konfirmasi',
            'confirmed' => 'Dikonfirmasi',
            'in_progress' => 'Sedang Berlangsung', 
            'completed' => 'Selesai',
            'cancelled' => 'Dibatalkan'
        ];

        return $labels[$this->status] ?? 'Unknown';
    }

    // Method untuk get payment method label
    public function getPaymentMethodLabelAttribute()
    {
        // Jika ada payment_type dari Midtrans, gunakan itu
        if ($this->payment_type) {
            $midtransLabels = [
                'credit_card' => 'Kartu Kredit',
                'gopay' => 'GoPay',
                'shopeepay' => 'ShopeePay',
                'qris' => 'QRIS',
                'bca_va' => 'BCA Virtual Account',
                'bni_va' => 'BNI Virtual Account',
                'bri_va' => 'BRI Virtual Account',
                'echannel' => 'Mandiri Virtual Account',
                'other_va' => 'Virtual Account',
                'indomaret' => 'Indomaret',
                'alfamart' => 'Alfamart'
            ];
            
            return $midtransLabels[$this->payment_type] ?? ucfirst(str_replace('_', ' ', $this->payment_type));
        }

        // Fallback ke payment_method
        $labels = [
            'cash' => 'Tunai',
            'transfer' => 'Transfer Bank',
            'qris' => 'QRIS',
            'ewallet' => 'E-Wallet'
        ];

        return $labels[$this->payment_method] ?? $this->payment_method;
    }

    /**
     * Check if the booking has expired.
     *
     * @return bool
     */
    public function getIsExpiredAttribute()
    {
        $pickup = $this->pickup_datetime;
        if (!$pickup) return false;
        
        return $pickup->isPast() && in_array($this->status, ['pending', 'confirmed']);
    }

    /**
     * Check if the booking is currently active.
     *
     * @return bool
     */
    public function getIsActiveAttribute()
    {
        $pickup = $this->pickup_datetime;
        $return = $this->estimated_return_datetime;
        
        if (!$pickup || !$return) return false;
        
        $now = now();
        return $now->between($pickup, $return) && $this->status === 'in_progress';
    }

    /**
     * Check if the booking can still be paid.
     *
     * @return bool
     */
    public function getCanBePaidAttribute()
    {
        return $this->payment_status === 'unpaid' 
            && $this->status === 'pending'
            && $this->pickup_datetime
            && $this->pickup_datetime->isFuture();
    }

    /**
     * Automatically update booking status based on time.
     *
     * @return void
     */
    public function updateStatusByTime()
    {
        if ($this->is_expired && $this->status === 'pending') {
            $this->update(['status' => 'cancelled']);
        }
        
        $pickup = $this->pickup_datetime;
        $return = $this->estimated_return_datetime;
        $now = now();
        
        if ($pickup && $now->greaterThan($pickup) && $this->status === 'confirmed') {
            $this->update(['status' => 'in_progress']);
        }
        
        if ($return && $now->greaterThan($return) && $this->status === 'in_progress') {
            $this->update(['status' => 'completed']);
        }
    }

    /**
     * Boot the model.
     *
     * @return void
     */
    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($booking) {
            // Set default pickup_date to today if not set
            if (!$booking->pickup_date) {
                $booking->pickup_date = today();
            }
            
            // Set default pickup_time if not set
            if (!$booking->pickup_time) {
                $booking->pickup_time = now()->addHours(2)->format('H:i');
            }
        });
    }
}