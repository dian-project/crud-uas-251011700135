
@extends('admin.layouts.app')

@section('title', 'Dashboard Admin')

@section('page-heading', 'Dashboard Admin')

@section('content')

    @php
        $totalKamar = \App\Models\Room::count();
        $kamarTersedia = \App\Models\Room::where('status', 'Tersedia')->count();
        $kamarTidakTersedia = \App\Models\Room::where('status', 'Tidak Tersedia')->count();
    @endphp

    <!-- HEADER DASHBOARD -->
    <section class="dashboard-heading">
        <div>
            <h1>Dashboard</h1>
            <p>Ringkasan informasi dan aktivitas HOTEL CAKRAWALA</p>
        </div>

        <div class="dashboard-date">
            <span class="date-label">Tanggal Hari Ini</span>
            <strong>{{ now()->translatedFormat('d F Y') }}</strong>
        </div>
    </section>

    <!-- WELCOME BANNER -->
    <section class="welcome-banner">
        <div class="welcome-content">
            <span class="welcome-label">ADMINISTRATOR PANEL</span>

            <h2>
                Selamat Datang, {{ session('admin_email') }}!
            </h2>

            <p>
                Selamat bekerja. Kelola informasi dan data kamar
                HOTEL CAKRAWALA melalui halaman administrator ini.
            </p>
        </div>
    </section>

    <!-- STATISTIK -->
    <section class="statistics-section">

        <div class="section-heading">
            <div>
                <h2>Ringkasan Data</h2>
                <p>Informasi keseluruhan kamar hotel</p>
            </div>
        </div>

        <div class="statistics-grid">

            <div class="stat-card">
                <div class="stat-top">
                    <div class="stat-icon icon-total">▤</div>
                    <span class="stat-label">Total Kamar</span>
                </div>

                <h3>{{ $totalKamar }}</h3>
                <p>Seluruh data kamar hotel</p>
            </div>

            <div class="stat-card">
                <div class="stat-top">
                    <div class="stat-icon icon-available">✓</div>
                    <span class="stat-label">Kamar Tersedia</span>
                </div>

                <h3>{{ $kamarTersedia }}</h3>
                <p>Kamar siap digunakan</p>
            </div>

            <div class="stat-card">
                <div class="stat-top">
                    <div class="stat-icon icon-unavailable">×</div>
                    <span class="stat-label">Tidak Tersedia</span>
                </div>

                <h3>{{ $kamarTidakTersedia }}</h3>
                <p>Kamar tidak tersedia</p>
            </div>

        </div>

    </section>

    <!-- MANAJEMEN WEBSITE -->
    <section class="management-section">

        <div class="section-heading">
            <div>
                <h2>Manajemen Website</h2>
                <p>Pilih menu untuk mengelola website hotel</p>
            </div>
        </div>

        <div class="management-grid">

            <a href="{{ route('admin.rooms.index') }}" class="management-card">

                <div class="management-icon">
                    <span>▤</span>
                </div>

                <div class="management-info">
                    <h3>Manajemen Data Kamar</h3>

                    <p>
                        Kelola informasi kamar hotel, mulai dari
                        menambah, melihat, mengubah, hingga menghapus data.
                    </p>

                    <span class="management-link">
                        Kelola Data Kamar
                    </span>
                </div>

            </a>

        </div>

    </section>

@endsection

@section('custom-css')

    .dashboard-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        margin-bottom: 25px;
    }

    .dashboard-heading h1 {
        font-size: 25px;
        font-weight: 700;
        color: #222;
        margin-bottom: 8px;
    }

    .dashboard-heading p {
        font-size: 13px;
        color: #777;
        margin: 0;
    }

    .dashboard-date {
        background: white;
        border: 1px solid #e5e7eb;
        padding: 11px 17px;
        border-radius: 7px;
        display: flex;
        flex-direction: column;
        gap: 5px;
    }

    .date-label {
        color: #999;
        font-size: 11px;
    }

    .dashboard-date strong {
        color: #172b4d;
        font-size: 13px;
    }

    /* WELCOME BANNER */

    .welcome-banner {
        position: relative;
        overflow: hidden;
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: linear-gradient(115deg, #172b4d, #263f67);
        padding: 32px 35px;
        border-radius: 10px;
        margin-bottom: 30px;
        color: white;
        min-height: 185px;
    }

    .welcome-content {
        position: relative;
        z-index: 2;
        max-width: 650px;
    }

    .welcome-label {
        display: inline-block;
        color: #f5c400;
        font-size: 11px;
        font-weight: bold;
        letter-spacing: 2px;
        margin-bottom: 13px;
    }

    .welcome-content h2 {
        font-size: 24px;
        font-weight: 700;
        margin-bottom: 12px;
    }

    .welcome-content p {
        color: #dce3ed;
        font-size: 13px;
        line-height: 1.8;
        margin: 0;
    }

    .welcome-decoration {
        width: 145px;
        height: 145px;
        border-radius: 50%;
        border: 1px solid rgba(245,196,0,.35);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        margin-right: 30px;
    }

    .welcome-icon {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        background: #f5c400;
        color: #172b4d;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 48px;
        font-weight: 800;
    }

    /* SECTION HEADING */

    .statistics-section,
    .management-section {
        margin-bottom: 30px;
    }

    .section-heading {
        margin-bottom: 17px;
    }

    .section-heading h2 {
        color: #222;
        font-size: 17px;
        font-weight: 700;
        margin-bottom: 6px;
    }

    .section-heading p {
        color: #888;
        font-size: 12px;
        margin: 0;
    }

    /* STATISTIK */

    .statistics-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 18px;
    }

    .stat-card {
        background: white;
        padding: 21px;
        border-radius: 8px;
        border: 1px solid #e5e7eb;
        box-shadow: 0 2px 8px rgba(0,0,0,.025);
        transition: .2s;
    }

    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(0,0,0,.06);
    }

    .stat-top {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 19px;
    }

    .stat-icon {
        width: 43px;
        height: 43px;
        display: flex;
        justify-content: center;
        align-items: center;
        border-radius: 7px;
        font-size: 22px;
        font-weight: bold;
    }

    .icon-total {
        background: #e8efff;
        color: #3159ad;
    }

    .icon-available {
        background: #dcfce7;
        color: #16834b;
    }

    .icon-unavailable {
        background: #fee2e2;
        color: #c03939;
    }

    .stat-label {
        font-size: 13px;
        font-weight: 600;
        color: #666;
    }

    .stat-card h3 {
        font-size: 29px;
        color: #172b4d;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .stat-card p {
        font-size: 12px;
        color: #999;
        margin: 0;
    }

    /* MANAJEMEN */

    .management-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(260px, 350px));
        gap: 18px;
    }

    .management-card {
        display: flex;
        gap: 17px;
        align-items: flex-start;
        background: white;
        padding: 23px;
        border-radius: 8px;
        border: 1px solid #e5e7eb;
        text-decoration: none;
        color: inherit;
        transition: .2s;
    }

    .management-card:hover {
        border-color: #f5c400;
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(0,0,0,.06);
    }

    .management-icon {
        width: 48px;
        height: 48px;
        flex-shrink: 0;
        display: flex;
        justify-content: center;
        align-items: center;
        border-radius: 7px;
        background: #fff5c2;
        color: #927100;
        font-size: 24px;
    }

    .management-info h3 {
        font-size: 15px;
        font-weight: 700;
        color: #222;
        margin-bottom: 9px;
    }

    .management-info p {
        color: #888;
        font-size: 12px;
        line-height: 1.7;
        margin-bottom: 13px;
    }

    .management-link {
        display: inline-block;
        color: #9a7600;
        font-size: 12px;
        font-weight: bold;
    }

    /* RESPONSIVE */

    @media (max-width: 900px) {
        .statistics-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .welcome-decoration {
            margin-right: 0;
        }
    }

    @media (max-width: 768px) {
        .dashboard-heading {
            align-items: flex-start;
            flex-direction: column;
        }

        .welcome-banner {
            padding: 25px;
        }

        .welcome-content h2 {
            font-size: 20px;
        }

        .welcome-decoration {
            display: none;
        }

        .statistics-grid {
            grid-template-columns: 1fr;
        }

        .management-grid {
            grid-template-columns: 1fr;
        }
    }

@endsection
