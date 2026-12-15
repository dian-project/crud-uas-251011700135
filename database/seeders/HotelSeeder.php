<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Hotel;

class HotelSeeder extends Seeder
{
    public function run(): void
    {
        Hotel::updateOrCreate(
            ['nama_hotel' => 'HOTEL CAKRAWALA'],
            [
                'alamat' => 'Alamat belum diisi',
                'telepon' => null,
                'email' => null,
                'deskripsi' => 'Selamat datang di HOTEL CAKRAWALA. Nikmati pengalaman menginap yang nyaman bersama kami.',
            ]
        );
    }
}
