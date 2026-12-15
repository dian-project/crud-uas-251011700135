<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();

            $table->foreignId('id_hotel')
                ->constrained('hotels')
                ->cascadeOnDelete();

            $table->string('gambar');
            $table->string('tipe_kamar');
            $table->decimal('harga_per_malam', 12, 2);
            $table->text('fasilitas');
            $table->enum('status', ['Tersedia', 'Tidak Tersedia']);
            $table->unsignedInteger('kapasitas_orang');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};
