<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Guest;
use App\Models\Room;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::with(['guest', 'bookingItems.room'])->latest()->get();
        return view('bookings.index', compact('bookings'));
    }

    public function create()
    {
        $guests = Guest::orderBy('nama')->get();
        $availableRooms = Room::with('roomType')
            ->where('status', 'tersedia')
            ->orderBy('nomor_kamar')
            ->get();

        return view('bookings.create', compact('guests', 'availableRooms'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'guest_id'         => 'required|exists:guests,id',
            'tanggal_checkin'  => 'required|date',
            'tanggal_checkout' => 'required|date|after:tanggal_checkin',
            'status'           => 'required|in:dipesan,checkin',
            'room_ids'         => 'required|array|min:1',
            'room_ids.*'       => 'exists:rooms,id',
        ]);

        DB::transaction(function () use ($request) {
            $malam = Carbon::parse($request->tanggal_checkin)
                ->diffInDays(Carbon::parse($request->tanggal_checkout));

            $rooms = Room::with('roomType')->whereIn('id', $request->room_ids)->get();
            $totalHarga = $rooms->sum(fn ($room) => $room->roomType->harga_per_malam * $malam);

            $nextNumber = (Booking::max('id') ?? 0) + 1;
            $kodeBooking = 'HTL-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

            $booking = Booking::create([
                'kode_booking'     => $kodeBooking,
                'guest_id'         => $request->guest_id,
                'user_id'          => auth()->id(),
                'tanggal_checkin'  => $request->tanggal_checkin,
                'tanggal_checkout' => $request->tanggal_checkout,
                'total_harga'      => $totalHarga,
                'status'           => $request->status,
            ]);

            foreach ($rooms as $room) {
                $booking->bookingItems()->create([
                    'room_id'     => $room->id,
                    'harga_malam' => $room->roomType->harga_per_malam,
                ]);

                if ($request->status === 'checkin') {
                    $room->update(['status' => 'terisi']);
                }
            }
        });

        return redirect()->route('bookings.index')->with('success', 'Reservasi berhasil dibuat.');
    }

    public function show(Booking $booking)
    {
        $booking->load(['guest', 'user', 'bookingItems.room.roomType']);
        return view('bookings.show', compact('booking'));
    }

    public function checkin(Booking $booking)
    {
        DB::transaction(function () use ($booking) {
            $booking->update(['status' => 'checkin']);
            foreach ($booking->bookingItems as $item) {
                $item->room->update(['status' => 'terisi']);
            }
        });

        return back()->with('success', 'Tamu berhasil Check-In.');
    }

    public function checkout(Booking $booking)
    {
        DB::transaction(function () use ($booking) {
            $booking->update([
                'status'                  => 'checkout',
                'tanggal_checkout_aktual' => now()->toDateString(),
            ]);

            foreach ($booking->bookingItems as $item) {
                $item->room->update(['status' => 'tersedia']);
            }
        });

        return back()->with('success', 'Tamu berhasil Check-Out dan kamar kembali tersedia.');
    }

    public function cancel(Booking $booking)
    {
        DB::transaction(function () use ($booking) {
            $booking->update(['status' => 'batal']);
            foreach ($booking->bookingItems as $item) {
                $item->room->update(['status' => 'tersedia']);
            }
        });

        return back()->with('success', 'Reservasi telah dibatalkan.');
    }
}