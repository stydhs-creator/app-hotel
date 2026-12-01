<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;

class DashboardController extends Controller
{
    public function index()
    {
        $totalKamar     = Room::count();
        $kamarTersedia  = Room::where('status', 'tersedia')->count();
        $kamarTerisi    = Room::where('status', 'terisi')->count();
        $reservasiAktif = Booking::whereIn('status', ['dipesan', 'checkin'])->count();
        $recentBookings = Booking::with('guest')->latest()->take(6)->get();

        return view('dashboard', compact(
            'totalKamar',
            'kamarTersedia',
            'kamarTerisi',
            'reservasiAktif',
            'recentBookings'
        ));
    }
}