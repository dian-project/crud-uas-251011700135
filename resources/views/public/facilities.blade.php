@extends('layouts.public')

@section('content')

<section class="facility-header">
    <div class="container">
        <img src="{{ asset('assets/images/logo-hotel.png') }}"
             alt="Logo HOTEL CAKRAWALA"
             class="hotel-logo">

        <h1>Fasilitas Hotel</h1>
        <p>
            Nikmati berbagai fasilitas HOTEL CAKRAWALA yang disediakan
            untuk memberikan kenyamanan selama Anda menginap
        </p>
    </div>
</section>

<section class="facility-section">
    <div class="container">
        <div class="row g-4">
            @foreach ($facilities as $index => $facility)
                <div class="col-lg-4 col-md-6">
                    <div class="facility-card">
                        <div class="facility-number">
                            {{ sprintf('%02d', $index + 1) }}
                        </div>

                        <h5>{{ $facility['nama'] }}</h5>
                        <p>{{ $facility['deskripsi'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

@endsection

@section('custom-css')
<style>
    .facility-header {
        padding: 135px 20px 70px;
        text-align: center !important;
        background: linear-gradient(135deg, #ffffff, #f1f4fa);
        border-bottom: 4px solid #f5c400;
    }

    .facility-header .hotel-logo {
        width: 125px;
        height: 125px;
        object-fit: contain;
        margin: 0 auto 18px;
        display: block;
    }

    .facility-header h1 {
        display: block;
        width: 100%;
        color: #172b4d;
        font-size: 43px;
        font-weight: 800;
        margin: 0 auto 18px;
        text-align: center !important;
    }

    .facility-header p {
        display: block;
        width: 100%;
        max-width: 680px;
        margin: 0 auto;
        color: #666;
        font-size: 16px;
        line-height: 1.9;
        text-align: center !important;
    }

    .facility-section {
        padding: 65px 0;
        background: #f5f6fa;
    }

    .facility-card {
        height: 100%;
        padding: 30px;
        background: #fff;
        border-radius: 14px;
        border: 1px solid #e8eaf0;
        box-shadow: 0 5px 18px rgba(0,0,0,0.05);
        transition: 0.3s ease;
    }

    .facility-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.09);
    }

    .facility-number {
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 20px;
        background: #f5c400;
        color: #172b4d;
        font-size: 17px;
        font-weight: 800;
        border-radius: 10px;
    }

    .facility-card h5 {
        color: #172b4d;
        font-size: 19px;
        font-weight: 700;
        margin-bottom: 12px;
    }

    .facility-card p {
        color: #666;
        font-size: 14px;
        line-height: 1.8;
        margin-bottom: 0;
    }

    @media (max-width: 576px) {
        .facility-header {
            padding: 115px 18px 55px;
        }

        .facility-header .hotel-logo {
            width: 105px;
            height: 105px;
        }

        .facility-header h1 {
            font-size: 30px;
        }

        .facility-header p {
            font-size: 14px;
        }

        .facility-section {
            padding: 40px 0;
        }

        .facility-card {
            padding: 24px;
        }
    }
</style>
@endsection