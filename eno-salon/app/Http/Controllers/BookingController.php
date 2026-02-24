<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Models\Booking;
use App\Mail\BookingNotification;

class BookingController extends Controller
{
    public function create()
    {
        return view('public.booking');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email',
            'no_hp' => 'required',
            'layanan' => 'required',
            'tanggal_booking' => 'required|date',
            'jam_booking' => 'required',
        ]);

        $cekJadwal = Booking::where('tanggal_booking', $request->tanggal_booking)
            ->where('jam_booking', $request->jam_booking)
            ->exists();

        if ($cekJadwal) {
            return back()->withErrors([
                'jam_booking' => 'Jam tersebut sudah dibooking. Silakan pilih jam lain.'
            ])->withInput();
        }

        // Simpan booking 1x saja
        $booking = Booking::create($request->all());

        // Kirim email ke owner
        Mail::to('nanayy401@gmail.com')
            ->send(new BookingNotification($booking));

        return redirect('/riwayat?email=' . $request->email)
            ->with('success', 'Booking berhasil! Kami akan segera menghubungi Anda.');
    }
}
