@extends('layouts.owner')

@section('content')

<div class="topbar">
    <h2>Halo, {{ auth()->user()->name }} 👋</h2>
</div>

<div class="cards">
    <div class="card">
        <h3>Total Booking</h3>
        <h2>{{ $totalBookings }}</h2>
    </div>

    <div class="card">
        <h3>Booking Hari Ini</h3>
        <h2>{{ $todayBookings }}</h2>
    </div>

    <div class="card">
        <h3>Total Pelayanan</h3>
        <h2>{{ $totalServices }}</h2>
    </div>
</div>

<div class="box">
    <h3>Laporan Booking Bulanan</h3>
    <canvas id="chartBooking"></canvas>
</div>

<div class="box">
    <h3>Booking Terbaru</h3>
    <table>
        <tr>
            <th>Nama</th>
            <th>Layanan</th>
            <th>Tanggal</th>
        </tr>

        @foreach($latestBookings as $booking)
        <tr>
            <td>{{ $booking->nama }}</td>
            <td>{{ $booking->layanan }}</td>
            <td>{{ $booking->tanggal_booking }}</td>
        </tr>
        @endforeach
    </table>
</div>

<script>
const ctx = document.getElementById('chartBooking');

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: @json($months),
        datasets: [{
            label: 'Jumlah Booking',
            data: @json($totals),
            backgroundColor: '#d88db3'
        }]
    },
    options: {
        responsive: true,
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});
</script>

@endsection