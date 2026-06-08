<?php

namespace App\Http\Controllers;

use App\Models\Testimonial;

class PublicGalleryController extends Controller
{
    public function index()
    {
        $galleries = Testimonial::whereNotNull('image')
            ->latest()
            ->get();

        return view('public.gallery_pelanggan', compact('galleries'));
    }
}
