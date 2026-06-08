<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Booking;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = Booking::select('nama', 'email')
            ->selectRaw('count(*) as total_booking')
            ->groupBy('nama', 'email')
            ->get();

        return view('owner.customers.index', compact('customers'));
    }

    public function detail($email)
    {
        $bookings = Booking::with('service')
            ->where('email', $email)
            ->where('status', 'Selesai')
            ->get();

        return view('owner.customers.detail', compact('bookings', 'email'));
    }
}
