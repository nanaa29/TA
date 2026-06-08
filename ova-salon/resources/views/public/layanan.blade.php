<!DOCTYPE html>
<html>

<head>
    <title>Layanan - Ova Salon</title>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Poppins:wght@300;400;500;600&display=swap"
        rel="stylesheet">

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

        .container {
            padding: 80px;
        }

        h1 {
            font-family: 'Playfair Display', serif;
            text-align: center;
            color: #7c3fa0;
            margin-bottom: 60px;
        }

        h2 {
            margin-top: 80px;
            margin-bottom: 30px;
            color: #7c3fa0;
        }

        .card-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 40px;
        }

        .card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.08);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card img {
            width: 100%;
            height: 250px;
            object-fit: cover;
            cursor: pointer;
        }

        .card-content {
            padding: 25px;
            display: flex;
            flex-direction: column;
            flex-grow: 1;
        }

        .card h3 {
            margin-top: 0;
            margin-bottom: 10px;
            color: #333;
        }

        .desc {
            font-size: 14px;
            color: #777;
            margin-bottom: 20px;
            line-height: 1.6;
            flex-grow: 1;
        }

        .price {
            font-weight: 600;
            margin-bottom: 20px;
            color: #aa60d0;
            font-size: 16px;
        }

        .start-from {
            font-size: 12px;
            color: #888;
            margin-bottom: 2px;
            display: block;
        }

        .btn {
            display: block;
            text-align: center;
            padding: 12px;
            background: #b56ed6;
            color: white;
            text-decoration: none;
            border-radius: 30px;
            font-weight: 500;
            font-size: 14px;
            transition: 0.3s;
            margin-top: auto;
        }

        .btn:hover {
            background: #9a52be;
        }

        footer {
            text-align: center;
            padding: 30px;
            margin-top: 80px;
            color: #777;
            font-size: 14px;
        }

        .img-modal {
            display: none;
            position: fixed;
            z-index: 9999;
            padding-top: 50px;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.9);
        }

        .modal-content {
            display: block;
            margin: auto;
            max-width: 90%;
            max-height: 90%;
            border-radius: 10px;
            animation: zoom 0.3s ease;
        }

        .close {
            position: absolute;
            top: 20px;
            right: 40px;
            color: #fff;
            font-size: 35px;
            cursor: pointer;
        }

        @keyframes zoom {
            from { transform: scale(0.7); }
            to { transform: scale(1); }
        }

        /* ========================= */
        /* RESPONSIVE TABLET         */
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

            .container {
                padding: 40px 15px;
            }

            h1 {
                font-size: 32px;
                margin-bottom: 40px;
            }

            h2 {
                margin-top: 50px;
                font-size: 24px;
                text-align: left;
            }

            .card-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 15px;
            }

            .card {
                border-radius: 15px;
            }

            .card img {
                height: 160px;
            }

            .card-content {
                padding: 15px;
            }

            .card h3 {
                font-size: 16px;
                margin-bottom: 8px;
            }

            .desc {
                font-size: 12px;
                margin-bottom: 12px;
            }

            .price {
                font-size: 14px;
                margin-bottom: 15px;
            }

            .btn {
                padding: 10px;
                font-size: 12px;
            }

            footer {
                margin-top: 40px;
                padding: 20px;
                font-size: 12px;
            }
        }

        @media (max-width: 480px) {
            h1 {
                font-size: 26px;
            }

            h2 {
                font-size: 20px;
                margin-top: 40px;
                margin-bottom: 20px;
                text-align: left;
            }

            .card-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 12px;
            }

            .card img {
                height: 120px;
            }

            .card-content {
                padding: 12px;
            }

            .card h3 {
                font-size: 14px;
                margin-bottom: 6px;
            }

            .desc {
                font-size: 11px;
                margin-bottom: 10px;
                line-height: 1.4;
            }

            .price {
                font-size: 13px;
                margin-bottom: 12px;
            }

            .btn {
                padding: 8px 5px;
                font-size: 11px;
                border-radius: 20px;
            }

            .modal-content {
                max-width: 95%;
                max-height: 80%;
            }

            .close {
                top: 15px;
                right: 20px;
                font-size: 30px;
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

        <h1>Our Premium Services</h1>

        {{-- Hair Treatment --}}
        <h2>Hair Treatment</h2>

        <div class="card-grid">
            @foreach ($services->where('kategori', 'Hair') as $service)
                <div class="card">

                    @if ($service->image)
                        <img src="{{ asset('storage/' . $service->image) }}" class="popup-img" alt="{{ $service->nama }}">
                    @else
                        <img src="https://source.unsplash.com/600x400/?hair" class="popup-img" alt="Hair Service">
                    @endif

                    <div class="card-content">
                        <h3>{{ $service->nama }}</h3>

                        <p class="desc">
                            {{ $service->deskripsi ?? 'Deskripsi belum tersedia' }}
                        </p>

                        <div class="price">
                            <span class="start-from">Start from</span>
                            Rp {{ number_format($service->harga, 0, ',', '.') }}
                        </div>

                        <a href="{{ route('booking.create') }}?layanan={{ $service->nama }}" class="btn">
                            Booking Now
                        </a>
                    </div>

                </div>
            @endforeach
        </div>


        {{-- Beauty Treatment --}}
        <h2>Beauty Treatment</h2>

        <div class="card-grid">
            @foreach ($services->where('kategori', 'Beauty') as $service)
                <div class="card">

                    @if ($service->image)
                        <img src="{{ asset('storage/' . $service->image) }}" class="popup-img"
                            alt="{{ $service->nama }}">
                    @else
                        <img src="https://source.unsplash.com/600x400/?beauty" class="popup-img" alt="Beauty Service">
                    @endif

                    <div class="card-content">
                        <h3>{{ $service->nama }}</h3>

                        <p class="desc">
                            {{ $service->deskripsi ?? 'Deskripsi belum tersedia' }}
                        </p>

                        <div class="price">
                            <span class="start-from">Start from</span>
                            Rp {{ number_format($service->harga, 0, ',', '.') }}
                        </div>

                        <a href="{{ route('booking.create') }}?layanan={{ $service->nama }}" class="btn">
                            Booking Now
                        </a>
                    </div>

                </div>
            @endforeach
        </div>

        {{-- Nails Treatment --}}
        <h2>Nails Treatment</h2>

        <div class="card-grid">
            @foreach ($services->where('kategori', 'Nails') as $service)
                <div class="card">

                    @if ($service->image)
                        <img src="{{ asset('storage/' . $service->image) }}" class="popup-img"
                            alt="{{ $service->nama }}">
                    @else
                        <img src="https://source.unsplash.com/600x400/?nails,manicure" class="popup-img"
                            alt="Nails Service">
                    @endif

                    <div class="card-content">
                        <h3>{{ $service->nama }}</h3>

                        <p class="desc">
                            {{ $service->deskripsi ?? 'Deskripsi belum tersedia' }}
                        </p>

                        <div class="price">
                            <span class="start-from">Start from</span>
                            Rp {{ number_format($service->harga, 0, ',', '.') }}
                        </div>

                        <a href="{{ route('booking.create') }}?layanan={{ $service->nama }}" class="btn">
                            Booking Now
                        </a>
                    </div>

                </div>
            @endforeach
        </div>

    </div>

    <footer>
        <h3>OVA SALON</h3>
        <p>Salon kecantikan modern untuk perawatan terbaik Anda.</p>
        <p>© {{ date('Y') }} Ova Salon. All rights reserved.</p>
    </footer>

    <div id="imgModal" class="img-modal">
        <span class="close">&times;</span>
        <img class="modal-content" id="modalImg">
    </div>

    <script>
        const modal = document.getElementById("imgModal");
        const modalImg = document.getElementById("modalImg");
        const images = document.querySelectorAll(".popup-img");
        const closeBtn = document.querySelector(".close");

        images.forEach(img => {
            img.addEventListener("click", function() {
                modal.style.display = "block";
                modalImg.src = this.src;
            });
        });

        closeBtn.onclick = function() {
            modal.style.display = "none";
        }

        modal.onclick = function(e) {
            if (e.target === modal) {
                modal.style.display = "none";
            }
        }
    </script>

</body>

</html>
