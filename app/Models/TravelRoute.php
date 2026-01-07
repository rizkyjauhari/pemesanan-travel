<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TravelRoute extends Model
{
    use HasFactory;

    /**
     * Kolom yang boleh diisi secara massal.
     * Sesuaikan dengan kolom yang ada di file migration Anda.
     */
    protected $fillable = [
        'asal',
        'tujuan',
        'waktu_keberangkatan',
        'harga',
        'kapasitas'
    ];
}