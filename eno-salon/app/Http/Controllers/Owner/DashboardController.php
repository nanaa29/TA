<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Service;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBookings = Booking::count();

        $todayBookings = Booking::whereDate(
            'tanggal_booking',
            Carbon::now()->format('Y-m-d')
        )->count();

        $totalServices = Service::count();

        $latestBookings = Booking::latest()->take(5)->get();

        // 🔥 Ambil booking per bulan tahun ini saja
        $currentYear = Carbon::now()->year;

        $monthly = Booking::select(
                DB::raw('MONTH(tanggal_booking) as month'),
                DB::raw('COUNT(*) as total')
            )
            ->whereYear('tanggal_booking', $currentYear)
            ->groupBy('month')
            ->pluck('total', 'month')
            ->toArray();

        // Buat Jan–Dec lengkap
        $months = [];
        $totals = [];

        for ($i = 1; $i <= 12; $i++) {
            $months[] = Carbon::create()->month($i)->format('M');
            $totals[] = $monthly[$i] ?? 0;
        }

        return view('owner.dashboard', compact(
            'totalBookings',
            'todayBookings',
            'totalServices',
            'latestBookings',
            'months',
            'totals'
        ));
    }
}