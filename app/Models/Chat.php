<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Chat Model
 * 
 * Represents a chat message between users, drivers, and admins
 * for specific bookings.
 * 
 * @property int $id
 * @property int $booking_id
 * @property int $sender_id
 * @property string $sender_type
 * @property int $receiver_id
 * @property string $receiver_type
 * @property string $message
 * @property string $message_type
 * @property string|null $file_path
 * @property bool $is_read
 * @property \Carbon\Carbon|null $read_at
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 * 
 * @property-read \App\Models\Booking $booking
 * @property-read string $formatted_time
 * @property-read string $sender_name
 */
class Chat extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_id',
        'sender_id',
        'sender_type',
        'receiver_id',
        'receiver_type',
        'message',
        'message_type',
        'file_path',
        'is_read',
        'read_at'
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'read_at' => 'datetime'
    ];

    // Constants for sender/receiver types
    const TYPE_USER = 'user';
    const TYPE_DRIVER = 'driver';
    const TYPE_ADMIN = 'admin';

    // Constants for message types
    const MESSAGE_TEXT = 'text';
    const MESSAGE_IMAGE = 'image';
    const MESSAGE_FILE = 'file';
    const MESSAGE_LOCATION = 'location';

    /**
     * Get the booking that owns the chat.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    /**
     * Get the sender model.
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function sender()
    {
        if (!$this->sender_id || !$this->sender_type) {
            return null;
        }

        switch ($this->sender_type) {
            case self::TYPE_USER:
                return $this->belongsTo(User::class, 'sender_id');
            case self::TYPE_DRIVER:
                return $this->belongsTo(Driver::class, 'sender_id');
            case self::TYPE_ADMIN:
                return $this->belongsTo(User::class, 'sender_id');
            default:
                return null;
        }
    }

    /**
     * Get the receiver model.
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function receiver()
    {
        if (!$this->receiver_id || !$this->receiver_type) {
            return null;
        }

        switch ($this->receiver_type) {
            case self::TYPE_USER:
                return $this->belongsTo(User::class, 'receiver_id');
            case self::TYPE_DRIVER:
                return $this->belongsTo(Driver::class, 'receiver_id');
            case self::TYPE_ADMIN:
                return $this->belongsTo(User::class, 'receiver_id');
            default:
                return null;
        }
    }

    /**
     * Scope a query to only include messages for a specific booking.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param int $bookingId
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeForBooking($query, $bookingId)
    {
        return $query->where('booking_id', $bookingId);
    }

    /**
     * Scope a query to only include unread messages.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }

    /**
     * Scope a query to only include messages between specific users.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param int $userId
     * @param int $driverId
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeBetweenUsers($query, $userId, $driverId)
    {
        return $query->where(function ($q) use ($userId, $driverId) {
            $q->where(function ($subQ) use ($userId, $driverId) {
                $subQ->where('sender_id', $userId)
                     ->where('sender_type', self::TYPE_USER)
                     ->where('receiver_id', $driverId)
                     ->where('receiver_type', self::TYPE_DRIVER);
            })->orWhere(function ($subQ) use ($userId, $driverId) {
                $subQ->where('sender_id', $driverId)
                     ->where('sender_type', self::TYPE_DRIVER)
                     ->where('receiver_id', $userId)
                     ->where('receiver_type', self::TYPE_USER);
            });
        });
    }

    /**
     * Get the formatted time.
     *
     * @return string
     */
    public function getFormattedTimeAttribute()
    {
        return $this->created_at->format('H:i');
    }

    /**
     * Get the sender name.
     *
     * @return string
     */
    public function getSenderNameAttribute()
    {
        $sender = $this->sender;
        if ($sender) {
            return $sender->name ?? $sender->full_name ?? 'Unknown';
        }
        
        // Fallback based on sender_type
        switch ($this->sender_type) {
            case self::TYPE_ADMIN:
                return 'Admin';
            case self::TYPE_DRIVER:
                return 'Driver';
            case self::TYPE_USER:
                return 'Customer';
            default:
                return 'Unknown';
        }
    }

    /**
     * Mark message as read.
     *
     * @return bool
     */
    public function markAsRead()
    {
        return $this->update([
            'is_read' => true,
            'read_at' => now()
        ]);
    }

    /**
     * Check if message is from user.
     *
     * @return bool
     */
    public function isFromUser()
    {
        return $this->sender_type === self::TYPE_USER;
    }

    /**
     * Check if message is from driver.
     *
     * @return bool
     */
    public function isFromDriver()
    {
        return $this->sender_type === self::TYPE_DRIVER;
    }

    /**
     * Check if message is from admin.
     *
     * @return bool
     */
    public function isFromAdmin()
    {
        return $this->sender_type === self::TYPE_ADMIN;
    }

    /**
     * Get message types for dropdown.
     *
     * @return array
     */
    public static function getMessageTypes()
    {
        return [
            self::MESSAGE_TEXT => 'Text',
            self::MESSAGE_IMAGE => 'Image',
            self::MESSAGE_FILE => 'File',
            self::MESSAGE_LOCATION => 'Location',
        ];
    }

    /**
     * Get sender types for dropdown.
     *
     * @return array
     */
    public static function getSenderTypes()
    {
        return [
            self::TYPE_USER => 'User',
            self::TYPE_DRIVER => 'Driver',
            self::TYPE_ADMIN => 'Admin',
        ];
    }

    /**
     * Boot the model.
     *
     * @return void
     */
    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($chat) {
            // Set default message type if not provided
            if (!$chat->message_type) {
                $chat->message_type = self::MESSAGE_TEXT;
            }
        });
    }
}