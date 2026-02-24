<!DOCTYPE html>
<html>
<head>
    <title>Kontak - Eno Salon</title>

    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background: #fff6f8;
            color: #444;
        }

        nav {
            padding: 18px 80px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: rgba(255,255,255,0.9);
            box-shadow: 0 6px 20px rgba(0,0,0,0.05);
        }

        nav a {
            text-decoration: none;
            margin-left: 30px;
            color: #555;
        }

        nav a:hover {
            color: #d27a9d;
        }

        .container {
            padding: 100px;
        }

        h1 {
            font-family: 'Playfair Display', serif;
            color: #7a4b5c;
            font-size: 42px;
            margin-bottom: 30px;
        }

        .contact-wrapper {
            display: flex;
            gap: 80px;
            align-items: flex-start;
        }

        .contact-info {
            flex: 1;
        }

        .contact-info p {
            margin-bottom: 15px;
        }

        .form-box {
            flex: 1;
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.05);
        }

        input, textarea {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            border-radius: 10px;
            border: 1px solid #eee;
            font-family: 'Poppins';
        }

        button {
            padding: 12px 30px;
            background: #d27a9d;
            color: white;
            border: none;
            border-radius: 30px;
            cursor: pointer;
        }

        button:hover {
            background: #b86384;
        }

        footer {
            text-align: center;
            padding: 40px;
            margin-top: 100px;
            color: #777;
        }

        @media(max-width: 900px){
            .contact-wrapper{
                flex-direction: column;
            }

            .container{
                padding: 50px 30px;
            }

            nav{
                padding: 15px 30px;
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
        <a href="{{ route('kontak') }}">Kontak</a>
        <a href="{{ route('riwayat') }}">Riwayat</a>
    </div>
</nav>

<div class="container">

    <h1>Hubungi Kami</h1>

    <div class="contact-wrapper">

        <div class="contact-info">
            <h3>Informasi Kontak</h3>
            <p><strong>Alamat:</strong><br>Jl. Contoh No.123, Kota Anda</p>
            <p><strong>Telepon:</strong><br>0812-XXXX-XXXX</p>
            <p><strong>Email:</strong><br>info@enosalon.com</p>
            <p><strong>Jam Operasional:</strong><br>Senin - Minggu (09.00 - 20.00)</p>
        </div>

        <div class="form-box">
            <h3>Kirim Pesan</h3>

            <form>
                <input type="text" placeholder="Nama Anda" required>
                <input type="email" placeholder="Email Anda" required>
                <textarea rows="5" placeholder="Pesan Anda" required></textarea>

                <button type="submit">Kirim Pesan</button>
            </form>
        </div>

    </div>

</div>

<footer>
    © {{ date('Y') }} Eno Salon. All rights reserved.
</footer>

</body>
</html>