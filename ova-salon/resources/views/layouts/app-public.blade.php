<!DOCTYPE html>
<html>

<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Ova Salon</title>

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

        .galeri-page {
            padding: 100px 8%;
            background: #ede0f8;
            text-align: center;
        }

        .galeri-page-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            max-width: 1200px;
            margin: auto;
        }

        .galeri-page-card {
            background: #fff;
            border-radius: 20px;
            overflow: hidden;
            padding: 10px;
            cursor: pointer;
            transition: 0.3s;
        }

        .galeri-page-card:hover img {
            transform: scale(1.08);
        }

        .galeri-page-card img {
            width: 100%;
            height: 250px;
            object-fit: cover;
            display: block;
            border-radius: 15px;
            transition: 0.4s;
        }

        .pelanggan-page {
            padding: 100px 8%;
            background: #ede0f8;
            text-align: center;
        }

        .pelanggan-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            max-width: 1200px;
            margin: auto;
        }

        .pelanggan-card {
            background: #fff;
            border-radius: 20px;
            overflow: hidden;
            padding: 10px;
        }

        .pelanggan-card img {
            width: 100%;
            height: 250px;
            object-fit: cover;
            display: block;
            border-radius: 15px;
            transition: 0.4s;
        }

        .pelanggan-card {
            overflow: hidden;
            cursor: pointer;
        }

        .pelanggan-card:hover img {
            transform: scale(1.08);
        }

        .gallery-container {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 30px;
            margin-top: 30px;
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

            .galeri-page,
            .pelanggan-page {
                padding: 60px 15px;
            }

            .galeri-page-grid,
            .pelanggan-grid,
            .gallery-container {
                grid-template-columns: repeat(2, 1fr);
                gap: 15px;
            }

            .galeri-page-card,
            .pelanggan-card,
            .gallery-item {
                border-radius: 15px;
            }

            .gallery-item img {
                height: 180px;
            }

            .caption {
                font-size: 14px;
                padding: 10px;
            }
        }

        @media (max-width: 480px) {

            .galeri-page-grid,
            .pelanggan-grid,
            .gallery-container {
                grid-template-columns: 1fr;
            }

            .menu {
                gap: 8px;
            }

            .menu a {
                font-size: 13px;
            }
        }

        #lightbox {
            display: none;
            position: fixed;
            z-index: 99999;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.9);
            justify-content: center;
            align-items: center;
        }

        #lightbox img {
            max-width: 90%;
            max-height: 90%;
            animation: zoomIn 0.3s ease;
            border-radius: 20px;
        }

        #close-lightbox {
            position: absolute;
            top: 20px;
            right: 40px;
            color: white;
            font-size: 45px;
            cursor: pointer;
        }

        @keyframes zoomIn {
            from {
                transform: scale(0.8);
                opacity: 0;
            }
            to {
                transform: scale(1);
                opacity: 1;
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
                <a href="{{ route('riwayat') }}">Riwayat</a>
            </div>
        </div>
    </nav>

    <div class="container">
        @yield('content')
    </div>

    <div id="lightbox">

        <span id="close-lightbox">&times;</span>

        <img id="lightbox-img">

    </div>

    <script>
        const lightbox = document.getElementById('lightbox');

        const lightboxImg = document.getElementById('lightbox-img');

        const closeLightbox = document.getElementById('close-lightbox');

        document.querySelectorAll(
            '.pelanggan-card img, .galeri-page-card img'
        ).forEach(img => {

            img.addEventListener('click', function() {

                lightbox.style.display = 'flex';

                lightboxImg.src = this.src;

            });

        });

        closeLightbox.addEventListener('click', function() {

            lightbox.style.display = 'none';

        });

        lightbox.addEventListener('click', function(e) {

            if (e.target === lightbox) {

                lightbox.style.display = 'none';
            }

        });
    </script>

</body>

</html>
