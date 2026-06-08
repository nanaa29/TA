<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Booking;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        logActivity('Owner membuka halaman laporan');

        $query = Booking::with('service');

        // Filter tanggal
        if ($request->start_date && $request->end_date) {
            $query->whereBetween('tanggal_booking', [
                $request->start_date,
                $request->end_date
            ]);
        }

        $reports = $query->orderBy('tanggal_booking', 'desc')->get();

        // ========================
        // DATA GRAFIK
        // ========================
        $chart = Booking::selectRaw('tanggal_booking, COUNT(*) as total')
            ->groupBy('tanggal_booking')
            ->orderBy('tanggal_booking')
            ->get();

        $chartLabels = $chart->pluck('tanggal_booking');
        $chartData = $chart->pluck('total');

        return view('owner.laporan', compact(
            'reports',
            'chartLabels',
            'chartData'
        ));
    }

    public function exportPdf()
    {
        logActivity('Owner export laporan PDF');

        $reports = Booking::with('service')
            ->orderBy('tanggal_booking', 'desc')
            ->get();

        $pdf = Pdf::loadView('owner.laporan_pdf', compact('reports'));

        return $pdf->download('laporan-booking-salon.pdf');
    }
}