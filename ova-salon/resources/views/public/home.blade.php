<!DOCTYPE html>
<html>

<head>
    <title>Ova Salon</title>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@300;400;500;600&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background: #faf5ff;
            color: #444;
            overflow-x: hidden;
        }

        html {
            scroll-behavior: smooth;
        }

        h2 {
            font-family: 'Playfair Display', serif;
            color: #7c3fa0;
        }

        img {
            max-width: 100%;
            height: auto;
            display: block;
        }

        ::-webkit-selection {
            background: #f0e0ff;
            color: #5e2d8a;
        }

        ::selection {
            background: #f0e0ff;
            color: #5e2d8a;
        }

        nav {
            position: fixed;
            width: 100%;
            padding: 18px 40px;
            box-sizing: border-box;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: rgba(255, 255, 255, 0.75);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            box-shadow: 0 6px 20px rgba(110, 50, 150, 0.05);
            z-index: 1000;
        }

        .nav-brand {
            font-weight: 700;
            color: #7c3fa0;
            letter-spacing: 1px;
        }

        #menu-toggle {
            display: none;
        }

        .menu-icon {
            display: none;
            font-size: 24px;
            cursor: pointer;
            color: #7c3fa0;
        }

        .nav-links {
            display: flex;
            align-items: center;
        }

        nav a {
            text-decoration: none;
            margin-left: 30px;
            font-weight: 500;
            color: #555;
            transition: color 0.3s ease;
        }

        nav a:hover {
            color: #bf7de0;
        }

        .hero {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 180px 100px 100px 100px;
            min-height: 100vh;
            background: linear-gradient(135deg, #f3e0ff, #ffffff, #faf5ff);
            gap: 40px;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            width: 300px;
            height: 300px;
            background: rgba(210, 160, 240, 0.3);
            border-radius: 50%;
            top: 10%;
            left: -5%;
            filter: blur(60px);
            animation: blobRotation 25s infinite linear;
            z-index: 1;
        }

        .hero-text {
            max-width: 520px;
            position: relative;
            z-index: 2;
        }

        .hero-text h1 {
            font-family: 'Playfair Display', serif;
            font-size: 48px;
            color: #7c3fa0;
            margin-top: 0;
            animation: fadeInUp 1s ease-out forwards;
        }

        .hero-text p {
            color: #666;
            line-height: 1.6;
            animation: fadeInUp 1s ease-out forwards;
            animation-delay: 0.2s;
            opacity: 0;
        }

        .btn {
            display: inline-block;
            padding: 14px 35px;
            background: #b56ed6;
            color: white;
            border-radius: 30px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s cubic-bezier(0.25, 1, 0.5, 1);
            margin-top: 20px;
            animation: fadeInUp 1s ease-out forwards, softPulse 2s infinite 1.2s;
            opacity: 0;
            box-shadow: 0 5px 15px rgba(180, 100, 220, 0.3);
        }

        .btn:hover,
        .btn-lihat:hover {
            background: #9a52be;
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(180, 100, 220, 0.5);
        }

        .btn:active,
        .btn-lihat:active {
            transform: translateY(-1px) scale(0.98);
        }

        .hero-image {
            position: relative;
            z-index: 2;
            animation: fadeInRight 1.2s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }

        .hero-image img {
            width: 550px;
            border-radius: 60% 40% 30% 70% / 60% 30% 70% 40%;
            box-shadow: 0 20px 40px rgba(110, 50, 150, 0.12);
            transition: transform 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275), border-radius 0.5s ease;
        }

        .hero-image img:hover {
            transform: scale(1.03) rotate(1deg);
            border-radius: 50% 50% 50% 50% / 50% 50% 50% 50%;
        }

        .features {
            margin-top: -60px;
            padding: 0 100px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
            position: relative;
            z-index: 10;
        }

        .feature-card {
            background: white;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
            text-align: center;
            transition: all 0.3s ease;
        }

        .feature-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 30px rgba(180, 100, 220, 0.15);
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
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.08);
            transition: transform 0.4s ease;
        }

        .why img:hover {
            transform: scale(1.03);
        }

        .why ul {
            padding: 0;
            list-style: none;
        }

        .why li {
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: transform 0.2s ease;
        }

        .why li:hover {
            transform: translateX(5px);
            color: #b56ed6;
        }

        .about {
            padding: 100px 10%;
            text-align: center;
            background: #fff;
        }

        .about h2 {
            font-size: 36px;
            margin-bottom: 20px;
            color: #7c3fa0;
        }

        .about p {
            max-width: 700px;
            margin: auto;
            color: #555;
            line-height: 1.8;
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
            padding: 30px 25px;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(110, 50, 150, 0.04);
            transition: all 0.3s cubic-bezier(0.25, 1, 0.5, 1);
            border: 1px solid rgba(230, 200, 255, 0.5);
            position: relative;
            overflow: hidden;
        }

        .service-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, #e8c8ff, #b56ed6);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .service-card .service-icon {
            font-size: 28px;
            color: #aa60d0;
            margin-bottom: 15px;
            display: inline-block;
        }

        .service-card h3 {
            font-size: 18px;
            margin: 10px 0;
            color: #444;
            transition: color 0.3s ease;
        }

        .service-card p {
            font-weight: 600;
            color: #7c3fa0;
            font-size: 16px;
            margin-bottom: 0;
            transition: color 0.3s ease;
        }

        .service-card:hover {
            transform: translateY(-7px);
            border-color: #f0e0ff;
            box-shadow: 0 15px 30px rgba(180, 100, 220, 0.15);
        }

        .service-card:hover::before {
            opacity: 1;
        }

        .service-card:hover h3 {
            color: #7c3fa0;
        }

        .service-card:hover p {
            color: #aa60d0;
        }

        .testimonial-section {
            text-align: center;
            padding: 100px 50px;
            background: #f3e0ff;
        }

        .testimonial-section h2 {
            margin-bottom: 40px;
        }

        .slider-wrapper {
            overflow-x: auto;
            overflow-y: hidden;
            scroll-behavior: smooth;
            cursor: grab;
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        .slider-wrapper::-webkit-scrollbar,
        .testimonial-slider::-webkit-scrollbar {
            display: none;
        }

        .testimonial-slider {
            display: flex;
            gap: 20px;
            padding: 10px;
            overflow-x: auto;
            scroll-behavior: smooth;
        }

        .testimonial-slider:active {
            cursor: grabbing;
        }

        .testimonial-card {
            scroll-snap-align: start;
            min-width: 300px;
            max-width: 300px;
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.06);
            flex-shrink: 0;
            text-align: center;
            transition: all 0.3s ease;
        }

        .testimonial-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 25px rgba(0, 0, 0, 0.1);
        }

        .testimonial-card img {
            width: 100%;
            height: 150px;
            object-fit: cover;
            border-radius: 10px;
            margin-top: 15px;
        }

        .galeri-pelanggan {
            padding: 100px 8%;
            background: #ede0f8;
            text-align: center;
        }

        .customer-gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 25px;
            max-width: 1200px;
            margin: 40px auto;
        }

        .customer-gallery-card {
            position: relative;
            width: 100%;
            height: 250px;
            overflow: hidden;
            border-radius: 28px;
            background: linear-gradient(145deg, #fff, #f3e0ff);
            padding: 10px;

            box-shadow:
                0 10px 25px rgba(0, 0, 0, 0.08),
                0 0 0 2px rgba(255, 255, 255, 0.7),
                0 0 25px rgba(180, 100, 220, 0.12);

            transition: all 0.4s ease;
            cursor: pointer;
        }

        .customer-gallery-card::before {
            content: '';
            position: absolute;
            inset: 0;
            border-radius: 28px;
            padding: 2px;
            background: linear-gradient(135deg,
                    #deb8f8,
                    #aa60d0,
                    #f0d8ff);

            -webkit-mask:
                linear-gradient(#fff 0 0) content-box,
                linear-gradient(#fff 0 0);

            -webkit-mask-composite: xor;
            mask-composite: exclude;

            pointer-events: none;
        }

        .customer-gallery-card::after {
            content: '';
            position: absolute;
            top: -100%;
            left: -60%;
            width: 50%;
            height: 300%;
            background: rgba(255, 255, 255, 0.25);
            transform: rotate(25deg);
            transition: 0.7s;
        }

        .customer-gallery-card:hover::after {
            left: 130%;
        }

        .customer-gallery-card:hover {
            transform: translateY(-8px) scale(1.02);

            box-shadow:
                0 18px 35px rgba(180, 100, 220, 0.22),
                0 0 30px rgba(180, 100, 220, 0.15);
        }

        .customer-gallery-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 20px;
            transition: transform 0.5s ease;
        }

        .customer-gallery-card:hover img {
            transform: scale(1.08);
        }

        .galeri {
            padding: 100px 8%;
            background: #fff;
            text-align: center;
        }

        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 30px;
            max-width: 1200px;
            margin: 40px auto;
        }

        .gallery-card {
            position: relative;
            background: linear-gradient(145deg, #fff, #f3e0ff);
            padding: 10px;
            border-radius: 28px;
            overflow: hidden;
            box-shadow:
                0 10px 25px rgba(0, 0, 0, 0.08),
                0 0 0 2px rgba(255, 255, 255, 0.7),
                0 0 25px rgba(180, 100, 220, 0.12);
            transition: all 0.4s ease;
        }

        .gallery-card::before {
            content: '';
            position: absolute;
            inset: 0;
            border-radius: 28px;
            padding: 2px;
            background: linear-gradient(135deg,
                    #deb8f8,
                    #aa60d0,
                    #f0d8ff);

            -webkit-mask:
                linear-gradient(#fff 0 0) content-box,
                linear-gradient(#fff 0 0);

            -webkit-mask-composite: xor;
            mask-composite: exclude;

            pointer-events: none;
        }

        .gallery-card::after {
            content: '';
            position: absolute;
            top: -100%;
            left: -60%;
            width: 50%;
            height: 300%;
            background: rgba(255, 255, 255, 0.25);
            transform: rotate(25deg);
            transition: 0.7s;
        }

        .gallery-card:hover::after {
            left: 130%;
        }

        .gallery-card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow:
                0 18px 35px rgba(180, 100, 220, 0.22),
                0 0 30px rgba(180, 100, 220, 0.15);
        }

        .gallery-card img {
            width: 100%;
            height: 250px;
            object-fit: cover;
            border-radius: 20px;
            transition: transform 0.5s ease;
        }

        .gallery-card:hover {
            transform: translateY(-5px);
        }

        .gallery-card:hover img {
            transform: scale(1.08);
        }

        .btn-lihat {
            display: inline-block;
            padding: 12px 35px;
            background: #aa60d0;
            color: white;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-lihat:hover {
            box-shadow: 0 5px 15px rgba(170, 96, 208, 0.4);
        }

        .hours {
            padding: 80px 20px;
            text-align: center;
            background: white;
        }

        .contact {
            padding: 100px 10%;
            background: #ede0f8;
            text-align: center;
        }

        .map {
            margin-top: 30px;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(110, 50, 150, 0.1);
        }

        .map iframe {
            filter: grayscale(100%);
            -webkit-filter: grayscale(100%);
            transition: filter 0.6s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .map:hover iframe {
            filter: grayscale(0%);
            -webkit-filter: grayscale(0%);
        }

        footer {
            text-align: center;
            padding: 50px 20px;
            color: #777;
            font-size: 14px;
            background: #fff;
            border-top: 1px solid #eee;
        }

        .wa-float {
            position: fixed;
            width: 60px;
            height: 60px;
            bottom: 25px;
            right: 25px;
            background: linear-gradient(135deg, #25D366, #128C7E);
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            box-shadow: 0 12px 25px rgba(0, 0, 0, 0.2);
            transition: all 0.3s ease;
            animation: floaty 2.5s infinite ease-in-out;
            z-index: 999;
            font-size: 32px;
            color: white;
            text-decoration: none;
        }

        .wa-float:hover {
            transform: scale(1.1) rotate(8deg);
            box-shadow: 0 15px 30px rgba(37, 211, 102, 0.4);
        }

        @keyframes floaty {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-8px); }
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(25px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes fadeInRight {
            from { opacity: 0; transform: translateX(40px); }
            to { opacity: 1; transform: translateX(0); }
        }

        @keyframes softPulse {
            0% { box-shadow: 0 0 0 0 rgba(180, 100, 220, 0.5); }
            70% { box-shadow: 0 0 0 12px rgba(180, 100, 220, 0); }
            100% { box-shadow: 0 0 0 0 rgba(180, 100, 220, 0); }
        }

        @keyframes blobRotation {
            from { transform: rotate(0deg) scale(1); }
            50% { transform: rotate(180deg) scale(1.15); }
            to { transform: rotate(360deg) scale(1); }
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
            padding: 20px;
            animation: fadeIn 0.3s;
        }

        #lightbox img {
            max-width: 90%;
            max-height: 85%;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
        }

        #close-lightbox {
            position: absolute;
            top: 20px;
            right: 35px;
            color: white;
            font-size: 45px;
            cursor: pointer;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @media (max-width: 992px) {
            .hero, .why {
                flex-direction: column;
                text-align: center;
                padding: 140px 40px 60px 40px;
            }
            .hero-image img, .why img {
                width: 100%;
                max-width: 440px;
                margin: 30px auto 0 auto;
            }
            .features {
                padding: 0 40px;
                margin-top: 0;
            }
            .gallery-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 20px;
            }
        }

        @media (max-width: 768px) {
            .hero {
                padding: 120px 20px 40px 20px;
                display: flex;
                flex-direction: column;
            }
            .hero-text {
                display: flex;
                flex-direction: column;
            }
            .hero-text .btn {
                display: none;
            }
            .hero-image {
                display: flex;
                flex-direction: column;
                align-items: center;
                width: 100%;
            }
            .hero-image .btn-mobile {
                display: inline-block !important;
                width: 80%;
                max-width: 300px;
                margin-top: 25px;
                text-align: center;
            }
            nav {
                padding: 15px 24px;
            }
            .menu-icon {
                display: block;
            }
            .nav-links {
                position: absolute;
                top: 100%;
                left: 0;
                width: 100%;
                background: rgba(255, 255, 255, 0.98);
                flex-direction: column;
                padding: 15px 0;
                box-shadow: 0 10px 15px rgba(110, 50, 150, 0.08);
                display: flex;
                opacity: 0;
                transform: translateY(-15px);
                pointer-events: none;
                transition: opacity 0.35s ease, transform 0.35s ease;
            }
            .nav-links a {
                margin: 10px 0;
                font-size: 15px;
                width: 100%;
                text-align: center;
                margin-left: 0 !important;
            }
            #menu-toggle:checked ~ .nav-links {
                opacity: 1;
                transform: translateY(0);
                pointer-events: auto;
            }
            .hero-text h1 {
                font-size: 30px;
                line-height: 1.3;
            }
            .hero-text p {
                font-size: 14px;
            }
            .about, .services-preview, .testimonial-section,
            .galeri, .galeri-pelanggan, .contact, .hours {
                padding: 50px 20px;
            }
            .about h2, .services-preview h2, .testimonial-section h2,
            .galeri h2, .galeri-pelanggan h2, .contact h2, .hours h2 {
                font-size: 26px;
                margin-bottom: 25px;
            }
            .about p {
                font-size: 14px;
                line-height: 1.7;
            }
            .features {
                grid-template-columns: repeat(2, 1fr);
                gap: 15px;
                padding: 0 20px;
            }
            .feature-card {
                padding: 20px 15px;
                border-radius: 15px;
            }
            .feature-card h3 {
                font-size: 15px;
                margin-bottom: 5px;
            }
            .feature-card p {
                font-size: 12px;
                margin: 0;
            }
            .services-grid, .gallery-grid, .customer-gallery-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 15px;
                margin-top: 25px;
            }
            .service-card {
                padding: 20px 12px;
                border-radius: 12px;
            }
            .service-card h3 {
                font-size: 15px;
            }
            .service-card p {
                font-size: 13px;
            }
            .gallery-card img, .customer-gallery-card {
                height: 160px;
                border-radius: 12px;
            }
            .testimonial-card {
                min-width: 260px;
                max-width: 260px;
                padding: 20px;
            }
            .testimonial-card p {
                font-size: 13px;
            }
            .map iframe {
                height: 230px;
            }
            .wa-float {
                width: 50px;
                height: 50px;
                bottom: 20px;
                right: 20px;
                font-size: 26px;
            }
            .gallery-grid, .customer-gallery-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 12px;
            }
            .gallery-grid .mobile-hide:nth-child(n+3),
            .customer-gallery-grid .mobile-hide:nth-child(n+3) {
                display: none;
            }
            .gallery-card, .customer-gallery-card {
                padding: 6px;
                border-radius: 18px;
            }
            .gallery-card img, .customer-gallery-card img {
                height: 140px;
                border-radius: 12px;
            }
        }

        @media (max-width: 480px) {
            .features, .services-grid {
                grid-template-columns: 1fr;
                gap: 15px;
            }
        }
    </style>
</head>

<body>

    <nav>
        <div class="nav-brand">OVA SALON</div>

        <input type="checkbox" id="menu-toggle">
        <label for="menu-toggle" class="menu-icon">
            <i class="fa-solid fa-bars"></i>
        </label>

        <div class="nav-links">
            <a href="{{ route('home') }}">Home</a>
            <a href="{{ route('layanan') }}">Layanan</a>
            <a href="{{ route('booking.create') }}">Booking</a>
            <a href="{{ route('kontak') }}">Kontak</a>
            <a href="{{ route('riwayat') }}">Riwayat</a>
        </div>
    </nav>

    <section class="hero">
        <div class="hero-text">
            <h1>Cantik & Percaya Diri Bersama Kami</h1>
            <p>Perawatan rambut dan kecantikan terbaik untuk menunjang penampilan Anda setiap hari.</p>
            <a href="{{ route('booking.create') }}" class="btn">Booking Sekarang</a>
        </div>
        <div class="hero-image">
            <img src="https://images.unsplash.com/photo-1595476108010-b4d1f102b1b1">
            <a href="{{ route('booking.create') }}" class="btn btn-mobile" style="display: none;">Booking Sekarang</a>
        </div>
    </section>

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

    <section class="why">
        <div>
            <h2>Mengapa Memilih Ova Salon?</h2>
            <p>Kami memberikan pengalaman perawatan kecantikan yang personal dan profesional.</p>
            <ul>
                <li>✔ Stylist berpengalaman</li>
                <li>✔ Produk berkualitas tinggi</li>
                <li>✔ Harga transparan</li>
                <li>✔ Suasana nyaman & elegan</li>
            </ul>
        </div>
        <img
            src="https://images.unsplash.com/photo-1634449571010-02389ed0f9b0?fm=jpg&q=60&w=3000&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Mnx8aGFpciUyMHNhbG9ufGVufDB8fDB8fHww">
    </section>

    <section class="about">
        <h2>Tentang Kami</h2>
        <p>
            Ova Salon adalah salon kecantikan yang menyediakan berbagai layanan
            perawatan rambut dan kecantikan dengan tenaga profesional dan produk
            berkualitas tinggi. Kami berkomitmen memberikan pelayanan terbaik
            untuk meningkatkan kepercayaan diri pelanggan.
        </p>
    </section>

    <section class="services-preview">
        <h2>Layanan Populer</h2>
        <div class="services-grid">
            @foreach ($popularServices as $service)
                <div class="service-card">
                    <div class="service-icon"><i class="fa-solid fa-sparkles" style="color: #d27a9d;"></i>✨</div>
                    <h3>{{ $service->nama }}</h3>
                    <p>Rp {{ number_format($service->harga, 0, ',', '.') }}</p>
                </div>
            @endforeach
        </div>
    </section>

    <section class="testimonial-section">
        <h2>Apa Kata Pelanggan?</h2>
        <div class="slider-wrapper">
            <div class="testimonial-slider">
                @foreach ($testimonials as $t)
                    <div class="testimonial-card">
                        <p>"{{ $t->komentar }}"</p>
                        <div>
                            {!! str_repeat('⭐', $t->rating) !!}
                        </div>
                        <small>- {{ $t->nama }}</small>
                        @if ($t->image)
                            <img src="{{ asset('uploads/' . $t->image) }}">
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="galeri-pelanggan">
        <h2>Galeri Pelanggan</h2>
        <div class="customer-gallery-grid">
            @foreach ($galleryTestimonials->take(4) as $g)
                @if ($g->image)
                    <div class="customer-gallery-card mobile-hide">
                        <img src="{{ asset('uploads/' . $g->image) }}">
                    </div>
                @endif
            @endforeach
        </div>
        <a href="{{ route('galeri.pelanggan') }}" class="btn-lihat">Lihat Semua Galeri</a>
    </section>

    <section class="galeri">
        <h2>Galeri Salon</h2>
        <div class="gallery-grid">
            @foreach ($galleries->take(4) as $g)
                <div class="gallery-card mobile-hide">
                    <img src="{{ asset('storage/' . $g->foto) }}">
                </div>
            @endforeach
        </div>
        <a href="{{ route('galeri') }}" class="btn-lihat">Lihat Semua Galeri</a>
    </section>

    <section class="hours">
        <h2>Jam Operasional</h2>
        <p>Senin - Minggu : 08:00 - 20:00</p>
    </section>

    <section class="contact">
        <h2>Kontak & Lokasi</h2>
        <p>📍 Jl. Raya Kedokanbunder, Kec. Kedokanbunder, Kabupaten Indramayu, Jawa Barat</p>
        <p>📞 0877-2789-0719</p>

        <div class="map">
            <iframe src="https://www.google.com/maps?q=Eno+Salon+Kedokanbunder+Indramayu&output=embed" width="100%"
                height="320" style="border:0; display:block;" allowfullscreen="" loading="lazy"
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </div>
    </section>

    <footer>
        <h3>OVA SALON</h3>
        <p>Salon kecantikan modern untuk perawatan terbaik Anda.</p>
        <p>© {{ date('Y') }} Ova Salon. All rights reserved.</p>
    </footer>

    <a href="https://wa.me/6281221674144?text=Halo%20Eno%20Salon,%20saya%20ingin%20bertanya%20tentang%20layanan."
        target="_blank" class="wa-float">
        <i class="fab fa-whatsapp"></i>
    </a>

    <div id="lightbox">
        <span id="close-lightbox">×</span>
        <img id="lightbox-img">
    </div>

    <script>
        const lightbox = document.getElementById('lightbox');
        const lightboxImg = document.getElementById('lightbox-img');
        const closeLightbox = document.getElementById('close-lightbox');

        document.querySelectorAll('.customer-gallery-card img, .testimonial-card img, .gallery-card img').forEach(img => {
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

        const slider = document.querySelector('.testimonial-slider');
        let isDown = false;
        let startX;
        let scrollLeft;

        slider.addEventListener('mousedown', (e) => {
            isDown = true;
            slider.classList.add('active');
            startX = e.pageX - slider.offsetLeft;
            scrollLeft = slider.scrollLeft;
        });
        slider.addEventListener('mouseleave', () => {
            isDown = false;
        });
        slider.addEventListener('mouseup', () => {
            isDown = false;
        });
        slider.addEventListener('mousemove', (e) => {
            if (!isDown) return;
            e.preventDefault();
            const x = e.pageX - slider.offsetLeft;
            const walk = (x - startX) * 2;
            slider.scrollLeft = scrollLeft - walk;
        });
        slider.addEventListener('touchstart', (e) => {
            startX = e.touches[0].pageX - slider.offsetLeft;
            scrollLeft = slider.scrollLeft;
        });
        slider.addEventListener('touchmove', (e) => {
            const x = e.touches[0].pageX - slider.offsetLeft;
            const walk = (x - startX) * 2;
            slider.scrollLeft = scrollLeft - walk;
        });

        document.querySelectorAll('.nav-links a').forEach(link => {
            link.addEventListener('click', () => {
                document.getElementById('menu-toggle').checked = false;
            });
        });
    </script>

</body>

</html>
