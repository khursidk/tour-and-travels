<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Car extends Model
{
    use HasFactory;

    protected $guarded = ['id'];
    
    protected $casts = [
        'gallery_images' => 'array',
    ];

    public function bookings()
    {
        return $this->hasMany(CarBooking::class);
    }
}
