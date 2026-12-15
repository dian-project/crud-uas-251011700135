
@extends('admin.layouts.app')

@section('title', 'Tambah Kamar')

@section('page-heading', 'Tambah Kamar Hotel')

@section('content')

<div class="form-container">

    <div class="form-card">

        <h1>Tambah Data Kamar</h1>
        <p class="subtitle">Masukkan informasi kamar hotel yang ingin ditambahkan.</p>

        <form
            action="{{ route('admin.rooms.store') }}"
            method="POST"
            enctype="multipart/form-data"
        >
            @csrf

            <div class="form-group">
                <label>Nama Hotel</label>
                <input type="text" value="{{ $hotel->nama_hotel }}" readonly>
                <small>ID Hotel: {{ $hotel->id }}</small>
            </div>

            <div class="form-group">
                <label for="gambar">Gambar Kamar</label>
                <input
                    type="file"
                    name="gambar"
                    id="gambar"
                    accept="image/*"
                    required
                >
                @error('gambar')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="tipe_kamar">Tipe Kamar</label>
                <input
                    type="text"
                    name="tipe_kamar"
                    id="tipe_kamar"
                    value="{{ old('tipe_kamar') }}"
                    required
                >
                @error('tipe_kamar')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="harga_per_malam">Harga per Malam (Rp)</label>
                <input
                    type="number"
                    name="harga_per_malam"
                    id="harga_per_malam"
                    value="{{ old('harga_per_malam') }}"
                    min="0"
                    required
                >
                @error('harga_per_malam')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="fasilitas">Fasilitas Kamar</label>
                <textarea
                    name="fasilitas"
                    id="fasilitas"
                    required
                >{{ old('fasilitas') }}</textarea>
                @error('fasilitas')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="status">Status Kamar</label>
                <select name="status" id="status" required>
                    <option value="">-- Pilih Status --</option>
                    <option value="Tersedia" {{ old('status') == 'Tersedia' ? 'selected' : '' }}>
                        Tersedia
                    </option>
                    <option value="Tidak Tersedia" {{ old('status') == 'Tidak Tersedia' ? 'selected' : '' }}>
                        Tidak Tersedia
                    </option>
                </select>
                @error('status')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="kapasitas_orang">Kapasitas Orang</label>
                <input
                    type="number"
                    name="kapasitas_orang"
                    id="kapasitas_orang"
                    value="{{ old('kapasitas_orang') }}"
                    min="1"
                    required
                >
                @error('kapasitas_orang')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="buttons">
                <button type="submit" class="btn-save">
                    Simpan Kamar
                </button>

                <a href="{{ route('admin.rooms.index') }}" class="btn-back">
                    Kembali
                </a>
            </div>

        </form>

    </div>

</div>

@endsection

@section('custom-css')
<style>
.form-container {
    max-width: 850px;
    margin: 0 auto;
}

.form-card {
    background: white;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 3px 12px rgba(0,0,0,.05);
}

.form-card h1 {
    color: #172554;
    font-size: 24px;
    margin-bottom: 8px;
}

.subtitle {
    color: #64748b;
    font-size: 14px;
    margin-bottom: 25px;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    font-weight: bold;
    font-size: 14px;
    margin-bottom: 8px;
}

.form-group input,
.form-group textarea,
.form-group select {
    width: 100%;
    padding: 12px;
    border: 1px solid #cbd5e1;
    border-radius: 6px;
    font-size: 14px;
    background: white;
}

.form-group input:focus,
.form-group textarea:focus,
.form-group select:focus {
    outline: none;
    border-color: #86b7fe;
}

.form-group input[readonly] {
    background: #f1f5f9;
}

.form-group textarea {
    min-height: 110px;
    resize: vertical;
}

.form-group small {
    display: block;
    margin-top: 7px;
    color: #64748b;
}

.error {
    color: #dc2626;
    font-size: 13px;
    margin-top: 6px;
}

.buttons {
    display: flex;
    gap: 10px;
    margin-top: 25px;
}

.btn-save,
.btn-back {
    display: inline-block;
    padding: 12px 20px;
    border: none;
    border-radius: 6px;
    text-decoration: none;
    cursor: pointer;
    font-size: 14px;
}

.btn-save {
    background: #2563eb;
    color: white;
}

.btn-save:hover {
    background: #1d4ed8;
}

.btn-back {
    background: #64748b;
    color: white;
}

.btn-back:hover {
    background: #475569;
}

@media (max-width: 600px) {
    .form-card {
        padding: 20px;
    }

    .buttons {
        flex-wrap: wrap;
    }
}
</style>
@endsection
