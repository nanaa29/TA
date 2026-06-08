<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Service;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class DashboardController extends Controller
{
    public function index()
    {
        logActivity('Owner membuka dashboard');
        // ===============================
        // FILTER TAHUN
        // ===============================

        $selectedYear = request('year') ?? Carbon::now()->year;
        $currentMonth = Carbon::now()->month;

        // ===============================
        // CARD STATISTICS
        // ===============================

        $totalBookings = Booking::whereYear('tanggal_booking', $selectedYear)->count();

        $todayBookings = Booking::whereDate('tanggal_booking', Carbon::today())->count();

        $totalServices = Service::count();

        $totalCustomers = Booking::whereYear('tanggal_booking', $selectedYear)
            ->distinct('email')
            ->count('email');

        // ===============================
        // BOOKING TERBARU
        // ===============================

        $latestBookings = Booking::with('service')
            ->latest()
            ->take(5)
            ->get();

        // ===============================
        // GRAFIK BOOKING BULANAN
        // ===============================

        $monthlyRaw = Booking::select(
                DB::raw('MONTH(tanggal_booking) as month'),
                DB::raw('COUNT(*) as total')
            )
            ->whereYear('tanggal_booking', $selectedYear)
            ->groupBy('month')
            ->pluck('total', 'month')
            ->toArray();

        $months = [];
        $totals = [];

        for ($i = 1; $i <= 12; $i++) {
            $months[] = Carbon::create()->month($i)->format('M');
            $totals[] = $monthlyRaw[$i] ?? 0;
        }

        // ===============================
        // GROWTH BOOKING (bulan berjalan)
        // ===============================

        $currentMonthIndex = $currentMonth - 1;

        $currentValue = $totals[$currentMonthIndex] ?? 0;
        $previousValue = $totals[$currentMonthIndex - 1] ?? 0;

        $growthPercentage = 0;

        if ($previousValue > 0) {
            $growthPercentage = (($currentValue - $previousValue) / $previousValue) * 100;
        }

        // ===============================
        // GRAFIK REVENUE BULANAN
        // ===============================

        $revenueRaw = Booking::join('services', 'booking.service_id', '=', 'services.id')
            ->whereYear('tanggal_booking', $selectedYear)
            ->select(
                DB::raw('MONTH(tanggal_booking) as month'),
                DB::raw('SUM(services.harga) as total_revenue')
            )
            ->groupBy('month')
            ->pluck('total_revenue', 'month')
            ->toArray();

        $revenues = [];

        for ($i = 1; $i <= 12; $i++) {
            $revenues[] = $revenueRaw[$i] ?? 0;
        }

        // ===============================
        // DATA LAPORAN BULANAN
        // ===============================

        $monthlyReport = [];

        for ($i = 1; $i <= 12; $i++) {

            $data = Booking::join('services', 'booking.service_id', '=', 'services.id')
                ->whereYear('tanggal_booking', $selectedYear)
                ->whereMonth('tanggal_booking', $i)
                ->select(
                    DB::raw('COUNT(booking.id) as total_service'),
                    DB::raw('SUM(services.harga) as revenue')
                )
                ->first();

            $totalCustomersMonth = Booking::whereYear('tanggal_booking', $selectedYear)
                ->whereMonth('tanggal_booking', $i)
                ->distinct('email')
                ->count('email');

            $monthlyReport[] = [
                'month' => Carbon::create()->month($i)->format('F'),
                'total_customer' => $totalCustomersMonth,
                'total_service'  => $data->total_service ?? 0,
                'revenue'        => $data->revenue ?? 0,
            ];
        }

        // ===============================
        // TOP 5 LAYANAN TERLARIS
        // ===============================

        $topServices = Booking::join('services', 'booking.service_id', '=', 'services.id')
            ->whereYear('tanggal_booking', $selectedYear)
            ->select(
                'services.nama',
                DB::raw('COUNT(booking.id) as total')
            )
            ->groupBy('services.nama')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        // ===============================
        // DAFTAR TAHUN TERSEDIA
        // ===============================

        $availableYears = Booking::selectRaw('YEAR(tanggal_booking) as year')
            ->distinct()
            ->orderByDesc('year')
            ->pluck('year');

        $totalRevenue = Booking::join('services', 'booking.service_id', '=', 'services.id')
            ->whereYear('tanggal_booking', $selectedYear)
            ->sum('services.harga');

        // ===============================
        // RETURN VIEW
        // ===============================

        return view('owner.dashboard', compact(
            'totalBookings',
            'todayBookings',
            'totalServices',
            'totalCustomers',
            'latestBookings',
            'months',
            'totals',
            'monthlyReport',
            'revenues',
            'topServices',
            'selectedYear',
            'availableYears',
            'growthPercentage',
            'totalRevenue'
        ));
    }

    // ===============================
    // EXPORT PDF
    // ===============================

    public function exportPdf()
    {
        logActivity('Owner export laporan dashboard PDF');

        $selectedYear = request('year') ?? Carbon::now()->year;

        $monthlyReport = Booking::join('services', 'booking.service_id', '=', 'services.id')
            ->whereYear('tanggal_booking', $selectedYear)
            ->select(
                DB::raw('MONTH(tanggal_booking) as month'),
                DB::raw('COUNT(booking.id) as total_service'),
                DB::raw('SUM(services.harga) as revenue')
            )
            ->groupBy('month')
            ->get();

        $pdf = Pdf::loadView('owner.report_pdf', [
            'monthlyReport' => $monthlyReport,
            'year' => $selectedYear
        ]);

        return $pdf->download('laporan-'.$selectedYear.'.pdf');
    }

    public function calendar()
    {
        logActivity('Owner membuka halaman kalender booking');

        return view('owner.calendar');
    }

    public function calendarEvents()
    {
        logActivity('Owner melihat data booking pada kalender');
        
        $bookings = Booking::with('service')->get();

        $events = [];

        foreach ($bookings as $booking) {
            $events[] = [
                'title' => $booking->nama . ' - ' . $booking->service->nama,
                'start' => $booking->tanggal_booking . 'T' . $booking->jam_booking,
                'color' => match($booking->status) {
                    'Menunggu' => '#ffc107',
                    'Disetujui' => '#28a745',
                    'Selesai' => '#6c757d',
                    default => '#999'
                }
            ];
        }

        return response()->json($events);
    }

}