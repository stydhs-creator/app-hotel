@extends('layouts.app')

@section('title', 'Daftar Kamar')
@section('topbar_title', 'Manajemen Kamar')

@section('content')
<div class="page-header">
    <div>
        <h3 class="page-title">Manajemen Kamar</h3>
        <p class="page-subtitle">Daftar seluruh unit kamar hotel beserta status ketersediaan terkini.</p>
    </div>
    @if(auth()->user()->role === 'admin')
    <a href="{{ route('rooms.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Tambah Kamar
    </a>
    @endif
</div>

<div class="hotel-card">
    <div class="hotel-card-header">
        <div class="filter-pills" id="roomStatusFilters">
            <button type="button" class="filter-pill-btn active" data-status="all">Semua ({{ $rooms->count() }})</button>
            <button type="button" class="filter-pill-btn" data-status="tersedia">Tersedia ({{ $rooms->where('status', 'tersedia')->count() }})</button>
            <button type="button" class="filter-pill-btn" data-status="terisi">Terisi ({{ $rooms->where('status', 'terisi')->count() }})</button>
            <button type="button" class="filter-pill-btn" data-status="maintenance">Maintenance ({{ $rooms->where('status', 'maintenance')->count() }})</button>
        </div>

        <div class="input-group input-group-sm" style="max-width: 260px;">
            <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-search"></i></span>
            <input type="text" id="roomSearchInput" class="form-control border-start-0" placeholder="Cari nomor atau tipe kamar...">
        </div>
    </div>

    <div class="table-responsive">
        <table class="table hotel-table align-middle" id="roomsTable">
            <thead>
                <tr>
                    <th>Nomor Kamar</th>
                    <th>Tipe Kamar</th>
                    <th>Lantai</th>
                    <th>Harga / Malam</th>
                    <th>Status</th>
                    @if(auth()->user()->role === 'admin')
                    <th class="text-end">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse($rooms as $room)
                @php
                    $statusClass = match($room->status) {
                        'tersedia' => 'status-tersedia',
                        'terisi' => 'status-terisi',
                        'maintenance' => 'status-maintenance',
                        default => 'status-batal',
                    };
                @endphp
                <tr class="room-row"
                    data-status="{{ $room->status }}"
                    data-search="{{ strtolower($room->nomor_kamar . ' ' . $room->roomType->nama_tipe . ' lantai ' . $room->lantai) }}">
                    <td>
                        <span class="room-chip fw-bold">
                            <i class="bi bi-door-closed text-primary"></i> {{ $room->nomor_kamar }}
                        </span>
                    </td>
                    <td class="fw-semibold">{{ $room->roomType->nama_tipe }}</td>
                    <td>
                        <span class="badge bg-light text-dark border">Lantai {{ $room->lantai }}</span>
                    </td>
                    <td class="fw-semibold">Rp {{ number_format($room->roomType->harga_per_malam, 0, ',', '.') }}</td>
                    <td>
                        <span class="status-pill {{ $statusClass }}">{{ $room->status }}</span>
                    </td>
                    @if(auth()->user()->role === 'admin')
                    <td class="text-end">
                        <div class="d-inline-flex gap-1">
                            <a href="{{ route('rooms.edit', $room->id) }}" class="btn btn-sm btn-light border text-warning-emphasis" title="Edit Kamar">
                                <i class="bi bi-pencil-square me-1"></i> Edit
                            </a>
                            <form action="{{ route('rooms.destroy', $room->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus nomor kamar ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-light border text-danger" title="Hapus Kamar">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                    @endif
                </tr>
                @empty
                <tr>
                    <td colspan="{{ auth()->user()->role === 'admin' ? 6 : 5 }}">
                        <div class="empty-state">
                            <div class="empty-state-icon"><i class="bi bi-door-open"></i></div>
                            <div class="fw-semibold text-dark">Belum ada data kamar</div>
                            <div class="small">Tambahkan nomor kamar terlebih dahulu agar dapat menerima reservasi.</div>
                        </div>
                    </td>
                </tr>
                @endforelse
                <tr id="noRoomFilterMatch" class="d-none">
                    <td colspan="{{ auth()->user()->role === 'admin' ? 6 : 5 }}">
                        <div class="empty-state">
                            <div class="empty-state-icon"><i class="bi bi-search"></i></div>
                            <div class="fw-semibold text-dark">Kamar tidak ditemukan</div>
                            <div class="small">Tidak ada kamar yang sesuai dengan filter atau pencarian Anda.</div>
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
    const filterButtons = document.querySelectorAll('#roomStatusFilters .filter-pill-btn');
    const searchInput = document.getElementById('roomSearchInput');
    const rows = document.querySelectorAll('#roomsTable .room-row');
    const noMatchRow = document.getElementById('noRoomFilterMatch');
    let activeStatus = 'all';

    function applyFilter() {
        const q = (searchInput ? searchInput.value : '').trim().toLowerCase();
        let visible = 0;
        rows.forEach(function (row) {
            const matchStatus = activeStatus === 'all' || row.dataset.status === activeStatus;
            const matchSearch = !q || row.dataset.search.includes(q);
            const show = matchStatus && matchSearch;
            row.classList.toggle('d-none', !show);
            if (show) visible++;
        });
        if (noMatchRow && rows.length > 0) {
            noMatchRow.classList.toggle('d-none', visible > 0);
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
