<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Hotel;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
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

        $validated['id_hotel'] = $hotel->id;
        $validated['gambar'] = $request->file('gambar')
            ->store('rooms', 'public');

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
            if ($room->gambar) {
                Storage::disk('public')->delete($room->gambar);
            }

            $validated['gambar'] = $request->file('gambar')
                ->store('rooms', 'public');
        }

        $room->update($validated);

        return redirect()->route('admin.rooms.index')
            ->with('success', 'Data kamar berhasil diperbarui.');
    }

    // Menghapus data kamar
    public function destroy(Room $room)
    {
        if ($room->gambar) {
            Storage::disk('public')->delete($room->gambar);
        }

        $room->delete();

        return redirect()->route('admin.rooms.index')
            ->with('success', 'Data kamar berhasil dihapus.');
    }

    public function exportPdf()
    {
    $rooms = Room::with('hotel')->orderBy('id', 'asc')->get();

    $pdf = Pdf::loadView('admin.rooms.pdf', compact('rooms'));

    $pdf->setPaper('a4', 'landscape');

    return $pdf->download('laporan-data-kamar.pdf');
    }
}
