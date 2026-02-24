<!DOCTYPE html>
<html>
<head>
    <title>Booking - Eno Salon</title>

    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(to right, #fde8ef, #fff);
        }

        /* NAVBAR */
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

        /* CONTAINER */
        .booking-container {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 80px 20px;
        }

        .booking-card {
            width: 600px;
            background: white;
            padding: 50px;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.08);
        }

        .booking-card h1 {
            text-align: center;
            font-family: 'Playfair Display', serif;
            color: #7a4b5c;
            margin-bottom: 40px;
        }

        label {
            font-size: 14px;
            font-weight: 500;
        }

        input, textarea {
            width: 100%;
            padding: 12px;
            margin-top: 6px;
            margin-bottom: 20px;
            border-radius: 10px;
            border: 1px solid #ddd;
            font-family: 'Poppins';
        }

        input:focus, textarea:focus {
            outline: none;
            border-color: #d27a9d;
        }

        button {
            width: 100%;
            padding: 14px;
            background: #d27a9d;
            border: none;
            border-radius: 30px;
            color: white;
            font-weight: 500;
            font-size: 15px;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background: #b86384;
        }

        .error-box {
            background: #ffe6ea;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            color: #b00020;
        }

        .success-box {
            background: #e5f6f0;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            color: #1b7a57;
        }

        footer {
            text-align: center;
            padding: 30px;
            color: #777;
            font-size: 14px;
        }

        @media(max-width:768px){
            nav{
                padding:15px 30px;
            }
            .booking-card{
                width:100%;
                padding:30px;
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

<div class="booking-container">
    <div class="booking-card">
        <h1>Form Booking</h1>

        {{-- ERROR --}}
        @if ($errors->any())
            <div class="error-box">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- SUCCESS --}}
        @if(session('success'))
            <div class="success-box">
                {{ session('success') }}
            </div>
        @endif

        <form method="POST" action="/booking">
            @csrf

            <label>Nama</label>
            <input type="text" name="nama" value="{{ old('nama') }}" required>

            <label>Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required>

            <label>No HP</label>
            <input type="text" name="no_hp" value="{{ old('no_hp') }}" required>

            <label>Layanan</label>
            <input type="text" name="layanan" value="{{ old('layanan') }}" required>

            <label>Tanggal Booking</label>
            <input type="date" name="tanggal_booking" value="{{ old('tanggal_booking') }}" required>

            <label>Jam Booking</label>
            <input type="time" name="jam_booking" value="{{ old('jam_booking') }}" required>

            <label>Catatan</label>
            <textarea name="catatan">{{ old('catatan') }}</textarea>

            <button type="submit">Booking Sekarang</button>
        </form>
    </div>
</div>

<footer>
    © {{ date('Y') }} Eno Salon. All rights reserved.
</footer>

</body>
</html>