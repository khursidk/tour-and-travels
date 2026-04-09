<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = [
        'name', 'slug', 'short_description', 'full_description', 'price_details', 'duration', 'image_path', 'is_active'
    ];

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
