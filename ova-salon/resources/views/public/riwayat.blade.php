<!DOCTYPE html>
<html>

<head>
    <title>Riwayat Booking - Ova Salon</title>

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
            margin-bottom: 50px;
            color: #7c3fa0;
            font-size: 42px;
        }

        h3 {
            font-family: 'Playfair Display', serif;
            color: #7c3fa0;
            margin-top: 0;
            margin-bottom: 20px;
        }

        .search-form-box {
            display: flex;
            gap: 15px;
            max-width: 500px;
            margin: 0 auto 40px auto;
            background: white;
            padding: 10px;
            border-radius: 50px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
            box-sizing: border-box;
        }

        .search-form-box input[type="email"] {
            flex: 1;
            border: none;
            padding: 12px 20px;
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            outline: none;
            background: transparent;
        }

        .search-form-box button {
            background: #b56ed6;
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 30px;
            font-weight: 500;
            font-size: 14px;
            cursor: pointer;
            transition: 0.3s;
        }

        .search-form-box button:hover {
            background: #9a52be;
        }

        .table-wrapper {
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.05);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            text-align: left;
            padding: 18px 15px;
            background: #f8f0ff;
            color: #7c3fa0;
            font-weight: 600;
            font-size: 15px;
            border-bottom: 2px solid #e8c8ff;
        }

        td {
            padding: 18px 15px;
            border-bottom: 1px solid #eee;
            font-size: 14px;
            vertical-align: middle;
        }

        tr:hover {
            background: #fafafa;
        }

        .empty-state-box {
            text-align: center;
            padding: 50px 30px;
            background: #faf5ff;
            border: 1px dashed #deb8f8;
            border-radius: 15px;
            max-width: 550px;
            margin: 20px auto;
        }

        .empty-state-box .icon {
            font-size: 40px;
            margin-bottom: 15px;
            display: inline-block;
        }

        .empty-state-box p {
            margin: 0;
            font-size: 15px;
            color: #8a6b8c;
            line-height: 1.6;
            font-weight: 400;
        }

        .empty-state-box p strong {
            color: #7c3fa0;
        }

        .status {
            padding: 6px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
            display: inline-block;
        }

        .selesai {
            background: #e5f6f0;
            color: #1b7a57;
        }

        .menunggu {
            background: #fff3cd;
            color: #856404;
        }

        .btn-testimoni {
            background: #7c3fa0;
            color: white;
            padding: 10px 20px;
            border-radius: 30px;
            border: none;
            font-family: 'Poppins', sans-serif;
            font-weight: 500;
            font-size: 13px;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-testimoni:hover {
            background: #612d80;
        }

        .testimonial-inline-form {
            background: #faf5ff;
            padding: 20px;
            border-radius: 12px;
            border: 1px solid #e8c8ff;
            margin-top: 15px;
            text-align: left;
        }

        .testimonial-inline-form select,
        .testimonial-inline-form textarea,
        .testimonial-inline-form input[type="file"] {
            width: 100%;
            padding: 10px 12px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-family: 'Poppins', sans-serif;
            font-size: 16px;
            box-sizing: border-box;
            background: white;
            -webkit-user-select: text;
            user-select: text;
            touch-action: manipulation;
            pointer-events: auto;
        }

        .testimonial-inline-form textarea {
            resize: vertical;
            min-height: 80px;
        }

        .testimonial-inline-form label {
            font-size: 12px;
            font-weight: 500;
            color: #7c3fa0;
            display: block;
            margin-bottom: 5px;
        }

        .testimonial-inline-form .btn-submit-testi {
            background: #b56ed6;
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            width: auto;
        }

        .testimonial-inline-form .btn-submit-testi:hover {
            background: #9a52be;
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
        }

        footer p {
            margin: 5px 0;
        }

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
                margin-bottom: 30px;
            }

            .search-form-box {
                flex-direction: column;
                background: transparent;
                box-shadow: none;
                padding: 0;
                gap: 10px;
            }

            .search-form-box input[type="email"] {
                background: white;
                border-radius: 30px;
                box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            }

            .search-form-box button {
                width: 100%;
            }

            .table-wrapper {
                padding: 0;
                border-radius: 0;
                background: transparent;
                box-shadow: none;
            }

            thead {
                display: none;
            }

            table {
                display: block;
                width: 100%;
            }

            tbody {
                display: block;
                width: 100%;
            }

            tr {
                display: flex;
                flex-direction: column;
                background: white;
                margin-bottom: 20px;
                padding: 20px;
                border-radius: 15px;
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.04);
                border: 1px solid #ead8f5;
            }

            td {
                display: block;
                padding: 6px 0;
                border-bottom: none;
                font-size: 14px;
                width: 100%;
                box-sizing: border-box;
            }

            td::before {
                font-weight: 600;
                display: block;
                color: #aa60d0;
                font-size: 12px;
                text-transform: uppercase;
                margin-bottom: 2px;
            }

            td:nth-child(1)::before {
                content: "Layanan";
            }

            td:nth-child(2)::before {
                content: "Tanggal";
            }

            td:nth-child(3)::before {
                content: "Jam";
            }

            td:nth-child(4)::before {
                content: "Catatan";
            }

            td:nth-child(5)::before {
                content: "Status";
            }

            td:nth-child(6)::before {
                content: "Aksi";
            }

            .btn-testimoni {
                width: 100%;
                text-align: center;
                margin-top: 5px;
            }

            .testimonial-inline-form {
                position: relative;
                z-index: 99;
                width: 100%;
                box-sizing: border-box;
                margin-top: 12px;
            }

            .testimonial-inline-form form {
                width: 100%;
                pointer-events: auto !important;
            }

            .testimonial-inline-form select,
            .testimonial-inline-form textarea,
            .testimonial-inline-form input[type="file"] {
                font-size: 16px !important;
                pointer-events: auto !important;
                touch-action: manipulation !important;
                -webkit-user-select: text !important;
                user-select: text !important;
                position: relative;
                z-index: 100;
            }

            .testimonial-inline-form .btn-submit-testi {
                width: 100%;
                padding: 12px;
                font-size: 15px;
            }
        }

        @media(max-width: 480px) {
            h1 {
                font-size: 26px;
            }
        }
    </style>

</head>

<body>

    <nav>
        <div><strong>OVA SALON</strong></div>
        <div>
            <a href="{{ route('home') }}">Home</a>
            <a href="{{ route('layanan') }}">Layanan</a>
            <a href="{{ route('booking.create') }}">Booking</a>
            <a href="{{ route('kontak') }}">Kontak</a>
            <a href="{{ route('riwayat') }}">Riwayat</a>
        </div>
    </nav>

    <div class="container">

        <h1>Riwayat Booking Anda</h1>

        @if (session('success'))
            <div
                style="
            background: #e5f6f0;
            padding: 15px;
            border-radius: 12px;
            margin-bottom: 30px;
            color: #1b7a57;
            font-weight: 500;
            text-align: center;
            box-shadow: 0 5px 15px rgba(27,122,87,0.05);
        ">
                {{ session('success') }}
            </div>
        @endif

        <form method="GET" action="{{ route('riwayat') }}" class="search-form-box">
            <input type="email" name="email" placeholder="Masukkan email terdaftar Anda..."
                value="{{ request('email') }}" required>
            <button type="submit">Cek Riwayat</button>
        </form>

        @if (request('email'))

            @if (isset($bookings) && $bookings->count() > 0)

                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>Layanan</th>
                                <th>Tanggal</th>
                                <th>Jam</th>
                                <th>Catatan</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($bookings as $booking)
                                <tr>
                                    <td>{{ optional($booking->service)->nama }}</td>
                                    <td>{{ $booking->tanggal_booking }}</td>
                                    <td>{{ $booking->jam_booking }}</td>
                                    <td>{{ $booking->catatan ?? '-' }}</td>
                                    <td>
                                        <span
                                            class="status {{ $booking->status == 'Selesai' ? 'selesai' : 'menunggu' }}">
                                            {{ $booking->status }}
                                        </span>
                                    </td>
                                    <td>
                                        @if ($booking->status == 'Selesai')
                                            @if (!$booking->testimonial)
                                                <button class="btn-testimoni"
                                                    onclick="toggleForm({{ $booking->id }}); focusTextarea({{ $booking->id }})">
                                                    Isi Testimoni
                                                </button>

                                                <div id="form-{{ $booking->id }}" class="testimonial-inline-form"
                                                    style="display:none;">
                                                    <form action="{{ route('testimonial.store') }}" method="POST"
                                                        enctype="multipart/form-data">
                                                        @csrf
                                                        <input type="hidden" name="booking_id"
                                                            value="{{ $booking->id }}">
                                                        <input type="hidden" name="nama"
                                                            value="{{ $booking->nama }}">

                                                        <label>Berikan Rating:</label>
                                                        <select name="rating">
                                                            <option value="5">⭐⭐⭐⭐⭐ (Sangat Puas)</option>
                                                            <option value="4">⭐⭐⭐⭐ (Puas)</option>
                                                            <option value="3">⭐⭐⭐ (Cukup)</option>
                                                            <option value="2">⭐⭐ (Kurang)</option>
                                                            <option value="1">⭐ (Sangat Kecewa)</option>
                                                        </select>

                                                        <label>Ulasan Anda:</label>
                                                        <textarea name="komentar" placeholder="Tuliskan pengalaman perawatan Anda di sini..." required autocomplete="off"
                                                            autocorrect="off" autocapitalize="off" spellcheck="false"></textarea>

                                                        <label>Foto Hasil Perawatan / Pembayaran:</label>
                                                        <input type="file" name="image" required>

                                                        <button type="submit" class="btn-submit-testi">Kirim
                                                            Testimoni</button>
                                                    </form>
                                                </div>
                                            @else
                                                <span
                                                    style="color: #1b7a57; font-weight: 500; font-size: 13px; display: inline-block; margin-top: 5px;">
                                                    ✔ Sudah isi testimoni
                                                </span>
                                            @endif
                                        @else
                                            <span style="color: #888; font-style: italic; font-size: 13px;">Tidak ada
                                                aksi</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="empty-state-box">
                    <span class="icon">🔍</span>
                    <p>Tidak ada riwayat booking ditemukan untuk email <strong>"{{ request('email') }}"</strong>.
                        Pastikan penulisan email sudah benar atau silakan lakukan pendaftaran booking terlebih dahulu.
                    </p>
                </div>
            @endif
        @else
            <div class="empty-state-box">
                <span class="icon">✨</span>
                <p>Silakan masukkan alamat <strong>Email Terdaftar</strong> Anda pada kolom di atas untuk memuat seluruh
                    riwayat data transaksi dan status perawatan Anda di Ova Salon.</p>
            </div>
        @endif

    </div>

    <footer>
        <p class="footer-logo"><strong>OVA SALON</strong></p>
        <p>Salon kecantikan modern untuk perawatan terbaik Anda.</p>
        <p>© {{ date('Y') }} Ova Salon. All rights reserved.</p>
    </footer>

    <script>
        function toggleForm(id) {
            let el = document.getElementById('form-' + id);
            let isHidden = (el.style.display === 'none' || el.style.display === '');

            if (isHidden) {
                el.style.display = 'block';

                setTimeout(() => {
                    el.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }, 100);

            } else {
                el.style.display = 'none';
            }
        }

        function focusTextarea(id) {
            let el = document.getElementById('form-' + id);
            let textarea = el.querySelector('textarea');
            if (textarea) {
                textarea.focus();
            }
        }
    </script>

</body>

</html>
