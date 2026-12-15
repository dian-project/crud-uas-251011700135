
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Kamar</title>

    <style>
        @page {
            margin: 25px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #222;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .header h2 {
            margin: 0 0 5px;
            font-size: 20px;
        }

        .header p {
            margin: 3px 0;
            font-size: 11px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #555;
            padding: 6px 5px;
            text-align: center;
            vertical-align: middle;
        }

        th {
            background-color: #e9ecef;
            font-weight: bold;
        }

        td.fasilitas {
            text-align: left;
        }

        .gambar {
            width: 85px;
            height: 60px;
            object-fit: cover;
        }

        .footer {
            margin-top: 15px;
            text-align: right;
            font-size: 9px;
        }
    </style>
</head>

<body>

    <div class="header">
        <h2>HOTEL CAKRAWALA</h2>
        <p>LAPORAN DATA KAMAR</p>
        <p>Tanggal Cetak: {{ date('d-m-Y') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>ID Hotel</th>
                <th>Gambar</th>
                <th>Tipe Kamar</th>
                <th>Harga per Malam</th>
                <th>Fasilitas</th>
                <th>Status</th>
                <th>Kapasitas Orang</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($rooms as $room)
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
                                src="{{ $imagePath }}"
                                class="gambar"
                                alt="Gambar Kamar"
                            >
                        @else
                            Tidak ada gambar
                        @endif
                    </td>

                    <td>{{ $room->tipe_kamar }}</td>

                    <td>
                        Rp {{ number_format($room->harga_per_malam, 0, ',', '.') }}
                    </td>

                    <td class="fasilitas">
                        {{ $room->fasilitas }}
                    </td>

                    <td>{{ $room->status }}</td>

                    <td>{{ $room->kapasitas_orang }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8">Belum ada data kamar.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dicetak oleh Administrator HOTEL CAKRAWALA
    </div>

</body>
</html>
