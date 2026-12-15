<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Hotel;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;

class RoomController extends Controller
{
    /**
     * Lokasi penyimpanan seluruh gambar kamar.
     * Folder fisik: public/assets/image/
     */
    private function imageFolder(): string
    {
        return public_path('assets/image');
    }

    // Menampilkan daftar kamar
    public function index()
    {
        $rooms = Room::with('hotel')->latest()->get();

        return view('admin.rooms.index', compact('rooms'));
    }

    // Menampilkan form tambah kamar
    public function create()
    {
        $hotel = Hotel::firstOrFail();

        return view('admin.rooms.create', compact('hotel'));
    }

    // Menyimpan data kamar
    public function store(Request $request)
    {
        $validated = $request->validate([
            'gambar' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'tipe_kamar' => 'required|string|max:100',
            'harga_per_malam' => 'required|numeric|min:0',
            'fasilitas' => 'required|string',
            'status' => 'required|in:Tersedia,Tidak Tersedia',
            'kapasitas_orang' => 'required|integer|min:1',
        ]);

        $hotel = Hotel::firstOrFail();

        File::ensureDirectoryExists($this->imageFolder());

        $file = $request->file('gambar');

        // Nama file tetap menggunakan UUID
        $filename = Str::uuid() . '.' . strtolower(
            $file->getClientOriginalExtension()
        );

        // Simpan gambar ke public/assets/image/
        $file->move($this->imageFolder(), $filename);

        $validated['id_hotel'] = $hotel->id;

        // Database hanya menyimpan nama file
        $validated['gambar'] = $filename;

        Room::create($validated);

        return redirect()->route('admin.rooms.index')
            ->with('success', 'Data kamar berhasil ditambahkan.');
    }

    // Menampilkan form edit kamar
    public function edit(Room $room)
    {
        return view('admin.rooms.edit', compact('room'));
    }

    // Memperbarui data kamar
    public function update(Request $request, Room $room)
    {
        $validated = $request->validate([
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'tipe_kamar' => 'required|string|max:100',
            'harga_per_malam' => 'required|numeric|min:0',
            'fasilitas' => 'required|string',
            'status' => 'required|in:Tersedia,Tidak Tersedia',
            'kapasitas_orang' => 'required|integer|min:1',
        ]);

        if ($request->hasFile('gambar')) {
            File::ensureDirectoryExists($this->imageFolder());

            $file = $request->file('gambar');

            // Buat nama file UUID baru
            $filename = Str::uuid() . '.' . strtolower(
                $file->getClientOriginalExtension()
            );

            // Simpan gambar baru
            $file->move($this->imageFolder(), $filename);

            // Hapus gambar lama dari folder assets/image
            $this->deleteRoomImage($room->gambar);

            // Simpan nama file saja ke database
            $validated['gambar'] = $filename;
        }

        $room->update($validated);

        return redirect()->route('admin.rooms.index')
            ->with('success', 'Data kamar berhasil diperbarui.');
    }

    // Menghapus data kamar
    public function destroy(Room $room)
    {
        // Hapus gambar kamar terlebih dahulu
        $this->deleteRoomImage($room->gambar);

        // Hapus data kamar dari database
        $room->delete();

        return redirect()->route('admin.rooms.index')
            ->with('success', 'Data kamar berhasil dihapus.');
    }

    /**
     * Menghapus file gambar kamar.
     *
     * Mendukung format database lama:
     * rooms/nama-file.jpg
     *
     * Dan format database baru:
     * nama-file.jpg
     *
     * Penghapusan hanya dilakukan di public/assets/image/.
     */
    private function deleteRoomImage(?string $imagePath): void
    {
        if (!$imagePath) {
            return;
        }

        // Ambil nama file saja
        $filename = basename($imagePath);

        // Pastikan nama file aman
        if (
            $filename === '' ||
            $filename === '.' ||
            $filename === '..'
        ) {
            return;
        }

        // Terima hanya nama file atau format lama rooms/nama-file
        $isNewFormat = $imagePath === $filename;
        $isOldFormat = $imagePath === 'rooms/' . $filename;

        if (!$isNewFormat && !$isOldFormat) {
            return;
        }

        // Lokasi file selalu di folder baru
        $fullPath = $this->imageFolder()
            . DIRECTORY_SEPARATOR
            . $filename;

        if (File::exists($fullPath)) {
            File::delete($fullPath);
        }
    }

    // Export laporan data kamar ke PDF
    public function exportPdf()
    {
        $rooms = Room::with('hotel')
            ->orderBy('id', 'asc')
            ->get();

        $pdf = Pdf::loadView('admin.rooms.pdf', compact('rooms'));

        $pdf->setPaper('a4', 'landscape');

        return $pdf->download('laporan-data-kamar.pdf');
    }
}
