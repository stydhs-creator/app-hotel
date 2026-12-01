<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Room;

class ReportController extends Controller
{
    public function index()
    {
        $totalPendapatan = Booking::whereIn('status', ['checkin', 'checkout'])->sum('total_harga');
        $totalCheckout   = Booking::where('status', 'checkout')->count();

        $totalKamar  = Room::count();
        $kamarTerisi = Room::where('status', 'terisi')->count();
        $okupansi    = $totalKamar > 0 ? round(($kamarTerisi / $totalKamar) * 100, 1) : 0;

        $bookings = Booking::with('guest')->latest()->get();

        return response()->json([
            'status'  => 'success',
            'summary' => [
                'total_pendapatan' => $totalPendapatan,
                'total_checkout'   => $totalCheckout,
                'okupansi_persen'  => $okupansi,
            ],
            'bookings' => $bookings,
        ]);
    }
}