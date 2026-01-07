<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 
        'travel_route_id', 
        'nama_penumpang', 
        'nomor_kursi',
        'status'
    ];

    /**
     * Relasi ke rute travel
     */
    public function travelRoute()
    {
        return $this->belongsTo(TravelRoute::class, 'travel_route_id');
    }

    /**
     * Relasi ke user yang memesan
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}