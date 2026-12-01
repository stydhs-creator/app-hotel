<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RoomType extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_tipe',
        'harga_per_malam',
        'kapasitas',
        'fasilitas',
    ];

    public function rooms()
    {
        return $this->hasMany(Room::class);
    }
}