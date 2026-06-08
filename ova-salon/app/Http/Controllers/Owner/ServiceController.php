<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index(Request $request)
    {
        logActivity('Owner membuka halaman manajemen layanan');

        $query = Service::query();

        // 🔎 Search
        if ($request->search) {
            $query->where('nama', 'like', '%' . $request->search . '%');
        }

        $services = $query->latest()->paginate(10);

        // 📊 Statistik
        $totalServices = Service::count();
        $averagePrice = Service::avg('harga');
        $mostExpensive = Service::orderByDesc('harga')->first();

        $popularServices = Service::withCount('bookings')
            ->orderByDesc('bookings_count')
            ->take(5)
            ->get();

        $bookingStats = Service::withCount('bookings')->get();

        return view('owner.services.index', compact(
            'services',
            'totalServices',
            'averagePrice',
            'mostExpensive',
            'popularServices',
            'bookingStats'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'harga' => 'required|numeric',
            'durasi' => 'required|numeric',
            'kategori' => 'required',
            'deskripsi' => 'nullable'
        ]);

        $data = $request->all();

        if($request->hasFile('image')){
            $image = $request->file('image')->store('services','public');
            $data['image'] = $image;
        }

        Service::create($data);

        logActivity('Owner menambah layanan: ' . $request->nama);

        return response()->json(['success' => true]);
    }

    public function update(Request $request, Service $service)
    {
        $request->validate([
            'nama' => 'required',
            'harga' => 'required|numeric',
            'durasi' => 'required|numeric',
            'kategori' => 'required',
            'deskripsi' => 'nullable'
        ]);

        $data = $request->all();

        if($request->hasFile('image')){
            $image = $request->file('image')->store('services','public');
            $data['image'] = $image;
        }

        $service->update($data);

        logActivity('Owner mengupdate layanan: ' . $service->nama);

        return response()->json(['success' => true]);
    }

    public function destroy(Service $service)
    {
        $namaLayanan = $service->nama;

        $service->delete();

        logActivity('Owner menghapus layanan: ' . $namaLayanan);

        return response()->json(['success' => true]);
    }
}