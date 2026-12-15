@extends('layouts.public')

@section('title', 'Beranda - HOTEL CAKRAWALA')

@section('custom-css')

    .hero {
        min-height: 560px;
        display: flex;
        align-items: center;
        position: relative;
        background:
            linear-gradient(rgba(0, 0, 0, 0.58), rgba(0, 0, 0, 0.58)),
            url('{{ asset("assets/images/hotel-banner.jpg") }}') center/cover no-repeat;
    }

    .hero-content {
        max-width: 700px;
        color: white;
        padding: 80px 15px;
    }

    .hero-content .subtitle {
        color: var(--gold);
        font-size: 15px;
        font-weight: bold;
        letter-spacing: 3px;
        text-transform: uppercase;
    }

    .hero-content h1 {
        font-size: clamp(35px, 5vw, 58px);
        font-weight: bold;
        line-height: 1.2;
        margin: 18px 0;
    }

    .hero-content p {
        font-size: 17px;
        line-height: 1.8;
        color: #eee;
        max-width: 600px;
    }

    .btn-gold {
        display: inline-block;
        background: var(--gold);
        color: #171717;
        padding: 13px 27px;
        border-radius: 5px;
        text-decoration: none;
        font-weight: bold;
        margin-top: 18px;
        transition: 0.3s;
    }

    .btn-gold:hover {
        background: #fff;
        color: #171717;
    }

    .section-welcome {
        padding: 75px 0;
        text-align: center;
    }

    .section-title {
        font-size: 30px;
        font-weight: bold;
        color: var(--dark);
        margin-bottom: 15px;
    }

    .section-description {
        max-width: 750px;
        margin: auto;
        color: #666;
        line-height: 1.8;
    }

    .feature-card {
        height: 100%;
        padding: 30px 22px;
        text-align: center;
        background: white;
        border-radius: 10px;
        box-shadow: 0 3px 15px rgba(0,0,0,0.07);
        transition: 0.3s;
    }

    .feature-card:hover {
        transform: translateY(-5px);
    }

    .feature-icon {
        font-size: 38px;
        margin-bottom: 15px;
    }

    .feature-card h5 {
        font-weight: bold;
        margin-bottom: 12px;
    }

    .feature-card p {
        color: #777;
        font-size: 14px;
        line-height: 1.7;
        margin-bottom: 0;
    }

    .feature-section {
        padding: 20px 0 75px;
    }

    @media (max-width: 576px) {
        .hero {
            min-height: 470px;
        }

        .hero-content {
            padding: 55px 15px;
        }

        .hero-content p {
            font-size: 15px;
        }

        .section-title {
            font-size: 25px;
        }
    }

@endsection

@section('content')

    {{-- HERO SECTION --}}
    <section class="hero">
        <div class="container">
            <div class="hero-content">

                <div class="subtitle">
                    Selamat Datang di
                </div>

                <h1>
                    HOTEL CAKRAWALA
                </h1>

                <p>
                    Nikmati pengalaman menginap yang nyaman dan menyenangkan
                    bersama HOTEL CAKRAWALA. Kami hadir untuk memberikan
                    pelayanan terbaik bagi setiap tamu
                </p>

                <a href="{{ url('/kamar') }}" class="btn-gold">
                    Lihat Daftar Kamar
                </a>

            </div>
        </div>
    </section>

    {{-- SAMBUTAN --}}
    <section class="section-welcome">
        <div class="container">

            <h2 class="section-title">
                Kenyamanan Anda Prioritas Kami
            </h2>

            <p class="section-description">
                HOTEL CAKRAWALA merupakan pilihan tepat untuk Anda yang
                menginginkan pengalaman menginap dengan suasana nyaman,
                fasilitas yang mendukung, dan pelayanan yang ramah.
                Kami berkomitmen memberikan pengalaman terbaik
                selama Anda menginap
            </p>

        </div>
    </section>

    {{-- KEUNGGULAN --}}
    <section class="feature-section">
        <div class="container">

            <div class="text-center mb-5">
                <h2 class="section-title">Mengapa Memilih Kami?</h2>
                <p class="text-muted">
                    Kenali keunggulan layanan HOTEL CAKRAWALA
                </p>
            </div>

            <div class="row g-4">

                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">🛏️</div>
                        <h5>Kamar Nyaman</h5>
                        <p>
                            Nikmati suasana kamar yang nyaman
                            untuk waktu istirahat Anda
                        </p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">⭐</div>
                        <h5>Pelayanan Ramah</h5>
                        <p>
                            Kami berusaha memberikan pelayanan
                            terbaik kepada setiap tamu
                        </p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">🏨</div>
                        <h5>Fasilitas Hotel</h5>
                        <p>
                            Fasilitas yang mendukung kebutuhan
                            dan kenyamanan selama menginap
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </section>

@endsection