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

        // Pastikan folder public/rooms tersedia
        $folder = public_path('rooms');

        File::ensureDirectoryExists($folder);

        // Simpan gambar langsung ke public/rooms
        $file = $request->file('gambar');

        $filename = Str::uuid() . '.' . strtolower(
            $file->getClientOriginalExtension()
        );

        $file->move($folder, $filename);

        $validated['id_hotel'] = $hotel->id;
        $validated['gambar'] = 'rooms/' . $filename;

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

            // Pastikan folder public/rooms tersedia
            $folder = public_path('rooms');

            File::ensureDirectoryExists($folder);

            // Simpan gambar baru
            $file = $request->file('gambar');

            $filename = Str::uuid() . '.' . strtolower(
                $file->getClientOriginalExtension()
            );

            $file->move($folder, $filename);

            // Hapus gambar lama jika ada
            $this->deleteRoomImage($room->gambar);

            // Simpan lokasi gambar baru
            $validated['gambar'] = 'rooms/' . $filename;
        }

        $room->update($validated);

        return redirect()->route('admin.rooms.index')
            ->with('success', 'Data kamar berhasil diperbarui.');
    }

    // Menghapus data kamar
    public function destroy(Room $room)
    {
        // Hapus file gambar dari public/rooms
        $this->deleteRoomImage($room->gambar);

        $room->delete();

        return redirect()->route('admin.rooms.index')
            ->with('success', 'Data kamar berhasil dihapus.');
    }

    // Menghapus file gambar kamar
    private function deleteRoomImage(?string $imagePath): void
    {
        if (!$imagePath) {
            return;
        }

        // Hanya izinkan penghapusan file di dalam folder rooms
        $filename = basename($imagePath);

        if (
            !str_starts_with($imagePath, 'rooms/') ||
            $filename !== substr($imagePath, strlen('rooms/'))
        ) {
            return;
        }

        $fullPath = public_path('rooms/' . $filename);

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
