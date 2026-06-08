<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index()
    {
        logActivity('Staff membuka halaman booking hari ini');

        $bookings = Booking::with('service')
            ->whereDate('tanggal_booking', today())
            ->latest()
            ->get();

        return view('staff.bookings', compact('bookings'));
    }

    public function updateStatus(Request $request, Booking $booking)
    {
        if (in_array($booking->status, ['Selesai', 'Ditolak'])) {
            return response()->json([
                'success' => false,
                'message' => 'Status tidak bisa diubah'
            ], 403);
        }

        if ($booking->status == 'Disetujui' && $request->status !== 'Selesai') {
            return response()->json([
                'success' => false,
                'message' => 'Status yang sudah disetujui hanya bisa diubah menjadi Selesai'
            ], 403);
        }

        $booking->status = $request->status;
        $booking->save();

        if ($request->status == 'Disetujui') {
            logActivity('Staff menyetujui booking');
        } elseif ($request->status == 'Selesai') {
            logActivity('Staff menyelesaikan booking');
        } elseif ($request->status == 'Ditolak') {
            logActivity('Staff menolak booking');
        }

        return response()->json([
            'success' => true,
            'message' => 'Status berhasil diupdate',
            'status' => $booking->status
        ]);
    }

    public function calendar()
    {
        logActivity('Staff membuka halaman kalender booking');
        return view('staff.calendar');
    }

    public function calendarEvents()
    {
        logActivity('Staff melihat data booking pada kalender');

        $bookings = Booking::with('service')->get();

        $events = [];

        foreach ($bookings as $booking) {
            $color = match ($booking->status) {
                'Menunggu' => '#ffc107',
                'Disetujui' => '#28a745',
                'Selesai' => '#6c757d',
                default => '#999'
            };

            $events[] = [
                'title' => $booking->nama . ' - ' . $booking->service->nama,
                'start' => $booking->tanggal_booking . 'T' . $booking->jam_booking,
                'color' => $color
            ];
        }

        return response()->json($events);
    }
}
