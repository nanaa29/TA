<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Service;

class Booking extends Model
{
    protected $table = 'booking';

    protected $fillable = [
        'nama',
        'email',
        'no_hp',
        'service_id',
        'tanggal_booking',
        'jam_booking',
        'catatan',
        'status',
    ];

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function testimonial()
    {
        return $this->hasOne(\App\Models\Testimonial::class);
    }
}
