<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'user_id',
        'room_id',
        'check_in_date',
        'check_out_date',
        'number_of_guests',
        'total_price',
        'discount_amount',
        'final_price',
        'status',
        'special_requests',
        'booking_reference',
    ];

    protected $casts = [
        'check_in_date' => 'date',
        'check_out_date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    public function review()
    {
        return $this->hasOne(Review::class);
    }

    public function getNumberOfNights()
    {
        return $this->check_out_date->diffInDays($this->check_in_date);
    }

    public function generateBookingReference()
    {
        return 'BOOK' . strtoupper(uniqid());
    }
}
