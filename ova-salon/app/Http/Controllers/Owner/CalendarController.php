<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Booking;

class CalendarController extends Controller
{
    public function index()
    {
        logActivity('Owner membuka halaman kalender booking');

        return view('owner.calendar');
    }

    public function events()
    {
        $bookings = Booking::with('service')->get();

        $events = [];

        foreach ($bookings as $booking) {

            $color = match ($booking->status) {
                'Menunggu' => '#ffc107',
                'Disetujui' => '#0d6efd',
                'Selesai' => '#28a745',
                'Ditolak' => '#dc3545',
                default => '#999'
            };

            $events[] = [
                'title' => $booking->nama . ' - ' . ($booking->service->nama ?? '-'),
                'start' => $booking->tanggal_booking,
                'color' => $color,
                'textColor' => '#fff'
            ];
        }

        return response()->json($events);
    }
}
