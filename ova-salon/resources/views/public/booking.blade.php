<!DOCTYPE html>
<html>

<head>
    <title>Booking - Ova Salon</title>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Poppins:wght@300;400;500;600&display=swap"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<style>
        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(to right, #f3e0ff, #fff);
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
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.08);
        }

        .booking-card h1 {
            text-align: center;
            font-family: 'Playfair Display', serif;
            color: #7c3fa0;
            margin-bottom: 40px;
        }

        label {
            font-size: 14px;
            font-weight: 500;
        }

        input,
        textarea {
            width: 100%;
            padding: 12px;
            margin-top: 6px;
            margin-bottom: 20px;
            border-radius: 10px;
            border: 1px solid #ddd;
            font-family: 'Poppins';
        }

        input:focus,
        textarea:focus {
            outline: none;
            border-color: #b56ed6;
        }

        button {
            width: 100%;
            padding: 14px;
            background: #b56ed6;
            border: none;
            border-radius: 30px;
            color: white;
            font-weight: 500;
            font-size: 15px;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background: #9a52be;
        }

        .error-box {
            background: #ffe6ea;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            color: #b00020;
        }

        .success-box {
            background: #f0e0ff;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            color: #7c3fa0;
        }

        footer {
            text-align: center;
            padding: 30px;
            color: #777;
            font-size: 14px;
        }

        @media(max-width:768px) {
            nav {
                padding: 15px 30px;
            }

            .booking-card {
                width: 100%;
                padding: 30px;
            }
        }

        #loadingJam {
            animation: fade 1s infinite alternate;
        }

        @keyframes fade {
            from { opacity: 0.5; }
            to { opacity: 1; }
        }

        .select2-container .select2-selection--single {
            height: 45px !important;
            border-radius: 10px !important;
            border: 1px solid #ddd !important;
            padding: 8px;
        }

        .jam-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
            margin-bottom: 20px;
        }

        .jam-btn {
            padding: 10px;
            border-radius: 10px;
            text-align: center;
            font-size: 14px;
            cursor: pointer;
            border: none;
            transition: 0.2s;
        }

        .jam-available {
            background: #deb8f8;
            color: white;
        }

        .jam-available:hover {
            background: #b56ed6;
        }

        .jam-full {
            background: #e74c3c;
            color: white;
            cursor: not-allowed;
        }

        .jam-past {
            background: #ccc;
            color: #666;
            cursor: not-allowed;
        }

        .jam-selected {
            background: #7c3fa0 !important;
        }

        .service-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
        }

        .service-card {
            background: #f3e0ff;
            padding: 12px;
            border-radius: 12px;
            cursor: pointer;
            transition: 0.2s;
            text-align: center;
            font-size: 14px;
        }

        .service-card:hover {
            background: #deb8f8;
        }

        .service-card h4 {
            margin: 0;
            font-size: 15px;
        }

        .service-card p {
            margin-top: 3px;
            font-size: 13px;
        }

        .service-selected {
            background: #b56ed6 !important;
            color: white;
        }

        #jam_container {
            min-height: 100px;
            margin-bottom: 20px;
            overflow: hidden;
        }

        .booking-card {
            box-sizing: border-box;
            display: flex;
            flex-direction: column;
        }

        /* ========================= */
        /* RESPONSIVE MOBILE BOOKING */
        /* ========================= */

        @media(max-width:768px) {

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

            .booking-container {
                padding: 40px 15px;
            }

            .booking-card {
                width: 100%;
                padding: 25px;
                border-radius: 18px;
                box-sizing: border-box;
            }

            .booking-card h1 {
                font-size: 28px;
                margin-bottom: 25px;
            }

            input,
            textarea {
                width: 100%;
                box-sizing: border-box;
                font-size: 14px;
            }

            textarea {
                min-height: 100px;
            }

            .service-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 8px;
            }

            .service-card {
                padding: 10px;
                font-size: 13px;
            }

            .service-card h4 {
                font-size: 13px;
            }

            .service-card p {
                font-size: 11px;
            }

            .jam-grid {
                grid-template-columns: repeat(3, 1fr);
            }

            .jam-btn {
                font-size: 12px;
                padding: 8px;
            }

            button {
                font-size: 14px;
                padding: 12px;
            }

            footer {
                font-size: 12px;
                padding: 20px;
            }
        }

        @media(max-width:480px) {

            .service-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 8px;
                margin-bottom: 15px;
            }

            .service-card {
                padding: 8px 5px;
            }

            .service-card h4 {
                font-size: 12px;
            }

            .service-card p {
                font-size: 11px;
            }

            .jam-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .booking-card {
                padding: 20px;
            }

            .booking-card h1 {
                font-size: 24px;
            }

            #jam_container {
                min-height: 100px;
                margin-bottom: 20px;
                overflow: hidden;
            }

            .booking-card {
                box-sizing: border-box;
                display: flex;
                flex-direction: column;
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

    <div class="booking-container">
        <div class="booking-card">
            <h1>Form Booking</h1>

            @if ($errors->any())
                <div class="error-box">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (session('error'))
                <div style="color:red; margin-bottom:10px;">
                    {{ session('error') }}
                </div>
            @endif

            @if (session('success'))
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

                <label style="display: block; margin-bottom: 8px;">Pilih Layanan</label>
                <div class="service-grid">

                    @foreach ($services as $service)
                        <div class="service-card" data-id="{{ $service->id }}">

                            <h4>{{ $service->nama }}</h4>
                            <p>Rp {{ number_format($service->harga, 0, ',', '.') }}</p>

                        </div>
                    @endforeach

                </div>

                <input type="hidden" name="service_id" id="service_id" required>

                <div style="margin-top: 20px;">
                    <label>Tanggal Booking</label>
                    <input type="date" name="tanggal_booking" value="{{ old('tanggal_booking') }}"
                        min="{{ date('Y-m-d') }}" required>
                </div>

                <label>Jam Booking</label>
                <div id="jam_container" class="jam-grid"></div>
                <input type="hidden" name="jam_booking" id="jam_booking" required>
                <div id="loadingJam" style="display:none; font-size:13px; color:#888; margin-bottom: 20px;">
                    ⏳ Memuat jam tersedia...
                </div>

                <label>Catatan</label>
                <textarea name="catatan">{{ old('catatan') }}</textarea>

                <button type="submit">Booking Sekarang</button>
            </form>
        </div>
    </div>

    <footer>
        <h3>OVA SALON</h3>

        <p>
            Salon kecantikan modern untuk perawatan terbaik Anda.
        </p>

        <p>
            © {{ date('Y') }} Ova Salon. All rights reserved.
        </p>
    </footer>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
        const tanggalInput = document.querySelector('[name="tanggal_booking"]');
        const jamContainer = document.getElementById('jam_container');
        const jamInput = document.getElementById('jam_booking');
        const loading = document.getElementById('loadingJam');

        tanggalInput.addEventListener('change', function() {

            const tanggal = this.value;

            if (!tanggal) {
                jamContainer.innerHTML = '';
                jamInput.value = '';
                return;
            }

            loading.style.display = 'block';
            jamContainer.innerHTML = '';

            fetch(`/booking/jam-terpakai?tanggal=${tanggal}`)
                .then(res => res.json())
                .then(data => {

                    loading.style.display = 'none';

                    let semuaJam = [];

                    for (let i = 8; i <= 20; i++) {
                        semuaJam.push(String(i).padStart(2, '0') + ':00');
                    }

                    const today = new Date().toISOString().split('T')[0];
                    const now = new Date();

                    semuaJam.forEach(jam => {

                        let jamNumber = parseInt(jam.split(':')[0]);

                        let isBooked = data.includes(jam);
                        let isPast = (tanggal === today && jamNumber <= now.getHours());

                        let btn = document.createElement('button');
                        btn.type = "button";
                        btn.classList.add('jam-btn');

                        if (isBooked) {
                            btn.classList.add('jam-full');
                            btn.innerText = jam + ' ❌';
                            btn.disabled = true;
                        } else if (isPast) {
                            btn.classList.add('jam-past');
                            btn.innerText = jam + ' ⛔';
                            btn.disabled = true;
                        } else {
                            btn.classList.add('jam-available');
                            btn.innerText = jam;

                            btn.addEventListener('click', function() {

                                document.querySelectorAll('.jam-btn').forEach(b => {
                                    b.classList.remove('jam-selected');
                                });

                                btn.classList.add('jam-selected');

                                jamInput.value = jam;
                            });
                        }

                        jamContainer.appendChild(btn);

                    });

                })
                .catch(() => {
                    loading.style.display = 'none';
                    jamContainer.innerHTML = '<p style="color:red;">Gagal load jam</p>';
                });

        });

        window.addEventListener('load', () => {
            if (tanggalInput.value) {
                tanggalInput.dispatchEvent(new Event('change'));
            }
        });
    </script>

    <script>
        const serviceCards = document.querySelectorAll('.service-card');
        const serviceInput = document.getElementById('service_id');

        serviceCards.forEach(card => {
            card.addEventListener('click', function() {

                serviceCards.forEach(c => c.classList.remove('service-selected'));

                card.classList.add('service-selected');

                serviceInput.value = card.dataset.id;
            });
        });
    </script>

</body>

</html>
