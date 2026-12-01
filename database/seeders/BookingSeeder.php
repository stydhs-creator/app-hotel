<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Guest;
use App\Models\Room;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class BookingSeeder extends Seeder
{
    public function run(): void
    {
        $guestIds = Guest::pluck('id')->toArray();
        $petugasIds = User::where('role', 'petugas')->pluck('id')->toArray();

        // 1. Buat 7 riwayat reservasi yang sudah check-out (masa lalu)
        for ($i = 1; $i <= 7; $i++) {
            $malam = rand(1, 3);
            $checkin = Carbon::now()->subDays(rand(5, 20));
            $checkout = (clone $checkin)->addDays($malam);

            $rooms = Room::with('roomType')->inRandomOrder()->take(rand(1, 2))->get();
            $totalHarga = $rooms->sum(fn ($room) => $room->roomType->harga_per_malam * $malam);

            $booking = Booking::create([
                'kode_booking'            => 'HTL-' . str_pad($i, 4, '0', STR_PAD_LEFT),
                'guest_id'                => $guestIds[array_rand($guestIds)],
                'user_id'                 => $petugasIds[array_rand($petugasIds)],
                'tanggal_checkin'         => $checkin->toDateString(),
                'tanggal_checkout'        => $checkout->toDateString(),
                'tanggal_checkout_aktual' => $checkout->toDateString(),
                'total_harga'             => $totalHarga,
                'status'                  => 'checkout',
            ]);

            foreach ($rooms as $room) {
                $booking->bookingItems()->create([
                    'room_id'     => $room->id,
                    'harga_malam' => $room->roomType->harga_per_malam,
                ]);
            }
        }

        // 2. Buat 5 reservasi aktif berstatus check-in & ubah status kamar menjadi 'terisi'
        for ($i = 8; $i <= 12; $i++) {
            $malam = rand(2, 4);
            $checkin = Carbon::now()->subDays(1);
            $checkout = (clone $checkin)->addDays($malam);

            $rooms = Room::with('roomType')
                ->where('status', 'tersedia')
                ->inRandomOrder()
                ->take(rand(1, 2))
                ->get();

            if ($rooms->isEmpty()) {
                break;
            }

            $totalHarga = $rooms->sum(fn ($room) => $room->roomType->harga_per_malam * $malam);

            $booking = Booking::create([
                'kode_booking'            => 'HTL-' . str_pad($i, 4, '0', STR_PAD_LEFT),
                'guest_id'                => $guestIds[array_rand($guestIds)],
                'user_id'                 => $petugasIds[array_rand($petugasIds)],
                'tanggal_checkin'         => $checkin->toDateString(),
                'tanggal_checkout'        => $checkout->toDateString(),
                'tanggal_checkout_aktual' => null,
                'total_harga'             => $totalHarga,
                'status'                  => 'checkin',
            ]);

            foreach ($rooms as $room) {
                $booking->bookingItems()->create([
                    'room_id'     => $room->id,
                    'harga_malam' => $room->roomType->harga_per_malam,
                ]);

                $room->update(['status' => 'terisi']);
            }
        }
    }
}