<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'HOTEL CAKRAWALA')</title>

    {{-- BOOTSTRAP LOKAL --}}
    <link rel="stylesheet" href="{{ asset('assets/bootstrap/css/bootstrap.min.css') }}">

    <style>
        :root {
            --dark: #171717;
            --gold: #f5c400;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding-top: 80px;
            font-family: Arial, sans-serif;
            background: #f8f9fa;
            color: #333;
        }

        /* ================= NAVBAR ================= */

        .navbar {
            min-height: 80px;
            background: white;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.15);
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            padding: 5px 0;
        }

        .navbar-brand img {
            height: 55px;
            width: auto;
            max-width: 190px;
            object-fit: contain;
        }

        .navbar-nav .nav-link {
            color: #000000 !important;
            font-size: 14px;
            font-weight: 500;
            padding: 10px 12px !important;
            transition: 0.3s;
        }

        .navbar-nav .nav-link:hover {
            color: var(--gold) !important;
        }

        .navbar-toggler {
            border: 1px solid rgba(255, 255, 255, 0.5);
        }

        .navbar-toggler:focus {
            box-shadow: none;
        }

        /* ================= ADMIN SWITCH ================= */

        .admin-switch {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            margin-left: 18px;
            color: #000000;
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
        }

        .switch {
            position: relative;
            display: inline-block;
            width: 38px;
            height: 21px;
            background: #666;
            border-radius: 20px;
            transition: 0.3s;
        }

        .switch::before {
            content: "";
            position: absolute;
            top: 3px;
            left: 3px;
            width: 15px;
            height: 15px;
            background: #fff;
            border-radius: 50%;
            transition: 0.3s;
        }

        .admin-switch:hover .switch {
            background: var(--gold);
        }

        .admin-switch:hover .switch::before {
            transform: translateX(17px);
        }

        /* ================= MAIN CONTENT ================= */

        main {
            min-height: 65vh;
        }

        /* ================= FOOTER ================= */

        footer {
            margin-top: 50px;
            padding: 30px 0;
            background: var(--dark);
            color: #ddd;
            text-align: center;
        }

        .footer-hotel {
            display: block;
            color: var(--gold);
            font-size: 17px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .footer-copyright {
            margin: 0;
            font-size: 13px;
            color: #ddd;
        }

        .footer-credit {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            margin-top: 15px;
            color: #ddd;
            font-size: 13px;
        }

        .footer-credit img {
            height: 27px;
            width: auto;
            max-width: 130px;
            object-fit: contain;
        }

        .footer-credit strong {
            color: #fff;
            font-size: 13px;
            font-weight: bold;
        }

        /* ================= RESPONSIVE ================= */

        @media (max-width: 991px) {
            .navbar-collapse {
                padding: 15px 0 18px;
            }

            .navbar-nav .nav-link {
                padding: 9px 0 !important;
            }

            .admin-switch {
                margin: 12px 0 0;
            }
        }

        @media (max-width: 576px) {
            body {
                padding-top: 70px;
            }

            .navbar {
                min-height: 70px;
            }

            .navbar-brand img {
                height: 45px;
                max-width: 160px;
            }

            .footer-credit {
                gap: 6px;
                font-size: 12px;
            }

            .footer-credit img {
                height: 23px;
                max-width: 100px;
            }

            .footer-credit strong {
                font-size: 12px;
            }
        }

        /* CSS TAMBAHAN HALAMAN */
        @yield('custom-css')
    </style>

    @yield('styles')
</head>

<body>

    {{-- ================= NAVBAR ================= --}}

    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">

            <a class="navbar-brand" href="{{ url('/') }}">
                <img src="{{ asset('assets/images/logo-hotel.png') }}"
                     alt="Logo HOTEL CAKRAWALA">
            </a>

            <button class="navbar-toggler"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#navbarPublic"
                    aria-controls="navbarPublic"
                    aria-expanded="false"
                    aria-label="Toggle navigation">

                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarPublic">

                <ul class="navbar-nav ms-auto align-items-lg-center">

                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/') }}">
                            Beranda
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/kamar') }}">
                            Daftar Kamar
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/fasilitas') }}">
                            Fasilitas
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/tentang-kami') }}">
                            Tentang Kami
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/kontak') }}">
                            Kontak
                        </a>
                    </li>

                </ul>

                <a href="{{ route('admin.login') }}" class="admin-switch">
                    <span>Admin</span>
                    <span class="switch"></span>
                </a>

            </div>
        </div>
    </nav>

    {{-- ================= KONTEN HALAMAN ================= --}}

    <main>
        @yield('content')
    </main>

    {{-- ================= FOOTER ================= --}}

    <footer>
        <div class="container">

            <p class="footer-copyright">
                © 2026 HOTEL CAKRAWALA. All Rights Reserved.
            </p>

            <div class="footer-credit">

                <span>Created By</span>

                <img src="{{ asset('assets/images/dian-project.png') }}"
                     alt="Logo Dian Project">

                <strong>Dian Project</strong>

            </div>

        </div>
    </footer>

    {{-- JAVASCRIPT BOOTSTRAP LOKAL --}}
    <script src="{{ asset('assets/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

    @yield('scripts')

</body>
</html>