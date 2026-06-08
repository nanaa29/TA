<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Laporan Ova Salon</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 13px;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .header h2 {
            margin: 0;
        }

        .header p {
            margin: 5px 0 0 0;
            font-size: 12px;
            color: #555;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        table,
        th,
        td {
            border: 1px solid #ddd;
        }

        th {
            background-color: #f5c6f5;
            text-align: center;
            padding: 8px;
        }

        td {
            padding: 7px;
            text-align: center;
        }

        .total-row {
            font-weight: bold;
            background-color: #f9f9f9;
        }

        .footer {
            margin-top: 30px;
            font-size: 11px;
            text-align: right;
            color: #666;
        }
    </style>
</head>

<body>

    <div class="header">
        <h2>Laporan Tahunan Ova Salon</h2>
        <p>Tahun: {{ $year }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Bulan</th>
                <th>Total Pelanggan</th>
                <th>Total Layanan</th>
                <th>Total Pendapatan (Rp)</th>
            </tr>
        </thead>
        <tbody>

            @php
                $grandCustomer = 0;
                $grandService = 0;
                $grandRevenue = 0;
            @endphp

            @foreach ($monthlyReport as $data)
                @php
                    $grandCustomer += $data->total_service ?? 0;
                    $grandService += $data->total_service ?? 0;
                    $grandRevenue += $data->revenue ?? 0;
                @endphp

                <tr>
                    <td>{{ \Carbon\Carbon::create()->month($data->month)->format('F') }}</td>
                    <td>{{ $data->total_service }}</td>
                    <td>{{ $data->total_service }}</td>
                    <td>Rp {{ number_format($data->revenue, 0, ',', '.') }}</td>
                </tr>
            @endforeach

            <tr class="total-row">
                <td>Total</td>
                <td>{{ $grandCustomer }}</td>
                <td>{{ $grandService }}</td>
                <td>Rp {{ number_format($grandRevenue, 0, ',', '.') }}</td>
            </tr>

        </tbody>
    </table>

    <div class="footer">
        Dicetak pada: {{ now()->format('d F Y H:i') }}
    </div>

</body>

</html>
