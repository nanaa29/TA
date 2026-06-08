<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Testimonial;

class TestimonialController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'booking_id' => 'required|unique:testimonials,booking_id',
            'nama' => 'required',
            'komentar' => 'required',
            'rating' => 'required|integer|min:1|max:5',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $imageName = null;

        if ($request->hasFile('image')) {
            $file = $request->file('image');

            $imageName = time() . '_' . $file->getClientOriginalName();

            $file->move(public_path('uploads'), $imageName);
        }

        Testimonial::create([
            'booking_id' => $request->booking_id,
            'nama' => $request->nama,
            'komentar' => $request->komentar,
            'rating' => $request->rating,
            'image' => $imageName
        ]);

        return back()->with('success', 'Terima kasih atas testimoninya!');
    }
}
