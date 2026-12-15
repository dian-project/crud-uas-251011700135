
@extends('admin.layouts.app')

@section('title', 'Data Kamar')

@section('page-heading', 'Data Kamar Hotel')

@section('styles')
<link rel="stylesheet" href="{{ asset('assets/bootstrap/css/bootstrap.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/datatables/css/dataTables.bootstrap5.min.css') }}">
@endsection

@section('content')

    <!-- JUDUL HALAMAN -->
    <section class="page-title">
        <h1>Data Kamar</h1>
        <p>Kelola informasi dan data kamar HOTEL CAKRAWALA.</p>
    </section>

    @if (session('success'))
        <div class="alert-success-custom">
            {{ session('success') }}
        </div>
    @endif

    <!-- CARD DATA KAMAR -->
    <section class="room-card">

        <div class="room-card-header">

            <div>
                <h2>Manajemen Data Kamar</h2>
            </div>

            <div class="heading-buttons">

                <a href="{{ route('admin.rooms.export.pdf') }}" class="btn-export">
                    Export PDF
                </a>

                <a href="{{ route('admin.rooms.create') }}" class="btn-add">
                    + Tambah Kamar
                </a>

            </div>

        </div>

        <div class="table-card">
            <div class="table-responsive">

                <table id="roomTable" class="table">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>ID Hotel</th>
                            <th>Gambar</th>
                            <th>Tipe Kamar</th>
                            <th>Harga per Malam</th>
                            <th>Fasilitas</th>
                            <th>Status</th>
                            <th>Kapasitas</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($rooms as $room)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $room->id_hotel }}</td>

                                <td>
                                    @php
                                        $imageName = $room->gambar
                                            ? basename($room->gambar)
                                            : null;

                                        $imagePath = $imageName
                                            ? public_path('assets/image/' . $imageName)
                                            : null;
                                    @endphp

                                    @if ($imagePath && file_exists($imagePath))
                                        <img
                                            src="{{ asset('assets/image/' . $imageName) }}"
                                            alt="Gambar {{ $room->tipe_kamar }}"
                                            class="room-image"
                                        >
                                    @else
                                        -
                                    @endif
                                </td>

                                <td>{{ $room->tipe_kamar }}</td>

                                <td>
                                    Rp {{ number_format($room->harga_per_malam, 0, ',', '.') }}
                                </td>

                                <td>{{ $room->fasilitas }}</td>

                                <td>
                                    @if ($room->status === 'Tersedia')
                                        <span class="status">Tersedia</span>
                                    @else
                                        <span class="status status-unavailable">
                                            Tidak Tersedia
                                        </span>
                                    @endif
                                </td>

                                <td>{{ $room->kapasitas_orang }} Orang</td>

                                <td>
                                    <div class="action-buttons">

                                        <a
                                            href="{{ route('admin.rooms.edit', $room->id) }}"
                                            class="btn-edit"
                                        >
                                            Edit
                                        </a>

                                        <form
                                            action="{{ route('admin.rooms.destroy', $room->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus kamar ini?')"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn-delete">
                                                Hapus
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>

                </table>

            </div>
        </div>

    </section>

@endsection

@section('custom-css')
<style>
    .page-title {
        margin-bottom: 25px;
    }

    .page-title h1 {
        font-size: 25px;
        font-weight: 700;
        color: #222;
        margin-bottom: 8px;
    }

    .page-title p {
        font-size: 13px;
        color: #777;
        margin: 0;
    }

    .room-card {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        padding: 22px;
        box-shadow: 0 2px 8px rgba(0,0,0,.03);
    }

    .room-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 22px;
        padding-bottom: 18px;
        border-bottom: 1px solid #eee;
    }

    .room-card-header h2 {
        font-size: 17px;
        color: #222;
        font-weight: 700;
        margin-bottom: 7px;
    }

    .room-card-header p {
        color: #888;
        font-size: 12px;
        margin: 0;
    }

    .heading-buttons {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .btn-add,
    .btn-export {
        display: inline-block;
        color: white;
        text-decoration: none;
        padding: 10px 16px;
        border-radius: 4px;
        font-size: 13px;
        white-space: nowrap;
        transition: .2s;
    }

    .btn-add {
        background: #3498db;
    }

    .btn-add:hover {
        background: #2980b9;
        color: white;
    }

    .btn-export {
        background: #dc3545;
    }

    .btn-export:hover {
        background: #bb2d3b;
        color: white;
    }

    .alert-success-custom {
        background: #d1fae5;
        color: #166534;
        padding: 13px 16px;
        border-radius: 5px;
        margin-bottom: 18px;
    }

    .table-card {
        width: 100%;
    }

    #roomTable {
        width: 100% !important;
        border-collapse: collapse !important;
        font-size: 13px;
    }

    #roomTable thead th {
        background: white !important;
        color: #333 !important;
        font-weight: 600 !important;
        padding: 13px 10px !important;
        border: 1px solid #dee2e6 !important;
        white-space: nowrap;
    }

    #roomTable tbody td {
        background: white !important;
        color: #333 !important;
        padding: 13px 10px !important;
        border: 1px solid #dee2e6 !important;
        vertical-align: middle !important;
    }

    #roomTable tbody tr:hover td {
        background: #fafafa !important;
    }

    .room-image {
        width: 85px;
        height: 60px;
        object-fit: cover;
        border-radius: 4px;
    }

    .status {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 4px;
        background: #d1fae5;
        color: #166534;
        font-size: 12px;
        white-space: nowrap;
    }

    .status-unavailable {
        background: #fee2e2;
        color: #991b1b;
    }

    .action-buttons {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .action-buttons form {
        margin: 0;
    }

    .btn-edit {
        background: #20b486;
        color: white;
        border: none;
        border-radius: 3px;
        padding: 7px 12px;
        font-size: 12px;
        text-decoration: none;
    }

    .btn-delete {
        background: #e85d65;
        color: white;
        border: none;
        border-radius: 3px;
        padding: 7px 12px;
        font-size: 12px;
        cursor: pointer;
    }

    .btn-edit:hover,
    .btn-delete:hover {
        color: white;
        opacity: .85;
    }

    .dt-container .dt-layout-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin: 12px 0;
    }

    .dt-container .dt-layout-cell {
        min-width: 0;
    }

    .dt-container .dt-length,
    .dt-container .dt-search {
        font-size: 13px;
        color: #333;
    }

    .dt-container .dt-length select {
        width: auto;
        min-width: 55px;
        display: inline-block;
        padding: 5px 8px;
        margin: 0 5px;
        border: 1px solid #ced4da;
        border-radius: 3px;
        background-color: white;
    }

    .dt-container .dt-search input {
        width: 185px;
        padding: 6px 9px;
        margin-left: 5px;
        border: 1px solid #ced4da;
        border-radius: 3px;
        outline: none;
    }

    .dt-container .dt-search input:focus {
        border-color: #86b7fe;
    }

    .dt-container .dt-info {
        font-size: 12px;
        color: #555;
        padding-top: 10px;
    }

    .dt-container .dt-paging {
        display: flex;
        justify-content: flex-end;
        gap: 0;
    }

    .dt-container .dt-paging .dt-paging-button {
        padding: 4px 9px !important;
        margin: 0 !important;
        border: 1px solid transparent !important;
        border-radius: 3px !important;
        background: white !important;
        color: #555 !important;
        font-size: 11px !important;
        line-height: 1.3 !important;
    }

    .dt-container .dt-paging .dt-paging-button.current {
        background: #526de5 !important;
        color: white !important;
        border-color: #526de5 !important;
    }

    .dt-container .dt-paging .dt-paging-button:hover:not(.disabled) {
        background: #e9ecef !important;
        color: #333 !important;
        border-color: #dee2e6 !important;
    }

    .dt-container .dt-paging .dt-paging-button.disabled {
        color: #aaa !important;
        cursor: not-allowed;
    }

    @media (max-width: 768px) {
        .room-card {
            padding: 15px;
        }

        .room-card-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .heading-buttons {
            width: 100%;
            flex-wrap: wrap;
        }

        .dt-container .dt-layout-row {
            flex-direction: column;
            align-items: flex-start;
        }

        .dt-container .dt-layout-cell {
            width: 100%;
        }

        .dt-container .dt-search {
            text-align: left;
        }

        .dt-container .dt-search input {
            width: 150px;
        }

        .dt-container .dt-paging {
            justify-content: flex-start;
        }
    }
</style>
@endsection

@section('scripts')

<script src="{{ asset('assets/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('assets/datatables/js/dataTables.min.js') }}"></script>
<script src="{{ asset('assets/datatables/js/dataTables.bootstrap5.min.js') }}"></script>

<script>
    $(document).ready(function () {
        $('#roomTable').DataTable({
            pageLength: 10,
            lengthMenu: [10, 25, 50, 100],
            pagingType: "simple_numbers",

            language: {
                search: "Search:",
                lengthMenu: "Show _MENU_ entries",
                info: "Showing _START_ to _END_ of _TOTAL_ entries",
                infoEmpty: "Showing 0 to 0 of 0 entries",
                infoFiltered: "(filtered from _MAX_ total entries)",
                zeroRecords: "No matching records found",
                emptyTable: "No data available in table",

                paginate: {
                    previous: "Previous",
                    next: "Next"
                }
            }
        });
    });
</script>

@endsection
