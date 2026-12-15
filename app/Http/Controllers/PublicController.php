<?php

namespace App\Http\Controllers;

use App\Models\Room;

class PublicController extends Controller
{
    public function rooms()
    {
        $rooms = Room::with('hotel')
            ->latest()
            ->paginate(9);

        return view('public.rooms', compact('rooms'));
    }

    public function detail($id)
    {
        $room = Room::with('hotel')->findOrFail($id);

        return view('public.detail', compact('room'));
    }
    
    public function facilities()
    {
    $facilities = [
        [
            'nama' => 'Resepsionis dan Keamanan 24 Jam',
            'deskripsi' => 'Layanan resepsionis dan keamanan yang siap melayani selama 24 jam.'
        ],
        [
            'nama' => 'Area Lobi',
            'deskripsi' => 'Area lobi yang nyaman untuk menyambut dan menerima tamu.'
        ],
        [
            'nama' => 'Restoran dan Layanan Sarapan',
            'deskripsi' => 'Menyediakan restoran dan layanan sarapan bagi para tamu.'
        ],
        [
            'nama' => 'Room Service',
            'deskripsi' => 'Layanan pemesanan makanan dan minuman langsung ke kamar.'
        ],
        [
            'nama' => 'Housekeeping',
            'deskripsi' => 'Layanan kebersihan dan perawatan kamar setiap hari.'
        ],
        [
            'nama' => 'Area Parkir Kendaraan',
            'deskripsi' => 'Area parkir untuk kendaraan para tamu hotel.'
        ],
        [
            'nama' => 'Lift',
            'deskripsi' => 'Fasilitas lift untuk memudahkan akses antar lantai.'
        ],
        [
            'nama' => 'Kolam Renang',
            'deskripsi' => 'Fasilitas kolam renang untuk bersantai dan menikmati waktu luang.'
        ],
        [
            'nama' => 'Ruang Rapat',
            'deskripsi' => 'Ruang untuk mendukung kegiatan rapat dan pertemuan.'
        ],
    ];

    return view('public.facilities', compact('facilities'));
    }
}