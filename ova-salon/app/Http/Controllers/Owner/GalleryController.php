<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Gallery;
use Illuminate\Support\Facades\Storage; 

class GalleryController extends Controller
{
    public function index()
    {
        $galleries = Gallery::latest()->get();
        return view('owner.gallery', compact('galleries'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'foto' => 'required|image'
        ]);

        $foto = $request->file('foto')->store('gallery', 'public');

        Gallery::create([
            'judul' => $request->judul,
            'foto' => $foto
        ]);

        return back()->with('success', 'Foto berhasil ditambahkan');
    }

    public function destroy($id)
    {
        $gallery = Gallery::findOrFail($id);

        if ($gallery->foto && Storage::disk('public')->exists($gallery->foto)) {
            Storage::disk('public')->delete($gallery->foto);
        }

        $gallery->delete();

        return back()->with('success', 'Foto berhasil dihapus');
    }
}
