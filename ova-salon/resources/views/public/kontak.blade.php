<!DOCTYPE html>
<html>

<head>
    <title>Kontak - Ova Salon</title>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@300;400;500;600&display=swap"
        rel="stylesheet">

<style>
        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(to right, #f3e0ff, #fff);
            color: #444;
        }

        nav {
            padding: 18px 80px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: white;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.05);
        }

        nav a {
            text-decoration: none;
            margin-left: 30px;
            font-weight: 500;
            color: #555;
        }

        nav a:hover {
            color: #b56ed6;
        }

        .container {
            padding: 80px;
        }

        h1 {
            font-family: 'Playfair Display', serif;
            text-align: center;
            color: #7c3fa0;
            font-size: 42px;
            margin-bottom: 60px;
        }

        h3 {
            font-family: 'Playfair Display', serif;
            color: #7c3fa0;
            margin-top: 0;
            margin-bottom: 20px;
        }

        .contact-wrapper {
            display: flex;
            gap: 40px;
            align-items: stretch;
            margin-bottom: 40px;
        }

        .full-width-wrapper {
            display: flex;
            flex-direction: column;
            gap: 40px;
        }

        .contact-info,
        .form-box,
        .box-card {
            flex: 1;
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.05);
            box-sizing: border-box;
            display: flex;
            flex-direction: column;
        }

        .box-wa-container {
            width: 100%;
            max-width: 550px;
            margin: 0;
        }

        .contact-info p {
            margin-bottom: 20px;
            line-height: 1.6;
        }

        .contact-info p strong {
            color: #7c3fa0;
        }

        input,
        textarea {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            border-radius: 10px;
            border: 1px solid #eee;
            font-family: 'Poppins', sans-serif;
            box-sizing: border-box;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #b56ed6;
            color: white;
            border: none;
            border-radius: 30px;
            font-weight: 500;
            font-size: 14px;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background: #9a52be;
        }

        .btn-maps {
            display: block;
            text-align: center;
            padding: 12px;
            background: #7c3fa0;
            color: white;
            text-decoration: none;
            border-radius: 30px;
            font-weight: 500;
            font-size: 14px;
            margin-top: 20px;
            transition: 0.3s;
        }

        .btn-maps:hover {
            background: #612d80;
        }

        .btn-wa {
            display: block;
            text-align: center;
            background: #25D366;
            color: white;
            padding: 12px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: 500;
            font-size: 14px;
            margin-top: 20px;
            transition: 0.3s;
        }

        .btn-wa:hover {
            background: #1ebd58;
        }

        .map {
            margin-top: 10px;
            margin-bottom: 20px;
            border-radius: 15px;
            overflow: hidden;
            border: 1px solid #eee;
            width: 100%;
            aspect-ratio: 21 / 9;
        }

        .map iframe {
            width: 100%;
            height: 100%;
            border: 0;
            display: block;
        }

        footer {
            text-align: center;
            padding: 40px 20px;
            margin-top: 80px;
            color: #777;
            font-size: 14px;
        }

        footer .footer-logo {
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            font-weight: 500;
            letter-spacing: 1px;
            color: #777;
            margin: 0 0 5px 0;
            text-align: center;
        }

        footer p {
            margin: 5px 0;
        }

        /* ========================= */
        /* RESPONSIVE TABLET / HP    */
        /* ========================= */
        @media(max-width: 768px) {
            nav {
                flex-direction: column;
                gap: 15px;
                padding: 15px 20px;
                text-align: center;
            }

            nav div:last-child {
                display: flex;
                flex-wrap: wrap;
                justify-content: center;
                gap: 12px;
                padding-bottom: 5px;
            }

            nav a {
                margin-left: 0;
                font-size: 14px;
            }

            .container {
                padding: 40px 15px;
            }

            h1 {
                font-size: 32px;
                margin-bottom: 40px;
            }

            .contact-wrapper {
                flex-direction: column;
                gap: 20px;
                margin-bottom: 20px;
            }

            .full-width-wrapper {
                gap: 20px;
            }

            .contact-info,
            .form-box,
            .box-card {
                padding: 25px 20px;
                border-radius: 15px;
            }

            h3 {
                font-size: 20px;
                text-align: left;
            }

            .map {
                aspect-ratio: 16 / 9;
            }

            .box-wa-container {
                max-width: 100%;
            }
        }

        @media (max-width: 480px) {
            h1 {
                font-size: 26px;
                margin-bottom: 30px;
            }

            h3 {
                font-size: 18px;
            }

            p {
                font-size: 13px;
                line-height: 1.5;
            }

            input,
            textarea,
            button,
            .btn-maps,
            .btn-wa {
                font-size: 13px;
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
                <div>
                    <h3>Informasi Kontak</h3>
                    <p><strong>Alamat:</strong><br>Jl. Raya Kedokanbunder, Indramayu</p>
                    <p><strong>Telepon:</strong><br>0877-2789-0719</p>
                    <p><strong>Email:</strong><br>info@enosalon.com</p>
                    <p><strong>Jam Operasional:</strong><br>08.00 - 20.00 WIB</p>
                </div>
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

        <div class="full-width-wrapper">
            <div class="box-card">
                <h3>Lokasi Kami</h3>
                <div class="map">
                    <iframe src="https://www.google.com/maps?q=Eno+Salon+Kedokanbunder+Indramayu&output=embed"
                        loading="lazy">
                    </iframe>
                </div>
                <a href="https://maps.app.goo.gl/pYKrjnZnWdqV4SE8A" target="_blank" class="btn-maps">
                    Lihat di Google Maps
                </a>
            </div>

            <div class="box-wa-container">
                <div class="box-card">
                    <div>
                        <h3>Hubungi via WhatsApp</h3>
                        <p>Punya pertanyaan mendesak mengenai layanan atau booking? Konsultasikan langsung dengan admin
                            kami secara cepat via chat WhatsApp.</p>
                    </div>
                    <a href="https://wa.me/6287727890719" target="_blank" class="btn-wa">
                        Chat WhatsApp
                    </a>
                </div>
            </div>
        </div>

    </div>

    <footer>
        <p class="footer-logo">OVA SALON</p>
        <p>Salon kecantikan modern untuk perawatan terbaik Anda.</p>
        <p>© {{ date('Y') }} Ova Salon. All rights reserved.</p>
    </footer>

</body>

</html>
