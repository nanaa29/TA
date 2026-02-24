<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $table = 'booking';
    protected $fillable = [
        'nama',
        'email',
        'no_hp',
        'layanan',
        'tanggal_booking',
        'jam_booking',
        'catatan',
        'status',
    ];
}
