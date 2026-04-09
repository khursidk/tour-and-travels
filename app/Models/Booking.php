<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'customer_name',
        'phone',
        'email',
        'address',
        'service_id',
        'booking_date',
        'booking_time',
        'notes',
        'status'
    ];

    public function service()
    {
        return $this->belongsTo(Service::class);
    }
}
