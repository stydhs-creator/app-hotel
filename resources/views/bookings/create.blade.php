@extends('layouts.app')

@section('title', 'Buat Reservasi Baru')
@section('topbar_title', 'Reservasi Baru')

@section('content')
<div class="page-header">
    <div>
        <h3 class="page-title">Buat Reservasi Kamar Baru</h3>
        <p class="page-subtitle">Pilih tamu, tentukan jadwal menginap, dan pilih kamar yang tersedia.</p>
    </div>
    <a href="{{ route('bookings.index') }}" class="btn btn-light border">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
</div>

<form action="{{ route('bookings.store') }}" method="POST" id="bookingCreateForm">
    @csrf
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="hotel-card p-3 p-md-4 mb-4">
                <h6 class="fw-bold mb-3 d-flex align-items-center gap-2">
                    <span class="badge rounded-circle bg-primary text-white" style="width:24px;height:24px;display:inline-flex;align-items:center;justify-content:center;">1</span>
                    Informasi Tamu &amp; Jadwal
                </h6>

                <div class="mb-3">
                    <label class="form-label" for="guestSelect">Pilih Tamu</label>
                    <select name="guest_id" id="guestSelect" class="form-select" required>
                        <option value="">-- Pilih Tamu Terdaftar --</option>
                        @foreach($guests as $guest)
                            <option value="{{ $guest->id }}" {{ old('guest_id') == $guest->id ? 'selected' : '' }}>
                                {{ $guest->nama }} (NIK: {{ $guest->nik }})
                            </option>
                        @endforeach
                    </select>
                    <div class="form-text">
                        Tamu belum terdaftar? <a href="{{ route('guests.create') }}" class="fw-semibold text-decoration-none">Registrasi tamu baru di sini</a>.
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label" for="checkinInput">Tanggal Check-In</label>
                        <input type="date" id="checkinInput" name="tanggal_checkin" class="form-control" value="{{ old('tanggal_checkin', date('Y-m-d')) }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="checkoutInput">Tanggal Check-Out</label>
                        <input type="date" id="checkoutInput" name="tanggal_checkout" class="form-control" value="{{ old('tanggal_checkout', date('Y-m-d', strtotime('+1 day'))) }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="statusSelect">Status Awal</label>
                        <select name="status" id="statusSelect" class="form-select" required>
                            <option value="dipesan" {{ old('status') == 'dipesan' ? 'selected' : '' }}>Dipesan (Booking)</option>
                            <option value="checkin" {{ old('status') == 'checkin' ? 'selected' : '' }}>Langsung Check-In</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="hotel-card p-3 p-md-4">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <h6 class="fw-bold mb-0 d-flex align-items-center gap-2">
                        <span class="badge rounded-circle bg-primary text-white" style="width:24px;height:24px;display:inline-flex;align-items:center;justify-content:center;">2</span>
                        Pilih Kamar Tersedia <span class="text-muted fw-normal small">(Bisa pilih lebih dari 1)</span>
                    </h6>

                    @if($availableRooms->isNotEmpty())
                    <div class="input-group input-group-sm" style="max-width: 220px;">
                        <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-search"></i></span>
                        <input type="text" id="roomFilterInput" class="form-control border-start-0" placeholder="Cari nomor / tipe...">
                    </div>
                    @endif
                </div>

                <div class="row g-3" id="availableRoomsGrid">
                    @forelse($availableRooms as $room)
                    <div class="col-sm-6 col-xl-4 room-card-col" data-room-search="{{ strtolower($room->nomor_kamar . ' ' . $room->roomType->nama_tipe . ' lantai ' . $room->lantai) }}">
                        <input class="d-none room-select-checkbox"
                               type="checkbox"
                               name="room_ids[]"
                               value="{{ $room->id }}"
                               id="room_{{ $room->id }}"
                               data-room-number="{{ $room->nomor_kamar }}"
                               data-room-type="{{ $room->roomType->nama_tipe }}"
                               data-price="{{ $room->roomType->harga_per_malam }}"
                               {{ in_array($room->id, old('room_ids', [])) ? 'checked' : '' }}>
                        <label class="room-select-label" for="room_{{ $room->id }}">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div>
                                    <div class="fw-bold text-dark">Kamar {{ $room->nomor_kamar }}</div>
                                    <span class="badge bg-light text-secondary border mt-1">Lantai {{ $room->lantai }}</span>
                                </div>
                                <span class="room-select-check-badge">
                                    <i class="bi bi-check-lg small"></i>
                                </span>
                            </div>
                            <div class="small text-muted mb-1">{{ $room->roomType->nama_tipe }}</div>
                            <div class="fw-bold text-primary">
                                Rp {{ number_format($room->roomType->harga_per_malam, 0, ',', '.') }}
                                <span class="text-muted fw-normal small">/malam</span>
                            </div>
                        </label>
                    </div>
                    @empty
                    <div class="col-12">
                        <div class="empty-state border rounded-3 bg-light">
                            <div class="empty-state-icon"><i class="bi bi-door-closed"></i></div>
                            <div class="fw-semibold text-dark">Tidak ada kamar tersedia</div>
                            <div class="small">Semua kamar saat ini sedang terisi atau dalam masa maintenance.</div>
                        </div>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Sticky Summary Sidebar -->
        <div class="col-lg-4">
            <div class="hotel-card p-3 p-md-4 position-sticky" style="top: 88px;">
                <h6 class="fw-bold mb-3 d-flex align-items-center gap-2">
                    <i class="bi bi-receipt text-primary"></i>
                    Ringkasan Estimasi
                </h6>

                <div class="d-flex justify-content-between align-items-center py-2 border-bottom small">
                    <span class="text-muted">Durasi Menginap</span>
                    <span class="fw-bold text-dark" id="summaryNights">1 Malam</span>
                </div>

                <div class="d-flex justify-content-between align-items-center py-2 border-bottom small">
                    <span class="text-muted">Jumlah Kamar Dipilih</span>
                    <span class="fw-bold text-dark" id="summaryRoomCount">0 Kamar</span>
                </div>

                <div class="py-3 border-bottom">
                    <div class="small text-muted mb-2">Kamar Terpilih:</div>
                    <div id="summaryRoomList" class="d-flex flex-column gap-2 small">
                        <span class="text-muted fst-italic">Belum ada kamar dipilih.</span>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center pt-3 mb-4">
                    <span class="fw-bold text-dark">Estimasi Total</span>
                    <span class="fs-5 fw-bold text-primary" id="summaryTotalPrice">Rp 0</span>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary py-2" {{ $availableRooms->isEmpty() ? 'disabled' : '' }}>
                        <i class="bi bi-check2-circle me-1"></i> Proses Reservasi
                    </button>
                    <a href="{{ route('bookings.index') }}" class="btn btn-light border">Batal</a>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
(function () {
    const checkinInput = document.getElementById('checkinInput');
    const checkoutInput = document.getElementById('checkoutInput');
    const checkboxes = document.querySelectorAll('.room-select-checkbox');
    const summaryNights = document.getElementById('summaryNights');
    const summaryRoomCount = document.getElementById('summaryRoomCount');
    const summaryRoomList = document.getElementById('summaryRoomList');
    const summaryTotalPrice = document.getElementById('summaryTotalPrice');
    const roomFilterInput = document.getElementById('roomFilterInput');
    const roomCols = document.querySelectorAll('.room-card-col');

    function formatRupiah(amount) {
        return 'Rp ' + new Intl.NumberFormat('id-ID').format(amount);
    }

    function getNights() {
        if (!checkinInput.value || !checkoutInput.value) return 0;
        const start = new Date(checkinInput.value + 'T00:00:00');
        const end = new Date(checkoutInput.value + 'T00:00:00');
        const diff = Math.round((end - start) / (1000 * 60 * 60 * 24));
        return diff > 0 ? diff : 0;
    }

    function updateSummary() {
        const nights = getNights();
        summaryNights.textContent = nights > 0 ? nights + ' Malam' : 'Tanggal tidak valid';
        summaryNights.classList.toggle('text-danger', nights <= 0);
        summaryNights.classList.toggle('text-dark', nights > 0);

        const selected = Array.from(checkboxes).filter(cb => cb.checked);
        summaryRoomCount.textContent = selected.length + ' Kamar';

        if (selected.length === 0) {
            summaryRoomList.innerHTML = '<span class="text-muted fst-italic">Belum ada kamar dipilih.</span>';
            summaryTotalPrice.textContent = 'Rp 0';
            return;
        }

        let total = 0;
        let listHtml = '';
        selected.forEach(function (cb) {
            const price = parseInt(cb.dataset.price || '0', 10);
            const subtotal = price * nights;
            total += subtotal;
            listHtml +=
                '<div class="d-flex justify-content-between align-items-center">' +
                    '<span><strong>Kamar ' + cb.dataset.roomNumber + '</strong> <span class="text-muted">(' + cb.dataset.roomType + ')</span></span>' +
                    '<span class="fw-semibold">' + formatRupiah(subtotal) + '</span>' +
                '</div>';
        });

        summaryRoomList.innerHTML = listHtml;
        summaryTotalPrice.textContent = formatRupiah(total);
    }

    checkinInput.addEventListener('change', updateSummary);
    checkoutInput.addEventListener('change', updateSummary);
    checkboxes.forEach(cb => cb.addEventListener('change', updateSummary));

    if (roomFilterInput) {
        roomFilterInput.addEventListener('input', function () {
            const q = roomFilterInput.value.trim().toLowerCase();
            roomCols.forEach(function (col) {
                col.classList.toggle('d-none', q !== '' && !col.dataset.roomSearch.includes(q));
            });
        });
    }

    updateSummary();
})();
</script>
@endpush
