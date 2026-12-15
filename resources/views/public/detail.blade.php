
@extends('layouts.public')

@section('title', 'Detail Kamar - HOTEL CAKRAWALA')

@section('custom-css')
<style>
    /* ================= DETAIL SECTION ================= */

    .detail-section {
        padding: 65px 20px 70px;
        background: #f5f6fa;
        min-height: 65vh;
    }

    .detail-card {
        max-width: 1100px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: 45% 55%;
        background: #fff;
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 5px 25px rgba(23, 43, 77, 0.09);
    }

    /* ================= FOTO KAMAR ================= */

    .detail-image-wrapper {
        min-height: 450px;
        background: #e9edf3;
    }

    .detail-image {
        display: block;
        width: 100%;
        height: 100%;
        min-height: 450px;
        object-fit: cover;
    }

    .image-placeholder {
        min-height: 450px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #777;
        font-size: 14px;
        text-align: center;
        padding: 20px;
    }

    /* ================= INFORMASI KAMAR ================= */

    .detail-content {
        padding: 40px;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .hotel-label {
        color: #b38d00;
        font-size: 12px;
        font-weight: bold;
        letter-spacing: 1.5px;
        text-transform: uppercase;
        margin-bottom: 12px;
    }

    .detail-title {
        color: #172b4d;
        font-size: 32px;
        font-weight: 800;
        margin-bottom: 18px;
    }

    /* ================= STATUS KAMAR ================= */

    .room-status {
        display: inline-block;
        width: fit-content;
        padding: 7px 15px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: bold;
        margin-bottom: 25px;
    }

    .status-available {
        background: #d1e7dd;
        color: #0f5132;
    }

    .status-unavailable {
        background: #f8d7da;
        color: #842029;
    }

    /* ================= HARGA ================= */

    .price-box {
        background: #f5f6fa;
        border-left: 4px solid #f5c400;
        padding: 18px 20px;
        margin-bottom: 22px;
        border-radius: 5px;
    }

    .price-label {
        color: #777;
        font-size: 13px;
        margin-bottom: 7px;
    }

    .detail-price {
        color: #172b4d;
        font-size: 27px;
        font-weight: bold;
    }

    .detail-price small {
        font-size: 13px;
        font-weight: normal;
        color: #777;
    }

    /* ================= INFORMASI TAMBAHAN ================= */

    .info-item {
        padding: 15px 0;
        border-bottom: 1px solid #eee;
    }

    .info-item:last-child {
        border-bottom: none;
    }

    .info-label {
        color: #777;
        font-size: 13px;
        margin-bottom: 6px;
    }

    .info-value {
        color: #172b4d;
        font-size: 15px;
        font-weight: 600;
        line-height: 1.8;
    }

    /* ================= TOMBOL KEMBALI ================= */

    .btn-back {
        display: inline-block;
        margin-top: 25px;
        padding: 13px 24px;
        background: #172b4d;
        color: #fff;
        text-decoration: none;
        text-align: center;
        border-radius: 6px;
        font-size: 14px;
        font-weight: bold;
        transition: 0.3s;
    }

    .btn-back:hover {
        background: #f5c400;
        color: #172b4d;
    }

    /* ================= TABLET ================= */

    @media (max-width: 991px) {
        .detail-card {
            grid-template-columns: 42% 58%;
        }

        .detail-content {
            padding: 28px;
        }
    }

    /* ================= MOBILE ================= */

    @media (max-width: 768px) {
        .detail-section {
            padding: 35px 15px 45px;
        }

        .detail-card {
            grid-template-columns: 1fr;
        }

        .detail-image-wrapper,
        .detail-image,
        .image-placeholder {
            height: 300px;
            min-height: 300px;
        }

        .detail-content {
            padding: 28px;
        }

        .detail-title {
            font-size: 27px;
        }
    }

    @media (max-width: 576px) {
        .detail-section {
            padding: 25px 12px 40px;
        }

        .detail-image-wrapper,
        .detail-image,
        .image-placeholder {
            height: 240px;
            min-height: 240px;
        }

        .detail-content {
            padding: 23px;
        }

        .detail-title {
            font-size: 24px;
        }

        .detail-price {
            font-size: 23px;
        }

        .btn-back {
            width: 100%;
        }
    }
</style>
@endsection

@section('content')

    {{-- ================= DETAIL KAMAR ================= --}}

    <section class="detail-section">
        <div class="container">

            <div class="detail-card">

                {{-- FOTO KAMAR --}}

                <div class="detail-image-wrapper">

                    @php
                        $imageName = $room->gambar
                            ? basename($room->gambar)
                            : null;

                        $imagePath = $imageName
                            ? public_path('assets/image/' . $imageName)
                            : null;
                    @endphp

                    @if($imagePath && file_exists($imagePath))

                        <img
                            src="{{ asset('assets/image/' . $imageName) }}"
                            alt="{{ $room->tipe_kamar }}"
                            class="detail-image">

                    @else

                        <div class="image-placeholder">
                            Gambar kamar tidak tersedia
                        </div>

                    @endif

                </div>

                {{-- INFORMASI KAMAR --}}

                <div class="detail-content">

                    <div class="hotel-label">
                        HOTEL CAKRAWALA
                    </div>

                    <h2 class="detail-title">
                        {{ $room->tipe_kamar }}
                    </h2>

                    {{-- STATUS KAMAR --}}

                    <span class="room-status {{ $room->status == 'Tersedia' ? 'status-available' : 'status-unavailable' }}">
                        {{ $room->status }}
                    </span>

                    {{-- HARGA KAMAR --}}

                    <div class="price-box">

                        <div class="price-label">
                            Harga Menginap
                        </div>

                        <div class="detail-price">
                            Rp {{ number_format($room->harga_per_malam, 0, ',', '.') }}
                            <small>/ malam</small>
                        </div>

                    </div>

                    {{-- KAPASITAS KAMAR --}}

                    <div class="info-item">

                        <div class="info-label">
                            Kapasitas Kamar
                        </div>

                        <div class="info-value">
                            {{ $room->kapasitas_orang }} Orang
                        </div>

                    </div>

                    {{-- FASILITAS KAMAR --}}

                    <div class="info-item">

                        <div class="info-label">
                            Fasilitas Kamar
                        </div>

                        <div class="info-value">
                            {{ $room->fasilitas }}
                        </div>

                    </div>

                    {{-- TOMBOL KEMBALI --}}

                    <a href="{{ route('public.rooms') }}" class="btn-back">
                        Kembali
                    </a>

                </div>

            </div>

        </div>
    </section>

@endsection
