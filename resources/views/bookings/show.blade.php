@extends('layouts.app')

@section('title', 'Detail Reservasi ' . $booking->kode_booking)
@section('topbar_title', 'Detail Reservasi')

@section('content')
@php
    $statusClass = match($booking->status) {
        'dipesan' => 'status-dipesan',
        'checkin' => 'status-checkin',
        'checkout' => 'status-checkout',
        'batal' => 'status-batal',
        default => 'status-batal',
    };
    $nights = max(1, \Carbon\Carbon::parse($booking->tanggal_checkin)->diffInDays(\Carbon\Carbon::parse($booking->tanggal_checkout)));
    $guestInitials = collect(explode(' ', trim($booking->guest->nama ?? '')))
        ->filter()->take(2)
        ->map(fn ($p) => strtoupper(substr($p, 0, 1)))
        ->implode('') ?: 'T';
@endphp

<div class="page-header">
    <div>
        <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
            <h3 class="page-title font-mono-code">{{ $booking->kode_booking }}</h3>
            <span class="status-pill {{ $statusClass }}">{{ $booking->status }}</span>
        </div>
        <p class="page-subtitle">Dicatat oleh {{ $booking->user->name }} &bull; Durasi {{ $nights }} malam</p>
    </div>
    <a href="{{ route('bookings.index') }}" class="btn btn-light border">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar
    </a>
</div>

<!-- Status Timeline -->
<div class="hotel-card p-3 p-md-4 mb-4">
    <div class="booking-stepper flex-column flex-md-row">
        <div class="stepper-item {{ in_array($booking->status, ['checkin', 'checkout']) ? 'is-done' : ($booking->status === 'dipesan' ? 'is-active' : 'is-cancelled') }} w-100">
            <div class="stepper-dot">
                <i class="bi {{ $booking->status === 'batal' ? 'bi-x-lg' : 'bi-bookmark-check' }}"></i>
            </div>
            <div>
                <div class="fw-bold small">1. Dipesan</div>
                <div class="small opacity-75">Reservasi tercatat</div>
            </div>
        </div>

        <div class="stepper-item {{ $booking->status === 'checkout' ? 'is-done' : ($booking->status === 'checkin' ? 'is-active' : '') }} w-100">
            <div class="stepper-dot">
                <i class="bi bi-key"></i>
            </div>
            <div>
                <div class="fw-bold small">2. Check-In</div>
                <div class="small opacity-75">Tamu menempati kamar</div>
            </div>
        </div>

        <div class="stepper-item {{ $booking->status === 'checkout' ? 'is-done' : '' }} w-100">
            <div class="stepper-dot">
                <i class="bi bi-check-all"></i>
            </div>
            <div>
                <div class="fw-bold small">3. Check-Out</div>
                <div class="small opacity-75">
                    {{ $booking->tanggal_checkout_aktual ? \Carbon\Carbon::parse($booking->tanggal_checkout_aktual)->format('d M Y') : 'Menunggu selesai' }}
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Left Column: Guest & Schedule -->
    <div class="col-lg-5">
        <div class="hotel-card h-100">
            <div class="hotel-card-header">
                <h6 class="hotel-card-title">
                    <i class="bi bi-person-vcard text-primary"></i>
                    Informasi Tamu &amp; Jadwal
                </h6>
            </div>
            <div class="p-3 p-md-4">
                <div class="d-flex align-items-center gap-3 p-3 rounded-3 bg-light border mb-4">
                    <div class="avatar-initials" style="width:46px;height:46px;font-size:1rem;">{{ $guestInitials }}</div>
                    <div>
                        <div class="fw-bold text-dark">{{ $booking->guest->nama }}</div>
                        <div class="small text-muted font-mono-code">NIK: {{ $booking->guest->nik }}</div>
                    </div>
                </div>

                <div class="d-flex flex-column gap-3 small">
                    <div class="d-flex justify-content-between border-bottom pb-2">
                        <span class="text-muted">No. Telepon</span>
                        <span class="fw-semibold text-dark">{{ $booking->guest->nomor_telepon }}</span>
                    </div>
                    <div class="d-flex justify-content-between border-bottom pb-2">
                        <span class="text-muted">Petugas Input</span>
                        <span class="fw-semibold text-dark">{{ $booking->user->name }}</span>
                    </div>
                    <div class="d-flex justify-content-between border-bottom pb-2">
                        <span class="text-muted">Rencana Check-In</span>
                        <span class="fw-semibold text-dark">{{ \Carbon\Carbon::parse($booking->tanggal_checkin)->format('d M Y') }}</span>
                    </div>
                    <div class="d-flex justify-content-between border-bottom pb-2">
                        <span class="text-muted">Rencana Check-Out</span>
                        <span class="fw-semibold text-dark">{{ \Carbon\Carbon::parse($booking->tanggal_checkout)->format('d M Y') }}</span>
                    </div>
                    <div class="d-flex justify-content-between border-bottom pb-2">
                        <span class="text-muted">Check-Out Aktual</span>
                        <span class="fw-semibold text-dark">
                            {{ $booking->tanggal_checkout_aktual ? \Carbon\Carbon::parse($booking->tanggal_checkout_aktual)->format('d M Y') : '-' }}
                        </span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Status Saat Ini</span>
                        <span class="status-pill {{ $statusClass }}">{{ $booking->status }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Column: Room Breakdown & Actions -->
    <div class="col-lg-7">
        <div class="hotel-card h-100 d-flex flex-column">
            <div class="hotel-card-header">
                <h6 class="hotel-card-title">
                    <i class="bi bi-receipt-cutoff text-primary"></i>
                    Rincian Kamar &amp; Pembayaran
                </h6>
                <span class="badge bg-light text-dark border">{{ $booking->bookingItems->count() }} Kamar &times; {{ $nights }} Malam</span>
            </div>

            <div class="table-responsive">
                <table class="table hotel-table align-middle">
                    <thead>
                        <tr>
                            <th>No. Kamar</th>
                            <th>Tipe Kamar</th>
                            <th class="text-end">Harga / Malam</th>
                            <th class="text-end">Subtotal ({{ $nights }} Mlm)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($booking->bookingItems as $item)
                        <tr>
                            <td>
                                <span class="room-chip">
                                    <i class="bi bi-door-closed text-primary"></i> {{ $item->room->nomor_kamar }}
                                </span>
                            </td>
                            <td class="fw-semibold">{{ $item->room->roomType->nama_tipe }}</td>
                            <td class="text-end">Rp {{ number_format($item->harga_malam, 0, ',', '.') }}</td>
                            <td class="text-end fw-semibold">Rp {{ number_format($item->harga_malam * $nights, 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-3 p-md-4 mt-auto border-top bg-light rounded-bottom">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="fw-bold text-dark">Total Keseluruhan</span>
                    <span class="fs-4 fw-bold text-primary">Rp {{ number_format($booking->total_harga, 0, ',', '.') }}</span>
                </div>

                @if(in_array($booking->status, ['dipesan', 'checkin']))
                <div class="d-flex flex-wrap gap-2 pt-2 border-top">
                    @if($booking->status === 'dipesan')
                        <form action="{{ route('bookings.checkin', $booking->id) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-key me-1"></i> Proses Check-In
                            </button>
                        </form>
                        <form action="{{ route('bookings.cancel', $booking->id) }}" method="POST" onsubmit="return confirm('Batalkan reservasi ini?')">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-outline-danger">
                                <i class="bi bi-x-circle me-1"></i> Batalkan Booking
                            </button>
                        </form>
                    @endif

                    @if($booking->status === 'checkin')
                        <form action="{{ route('bookings.checkout', $booking->id) }}" method="POST" onsubmit="return confirm('Selesaikan proses Check-Out sekarang?')">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-check2-all me-1"></i> Proses Check-Out
                            </button>
                        </form>
                    @endif
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
