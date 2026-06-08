<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookingManagementController extends Controller
{
    public function index(Request $request)
    {
        logActivity('Owner membuka halaman manajemen booking');

        $query = Booking::with('service')->latest();

        if ($request->search) {
            $query->where('nama', 'like', '%' . $request->search . '%');
        }
        if ($request->status) {
            $query->where('status', $request->status);
        }
        if ($request->daterange) {
            $dates = explode(' - ', $request->daterange);
            if (count($dates) === 2) {
                $query->whereBetween('tanggal_booking', [$dates[0], $dates[1]]);
            }
        }

        $statusStats = (clone $query)
            ->select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $bookings = $query->paginate(10)->withQueryString();

        if ($request->ajax()) {
            return response()->json([
                'table' => view('owner.bookings.partials.table', compact('bookings'))->render(),
                'stats' => [
                    'Menunggu' => $statusStats['Menunggu'] ?? 0,
                    'Disetujui' => $statusStats['Disetujui'] ?? 0,
                    'Selesai' => $statusStats['Selesai'] ?? 0,
                    'Ditolak' => $statusStats['Ditolak'] ?? 0,
                ]
            ]);
        }

        return view('owner.bookings.index', compact('bookings', 'statusStats'));
    }

    public function updateStatus(Booking $booking)
    {
        if (in_array($booking->status, ['Selesai', 'Ditolak'])) {

            return response()->json([
                'success' => false
            ]);
        }

        if (
            $booking->status == 'Disetujui' &&
            request('status') != 'Selesai'
        ) {

            return response()->json([
                'success' => false
            ]);
        }

        $booking->status = request('status');
        $booking->save();

        if (request('status') == 'Disetujui') {

            logActivity('Owner menyetujui booking');
        } elseif (request('status') == 'Selesai') {

            logActivity('Owner menyelesaikan layanan');
        } elseif (request('status') == 'Menunggu') {

            logActivity('Owner mengubah status booking ke Menunggu');
        } elseif (request('status') == 'Ditolak') {

            logActivity('Owner menolak booking');
        }

        return response()->json([
            'success' => true
        ]);
    }

    public function destroy(Booking $booking)
    {
        $booking->delete();

        logActivity('Owner menghapus booking');

        return back()->with('success', 'Booking berhasil dihapus.');
    }
}
