
@extends('layouts.public')

@section('title', 'Daftar Kamar - HOTEL CAKRAWALA')

@section('custom-css')
<style>
    /* HEADER */
    .page-header {
        padding: 135px 20px 70px;
        text-align: center !important;
        background: linear-gradient(135deg, #ffffff, #f1f4fa);
        border-bottom: 4px solid #f5c400;
    }

    .page-header .hotel-logo {
        width: 125px;
        height: 125px;
        object-fit: contain;
        margin: 0 auto 18px;
        display: block;
    }

    .page-header h1 {
        display: block;
        width: 100%;
        color: #172b4d;
        font-size: 43px;
        font-weight: 800;
        margin: 0 auto 18px;
        text-align: center !important;
    }

    .page-header p {
        display: block;
        width: 100%;
        max-width: 680px;
        margin: 0 auto;
        color: #666;
        font-size: 16px;
        line-height: 1.9;
        text-align: center !important;
    }

    /* DAFTAR KAMAR */
    .room-section {
        padding: 55px 0;
        background: #f5f6fa;
    }

    .room-card {
        height: 100%;
        background: #fff;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 3px 15px rgba(0,0,0,0.08);
        transition: 0.3s;
    }

    .room-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 7px 20px rgba(0,0,0,0.12);
    }

    .room-image {
        width: 100%;
        height: 220px;
        object-fit: cover;
        background: #f1f1f1;
    }

    .room-body {
        padding: 22px;
    }

    .room-title {
        color: #172b4d;
        font-size: 21px;
        font-weight: bold;
        margin-bottom: 12px;
    }

    .room-info {
        color: #666;
        font-size: 14px;
        line-height: 1.8;
    }

    .room-price {
        color: #b38d00;
        font-size: 20px;
        font-weight: bold;
        margin: 15px 0;
    }

    .room-status {
        display: inline-block;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: bold;
    }

    .status-available {
        background: #d1e7dd;
        color: #0f5132;
    }

    .status-unavailable {
        background: #f8d7da;
        color: #842029;
    }

    /* TOMBOL DETAIL */
    .btn-detail {
        display: block;
        width: 100%;
        padding: 11px;
        background: #172b4d;
        color: #fff;
        text-align: center;
        text-decoration: none;
        border-radius: 5px;
        font-size: 14px;
        font-weight: bold;
        transition: 0.3s;
    }

    .btn-detail:hover {
        background: #f5c400;
        color: #172b4d;
    }

    /* KOSONG */
    .empty-room {
        padding: 50px 20px;
        background: #fff;
        border-radius: 10px;
        text-align: center;
        color: #777;
    }

    /* PAGINATION */
    .pagination {
        justify-content: center;
        margin-top: 35px;
    }

    .page-link {
        color: #172b4d;
    }

    .active > .page-link {
        background: #172b4d;
        border-color: #172b4d;
    }

    @media (max-width: 576px) {
        .page-header {
            padding: 115px 18px 55px;
        }

        .page-header .hotel-logo {
            width: 105px;
            height: 105px;
        }

        .page-header h1 {
            font-size: 30px;
        }

        .page-header p {
            font-size: 14px;
        }

        .room-image {
            height: 200px;
        }
    }
</style>
@endsection

@section('content')

    {{-- HEADER --}}
    <section class="page-header">
        <div class="container">

            <img src="{{ asset('assets/images/logo-hotel.png') }}"
                 alt="Logo HOTEL CAKRAWALA"
                 class="hotel-logo">

            <h1>Daftar Kamar</h1>

            <p>
                Temukan kamar yang sesuai dengan kebutuhan Anda
            </p>

        </div>
    </section>

    {{-- DAFTAR KAMAR --}}
    <section class="room-section">
        <div class="container">

            @if($rooms->count() > 0)

                <div class="row g-4">

                    @foreach($rooms as $room)

                        <div class="col-md-6 col-lg-4">

                            <div class="room-card">

                                {{-- GAMBAR --}}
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
                                        class="room-image">
                                @else
                                    <div class="room-image d-flex align-items-center justify-content-center">
                                        <span class="text-muted">
                                            Gambar tidak tersedia
                                        </span>
                                    </div>
                                @endif

                                {{-- INFORMASI --}}
                                <div class="room-body">

                                    <h3 class="room-title">
                                        {{ $room->tipe_kamar }}
                                    </h3>

                                    <div class="room-info">

                                        <div>
                                            <strong>Kapasitas:</strong>
                                            {{ $room->kapasitas_orang }} Orang
                                        </div>

                                        <div>
                                            <strong>Fasilitas:</strong>
                                            {{ $room->fasilitas }}
                                        </div>

                                        <div class="mt-2">
                                            <span class="room-status {{ $room->status == 'Tersedia' ? 'status-available' : 'status-unavailable' }}">
                                                {{ $room->status }}
                                            </span>
                                        </div>

                                    </div>

                                    <div class="room-price">
                                        Rp {{ number_format($room->harga_per_malam, 0, ',', '.') }}
                                        <small class="text-muted fs-6">/ malam</small>
                                    </div>

                                    {{-- TOMBOL DETAIL --}}
                                    <a href="{{ route('public.rooms.detail', $room->id) }}"
                                       class="btn-detail">
                                        Lihat Detail
                                    </a>

                                </div>
                            </div>

                        </div>

                    @endforeach

                </div>

                {{-- PAGINATION --}}
                <div class="mt-4">
                    {{ $rooms->links('pagination::bootstrap-5') }}
                </div>

            @else

                <div class="empty-room">
                    <h4>Belum Ada Kamar</h4>
                    <p class="mb-0">
                        Saat ini belum ada data kamar yang tersedia.
                    </p>
                </div>

            @endif

        </div>
    </section>

@endsection
