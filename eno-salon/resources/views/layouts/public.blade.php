<!DOCTYPE html>
<html>
<head>
    <title>Eno Salon</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
        }

        nav {
            background: black;
            padding: 15px;
            display: flex;
            justify-content: space-between;
        }

        nav .logo {
            color: white;
            font-weight: bold;
        }

        nav .menu a {
            color: white;
            margin-left: 20px;
            text-decoration: none;
        }

        nav .menu a:hover {
            text-decoration: underline;
        }

        .container {
            padding: 40px;
        }
    </style>
</head>
<body>

<nav>
    <div class="logo">Eno Salon</div>

    <div class="menu">
        <a href="{{ route('home') }}">Home</a>
        <a href="{{ route('layanan') }}">Layanan</a>
        <a href="{{ route('booking.create') }}">Booking</a>
        <a href="{{ route('kontak') }}">Kontak</a>
    </div>
</nav>

<div class="container">
    @yield('content')
</div>

</body>
</html>
