<!DOCTYPE html>
<html>
<head>
    <title>Layanan - Eno Salon</title>

    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>

        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(to right, #fde8ef, #fff);
        }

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

        .container {
            padding: 80px;
        }

        h1 {
            font-family: 'Playfair Display', serif;
            text-align: center;
            color: #7a4b5c;
            margin-bottom: 60px;
        }

        h2 {
            margin-top: 80px;
            margin-bottom: 30px;
            color: #7a4b5c;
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
            box-shadow: 0 20px 40px rgba(0,0,0,0.08);
            transition: 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card img {
            width: 100%;
            height: 250px;
            object-fit: cover;
        }

        .card-content {
            padding: 25px;
        }

        .card h3 {
            margin-bottom: 10px;
        }

        .desc {
            font-size: 14px;
            color: #777;
            margin-bottom: 20px;
        }

        .price {
            font-weight: 600;
            margin-bottom: 15px;
        }

        .btn {
            display: inline-block;
            padding: 10px 20px;
            background: #111;
            color: white;
            text-decoration: none;
            border-radius: 8px;
        }

        .btn:hover {
            background: #333;
        }

        footer {
            text-align: center;
            padding: 40px;
            margin-top: 80px;
            color: #777;
        }

        @media(max-width:992px){
            .card-grid{
                grid-template-columns: repeat(2,1fr);
            }
        }

        @media(max-width:768px){
            .container{
                padding:40px 20px;
            }
            .card-grid{
                grid-template-columns: 1fr;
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
    </div>
</nav>

<div class="container">

    <h1>Our Premium Services</h1>

    {{-- Hair Treatment --}}
    <h2>Hair Treatment</h2>

    <div class="card-grid">
        @foreach($services->where('kategori','Hair') as $service)
        <div class="card">

            {{-- Gambar default random salon --}}
            <img src="https://source.unsplash.com/600x400/?hair,salon" alt="Hair Service">

            <div class="card-content">
                <h3>{{ $service->nama }}</h3>

                <p class="desc">
                    Perawatan profesional untuk menjaga kesehatan dan keindahan rambut Anda 
                    dengan hasil yang berkilau dan tahan lama.
                </p>

                <div class="price">
                    Rp {{ number_format($service->harga, 0, ',', '.') }}
                </div>

                <a href="{{ route('booking.create') }}?layanan={{ $service->nama }}"
                   class="btn">
                   Booking Now
                </a>
            </div>

        </div>
        @endforeach
    </div>


    {{-- Beauty Treatment --}}
    <h2>Beauty Treatment</h2>

    <div class="card-grid">
        @foreach($services->where('kategori','Beauty') as $service)
        <div class="card">

            <img src="https://source.unsplash.com/600x400/?beauty,spa" alt="Beauty Service">

            <div class="card-content">
                <h3>{{ $service->nama }}</h3>

                <p class="desc">
                    Layanan kecantikan terbaik untuk membantu Anda tampil lebih percaya diri 
                    dan memancarkan pesona alami.
                </p>

                <div class="price">
                    Rp {{ number_format($service->harga, 0, ',', '.') }}
                </div>

                <a href="{{ route('booking.create') }}?layanan={{ $service->nama }}"
                   class="btn">
                   Booking Now
                </a>
            </div>

        </div>
        @endforeach
    </div>

</div>

<footer>
    © {{ date('Y') }} Eno Salon. All rights reserved.
</footer>

</body>
</html>