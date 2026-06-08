<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    protected $fillable = [
        'booking_id',
        'nama',
        'komentar',
        'rating',
        'image'
    ];
}