<?php

namespace Database\Seeders;

use App\Models\RoomType;
use Illuminate\Database\Seeder;

class RoomTypeSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            [
                'nama_tipe'       => 'Standard Room',
                'harga_per_malam' => 350000,
                'kapasitas'       => 2,
                'fasilitas'       => 'AC, TV LED 32", Wi-Fi, Kamar Mandi Dalam, Air Panas',
            ],
            [
                'nama_tipe'       => 'Deluxe Room',
                'harga_per_malam' => 550000,
                'kapasitas'       => 2,
                'fasilitas'       => 'AC, Smart TV 43", Wi-Fi, Mini Kulkas, Pembuat Kopi/Teh, Balkon',
            ],
            [
                'nama_tipe'       => 'Family Suite',
                'harga_per_malam' => 950000,
                'kapasitas'       => 4,
                'fasilitas'       => '2 Kamar Tidur, Ruang Keluarga, Smart TV 50", Wi-Fi, Bathtub, Sarapan 4 Orang',
            ],
            [
                'nama_tipe'       => 'Executive Suite',
                'harga_per_malam' => 1500000,
                'kapasitas'       => 2,
                'fasilitas'       => 'King Bed, Ruang Tamu Pribadi, Smart TV 55", Bathtub, Akses Lounge, Sarapan',
            ],
        ];

        foreach ($types as $type) {
            RoomType::create($type);
        }
    }
}