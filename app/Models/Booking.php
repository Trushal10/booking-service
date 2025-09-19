<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    const PENDING = 'pending';

    const COMPLETED = 'completed';

    const CANCELLED = 'cancelled';

    const STATUS = [
        self::PENDING => 'pending',
        self::COMPLETED => 'completed',
        self::CANCELLED => 'cancelled',
    ];

    const MORNING = 'morning';

    const AFTERNOON = 'afternoon';

    const EVENING = 'evening';

    const SCHEDULED_DATE = [
        self::MORNING => 'morning (8:00 to 11:00)',
        self::AFTERNOON => 'afternoon (2:00 to 5:00)',
        self::EVENING => 'evening (6:00 to 9:00)',
    ];

    protected $guarded = [];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function useraddress()
    {
        return $this->belongsTo(UserAddress::class, 'user_address_id', 'id');
    }

    public function bookingservices()
    {
        return $this->hasMany(BookingService::class, 'booking_id', 'id');
    }
}
