<!DOCTYPE html>

<html>

<head>
    <title>Dashboard Staff - Ova Salon</title>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            display: flex;
            background: #f0e0ff;
        }

        .sidebar {
            width: 260px;
            background: white;
            padding: 30px;
            box-shadow: 4px 0 20px rgba(0, 0, 0, 0.05);
            min-height: 100vh;
        }

        .sidebar h2 {
            color: #aa60d0;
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
            background: #f0e0ff;
            color: #aa60d0;
        }

        .active {
            background: #f0e0ff;
            color: #aa60d0 !important;
            font-weight: 600;
        }

        .logout-btn {
            margin-top: 20px;
            padding: 10px;
            width: 100%;
            border: none;
            border-radius: 8px;
            background: #e57373;
            color: white;
            cursor: pointer;
        }

        .main {
            flex: 1;
            padding: 40px;
            background: linear-gradient(rgba(255, 255, 255, 0.85), rgba(255, 255, 255, 0.85)),
                url('https://images.unsplash.com/photo-1521590832167-7bcbfaa6381f');
            background-size: cover;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th {
            background: #f0e0ff;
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

        #calendar {
            background: white;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
            margin-top: 20px;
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
            border: 3px solid #deb8f8;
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
            border: 3px solid #ead8f8;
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
            background: #f0e0ff;
            color: #aa60d0;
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

        @keyframes gradientMove {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .mobile-toggle {
            display: none;
        }

        /* ========================= */
        /* RESPONSIVE STAFF MOBILE   */
        /* ========================= */

        @media (max-width: 768px) {

            body {
                margin: 0;
                padding: 0;
                width: 100vw;
                overflow-x: hidden;
                display: block;
                background: #f0e0ff;
            }

            *, *:before, *:after {
                box-sizing: border-box;
            }

            .sidebar {
                position: fixed;
                left: -300px;
                top: 0;
                width: 260px;
                height: 100vh;
                z-index: 1000;
                transition: 0.3s ease;
                box-shadow: 5px 0 15px rgba(0, 0, 0, 0.1);
                background: rgba(255, 255, 255, 0.85);
                backdrop-filter: blur(15px);
                -webkit-backdrop-filter: blur(15px);
            }

            .sidebar.active {
                left: 0;
            }

            .main {
                width: 100%;
                padding: 20px;
                min-height: 100vh;
                position: relative;
            }

            .mobile-toggle {
                display: block;
            }

            .mobile-toggle {
                display: none;
                background: white;
                padding: 10px 15px;
                border-radius: 12px;
                box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
                width: fit-content;
                color: #aa60d0;
                border: 1px solid #ead8f8;
                transition: 0.3s;
            }

            .mobile-toggle:hover {
                background: #f0e0ff;
            }

            @media (max-width: 768px) {
                .mobile-toggle {
                    display: block;
                    margin-bottom: 20px;
                }
            }
        }
    </style>

</head>

<body>

    <div class="sidebar">

        <div class="sidebar-top">

            <a href="{{ route('staff.profile') }}" class="profile-link">

                @if (auth()->user()->photo)
                    <img src="{{ asset('storage/' . auth()->user()->photo) }}" class="profile-img">
                @else
                    <img src="https://cdn-icons-png.flaticon.com/512/149/149071.png" class="profile-img">
                @endif

            </a>

            <h2>OVA SALON</h2>

        </div>

        <!-- MENU STAFF -->

        <a href="{{ route('staff.dashboard') }}" class="{{ request()->routeIs('staff.dashboard') ? 'active' : '' }}">
            Dashboard
        </a>

        <a href="{{ route('staff.bookings') }}" class="{{ request()->routeIs('staff.bookings*') ? 'active' : '' }}">
            Manajemen Booking
        </a>

        <a href="{{ route('staff.calendar') }}" class="{{ request()->routeIs('staff.calendar') ? 'active' : '' }}">
            Kalender Booking
        </a>

        <!-- LOGOUT -->

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout-btn">
                Logout
            </button>
        </form>

    </div>

    <div class="main">
        <div class="mobile-toggle" onclick="toggleSidebar()">
            ☰
        </div>

        <script>
            function toggleSidebar() {
                document.querySelector('.sidebar').classList.toggle('active');
            }
        </script>

        <div class="topbar">

            <div class="profile-dropdown">

                <div class="profile-trigger" onclick="toggleDropdown()">

                    <img src="{{ Auth::user()->photo ? asset('storage/' . Auth::user()->photo) : asset('images/default-profile.png') }}"
                        class="top-profile-img">

                    <span>{{ Auth::user()->name }}</span>

                </div>

                <div class="dropdown-menu" id="dropdownMenu">

                    <a href="{{ route('staff.profile') }}">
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
    </script>

</body>

</html>
