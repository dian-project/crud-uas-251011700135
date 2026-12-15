
@extends('layouts.public')

@section('title', 'Tentang Kami - HOTEL CAKRAWALA')

@section('custom-css')
<style>
    .about-header {
        padding: 135px 20px 70px;
        text-align: center !important;
        background: linear-gradient(135deg, #ffffff, #f1f4fa);
        border-bottom: 4px solid #f5c400;
    }

    .about-header .hotel-logo {
        width: 125px;
        height: 125px;
        object-fit: contain;
        margin: 0 auto 18px;
        display: block;
    }

    .about-header h1 {
        display: block;
        width: 100%;
        color: #172b4d;
        font-size: 43px;
        font-weight: 800;
        margin: 0 auto 18px;
        text-align: center !important;
    }

    .about-header p {
        display: block;
        width: 100%;
        max-width: 680px;
        margin: 0 auto;
        color: #666;
        font-size: 16px;
        line-height: 1.9;
        text-align: center !important;
    }

    .about-section {
        padding: 75px 0 90px;
        background: #f5f6fa;
    }

    .about-heading {
        text-align: center;
        margin-bottom: 45px;
    }

    .about-heading h2 {
        color: #172b4d;
        font-size: 30px;
        font-weight: 800;
        margin-bottom: 12px;
    }

    .about-heading p {
        color: #777;
        font-size: 15px;
    }

    .about-line {
        width: 65px;
        height: 4px;
        margin: 18px auto 0;
        background: #f5c400;
        border-radius: 10px;
    }

    .about-card {
        height: 100%;
        padding: 40px 35px;
        background: #fff;
        border: 1px solid #e9eaf0;
        border-radius: 16px;
        box-shadow: 0 5px 20px rgba(23, 43, 77, .04);
    }

    .about-card h3 {
        color: #172b4d;
        font-size: 22px;
        font-weight: 800;
        margin-bottom: 18px;
    }

    .about-card p {
        color: #666;
        font-size: 15px;
        line-height: 1.9;
        margin-bottom: 0;
    }

    .about-feature {
        height: 100%;
        padding: 30px 22px;
        text-align: center;
        background: #fff;
        border: 1px solid #e9eaf0;
        border-radius: 15px;
        transition: .3s ease;
    }

    .about-feature:hover {
        transform: translateY(-6px);
        border-color: #f5c400;
        box-shadow: 0 10px 25px rgba(23, 43, 77, .08);
    }

    .feature-number {
        width: 58px;
        height: 58px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        background: #172b4d;
        color: #f5c400;
        border: 4px solid #fff1a8;
        border-radius: 50%;
        font-size: 18px;
        font-weight: 800;
    }

    .about-feature h5 {
        color: #172b4d;
        font-size: 17px;
        font-weight: 800;
        margin-bottom: 12px;
    }

    .about-feature p {
        color: #777;
        font-size: 14px;
        line-height: 1.8;
        margin-bottom: 0;
    }

    .about-closing {
        margin-top: 55px;
        padding: 45px 25px;
        background: #172b4d;
        border-radius: 16px;
        text-align: center;
    }

    .about-closing h3 {
        color: #f5c400;
        font-size: 26px;
        font-weight: 800;
        margin-bottom: 14px;
    }

    .about-closing p {
        max-width: 650px;
        margin: 0 auto;
        color: #fff;
        font-size: 15px;
        line-height: 1.8;
    }

    @media (max-width: 576px) {
        .about-header {
            padding: 115px 18px 55px;
        }

        .about-header .hotel-logo {
            width: 105px;
            height: 105px;
        }

        .about-header h1 {
            font-size: 30px;
        }

        .about-header p {
            font-size: 14px;
        }

        .about-section {
            padding: 50px 0 60px;
        }

        .about-heading h2 {
            font-size: 25px;
        }

        .about-card {
            padding: 30px 23px;
        }

        .about-closing {
            padding: 35px 20px;
        }
    }
</style>
@endsection

@section('content')

<!-- HEADER -->
<section class="about-header">
    <div class="container">

        <img
            src="{{ asset('assets/images/logo-hotel.png') }}"
            alt="Logo HOTEL CAKRAWALA"
            class="hotel-logo"
        >

        <h1>Tentang Kami</h1>

        <p>
            Mengenal lebih dekat HOTEL CAKRAWALA
            tempat menginap dengan berbagai fasilitas
            untuk mendukung kenyamanan Anda
        </p>

    </div>
</section>

<!-- PROFIL HOTEL -->
<section class="about-section">
    <div class="container">

        <div class="about-heading">
            <h2>Profil Hotel</h2>
            <div class="about-line"></div>
        </div>

        <div class="row g-4">

            <div class="col-lg-6">
                <div class="about-card">
                    <h3>Selamat Datang di HOTEL CAKRAWALA</h3>

                    <p>
                        HOTEL CAKRAWALA merupakan tempat menginap
                        yang menyediakan pilihan kamar dengan
                        berbagai tipe dan kapasitas

                        Kami menyediakan beragam fasilitas untuk
                        menunjang kebutuhan tamu, mulai dari
                        layanan resepsionis, restoran, area parkir,
                        hingga fasilitas pendukung lainnya

                        Kami ingin memberikan pengalaman menginap
                        yang nyaman dan menyenangkan bagi setiap tamu
                    </p>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="about-card">
                    <h3>Kenyamanan dan Pelayanan</h3>

                    <p>
                        Kenyamanan tamu menjadi salah satu hal
                        yang kami perhatikan dalam memberikan
                        layanan penginapan

                        Dengan dukungan fasilitas hotel dan
                        pelayanan yang tersedia, HOTEL CAKRAWALA
                        berupaya memenuhi kebutuhan tamu selama
                        berada di lingkungan hotel
                    </p>
                </div>
            </div>

        </div>

        <!-- KOMITMEN -->
        <div class="about-heading mt-5">
            <h2>Komitmen Kami</h2>
            <div class="about-line"></div>
        </div>

        <div class="row g-4">

            <div class="col-lg-4 col-md-6">
                <div class="about-feature">
                    <div class="feature-number">01</div>
                    <h5>Kenyamanan</h5>
                    <p>
                        Menyediakan kamar dan fasilitas
                        untuk mendukung kenyamanan tamu
                    </p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="about-feature">
                    <div class="feature-number">02</div>
                    <h5>Pelayanan</h5>
                    <p>
                        Mengutamakan pelayanan yang baik
                        dalam memenuhi kebutuhan tamu
                    </p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="about-feature">
                    <div class="feature-number">03</div>
                    <h5>Fasilitas</h5>
                    <p>
                        Menghadirkan berbagai fasilitas
                        untuk menunjang pengalaman menginap
                    </p>
                </div>
            </div>

        </div>

        <!-- PENUTUP -->
        <div class="about-closing">
            <h3>HOTEL CAKRAWALA</h3>

            <p>
                Terima kasih telah menjadikan HOTEL CAKRAWALA
                sebagai pilihan tempat menginap Anda
            </p>
        </div>

    </div>
</section>

@endsection
