@extends('layouts.app')

@section('title', 'Daftar Reservasi')
@section('topbar_title', 'Manajemen Reservasi')

@section('content')
<div class="page-header">
    <div>
        <h3 class="page-title">Daftar Reservasi Kamar</h3>
        <p class="page-subtitle">Pantau status pemesanan, check-in tamu, dan riwayat check-out.</p>
    </div>
    <a href="{{ route('bookings.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Reservasi Baru
    </a>
</div>

<div class="hotel-card">
    <div class="hotel-card-header">
        <div class="filter-pills" id="bookingStatusFilters">
            <button type="button" class="filter-pill-btn active" data-status="all">Semua ({{ $bookings->count() }})</button>
            <button type="button" class="filter-pill-btn" data-status="dipesan">Dipesan ({{ $bookings->where('status', 'dipesan')->count() }})</button>
            <button type="button" class="filter-pill-btn" data-status="checkin">Check-In ({{ $bookings->where('status', 'checkin')->count() }})</button>
            <button type="button" class="filter-pill-btn" data-status="checkout">Check-Out ({{ $bookings->where('status', 'checkout')->count() }})</button>
            <button type="button" class="filter-pill-btn" data-status="batal">Batal ({{ $bookings->where('status', 'batal')->count() }})</button>
        </div>

        <div class="input-group input-group-sm" style="max-width: 280px;">
            <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-search"></i></span>
            <input type="text" id="bookingSearchInput" class="form-control border-start-0" placeholder="Cari kode, tamu, atau kamar...">
        </div>
    </div>

    <div class="table-responsive">
        <table class="table hotel-table align-middle" id="bookingsTable">
            <thead>
                <tr>
                    <th>Kode Booking</th>
                    <th>Nama Tamu</th>
                    <th>Kamar</th>
                    <th>Jadwal Menginap</th>
                    <th>Total Biaya</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bookings as $booking)
                @php
                    $statusClass = match($booking->status) {
                        'dipesan' => 'status-dipesan',
                        'checkin' => 'status-checkin',
                        'checkout' => 'status-checkout',
                        'batal' => 'status-batal',
                        default => 'status-batal',
                    };
                    $nights = max(1, \Carbon\Carbon::parse($booking->tanggal_checkin)->diffInDays(\Carbon\Carbon::parse($booking->tanggal_checkout)));
                    $roomNumbers = $booking->bookingItems->map(fn ($item) => $item->room->nomor_kamar)->implode(' ');
                    $guestInitials = collect(explode(' ', trim($booking->guest->nama ?? '')))
                        ->filter()->take(2)
                        ->map(fn ($p) => strtoupper(substr($p, 0, 1)))
                        ->implode('') ?: 'T';
                @endphp
                <tr class="booking-row"
                    data-status="{{ $booking->status }}"
                    data-search="{{ strtolower($booking->kode_booking . ' ' . $booking->guest->nama . ' ' . $roomNumbers) }}">
                    <td>
                        <span class="font-mono-code fw-bold text-dark">{{ $booking->kode_booking }}</span>
                    </td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <span class="avatar-initials">{{ $guestInitials }}</span>
                            <div>
                                <div class="fw-semibold">{{ $booking->guest->nama }}</div>
                                <div class="small text-muted">{{ $booking->guest->nomor_telepon ?? '' }}</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex flex-wrap gap-1">
                            @foreach($booking->bookingItems as $item)
                                <span class="room-chip">
                                    <i class="bi bi-door-closed text-primary"></i> {{ $item->room->nomor_kamar }}
                                </span>
                            @endforeach
                        </div>
                    </td>
                    <td>
                        <div class="fw-semibold small">
                            {{ \Carbon\Carbon::parse($booking->tanggal_checkin)->format('d M Y') }}
                            <i class="bi bi-arrow-right mx-1 text-muted"></i>
                            {{ \Carbon\Carbon::parse($booking->tanggal_checkout)->format('d M Y') }}
                        </div>
                        <div class="small text-muted">{{ $nights }} malam</div>
                    </td>
                    <td class="fw-bold text-dark">Rp {{ number_format($booking->total_harga, 0, ',', '.') }}</td>
                    <td>
                        <span class="status-pill {{ $statusClass }}">{{ $booking->status }}</span>
                    </td>
                    <td class="text-end">
                        <a href="{{ route('bookings.show', $booking->id) }}" class="btn btn-sm btn-light border">
                            <i class="bi bi-eye me-1"></i> Detail
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7">
                        <div class="empty-state">
                            <div class="empty-state-icon"><i class="bi bi-calendar2-x"></i></div>
                            <div class="fw-semibold text-dark">Belum ada transaksi reservasi</div>
                            <div class="small mb-3">Mulai buat reservasi kamar baru untuk tamu hotel.</div>
                            <a href="{{ route('bookings.create') }}" class="btn btn-sm btn-primary">
                                <i class="bi bi-plus-lg me-1"></i> Buat Reservasi
                            </a>
                        </div>
                    </td>
                </tr>
                @endforelse
                <tr id="noBookingFilterMatch" class="d-none">
                    <td colspan="7">
                        <div class="empty-state">
                            <div class="empty-state-icon"><i class="bi bi-search"></i></div>
                            <div class="fw-semibold text-dark">Tidak ada reservasi yang cocok</div>
                            <div class="small">Coba ubah kata kunci pencarian atau filter status.</div>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    const filterButtons = document.querySelectorAll('#bookingStatusFilters .filter-pill-btn');
    const searchInput = document.getElementById('bookingSearchInput');
    const rows = document.querySelectorAll('#bookingsTable .booking-row');
    const noMatchRow = document.getElementById('noBookingFilterMatch');
    let activeStatus = 'all';

    function applyFilter() {
        const keyword = (searchInput ? searchInput.value : '').trim().toLowerCase();
        let visibleCount = 0;

        rows.forEach(function (row) {
            const matchStatus = activeStatus === 'all' || row.dataset.status === activeStatus;
            const matchKeyword = !keyword || row.dataset.search.includes(keyword);
            const show = matchStatus && matchKeyword;
            row.classList.toggle('d-none', !show);
            if (show) visibleCount++;
        });

        if (noMatchRow && rows.length > 0) {
            noMatchRow.classList.toggle('d-none', visibleCount > 0);
        }
    }

    filterButtons.forEach(function (btn) {
        btn.addEventListener('click', function () {
            filterButtons.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            activeStatus = btn.dataset.status;
            applyFilter();
        });
    });

    if (searchInput) {
        searchInput.addEventListener('input', applyFilter);
    }
})();
</script>
@endpush
