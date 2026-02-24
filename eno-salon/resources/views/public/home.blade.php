<!DOCTYPE html>
<html>
<head>
    <title>Eno Salon</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background: #fff6f8;
            color: #444;
        }

        h2 {
            font-family: 'Playfair Display', serif;
            color: #7a4b5c;
        }

        /* NAVBAR */
        nav {
            position: fixed;
            width: 100%;
            padding: 18px 80px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: rgba(255,255,255,0.85);
            backdrop-filter: blur(12px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.05);
            z-index: 100;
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

        .hero {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 180px 100px 100px 100px;
            min-height: 100vh;
            background: linear-gradient(to right, #fce4ec, #ffffff);
        }

        .hero-text {
            max-width: 520px;
        }

        .hero-text h1 {
            font-family: 'Playfair Display', serif;
            font-size: 48px;
            color: #7a4b5c;
        }

        .hero-text p {
            color: #666;
        }

        .btn {
            display: inline-block;
            padding: 14px 35px;
            background: #d27a9d;
            color: white;
            border-radius: 30px;
            text-decoration: none;
            font-weight: 500;
            transition: 0.3s;
            margin-top: 20px;
        }

        .btn:hover {
            background: #b86384;
        }

        .hero-image img {
            width: 550px;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.08);
        }

        .features {
            margin-top: -60px;
            padding: 0 100px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
        }

        .feature-card {
            background: white;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            text-align: center;
        }

        .why {
            padding: 120px 100px;
            display: flex;
            gap: 60px;
            align-items: center;
        }

        .why img {
            width: 500px;
            border-radius: 20px;
            box-shadow: 0 15px 30px rgba(0,0,0,0.08);
        }

        .why ul {
            padding: 0;
            list-style: none;
        }

        .why li {
            margin-bottom: 10px;
        }

        .services-preview {
            padding: 100px;
            text-align: center;
        }

        .services-grid {
            margin-top: 40px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 30px;
        }

        .service-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
        }

        .service-card h3 {
            margin-bottom: 10px;
        }

        .testimoni {
            padding: 100px;
            background: #fce4ec;
            text-align: center;
        }

        .testimoni-grid {
            margin-top: 50px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px,1fr));
            gap: 30px;
        }

        .testi-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
        }

        footer {
            margin-top: 80px;
            text-align: center;
            padding: 40px;
            color: #777;
            font-size: 14px;
        }

        @media (max-width: 992px) {
            .hero, .why {
                flex-direction: column;
                text-align: center;
            }
        }

        /* ===================== */
        /* WHATSAPP PREMIUM      */
        /* ===================== */
        .wa-float {
            position: fixed;
            width: 65px;
            height: 65px;
            bottom: 25px;
            right: 25px;
            background: linear-gradient(135deg, #25D366, #128C7E);
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            box-shadow: 0 12px 25px rgba(0,0,0,0.25);
            transition: all 0.3s ease-in-out;
            animation: floaty 2.5s infinite ease-in-out;
            z-index: 999;
            text-decoration: none;
        }

        .wa-float:hover {
            transform: scale(1.1);
            box-shadow: 0 15px 30px rgba(0,0,0,0.3);
        }

        @keyframes floaty {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-6px); }
            100% { transform: translateY(0px); }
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

<!-- HERO -->
<section class="hero">
    <div class="hero-text">
        <h1>Cantik & Percaya Diri Bersama Kami</h1>
        <p>Perawatan rambut dan kecantikan terbaik untuk menunjang penampilan Anda setiap hari.</p>
        <a href="{{ route('booking.create') }}" class="btn">Booking Sekarang</a>
    </div>
    <div class="hero-image">
        <img src="https://images.unsplash.com/photo-1595476108010-b4d1f102b1b1">
    </div>
</section>

<!-- FEATURES -->
<section class="features">
    <div class="feature-card">
        <h3>Keunggulan Kami</h3>
        <p>Produk premium & stylist profesional.</p>
    </div>

    <div class="feature-card">
        <h3>Daftar Layanan</h3>
        <p>Haircut, coloring, smoothing, facial, dan lainnya.</p>
    </div>

    <div class="feature-card">
        <h3>Riwayat Layanan</h3>
        <p>Lihat kembali history booking Anda.</p>
    </div>
</section>

<!-- WHY CHOOSE US -->
<section class="why">
    <div>
        <h2>Mengapa Memilih Eno Salon?</h2>
        <p>Kami memberikan pengalaman perawatan kecantikan yang personal dan profesional.</p>
        <ul>
            <li>✔ Stylist berpengalaman</li>
            <li>✔ Produk berkualitas tinggi</li>
            <li>✔ Harga transparan</li>
            <li>✔ Suasana nyaman & elegan</li>
        </ul>
    </div>
    <img src="https://images.unsplash.com/photo-1522335789203-aabd1fc54bc9">
</section>

<!-- SERVICES PREVIEW -->
<section class="services-preview">
    <h2>Layanan Populer</h2>

    <div class="services-grid">
        <div class="service-card">
            <h3>Hair Cut</h3>
            <p>Rp 50.000</p>
        </div>

        <div class="service-card">
            <h3>Hair Coloring</h3>
            <p>Rp 250.000</p>
        </div>

        <div class="service-card">
            <h3>Smoothing</h3>
            <p>Rp 300.000</p>
        </div>

        <div class="service-card">
            <h3>Creambath</h3>
            <p>Rp 70.000</p>
        </div>
    </div>
</section>

<!-- TESTIMONI -->
<section class="testimoni">
    <h2>Apa Kata Pelanggan?</h2>

    <div class="testimoni-grid">
        <div class="testi-card">
            <p>"Pelayanannya ramah dan hasilnya memuaskan!"</p>
            <strong>- Dewi Fortuna</strong>
        </div>

        <div class="testi-card">
            <p>"Salon terbaik dengan harga terjangkau."</p>
            <strong>- Siti Nurhaliza</strong>
        </div>

        <div class="testi-card">
            <p>"Tempatnya nyaman dan stylist sangat profesional."</p>
            <strong>- Rina Putri</strong>
        </div>
    </div>
</section>

<footer>
    © {{ date('Y') }} Eno Salon. All rights reserved.
</footer>

<!-- WHATSAPP FLOATING PREMIUM -->
<a href="https://wa.me/6281221674144?text=Halo%20Eno%20Salon,%20saya%20ingin%20bertanya%20tentang%20layanan."
   target="_blank"
   class="wa-float">

    <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="white" viewBox="0 0 24 24">
        <path d="M20.52 3.48A11.87 11.87 0 0012.06 0C5.44 0 .02 5.41 0 12.07a11.96 11.96 0 001.68 6.02L0 24l6.08-1.65a12.03 12.03 0 005.98 1.53h.01c6.63 0 12.04-5.41 12.06-12.07a11.87 11.87 0 00-3.61-8.33z"/>
    </svg>

</a>

</body>
</html>
