
@extends('layouts.public')

@section('title', 'Kontak Kami - HOTEL CAKRAWALA')

@section('custom-css')
<style>
   .contact-header {
    padding: 135px 20px 70px;
    text-align: center !important;
    background: linear-gradient(135deg, #ffffff, #f1f4fa);
    border-bottom: 4px solid #f5c400;
    }

    .contact-header .hotel-logo {
        width: 125px;
        height: 125px;
        object-fit: contain;
        margin: 0 auto 18px;
        display: block;
    }

    .contact-header h1 {
    display: block;
    width: 100%;
    color: #172b4d;
    font-size: 43px;
    font-weight: 800;
    margin: 0 auto 18px;
    text-align: center !important;
    }

    .contact-header p {
    display: block;
    width: 100%;
    max-width: 680px;
    margin: 0 auto;
    color: #666;
    font-size: 16px;
    line-height: 1.9;
    text-align: center !important;
    }

    .contact-section {
        padding: 75px 0 90px;
        background: #f5f6fa;
    }

    .contact-heading {
        text-align: center;
        margin-bottom: 45px;
    }

    .contact-heading h2 {
        color: #172b4d;
        font-size: 30px;
        font-weight: 800;
        margin-bottom: 12px;
    }

    .contact-heading p {
        color: #777;
        font-size: 15px;
    }

    .contact-line {
        width: 65px;
        height: 4px;
        margin: 18px auto 0;
        background: #f5c400;
        border-radius: 10px;
    }

    .contact-card {
        height: 100%;
        min-height: 260px;
        padding: 35px 22px;
        background: #fff;
        border: 1px solid #e9eaf0;
        border-radius: 16px;
        text-align: center;
        box-shadow: 0 4px 15px rgba(23, 43, 77, .04);
        transition: .3s ease;
    }

    .contact-card:hover {
        transform: translateY(-7px);
        border-color: #f5c400;
        box-shadow: 0 12px 25px rgba(23, 43, 77, .09);
    }

    .contact-icon {
        width: 68px;
        height: 68px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 22px;
        background: #172b4d;
        color: #f5c400;
        border: 4px solid #fff1a8;
        border-radius: 50%;
    }

    .contact-icon svg {
        width: 29px;
        height: 29px;
        stroke: currentColor;
        fill: none;
        stroke-width: 1.8;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    .contact-card h5 {
        color: #172b4d;
        font-size: 17px;
        font-weight: 800;
        margin-bottom: 12px;
    }

    .contact-card p {
        color: #777;
        font-size: 14px;
        line-height: 1.8;
        margin-bottom: 0;
        overflow-wrap: anywhere;
    }

    .contact-link {
        display: inline-block;
        margin-top: 14px;
        padding: 9px 20px;
        background: #172b4d;
        color: #fff;
        text-decoration: none;
        border-radius: 7px;
        font-size: 13px;
        font-weight: 700;
        transition: .3s;
    }

    .contact-link:hover {
        background: #f5c400;
        color: #172b4d;
    }

    .contact-banner {
        margin-top: 55px;
        padding: 45px 25px;
        background: #172b4d;
        border-radius: 16px;
        text-align: center;
    }

    .contact-banner h3 {
        color: #f5c400;
        font-size: 26px;
        font-weight: 800;
        margin-bottom: 14px;
    }

    .contact-banner p {
        color: #fff;
        font-size: 15px;
        line-height: 1.8;
        margin-bottom: 22px;
    }

    .btn-whatsapp {
        display: inline-block;
        padding: 12px 28px;
        background: #f5c400;
        color: #172b4d;
        border-radius: 8px;
        font-weight: 800;
        text-decoration: none;
        transition: .3s;
    }

    .btn-whatsapp:hover {
        background: #fff;
        color: #172b4d;
        transform: translateY(-2px);
    }

    @media (max-width: 576px) {
        .contact-header {
            padding: 115px 18px 55px;
        }

        .contact-header .hotel-logo {
            width: 105px;
            height: 105px;
        }

        .contact-header h1 {
            font-size: 30px;
        }

        .contact-header p {
            font-size: 14px;
        }

        .contact-section {
            padding: 50px 0 60px;
        }

        .contact-heading h2 {
            font-size: 25px;
        }

        .contact-card {
            min-height: auto;
            padding: 30px 22px;
        }

        .contact-banner {
            padding: 35px 20px;
        }
    }
</style>
@endsection

@section('content')

<!-- HEADER -->
<section class="contact-header">
    <div class="container">

        <img
            src="{{ asset('assets/images/logo-hotel.png') }}"
            alt="Logo HOTEL CAKRAWALA"
            class="hotel-logo"
        >

        <h1>Hubungi Kami</h1>

        <p>
            Kami siap membantu Anda mendapatkan informasi
            mengenai kamar, fasilitas, dan layanan
            HOTEL CAKRAWALA
        </p>

    </div>
</section>

<!-- INFORMASI KONTAK -->
<section class="contact-section">
    <div class="container">

        <div class="contact-heading">
            <h2>Informasi Kontak</h2>

            <p>
                Silakan hubungi kami melalui informasi berikut!
            </p>

            <div class="contact-line"></div>
        </div>

        <div class="row g-4 justify-content-center">

            <!-- ALAMAT -->
            <div class="col-lg-3 col-md-6">
                <div class="contact-card">

                    <div class="contact-icon">
                        <svg viewBox="0 0 24 24">
                            <path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/>
                            <circle cx="12" cy="10" r="2.5"/>
                        </svg>
                    </div>

                    <h5>Alamat Hotel</h5>
                    <p>JL. Raya Tangerang - Jakarta BSD Serpong</p>

                </div>
            </div>

            <!-- TELEPON -->
            <div class="col-lg-3 col-md-6">
                <div class="contact-card">

                    <div class="contact-icon">
                        <svg viewBox="0 0 24 24">
                            <path d="M22 16.9v3a2 2 0 0 1-2.2 2A19.8 19.8 0 0 1 3.1 5.2 2 2 0 0 1 5.1 3h3a2 2 0 0 1 2 1.7l.5 3a2 2 0 0 1-.6 1.8l-1.5 1.5a16 16 0 0 0 4.5 4.5l1.5-1.5a2 2 0 0 1 1.8-.6l3 .5a2 2 0 0 1 1.7 2Z"/>
                        </svg>
                    </div>

                    <h5>Telepon / WhatsApp</h5>
                    <p>082117170080</p>

                    <a href="https://wa.me/6282117170080"
                       target="_blank"
                       rel="noopener"
                       class="contact-link">
                        Hubungi WhatsApp
                    </a>

                </div>
            </div>

            <!-- EMAIL -->
            <div class="col-lg-3 col-md-6">
                <div class="contact-card">

                    <div class="contact-icon">
                        <svg viewBox="0 0 24 24">
                            <rect x="3" y="5" width="18" height="14" rx="2"/>
                            <path d="m3 7 9 6 9-6"/>
                        </svg>
                    </div>

                    <h5>Email</h5>
                    <p>cakrawala@gmail.com</p>

                    <a href="mailto:cakrawala@gmail.com"
                       class="contact-link">
                        Kirim Email
                    </a>

                </div>
            </div>

            <!-- WEBSITE -->
            <div class="col-lg-3 col-md-6">
                <div class="contact-card">

                    <div class="contact-icon">
                        <svg viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="9"/>
                            <path d="M3 12h18"/>
                            <path d="M12 3a15 15 0 0 1 0 18"/>
                            <path d="M12 3a15 15 0 0 0 0 18"/>
                        </svg>
                    </div>

                    <h5>Website</h5>
                    <p>cakrawala.com</p>

                    <a href="https://cakrawala.com"
                       target="_blank"
                       rel="noopener"
                       class="contact-link">
                        Kunjungi Website
                    </a>

                </div>
            </div>

        </div>

        <!-- HUBUNGI KAMI -->
        <div class="contact-banner">

            <h3>Butuh Informasi Lebih Lanjut?</h3>

            <p>
                Jangan ragu untuk menghubungi tim HOTEL CAKRAWALA
            </p>

            <a href="https://wa.me/6282117170080"
               target="_blank"
               rel="noopener"
               class="btn-whatsapp">
                Hubungi Kami Melalui WhatsApp
            </a>

        </div>

    </div>
</section>

@endsection
