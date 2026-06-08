<!DOCTYPE html>
<html>

<head>
    <title>Owner Dashboard - Ova Salon</title>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
        body {
            margin: 0;
            display: flex;
            min-height: 100vh;
            font-family: 'Poppins', sans-serif;

            background: linear-gradient(-45deg,
                    #ede7f6,
                    #e8d5f5,
                    #d9c8f0,
                    #ede0fb);

            background-size: 400% 400%;

            animation: gradientMove 15s ease infinite;
        }

        @keyframes gradientMove {

            0% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }

            100% {
                background-position: 0% 50%;
            }
        }

        .sidebar {
            width: 260px;
            background: white;
            padding: 30px;
            box-shadow: 4px 0 20px rgba(0, 0, 0, 0.05);
            min-height: 100vh;
        }

        .sidebar h2 {
            color: #7c3aed;
            margin-bottom: 40px;
        }

        .sidebar a {
            display: block;
            padding: 14px 15px;
            border-radius: 12px;
            margin-bottom: 8px;
            text-decoration: none;
            color: #555;
            font-weight: 500;
        }

        .sidebar a:hover {
            background: #ede7f6;
            color: #7c3aed;
        }

        .active {
            background: #e9d8fd;
            color: #7c3aed !important;
            font-weight: 600;
        }

        .main {
            flex: 1;
            padding: 40px;
            background: linear-gradient(rgba(255, 255, 255, 0.85), rgba(255, 255, 255, 0.85)),
                url('https://images.unsplash.com/photo-1521590832167-7bcbfaa6381f');
            background-size: cover;
        }

        .cards {
            display: flex;
            gap: 25px;
            margin-bottom: 40px;
        }

        .card {
            flex: 1;
            background: rgba(255, 255, 255, 0.75);

            padding: 25px;
            border-radius: 25px;

            backdrop-filter: blur(12px);

            box-shadow:
                0 10px 30px rgba(0, 0, 0, 0.08),
                0 0 20px rgba(255, 255, 255, 0.4);

            display: flex;
            align-items: center;
            justify-content: space-between;

            transition: 0.4s ease;

            animation: floatingCard 4s ease-in-out infinite;
        }

        .card:hover {
            transform: translateY(-8px) scale(1.02);

            box-shadow:
                0 20px 40px rgba(0, 0, 0, 0.12),
                0 0 30px rgba(255, 255, 255, 0.5);
        }

        @keyframes floatingCard {

            0% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-8px);
            }

            100% {
                transform: translateY(0px);
            }
        }

        .card-text h3 {
            font-size: 14px;
            color: #888;
        }

        .card-text h2 {
            font-size: 26px;
            color: #7c3aed;
            margin-top: 10px;
        }

        .icon {
            font-size: 40px;
        }

        .box {
            background: rgba(255, 255, 255, 0.78);
            backdrop-filter: blur(12px);
            padding: 30px;
            border-radius: 25px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.08);
            margin-bottom: 40px;
        }

        .section-title {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .btn {
            padding: 8px 14px;
            border: none;
            background: #9b59d6;
            color: white;
            border-radius: 8px;
            cursor: pointer;
        }

        .premium-table tbody tr {
            transition: all 0.25s ease;
        }

        .premium-table tbody tr:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
        }

        .date-wrapper {
            position: relative;
            display: inline-block;
        }

        .date-wrapper input {
            padding-right: 35px;
        }

        .date-wrapper::after {
            content: "📅";
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            pointer-events: none;
            font-size: 14px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th {
            background: #ede7f6;
            padding: 15px;
            text-align: left;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #eee;
        }

        footer {
            text-align: center;
            margin-top: 40px;
            color: #777;
        }

        #daterange {
            background-image: url('https://cdn-icons-png.flaticon.com/512/61/61112.png');
            background-repeat: no-repeat;
            background-position: right 10px center;
            background-size: 16px;
        }

        .logout-btn {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 10px;
            background: linear-gradient(135deg, #ff6b6b, #e74c3c);
            color: white;
            font-weight: 600;
            cursor: pointer;
            margin-top: 20px;
            transition: 0.3s;
            display: block;
            text-align: center;
            text-decoration: none;
        }

        .logout-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        }

        .filter-box {
            display: flex;
            align-items: end;
            gap: 20px;
            background: white;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
            margin: 20px 0;
        }

        .date-group {
            display: flex;
            flex-direction: column;
            font-size: 14px;
            color: #777;
        }

        .date-group input {
            padding: 10px;
            border-radius: 8px;
            border: 1px solid #ddd;
            margin-top: 5px;
        }

        .btn-filter {
            padding: 10px 18px;
            border: none;
            background: #7c3aed;
            color: white;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 500;
            transition: 0.3s;
        }

        .btn-filter:hover {
            background: #6d28d9;
        }

        .btn-export {
            display: inline-block;
            padding: 10px 18px;
            background: linear-gradient(135deg, #7c3aed, #6d28d9);
            color: white;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            margin-bottom: 15px;
            transition: 0.3s;
        }

        .btn-export:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
        }

        .card-form {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
            margin-bottom: 30px;
        }

        .card-form h3 {
            margin-bottom: 15px;
            color: #5b21b6;
        }

        .form-user {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .form-user input,
        .form-user select {
            padding: 10px;
            border-radius: 8px;
            border: 1px solid #ddd;
            min-width: 180px;
        }

        .btn-simpan {
            background: linear-gradient(135deg, #c4b5fd, #ddd6fe);
            border: none;
            padding: 10px 18px;
            border-radius: 10px;
            color: #333;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-simpan:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        }

        .filter-button-group {
            display: flex;
            gap: 10px;
        }

        .btn-reset {
            background: #ecf0f1;
            padding: 10px 18px;
            border-radius: 8px;
            text-decoration: none;
            color: #555;
            font-weight: 500;
        }

        .btn-reset:hover {
            background: #dcdde1;
        }

        .date-group input[type="text"] {
            width: 220px;
        }

        .activity {
            padding: 5px 10px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 500;
            display: inline-block;
        }

        .act-add {
            background: #d4edda;
            color: #155724;
        }

        .act-update {
            background: #fff3cd;
            color: #856404;
        }

        .act-delete {
            background: #f8d7da;
            color: #721c24;
        }

        .act-login {
            background: #d1ecf1;
            color: #0c5460;
        }

        .act-export {
            background: #e9d8fd;
            color: #5b21b6;
        }

        .act-view {
            background: #f1f1f1;
            color: #333;
        }

        .role-badge {
            padding: 5px 10px;
            border-radius: 8px;
            color: white;
            font-size: 12px;
            font-weight: 500;
        }

        .role-badge.owner {
            background: #28a745;
        }

        .role-badge.admin {
            background: #007bff;
        }

        .role-badge.staff {
            background: #f39c12;
        }

        .activity {
            padding: 5px 10px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 500;
        }

        .act-add {
            background: #d4edda;
            color: #155724;
        }

        .act-update {
            background: #fff3cd;
            color: #856404;
        }

        .act-delete {
            background: #f8d7da;
            color: #721c24;
        }

        .act-login {
            background: #d1ecf1;
            color: #0c5460;
        }

        .act-export {
            background: #e9d8fd;
            color: #5b21b6;
        }

        .act-view {
            background: #f1f1f1;
            color: #333;
        }

        .status-dropdown {
            padding: 6px 12px;
            border-radius: 20px;
            border: none;
            font-weight: 500;
            font-size: 13px;
            cursor: pointer;
            outline: none;
        }

        svg.w-5 {
            width: 20px !important;
            height: 20px !important;
        }

        .status-menunggu {
            background: #fff3cd;
            color: #856404;
        }

        .status-disetujui {
            background: #d4edda;
            color: #155724;
        }

        .status-selesai {
            background: #e2e3e5;
            color: #383d41;
        }

        .status-dropdown:disabled {
            background: #ddd;
            color: #666;
            cursor: not-allowed;
        }


        td {
            vertical-align: middle;
        }

        td form {
            margin: 0;
        }


        .title {
            font-size: 28px;
            margin-bottom: 20px;
        }

        .gallery-card-wrapper {
            background: white;
        }

        .form-upload {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .form-upload input[type="text"] {
            padding: 8px;
            width: 200px;
        }

        .btn-upload {
            background: #4CAF50;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 5px;
            cursor: pointer;
        }

        .btn-upload:hover {
            background: #45a049;
        }

        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }

        .gallery-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: 0.3s;
        }

        .gallery-card:hover {
            transform: translateY(-5px);
        }

        .gallery-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .gallery-info {
            padding: 10px;
            text-align: center;
        }

        .btn-delete {
            background: #e74c3c;
            color: white;
            border: none;
            padding: 5px 10px;
            border-radius: 5px;
            cursor: pointer;
        }

        .btn-delete:hover {
            background: #c0392b;
        }

        .alert-success {
            background: #d4edda;
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 5px;
            color: #155724;
        }

        .upload-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
            margin-bottom: 30px;
        }

        .upload-group {
            display: flex;
            gap: 15px;
            align-items: center;
        }

        .upload-group input[type="text"] {
            padding: 12px;
            border-radius: 10px;
            border: 1px solid #ddd;
            width: 250px;
            outline: none;
        }

        .upload-group input[type="text"]:focus {
            border: 1px solid #9b59d6;
            box-shadow: 0 0 5px rgba(124, 58, 237, 0.25);
        }

        .custom-file {
            background: #eee;
            padding: 12px 18px;
            border-radius: 10px;
            cursor: pointer;
            transition: 0.3s;
            font-size: 14px;
        }

        .custom-file:hover {
            background: #ddd;
        }

        .custom-file input {
            display: none;
        }

        .btn-upload {
            background: linear-gradient(135deg, #a78bfa, #7c3aed);
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 500;
            transition: 0.3s;
        }

        .btn-upload:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.15);
        }

        .gallery-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
            transition: 0.3s;
            text-align: center;
        }

        .gallery-card:hover {
            transform: translateY(-10px);
        }

        .gallery-card p {
            margin: 10px 0;
            font-weight: 500;
        }

        .btn-delete {
            background: #ff4d4d;
            border: none;
            color: white;
            padding: 8px 18px;
            border-radius: 8px;
            cursor: pointer;
            margin-bottom: 15px;
            transition: 0.3s;
        }

        .btn-delete:hover {
            background: #e60000;
            transform: scale(1.05);
        }

        .status-ditolak {
            background: #fdecea;
            color: #e74c3c;
        }

        .sidebar-top {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 30px;
        }

        .profile-link {
            text-decoration: none;
        }

        .profile-img {
            width: 55px;
            height: 55px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #c4b5fd;
            cursor: pointer;
            transition: 0.3s;
        }

        .profile-img:hover {
            transform: scale(1.05);
        }

        .topbar {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 30px;
        }



        .profile-dropdown {
            position: relative;
        }

        .profile-trigger {
            display: flex;
            align-items: center;
            gap: 10px;

            background: rgba(255, 255, 255, 0.7);

            padding: 10px 16px;

            border-radius: 50px;

            cursor: pointer;

            backdrop-filter: blur(10px);

            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);

            transition: 0.3s;
        }

        .profile-trigger:hover {
            transform: translateY(-2px);
        }

        .top-profile-img {
            width: 45px;
            height: 45px;

            border-radius: 50%;
            object-fit: cover;

            border: 3px solid #ddd6fe;
        }


        .dropdown-menu {
            position: absolute;
            right: 0;
            top: 70px;

            width: 220px;

            background: white;

            border-radius: 20px;

            overflow: hidden;

            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);

            display: none;

            animation: fadeDropdown 0.3s ease;
        }

        .dropdown-menu.show {
            display: block;
        }

        .dropdown-menu a,
        .dropdown-menu button {
            width: 100%;

            padding: 15px;

            border: none;
            background: none;

            text-align: left;

            cursor: pointer;

            font-size: 15px;

            text-decoration: none;

            color: #444;

            transition: 0.3s;
        }

        .dropdown-menu a:hover,
        .dropdown-menu button:hover {
            background: #ede7f6;
            color: #7c3aed;
        }


        @keyframes fadeDropdown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        canvas {
            background: white;
            border-radius: 20px;
            padding: 20px;
        }



        #calendar {
            background: white;
            padding: 25px;
            border-radius: 25px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        }


        .fc-toolbar-title {
            font-size: 32px !important;
            font-weight: 700;
            color: #7c3aed;
        }

        .fc-button {
            background: #7c3aed !important;
            border: none !important;
            border-radius: 10px !important;
            padding: 10px 14px !important;
        }

        .fc-button:hover {
            background: #6d28d9 !important;
        }

        .fc-scrollgrid {
            border: 1px solid #ddd6fe !important;
            border-radius: 20px !important;
            overflow: hidden !important;
        }

        .fc-col-header-cell {
            background: #ede7f6;
        }

        .fc-daygrid-day {
            border: 1px solid #e9d8fd !important;
            transition: 0.3s;
        }

        .fc-theme-standard td,
        .fc-theme-standard th {
            border: 1px solid #e4d9f5 !important;
        }

        .fc-scrollgrid {
            border-collapse: collapse !important;
        }

        .fc-daygrid-day-frame {
            min-height: 110px;
        }

        .fc-daygrid-day-top {
            justify-content: flex-end;
            padding: 8px;
        }

        .fc table {
            border-spacing: 0 !important;
        }

        .fc-daygrid-day:hover {
            background: #f5f0ff;
        }

        .fc-daygrid-day-number {
            padding: 10px !important;
            color: #444;
            font-weight: 500;
        }

        .fc-event {
            border: none !important;
            border-radius: 8px !important;
            padding: 4px 6px;
            font-size: 12px;
        }

        .fc-scroller {
            overflow: hidden !important;
        }

        .fc-event {
            border: none !important;
            border-radius: 10px !important;
            padding: 4px 8px !important;
            font-size: 12px !important;
            font-weight: 600;
        }

        /* ========================= */
        /* RESPONSIVE OWNER MOBILE */
        /* ========================= */

        @media (max-width: 768px) {

            body {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                min-height: auto;
                padding: 20px;
                box-sizing: border-box;
            }

            .sidebar h2 {
                text-align: center;
                margin-bottom: 25px;
            }

            .sidebar a {
                text-align: center;
                padding: 12px;
                font-size: 14px;
            }

            .logout-btn {
                width: 100%;
            }

            .main {
                padding: 20px;
                background-position: center;
            }

            .topbar {
                flex-direction: column;
                gap: 15px;
                align-items: flex-start;
            }

            .cards {
                flex-direction: column;
            }

            .card {
                width: 100%;
                box-sizing: border-box;
            }

            .card-text h2 {
                font-size: 22px;
            }

            .icon {
                font-size: 30px;
            }

            .filter-box {
                flex-direction: column;
                align-items: stretch;
            }

            .filter-button-group {
                flex-direction: column;
            }

            .btn-filter,
            .btn-reset,
            .btn-export {
                width: 100%;
                box-sizing: border-box;
                text-align: center;
            }

            .form-user {
                flex-direction: column;
            }

            .form-user input,
            .form-user select {
                width: 100%;
                box-sizing: border-box;
            }

            table {
                display: block;
                overflow-x: auto;
                white-space: nowrap;
            }

            th,
            td {
                font-size: 13px;
                padding: 10px;
            }

            .gallery-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .gallery-card img {
                height: 150px;
            }

            .upload-group {
                flex-direction: column;
                align-items: stretch;
            }

            .upload-group input[type="text"] {
                width: 100%;
                box-sizing: border-box;
            }

            .btn-upload {
                width: 100%;
            }


            .box,
            .upload-card,
            .card-form {
                padding: 20px;
            }


            footer {
                font-size: 12px;
                margin-top: 20px;
            }

        }

        @media (max-width: 480px) {

            .gallery-grid {
                grid-template-columns: 1fr;
            }

            .card-text h2 {
                font-size: 20px;
            }

            .section-title {
                flex-direction: column;
                gap: 10px;
                align-items: flex-start;
            }

        }

        .menu-toggle {
            position: fixed;
            top: 15px;
            right: 15px;
            z-index: 1001;
            background: #7c3aed;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 8px;
            display: none;
        }

        @media (max-width: 991px) {
            .menu-toggle {
                display: block;
            }

            .sidebar {
                position: fixed;
                right: -100%;
                top: 0;
                height: 100%;
                width: 260px;
                transition: 0.4s;
                z-index: 1000;
                overflow-y: auto;
                background: rgba(255, 255, 255, 0.7);
                backdrop-filter: blur(15px);
                -webkit-backdrop-filter: blur(15px);
                box-shadow: -10px 0 30px rgba(0, 0, 0, 0.1);
            }

            .sidebar.active {
                right: 0;
            }

            .main {
                padding-top: 60px;
            }
        }
    </style>
</head>

<body>

    <button class="menu-toggle d-lg-none" onclick="toggleSidebar()" aria-label="Toggle Navigation Menu">
        <i class="fas fa-bars"></i>
    </button>

    <div class="sidebar-overlay" onclick="toggleSidebar()"></div>
    <div class="sidebar">
        <div class="sidebar-top">

            <a href="{{ route('owner.profile') }}" class="profile-link">

                @if (auth()->user()->photo)
                    <img src="{{ asset('storage/' . auth()->user()->photo) }}" class="profile-img">
                @else
                    <img src="https://cdn-icons-png.flaticon.com/512/149/149071.png" class="profile-img">
                @endif

            </a>

            <h2>OVA SALON</h2>

        </div>

        {{-- MENU --}}
        <a href="{{ route('owner.dashboard') }}" class="{{ request()->routeIs('owner.dashboard') ? 'active' : '' }}">
            Dashboard
        </a>

        <a href="{{ route('owner.bookings') }}" class="{{ request()->routeIs('owner.bookings*') ? 'active' : '' }}">
            Manajemen Booking
        </a>

        <a href="{{ route('owner.services') }}">Data Pelayanan</a>
        <a href="{{ route('owner.customers') }}">Data Pelanggan</a>
        <a href="{{ route('owner.laporan') }}">Laporan</a>
        <a href="{{ route('owner.activitylog') }}">Activity Log</a>
        <a href="{{ route('owner.users') }}">Manajemen User</a>
        <a href="/owner/calendar">Kalender Booking</a>
        <a href="{{ route('owner.gallery') }}">Galeri Salon</a>

        {{-- LOGOUT --}}
        <a href="{{ route('logout') }}" class="logout-btn"
            onclick="event.preventDefault();
    document.getElementById('logout-form').submit();">
            Logout
        </a>

        <form id="logout-form" method="POST" action="{{ route('logout') }}" style="display:none;">
            @csrf
        </form>

    </div>

    <div class="main">

        <div class="topbar">

            <div class="profile-dropdown">

                <div class="profile-trigger" onclick="toggleDropdown()">

                    <img src="{{ Auth::user()->photo ? asset('storage/' . Auth::user()->photo) : asset('images/default-profile.png') }}"
                        class="top-profile-img">

                    <span>{{ Auth::user()->name }}</span>

                </div>

                <div class="dropdown-menu" id="dropdownMenu">

                    <a href="{{ route('owner.profile') }}">
                        👤 Profile
                    </a>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit">
                            🚪 Logout
                        </button>
                    </form>

                </div>

            </div>

        </div>

        @yield('content')

        <footer>
            <h3>OVA SALON</h3>

            <p>
                Salon kecantikan modern untuk perawatan terbaik Anda.
            </p>

            <p>
                © {{ date('Y') }} Ova Salon. All rights reserved.
            </p>
        </footer>

    </div>

    <script>
        function toggleDropdown() {
            document
                .getElementById("dropdownMenu")
                .classList
                .toggle("show");
        }

        window.onclick = function(event) {

            if (!event.target.closest('.profile-dropdown')) {

                document
                    .getElementById("dropdownMenu")
                    .classList
                    .remove("show");
            }
        }

        function toggleSidebar() {
            const sidebar = document.querySelector('.sidebar');
            sidebar.classList.toggle('active');
        }


        document.querySelector('.main').addEventListener('click', () => {
            if (window.innerWidth <= 991) {
                document.querySelector('.sidebar').classList.remove('active');
            }
        });
    </script>

</body>

</html>
