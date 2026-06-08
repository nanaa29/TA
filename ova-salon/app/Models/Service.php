<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = [
        'nama',
        'harga',
        'durasi',
        'kategori',
        'deskripsi',
        'image'
    ];

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
