<!DOCTYPE html>
<html>
<head>
    <title>Owner Dashboard - Eno Salon</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body{
            margin:0;
            font-family: 'Poppins', sans-serif;
            background:#f9f3f7;
            display:flex;
        }

        /* SIDEBAR */
        .sidebar{
            width:240px;
            background:#fff;
            padding:30px 20px;
            box-shadow:0 0 20px rgba(0,0,0,0.05);
            height:100vh;
        }

        .sidebar h2{
            color:#b76e9f;
            margin-bottom:40px;
        }

        .sidebar a{
            display:block;
            padding:12px;
            text-decoration:none;
            color:#444;
            border-radius:8px;
            margin-bottom:10px;
        }

        .sidebar a:hover{
            background:#f3d7e3;
            color:#b76e9f;
        }

        /* MAIN */
        .main{
            flex:1;
            padding:40px;
        }

        .topbar{
            display:flex;
            justify-content:space-between;
            margin-bottom:30px;
        }

        .cards{
            display:flex;
            gap:20px;
            margin-bottom:40px;
            flex-wrap:wrap;
        }

        .card{
            flex:1;
            min-width:200px;
            background:#fff;
            padding:25px;
            border-radius:15px;
            box-shadow:0 8px 20px rgba(0,0,0,0.05);
        }

        .card h3{
            font-size:14px;
            color:#888;
        }

        .card h2{
            color:#b76e9f;
        }

        .box{
            background:#fff;
            padding:30px;
            border-radius:15px;
            box-shadow:0 8px 20px rgba(0,0,0,0.05);
            margin-bottom:40px;
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        th, td{
            padding:12px;
            border-bottom:1px solid #eee;
        }

        th{
            background:#f3d7e3;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>ENO SALON</h2>

    <a href="#">Dashboard</a>
    <a href="#">Data Booking</a>
    <a href="#">Data Pelayanan</a>
    <a href="#">Data Pelanggan</a>
    <a href="#">Laporan</a>
    <a href="#">Manajemen User</a>
<form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit" style="
        background:none;
        border:none;
        padding:12px;
        width:100%;
        text-align:left;
        cursor:pointer;
        font-size:14px;
        color:#444;
    ">
        Logout
    </button>
</form>
</div>

<div class="main">

    @yield('content')

</div>

</body>
</html>