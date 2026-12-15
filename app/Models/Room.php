<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Room extends Model
{
    protected $fillable = [
        'id_hotel',
        'gambar',
        'tipe_kamar',
        'harga_per_malam',
        'fasilitas',
        'status',
        'kapasitas_orang',
    ];

    public function hotel(): BelongsTo
    {
        return $this->belongsTo(Hotel::class, 'id_hotel');
    }
}
