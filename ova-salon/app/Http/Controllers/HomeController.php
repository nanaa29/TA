<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Testimonial;
use App\Models\Gallery;

class HomeController extends Controller
{
    public function index()
    {
        $popularServices = Service::withCount('bookings')
            ->orderByDesc('bookings_count')
            ->take(4)
            ->get();

        $testimonials = Testimonial::latest()->get();

        $galleryTestimonials = Testimonial::whereNotNull('image')
            ->latest()
            ->take(8)
            ->get();

        $galleries = Gallery::latest()
            ->take(4)
            ->get();

        $galleryCustomers = Testimonial::whereNotNull('image')
            ->latest()
            ->take(8)
            ->get();

        return view('public.home', compact(
            'popularServices',
            'testimonials',
            'galleries',
            'galleryCustomers',
            'galleryTestimonials'
        ));
    }
}
