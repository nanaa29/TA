<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Booking Ova Salon</title>
    <style>
        body {
            width: 100% !important;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333333;
            background-color: #f9f9f9;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 600px;
            margin: 20px auto;
            background: #ffffff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
            border: 1px solid #e1e1e1;
        }

        .header {
            background-color: #aa33d6;
            color: #ffffff;
            text-align: center;
            padding: 30px 20px;
        }

        .header h1 {
            margin: 0;
            font-size: 24px;
            letter-spacing: 1px;
        }

        .content {
            padding: 30px 20px;
        }

        .detail-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
            background-color: #fdf8fa;
            border-radius: 6px;
            overflow: hidden;
        }

        .detail-table td {
            padding: 12px 15px;
            border-bottom: 1px solid #f1e4e9;
        }

        .detail-table td:first-child {
            font-weight: bold;
            color: #555555;
            width: 35%;
        }

        .status-badge {
            display: inline-block;
            background-color: #ffc107;
            color: #212529;
            padding: 4px 10px;
            border-radius: 50px;
            font-size: 14px;
            font-weight: bold;
        }

        .footer {
            background-color: #f1f1f1;
            text-align: center;
            padding: 20px;
            font-size: 12px;
            color: #777777;
            border-top: 1px solid #e1e1e1;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <h1>OVA SALON</h1>
            <p style="margin: 5px 0 0 0; font-size: 14px; opacity: 0.9;">Konfirmasi Booking Layanan</p>
        </div>
        <div class="content">
            <p>Halo <strong>{{ $booking->nama }}</strong>,</p>
            <p>Terima kasih telah melakukan booking di Ova Salon. Permintaan booking Anda (ID: #{{ $booking->id }})
                telah kami terima.</p>

            <h3 style="color: #a533d6; border-bottom: 2px solid #f1e4e9; padding-bottom: 8px;">Detail Jadwal Booking</h3>

            <table class="detail-table">
                <tr>
                    <td>Nama</td>
                    <td>{{ $booking->nama }}</td>
                </tr>
                <tr>
                    <td>Layanan</td>
                    <td>{{ $booking->service->nama_service ?? 'Layanan Terpilih' }}</td>
                </tr>
                <tr>
                    <td>Tanggal</td>
                    <td>{{ $booking->tanggal_booking ? \Carbon\Carbon::parse($booking->tanggal_booking)->translatedFormat('l, d F Y') : '-' }}
                    </td>
                </tr>
                <tr>
                    <td>Jam</td>
                    <td>{{ $booking->jam_booking ? \Carbon\Carbon::parse($booking->jam_booking)->format('H:i') . ' WIB' : '-' }}
                    </td>
                </tr>
                @if ($booking->catatan)
                    <tr>
                        <td>Catatan</td>
                        <td>{{ $booking->catatan }}</td>
                    </tr>
                @endif
                <tr>
                    <td>Status</td>
                    <td><span class="status-badge">{{ ucfirst($booking->status) }}</span></td>
                </tr>
            </table>
        </div>
        <div class="footer">
            <p>&copy; {{ date('Y') }} Ova Salon. All Rights Reserved.</p>
        </div>
    </div>
</body>

</html>
