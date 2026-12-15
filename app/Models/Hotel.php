<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Hotel extends Model
{
    protected $fillable = [
        'nama_hotel',
        'alamat',
        'telepon',
        'email',
        'deskripsi',
    ];

    public function rooms(): HasMany
    {
        return $this->hasMany(Room::class, 'id_hotel');
    }
}
