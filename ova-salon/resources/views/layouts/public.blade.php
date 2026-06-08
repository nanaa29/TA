<!DOCTYPE html>
<html>

<head>
    <title>Ova Salon</title>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@300;400;500;600&display=swap"
        rel="stylesheet">

<style>
        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background: #faf5ff;
            color: #444;
        }

        h2 {
            font-family: 'Playfair Display', serif;
            color: #7c3fa0;
        }

        nav {
            position: fixed;
            top: 0;
            width: 100%;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            z-index: 1000;
        }

        .nav-container {
            max-width: 1200px;
            margin: auto;
            padding: 20px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-weight: bold;
            font-size: 20px;
            color: #7c3fa0;
            letter-spacing: 1px;
        }

        .menu a {
            text-decoration: none;
            margin-left: 35px;
            font-weight: 500;
            color: #555;
            font-size: 15px;
            position: relative;
        }

        .menu a::after {
            content: '';
            position: absolute;
            width: 0%;
            height: 2px;
            background: #b56ed6;
            left: 0;
            bottom: -5px;
            transition: 0.3s;
        }

        .menu a:hover::after {
            width: 100%;
        }

        .menu a:hover {
            color: #b56ed6;
        }

        .container {
            max-width: 1200px;
            margin: auto;
            padding: 120px 30px 40px 30px;
        }

        .footer {
            background: #333;
            color: white;
            text-align: center;
            padding: 25px;
            margin-top: 60px;
        }

        .galeri {
            padding: 80px 0;
            background: #ede0f8;
            text-align: center;
            border-radius: 20px;
        }

        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 25px;
            margin-top: 30px;
        }

        .gallery-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: 0.3s;
        }

        .gallery-card:hover {
            transform: translateY(-8px);
        }

        .gallery-card img {
            width: 100%;
            height: 220px;
            object-fit: cover;
            display: block;
        }

        .gallery-card p {
            padding: 10px;
            font-weight: 500;
        }

        .galeri-page {
            padding: 40px 0;
            background: #ede0f8;
            text-align: center;
            border-radius: 20px;
        }

        .galeri-page h2 {
            font-size: 36px;
            margin-bottom: 10px;
        }

        .subtitle {
            color: #777;
            margin-bottom: 40px;
        }

        .gallery-container {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 30px;
        }

        .gallery-item {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
            transition: 0.3s;
        }

        .gallery-item:hover {
            transform: translateY(-10px);
        }

        .gallery-item img {
            width: 100%;
            height: 260px;
            object-fit: cover;
        }

        .caption {
            padding: 15px;
            font-weight: 500;
        }

        @media (max-width: 992px) {
            .gallery-grid,
            .gallery-container {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 576px) {
            .gallery-grid,
            .gallery-container {
                grid-template-columns: 1fr;
            }

            .nav-container {
                padding: 15px;
            }

            .menu a {
                margin-left: 15px;
            }
        }

        /* ========================= */
        /* RESPONSIVE MOBILE PUBLIC */
        /* ========================= */

        @media (max-width: 768px) {
            .nav-container {
                flex-direction: column;
                gap: 15px;
                padding: 15px 20px;
            }

            .logo {
                font-size: 18px;
            }

            .menu {
                display: flex;
                flex-wrap: wrap;
                justify-content: center;
                gap: 12px;
            }

            .menu a {
                margin-left: 0;
                font-size: 14px;
            }

            .container {
                padding: 140px 15px 30px;
            }

            .galeri,
            .galeri-page {
                padding: 40px 15px;
            }

            .galeri-page h2 {
                font-size: 28px;
            }

            .subtitle {
                font-size: 14px;
            }

            .gallery-grid,
            .gallery-container {
                grid-template-columns: repeat(2, 1fr);
                gap: 15px;
            }

            .gallery-card,
            .gallery-item {
                border-radius: 15px;
            }

            .gallery-card img,
            .gallery-item img {
                height: 180px;
            }

            .caption {
                font-size: 14px;
                padding: 10px;
            }

            .footer {
                padding: 20px;
                font-size: 13px;
            }
        }

        @media (max-width: 480px) {
            .gallery-grid,
            .gallery-container {
                grid-template-columns: 1fr;
            }

            .galeri-page h2 {
                font-size: 24px;
            }

            .menu {
                gap: 8px;
            }

            .menu a {
                font-size: 13px;
            }
        }
    </style>

</head>

<body>

    <nav>
        <div class="nav-container">
            <div class="logo">OVA SALON</div>

            <div class="menu">
                <a href="{{ route('home') }}">Home</a>
                <a href="{{ route('layanan') }}">Layanan</a>
                <a href="{{ route('booking.create') }}">Booking</a>
                <a href="{{ route('kontak') }}">Kontak</a>
            </div>
        </div>
    </nav>

    <div class="container">
        @yield('content')
    </div>

    <footer>
        <h3>Ova SALON</h3>

        <p>
            Salon kecantikan modern untuk perawatan terbaik Anda.
        </p>

        <p>
            © {{ date('Y') }} Ova Salon. All rights reserved.
        </p>
    </footer>

</body>

</html>
