
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title') - HOTEL CAKRAWALA</title>

    @yield('styles')

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f6fa;
            color: #333;
        }

        /* SIDEBAR */
        .sidebar {
            width: 260px;
            height: 100vh;
            background: #161a29;
            color: white;
            position: fixed;
            top: 0;
            left: 0;
            display: flex;
            flex-direction: column;
            z-index: 1000;
            transition: .3s;
        }

        .sidebar-header {
            padding: 20px 20px 22px;
            border-bottom: 1px solid #333;
            text-align: center;
        }

        .sidebar-logo {
            width: 105px;
            height: 85px;
            object-fit: contain;
            display: block;
            margin: 0 auto 12px;
        }

        .sidebar-header h2 {
            font-size: 18px;
            color: #f5c400;
            letter-spacing: 1px;
        }

        .sidebar-header p {
            color: #aaa;
            font-size: 11px;
            margin-top: 7px;
            letter-spacing: 2px;
        }

        .sidebar-menu {
            padding: 25px 13px;
            flex: 1;
        }

        .menu-label {
            color: #888;
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 1px;
            padding: 0 12px;
            margin-bottom: 13px;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 13px 15px;
            margin-bottom: 7px;
            color: #ccc;
            text-decoration: none;
            border-radius: 5px;
            font-size: 14px;
            transition: .2s;
        }

        .sidebar-menu a:hover {
            background: #292929;
            color: #f5c400;
        }

        .sidebar-menu a.active {
            background: #f5c400;
            color: #171717;
            font-weight: bold;
        }

        .menu-icon {
            width: 22px;
            text-align: center;
            font-size: 17px;
        }

        .sidebar-footer {
            padding: 17px 13px;
            border-top: 1px solid #333;
        }

        .logout-button {
            width: 100%;
            padding: 12px;
            background: #e70707;
            color: #fff;
            border: 1px solid #fb0404;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
        }

        .logout-button:hover {
            background: #741212;
            color: white;
        }

        /* KONTEN UTAMA */
        .main-content {
            margin-left: 260px;
            min-height: 100vh;
        }

        .topbar {
            min-height: 70px;
            background: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 30px;
            border-bottom: 1px solid #e5e7eb;
        }

        .topbar h3 {
            font-size: 16px;
            font-weight: 700;
            color: #222;
        }

        .admin-info {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #555;
            font-size: 13px;
        }

        .admin-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: #f5c400;
            color: #171717;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }

        .content {
            padding: 30px;
        }

        .footer {
            padding: 20px 30px;
            text-align: center;
            color: #999;
            font-size: 12px;
            border-top: 1px solid #e5e7eb;
            margin-top: 40px;
        }

        /* MOBILE */
        .menu-toggle {
            display: none;
            background: #171717;
            color: #f5c400;
            border: none;
            font-size: 22px;
            padding: 5px 10px;
            border-radius: 4px;
            cursor: pointer;
        }

        .sidebar-overlay {
            display: none;
        }

        @media (max-width: 768px) {
            .sidebar {
                left: -260px;
            }

            .sidebar.show {
                left: 0;
            }

            .main-content {
                margin-left: 0;
            }

            .menu-toggle {
                display: block;
            }

            .topbar {
                padding: 0 15px;
                gap: 12px;
            }

            .topbar h3 {
                flex: 1;
                font-size: 14px;
            }

            .admin-info {
                font-size: 11px;
            }

            .content {
                padding: 20px 15px;
            }

            .sidebar-overlay.show {
                display: block;
                position: fixed;
                inset: 0;
                background: rgba(0,0,0,.45);
                z-index: 999;
            }
        }

        @yield('custom-css')
    </style>
</head>

<body>

    <!-- SIDEBAR -->
    <aside class="sidebar" id="sidebar">

        <div class="sidebar-header">

            <img
                src="{{ asset('assets/images/logo-hotel.png') }}"
                alt="Logo HOTEL CAKRAWALA"
                class="sidebar-logo"
            >

            <h2>HOTEL CAKRAWALA</h2>
            <p>ADMINISTRATOR PANEL</p>

        </div>

        <div class="sidebar-menu">

            <div class="menu-label">MENU UTAMA</div>

            <a href="{{ route('admin.dashboard') }}"
               class="{{ ($activeMenu ?? '') == 'dashboard' ? 'active' : '' }}">
                <span class="menu-icon">▦</span>
                Dashboard
            </a>

            <a href="{{ route('admin.rooms.index') }}"
               class="{{ ($activeMenu ?? '') == 'rooms' ? 'active' : '' }}">
                <span class="menu-icon">▤</span>
                Data Kamar
            </a>

        </div>

        <div class="sidebar-footer">

            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-button">
                    Logout
                </button>
            </form>

        </div>

    </aside>

    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- AREA UTAMA -->
    <div class="main-content">

        <header class="topbar">

            <button class="menu-toggle" id="menuToggle">
                ☰
            </button>

            <h3>@yield('page-heading')</h3>

            <div class="admin-info">
                <div class="admin-avatar">A</div>
                <span>{{ session('admin_email') }}</span>
            </div>

        </header>

        <main class="content">
            @yield('content')
        </main>

        <footer class="footer">
            © 2026 HOTEL CAKRAWALA. All Rights Reserved. By.Dian Project
        </footer>

    </div>

    <script>
        const menuToggle = document.getElementById('menuToggle');
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');

        menuToggle.addEventListener('click', function () {
            sidebar.classList.toggle('show');
            overlay.classList.toggle('show');
        });

        overlay.addEventListener('click', function () {
            sidebar.classList.remove('show');
            overlay.classList.remove('show');
        });
    </script>

    @yield('scripts')

</body>
</html>
