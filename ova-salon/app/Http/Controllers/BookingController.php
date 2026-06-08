<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Models\Booking;
use App\Mail\BookingNotification;
use App\Mail\CustomerBookingNotification;
use Carbon\Carbon;

class BookingController extends Controller
{
    public function create()
    {
        $services = \App\Models\Service::all();
        return view('public.booking', compact('services'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email',
            'no_hp' => 'required',
            'service_id' => 'required|exists:services,id',
            'tanggal_booking' => 'required|date|after_or_equal:today',
            'jam_booking' => [
                'required',
                'date_format:H:i',
                function ($attribute, $value, $fail) {
                    if ($value < '08:00' || $value > '20:00') {
                        $fail('Jam booking hanya tersedia dari 08:00 sampai 20:00.');
                    }
                },
            ],
        ]);

        $now = Carbon::now();
        $bookingDateTime = Carbon::parse(
            $request->tanggal_booking . ' ' . $request->jam_booking
        );

        if ($bookingDateTime->isPast()) {
            return back()->withErrors([
                'jam_booking' => 'Tidak bisa booking waktu yang sudah lewat'
            ])->withInput();
        }

        $cekJadwal = Booking::where('tanggal_booking', $request->tanggal_booking)
            ->where('jam_booking', $request->jam_booking)
            ->exists();

        if ($cekJadwal) {
            return back()->withErrors([
                'jam_booking' => 'Jam tersebut sudah dibooking. Silakan pilih jam lain.'
            ])->withInput();
        }

        $booking = Booking::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'no_hp' => $request->no_hp,
            'service_id' => $request->service_id,
            'tanggal_booking' => $request->tanggal_booking,
            'jam_booking' => $request->jam_booking,
            'catatan' => $request->catatan,
            'status' => 'Menunggu',
        ]);

        Mail::to('nanayy401@gmail.com')
            ->send(new BookingNotification($booking));

        Mail::to($request->email)
            ->send(new CustomerBookingNotification($booking));

        return redirect('/riwayat?email=' . $request->email)
            ->with('success', 'Booking berhasil! Kami akan segera menghubungi Anda.');
    }

    public function getBookedTimes(Request $request)
    {
        $tanggal = $request->tanggal;

        $times = Booking::where('tanggal_booking', $tanggal)
            ->pluck('jam_booking')
            ->map(function ($jam) {
                return \Carbon\Carbon::parse($jam)->format('H:i');
            });

        return response()->json($times);
    }
}
