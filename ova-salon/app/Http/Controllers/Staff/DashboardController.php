<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Booking;

class DashboardController extends Controller
{
    public function index()
    {

        $todayBookings = Booking::whereDate('tanggal_booking', today())->count();

        $pendingBookings = Booking::where('status', 'Menunggu')->count();

        $doneBookings = Booking::where('status', 'Selesai')->count();

        $bookings = Booking::with('service')
            ->whereDate('tanggal_booking', today())
            ->latest()
            ->get();

        return view('staff.dashboard', compact(
            'todayBookings',
            'pendingBookings',
            'doneBookings',
            'bookings'
        ));
    }
}
