<?php

namespace Database\Seeders;

use App\Models\Guest;
use Illuminate\Database\Seeder;

class GuestSeeder extends Seeder
{
    public function run(): void
    {
        $faker = fake('id_ID');

        for ($i = 1; $i <= 15; $i++) {
            Guest::create([
                'nik'           => $faker->unique()->numerify('3578############'),
                'nama'          => $faker->name(),
                'email'         => $faker->unique()->safeEmail(),
                'nomor_telepon' => $faker->phoneNumber(),
                'alamat'        => $faker->address(),
            ]);
        }
    }
}