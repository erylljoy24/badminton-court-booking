<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Booking;

class Court extends Model
{
    use HasFactory;

    protected $fillable = [
        'court_number',
        'status'
    ];

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
