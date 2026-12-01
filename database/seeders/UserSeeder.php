<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name'     => 'Manajer Hotel',
            'email'    => 'admin@hotel.test',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        User::create([
            'name'     => 'Resepsionis Pagi',
            'email'    => 'petugas@hotel.test',
            'password' => Hash::make('password'),
            'role'     => 'petugas',
        ]);

        User::create([
            'name'     => 'Resepsionis Malam',
            'email'    => 'petugas2@hotel.test',
            'password' => Hash::make('password'),
            'role'     => 'petugas',
        ]);
    }
}