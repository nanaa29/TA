@extends('layouts.owner')

@section('content')
    <div class="laporan-header">
        <h2>Laporan Riwayat Layanan</h2>

        <a href="{{ route('owner.laporan.pdf') }}" class="btn-export">
            ⬇ Export PDF
        </a>
    </div>

    <div class="box">

        <form method="GET" class="filter-box">

            <div class="date-group">
                <label>Dari Tanggal</label>
                <input type="date" name="start_date">
            </div>

            <div class="date-group">
                <label>Sampai Tanggal</label>
                <input type="date" name="end_date">
            </div>

            <button type="submit" class="btn-filter">Filter</button>

        </form>

    </div>

    <div class="box">

        <h3>Grafik Booking Salon</h3>

        <canvas id="bookingChart"></canvas>

    </div>

    <div class="box">

        <table class="premium-table">

            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Layanan</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>

                @foreach ($reports as $r)
                    <tr>
                        <td>{{ $r->nama }}</td>
                        <td>{{ $r->email }}</td>
                        <td>{{ $r->service->nama ?? '-' }}</td>
                        <td>{{ \Carbon\Carbon::parse($r->tanggal_booking)->format('d-m-Y') }}</td>
                        <td>{{ $r->status }}</td>
                    </tr>

    </div>
    @endforeach

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        const ctx = document.getElementById('bookingChart');

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: @json($chartLabels),
                datasets: [{
                    label: 'Jumlah Booking',
                    data: @json($chartData),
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

    </tbody>

    </table>
@endsection
