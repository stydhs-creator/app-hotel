<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Guest extends Model
{
    use HasFactory;

    protected $fillable = [
        'nik',
        'nama',
        'email',
        'nomor_telepon',
        'alamat',
    ];

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}