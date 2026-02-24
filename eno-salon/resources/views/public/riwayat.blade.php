<!DOCTYPE html>
<html>
<head>
    <title>Riwayat Booking - Eno Salon</title>

    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(to right, #fde8ef, #fff);
        }

        nav {
            padding: 18px 80px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: white;
            box-shadow: 0 6px 20px rgba(0,0,0,0.05);
        }

        nav a {
            text-decoration: none;
            margin-left: 30px;
            font-weight: 500;
            color: #555;
        }

        nav a:hover {
            color: #d27a9d;
        }

        .container {
            padding: 80px;
        }

        h1 {
            font-family: 'Playfair Display', serif;
            text-align: center;
            margin-bottom: 50px;
            color: #7a4b5c;
        }

        .table-wrapper {
            background: white;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.08);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            text-align: left;
            padding: 15px;
            background: #f9d8e2;
            font-weight: 500;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #eee;
        }

        tr:hover {
            background: #fdf2f6;
        }

        .empty {
            text-align: center;
            padding: 40px;
            color: #888;
        }

        .status {
            padding: 6px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }

        .selesai {
            background: #e5f6f0;
            color: #1b7a57;
        }

        .menunggu {
            background: #fff3cd;
            color: #856404;
        }

        footer {
            text-align: center;
            padding: 30px;
            color: #777;
            font-size: 14px;
            margin-top: 60px;
        }

        @media(max-width:768px){
            nav{
                padding:15px 30px;
            }
            .container{
                padding:40px 20px;
            }
            table, thead, tbody, th, td, tr {
                display: block;
            }
            th {
                display:none;
            }
            td {
                padding: 10px 0;
            }
        }

    </style>
</head>
<body>

<nav>
    <div><strong>ENO SALON</strong></div>
    <div>
        <a href="{{ route('home') }}">Home</a>
        <a href="{{ route('layanan') }}">Layanan</a>
        <a href="{{ route('booking.create') }}">Booking</a>
        <a href="{{ route('riwayat') }}">Riwayat</a>
    </div>
</nav>

<div class="container">

    <h1>Riwayat Booking Anda</h1>

    {{-- SUCCESS MESSAGE --}}
    @if(session('success'))
        <div style="
            background:#e8f5e9;
            padding:15px;
            border-radius:12px;
            margin-bottom:25px;
            color:#1b7a57;
            font-weight:500;
            text-align:center;
        ">
            {{ session('success') }}
        </div>
    @endif
    
    <div class="table-wrapper">

    {{-- FORM CEK EMAIL --}}
    <form method="GET" action="{{ route('riwayat') }}" style="margin-bottom:30px;">
        <input type="email" 
               name="email" 
               placeholder="Masukkan email Anda"
               value="{{ request('email') }}"
               required
               style="padding:10px; width:300px; border-radius:8px; border:1px solid #ccc;">

        <button type="submit" 
                style="padding:10px 20px; border:none; background:#d27a9d; color:white; border-radius:8px;">
            Cek
        </button>
    </form>

    {{-- KETIKA EMAIL DIKIRIM --}}
    @if(request('email'))

        @if(isset($bookings) && $bookings->count() > 0)

            <table>
                <thead>
                    <tr>
                        <th>Layanan</th>
                        <th>Tanggal</th>
                        <th>Jam</th>
                        <th>Catatan</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($bookings as $booking)
                        <tr>
                            <td>{{ $booking->layanan }}</td>
                            <td>{{ $booking->tanggal_booking }}</td>
                            <td>{{ $booking->jam_booking }}</td>
                            <td>{{ $booking->catatan }}</td>
                            <td>
                                @if($booking->status == 'Selesai')
                                    <span class="status selesai">Selesai</span>
                                @else
                                    <span class="status menunggu">
                                        {{ $booking->status ?? 'Menunggu' }}
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

        @else
            <div class="empty">
                Tidak ada riwayat booking ditemukan untuk email tersebut.
            </div>
        @endif

    @else
        <div class="empty">
            Masukkan email Anda untuk melihat riwayat booking.
        </div>
    @endif

</div>

</div>

<footer>
    © {{ date('Y') }} Eno Salon. All rights reserved.
</footer>

</body>
</html>