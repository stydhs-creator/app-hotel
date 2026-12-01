<?php

namespace Database\Seeders;

use App\Models\Room;
use App\Models\RoomType;
use Illuminate\Database\Seeder;

class RoomSeeder extends Seeder
{
    public function run(): void
    {
        $roomTypes = RoomType::all();

        foreach ($roomTypes as $index => $type) {
            $lantai = $index + 1;

            for ($i = 1; $i <= 4; $i++) {
                Room::create([
                    'room_type_id' => $type->id,
                    'nomor_kamar'  => $lantai . '0' . $i,
                    'lantai'       => $lantai,
                    'status'       => 'tersedia',
                ]);
            }
        }
    }
}