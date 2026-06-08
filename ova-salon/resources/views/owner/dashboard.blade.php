@extends('layouts.owner')

@section('content')
    <style>
        .topbar {
            margin-bottom: 20px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 20px;
            width: 100%;
        }

        .card {
            background: white;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
            min-width: 0;
        }

        .box {
            background: white;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            margin-bottom: 20px;
            width: 100%;
            box-sizing: border-box;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th,
        td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #eee;
            white-space: nowrap;
        }

        .section-title {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        canvas {
            width: 100% !important;
            height: auto !important;
        }

        @media (max-width: 768px) {
            .cards {
                grid-template-columns: 1fr;
            }

            .section-title {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }
        }
    </style>

    <div class="topbar">
        <h2>Halo, {{ auth()->user()->name }} 👋</h2>
    </div>

    <form method="GET" style="margin-bottom: 20px;">
        <label style="font-weight:600;">Tahun:</label>
        <select name="year" onchange="this.form.submit()" style="padding:8px 12px; border-radius:8px;">
            @foreach ($availableYears as $year)
                <option value="{{ $year }}" @selected($selectedYear == $year)>{{ $year }}</option>
            @endforeach
        </select>
    </form>

    <div class="cards">
        <div class="card">
            <div>
                <h3>Total Booking</h3>
                <h2>{{ $totalBookings }}</h2>
                <small style="font-weight:600; color: {{ $growthPercentage >= 0 ? 'green' : 'red' }};">
                    {{ $growthPercentage >= 0 ? '+' : '' }}{{ number_format($growthPercentage, 1) }}% dari bulan lalu
                </small>
            </div>
            <div style="font-size: 24px;">📅</div>
        </div>

        <div class="card">
            <div>
                <h3>Booking Hari Ini</h3>
                <h2>{{ $todayBookings }}</h2>
            </div>
            <div style="font-size: 24px;">📌</div>
        </div>

        <div class="card">
            <div>
                <h3>Total Pelayanan</h3>
                <h2>{{ $totalServices }}</h2>
            </div>
            <div style="font-size: 24px;">✂️</div>
        </div>
    </div>

    <div class="box">
        <div class="section-title">
            <h3>Data Laporan</h3>
            <a href="{{ route('owner.export.pdf', ['year' => $selectedYear]) }}" class="btn">Export PDF</a>
        </div>
        <table>
            <tr>
                <th>Bulan</th>
                <th>Total Pelanggan</th>
                <th>Total Pelayanan</th>
                <th>Pendapatan</th>
            </tr>
            @foreach ($monthlyReport as $data)
                <tr>
                    <td>{{ $data['month'] }}</td>
                    <td>{{ $data['total_customer'] }}</td>
                    <td>{{ $data['total_service'] }}</td>
                    <td>Rp {{ number_format($data['revenue'], 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </table>
    </div>

    <div class="box">
        <h3>Booking Terbaru</h3>
        <table>
            <tr>
                <th>Nama</th>
                <th>Layanan</th>
                <th>Tanggal</th>
            </tr>
            @foreach ($latestBookings as $booking)
                <tr>
                    <td>{{ $booking->nama }}</td>
                    <td>{{ optional($booking->service)->nama }}</td>
                    <td>{{ $booking->tanggal_booking }}</td>
                </tr>
            @endforeach
        </table>
    </div>

    <div class="box">
        <h3>Grafik Booking & Revenue</h3>
        <canvas id="comboChart"></canvas>
    </div>

    <div class="box">
        <h3>Top 5 Layanan Terlaris</h3>
        <canvas id="topServiceChart"></canvas>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        new Chart(document.getElementById('comboChart'), {
            type: 'bar',
            data: {
                labels: @json($months),
                datasets: [{
                        type: 'bar',
                        label: 'Total Booking',
                        data: @json($totals),
                        backgroundColor: '#d88db3',
                        yAxisID: 'y'
                    },
                    {
                        type: 'line',
                        label: 'Total Revenue (Rp)',
                        data: @json($revenues),
                        borderColor: '#6a0dad',
                        fill: true,
                        tension: 0.4,
                        yAxisID: 'y1'
                    }
                ]
            },
            options: {
                responsive: true,
                interaction: {
                    mode: 'index',
                    intersect: false
                }
            }
        });

        new Chart(document.getElementById('topServiceChart'), {
            type: 'bar',
            data: {
                labels: @json($topServices->pluck('nama')),
                datasets: [{
                    data: @json($topServices->pluck('total')),
                    backgroundColor: '#d88db3'
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true
            }
        });
    </script>
@endsection
