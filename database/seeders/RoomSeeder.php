<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoomSeeder extends Seeder
{
    public function run(): void
    {
        $rooms = [
            [
                'id' => 2,
                'id_hotel' => 1,
                'gambar' => 'rooms/wW7EsE04ogxzRuotW71TEW7Y3gIup7ynmpiUaKpp.jpg',
                'tipe_kamar' => 'VIP Room',
                'harga_per_malam' => 400000,
                'fasilitas' => 'AC, TV, WiFi, Kulkas',
                'status' => 'Tersedia',
                'kapasitas_orang' => 2,
                'created_at' => '2026-12-14 12:35:28',
                'updated_at' => '2026-12-14 17:09:27',
            ],
            [
                'id' => 3,
                'id_hotel' => 1,
                'gambar' => 'rooms/fcANKpiO12hqFbGiwrjBQlb9cedbc82dnQkNXsVN.jpg',
                'tipe_kamar' => 'Economy Room',
                'harga_per_malam' => 200000,
                'fasilitas' => 'AC, TV, Wi-Fi',
                'status' => 'Tersedia',
                'kapasitas_orang' => 2,
                'created_at' => '2026-12-14 17:05:11',
                'updated_at' => '2026-12-14 17:05:11',
            ],
            [
                'id' => 4,
                'id_hotel' => 1,
                'gambar' => 'rooms/L09wliyYQ2gwyTqtzAOhjKtKw51scbO3iSxS8WQ7.jpg',
                'tipe_kamar' => 'Standard Room',
                'harga_per_malam' => 250000,
                'fasilitas' => 'AC, TV, Wi-Fi',
                'status' => 'Tersedia',
                'kapasitas_orang' => 2,
                'created_at' => '2026-12-14 17:06:37',
                'updated_at' => '2026-12-14 17:06:37',
            ],
            [
                'id' => 5,
                'id_hotel' => 1,
                'gambar' => 'rooms/k6V0aow66sKn1IJ7brAh4LtBYWhMa743X2EFVYEd.jpg',
                'tipe_kamar' => 'Family Room',
                'harga_per_malam' => 650000,
                'fasilitas' => 'AC, TV, Wi-Fi, Kulkas, Sofa, PS 4,',
                'status' => 'Tersedia',
                'kapasitas_orang' => 4,
                'created_at' => '2026-12-14 17:08:38',
                'updated_at' => '2026-12-14 17:09:08',
            ],
            [
                'id' => 6,
                'id_hotel' => 1,
                'gambar' => 'rooms/gbEOz9Dtq5SgKoQvOe78yr5xf5wK3wjzfrE983Fp.jpg',
                'tipe_kamar' => 'Suite Room',
                'harga_per_malam' => 900000,
                'fasilitas' => 'AC, TV, Wi-Fi, Kulkas',
                'status' => 'Tersedia',
                'kapasitas_orang' => 4,
                'created_at' => '2026-12-14 17:11:15',
                'updated_at' => '2026-12-14 17:11:27',
            ],
            [
                'id' => 7,
                'id_hotel' => 1,
                'gambar' => 'rooms/JMKWcRWP7LvFlzPvnOLUec5yIWRbuD6CsRR5GvCc.jpg',
                'tipe_kamar' => 'Deluxe Room',
                'harga_per_malam' => 500000,
                'fasilitas' => 'AC, Smart TV, Wi-Fi, tempat tidur king, kamar mandi pribadi, meja kerja, lemari pakaian, perlengkapan mandi',
                'status' => 'Tersedia',
                'kapasitas_orang' => 2,
                'created_at' => '2026-12-14 17:12:51',
                'updated_at' => '2026-12-14 17:12:51',
            ],
            [
                'id' => 8,
                'id_hotel' => 1,
                'gambar' => 'rooms/VuvRfFNYKFEAl2WSSFqbsMVwXmelGj77OPU4Cthm.jpg',
                'tipe_kamar' => 'Executive Room',
                'harga_per_malam' => 550000,
                'fasilitas' => 'AC, Smart TV, Wi-Fi, tempat tidur king, kamar mandi pribadi, sofa santai, meja kerja, minibar',
                'status' => 'Tidak Tersedia',
                'kapasitas_orang' => 2,
                'created_at' => '2026-12-14 17:14:29',
                'updated_at' => '2026-12-14 17:22:27',
            ],
            [
                'id' => 9,
                'id_hotel' => 1,
                'gambar' => 'rooms/7vJXksXHE1vDO4cWFlchti7Y3nEFFYxOzaJ2D7KY.jpg',
                'tipe_kamar' => 'President Suite',
                'harga_per_malam' => 1000000,
                'fasilitas' => 'AC, Smart TV, Wi-Fi, kamar tidur utama, ruang tamu, sofa premium, minibar, bathtub, meja kerja, lemari pakaian',
                'status' => 'Tidak Tersedia',
                'kapasitas_orang' => 2,
                'created_at' => '2026-12-14 17:15:46',
                'updated_at' => '2026-12-14 17:21:57',
            ],
            [
                'id' => 10,
                'id_hotel' => 1,
                'gambar' => 'rooms/CMX33p9vCdQTdiCQDjCmPimHFp2CHhrcOosOJkzU.jpg',
                'tipe_kamar' => 'Superior Room',
                'harga_per_malam' => 350000,
                'fasilitas' => 'AC, TV LED, Wi-Fi, tempat tidur queen, kamar mandi dalam, meja kerja, lemari pakaian',
                'status' => 'Tersedia',
                'kapasitas_orang' => 2,
                'created_at' => '2026-12-14 17:16:33',
                'updated_at' => '2026-12-14 17:16:33',
            ],
            [
                'id' => 11,
                'id_hotel' => 1,
                'gambar' => 'rooms/WmVWoryr44ECzcKefHgC2WOxcySkuLobORCYLa62.jpg',
                'tipe_kamar' => 'Junior Suite',
                'harga_per_malam' => 750000,
                'fasilitas' => 'AC, Smart TV, Wi-Fi, tempat tidur king, ruang duduk, sofa, kamar mandi pribadi, minibar',
                'status' => 'Tersedia',
                'kapasitas_orang' => 2,
                'created_at' => '2026-12-14 17:17:30',
                'updated_at' => '2026-12-14 17:17:41',
            ],
            [
                'id' => 12,
                'id_hotel' => 1,
                'gambar' => 'rooms/YZVEOuoDhIubzYXVI1mONug8XKoYMWUa8Rs3fzAG.jpg',
                'tipe_kamar' => 'Grand Deluxe Room',
                'harga_per_malam' => 600000,
                'fasilitas' => 'AC, Smart TV, Wi-Fi, tempat tidur king, kamar mandi pribadi, meja kerja, sofa santai, lemari pakaian, minibar, perlengkapan mandi.',
                'status' => 'Tersedia',
                'kapasitas_orang' => 2,
                'created_at' => '2026-12-14 17:21:15',
                'updated_at' => '2026-12-14 17:21:15',
            ],
            [
                'id' => 13,
                'id_hotel' => 1,
                'gambar' => 'rooms/jajkHoYM1pUolGMBXY7jkQ6AZPXTK0lDJE0e1cip.jpg',
                'tipe_kamar' => 'Premium Deluxe Room',
                'harga_per_malam' => 700000,
                'fasilitas' => 'AC, Smart TV, Wi-Fi, tempat tidur king size, kamar mandi pribadi, bathtub, sofa santai, meja kerja, lemari pakaian, minibar, perlengkapan mandi.',
                'status' => 'Tersedia',
                'kapasitas_orang' => 2,
                'created_at' => '2026-12-15 12:22:32',
                'updated_at' => '2026-12-15 12:22:32',
            ],
        ];

        foreach ($rooms as $room) {
            DB::table('rooms')->updateOrInsert(
                ['id' => $room['id']],
                $room
            );
        }
    }
}
