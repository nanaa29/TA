@extends('layouts.staff')

@section('content')
    <h2>Dashboard Staff</h2>

    <div style="display:flex; gap:25px; margin-bottom:35px;" class="stats-container">
        <div class="stats-box">
            <h4>Booking Hari Ini</h4>
            <h2 style="color:#b76e9f">{{ $todayBookings }}</h2>
        </div>
        <div class="stats-box">
            <h4>Booking Menunggu</h4>
            <h2 style="color:#ffc107">{{ $pendingBookings }}</h2>
        </div>
        <div class="stats-box">
            <h4>Booking Selesai</h4>
            <h2 style="color:#28a745">{{ $doneBookings }}</h2>
        </div>
    </div>

    <div class="box">
        <h3>Booking Hari Ini</h3>
        <div class="table-container" style="overflow-x: auto; width: 100%;">
            <table style="min-width: 500px;">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Layanan</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($bookings as $booking)
                        <tr>
                            <td>{{ $booking->nama }}</td>
                            <td>{{ optional($booking->service)->nama }}</td>
                            <td>{{ $booking->tanggal_booking }}</td>
                            <td>
                                @if ($booking->status == 'Menunggu')
                                    <span style="background:#ffc107;padding:5px 12px;border-radius:20px;">Menunggu</span>
                                @elseif($booking->status == 'Disetujui')
                                    <span
                                        style="background:#0d6efd;color:white;padding:5px 12px;border-radius:20px;">Disetujui</span>
                                @elseif($booking->status == 'Selesai')
                                    <span
                                        style="background:#28a745;color:white;padding:5px 12px;border-radius:20px;">Selesai</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

<style>
        .stats-box {
            background: white;
            padding: 25px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            min-width: 220px;
            animation: floating 3s ease-in-out infinite;
            transition: 0.3s;
        }

        .stats-box:hover {
            transform: translateY(-5px) scale(1.02);
        }

        .box {
            background: rgba(255, 255, 255, 0.75);
            padding: 25px;
            border-radius: 20px;
            backdrop-filter: blur(10px);
            margin-bottom: 20px;
        }

        @media (max-width: 768px) {
            .stats-container {
                flex-direction: column !important;
                gap: 15px !important;
            }

            .stats-box {
                width: 100%;
                box-sizing: border-box;
            }
        }

        @keyframes floating {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-8px); }
            100% { transform: translateY(0px); }
        }
    </style>
@endsection
