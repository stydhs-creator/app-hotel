@extends('layouts.app')

@section('title', 'Data Tamu')
@section('topbar_title', 'Data Tamu Hotel')

@section('content')
<div class="page-header">
    <div>
        <h3 class="page-title">Data Tamu Hotel</h3>
        <p class="page-subtitle">Kelola identitas, kontak, dan alamat tamu yang terdaftar di sistem.</p>
    </div>
    <a href="{{ route('guests.create') }}" class="btn btn-primary">
        <i class="bi bi-person-plus-fill me-1"></i> Registrasi Tamu
    </a>
</div>

<div class="hotel-card">
    <div class="hotel-card-header">
        <h6 class="hotel-card-title">
            <i class="bi bi-people text-primary"></i>
            Tamu Terdaftar ({{ $guests->count() }})
        </h6>

        <div class="input-group input-group-sm" style="max-width: 280px;">
            <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-search"></i></span>
            <input type="text" id="guestSearchInput" class="form-control border-start-0" placeholder="Cari NIK, nama, email, telepon...">
        </div>
    </div>

    <div class="table-responsive">
        <table class="table hotel-table align-middle" id="guestsTable">
            <thead>
                <tr>
                    <th>Tamu</th>
                    <th>NIK</th>
                    <th>Kontak</th>
                    <th>Alamat</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($guests as $guest)
                @php
                    $initials = collect(explode(' ', trim($guest->nama)))
                        ->filter()->take(2)
                        ->map(fn ($p) => strtoupper(substr($p, 0, 1)))
                        ->implode('') ?: 'T';
                @endphp
                <tr class="guest-row" data-search="{{ strtolower($guest->nik . ' ' . $guest->nama . ' ' . $guest->email . ' ' . $guest->nomor_telepon . ' ' . $guest->alamat) }}">
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <span class="avatar-initials">{{ $initials }}</span>
                            <span class="fw-bold text-dark">{{ $guest->nama }}</span>
                        </div>
                    </td>
                    <td>
                        <span class="badge bg-light text-dark border font-mono-code">{{ $guest->nik }}</span>
                    </td>
                    <td>
                        <div class="small fw-semibold text-dark"><i class="bi bi-telephone me-1 text-muted"></i>{{ $guest->nomor_telepon }}</div>
                        <div class="small text-muted"><i class="bi bi-envelope me-1"></i>{{ $guest->email }}</div>
                    </td>
                    <td class="small text-muted" title="{{ $guest->alamat }}">{{ Str::limit($guest->alamat, 45) }}</td>
                    <td class="text-end">
                        <div class="d-inline-flex gap-1">
                            <a href="{{ route('guests.edit', $guest->id) }}" class="btn btn-sm btn-light border text-warning-emphasis">
                                <i class="bi bi-pencil-square me-1"></i> Edit
                            </a>
                            <form action="{{ route('guests.destroy', $guest->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data tamu ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-light border text-danger" title="Hapus Tamu">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5">
                        <div class="empty-state">
                            <div class="empty-state-icon"><i class="bi bi-people"></i></div>
                            <div class="fw-semibold text-dark">Belum ada data tamu terdaftar</div>
                            <div class="small mb-3">Daftarkan tamu baru sebelum membuat reservasi kamar.</div>
                            <a href="{{ route('guests.create') }}" class="btn btn-sm btn-primary">
                                <i class="bi bi-person-plus me-1"></i> Registrasi Tamu
                            </a>
                        </div>
                    </td>
                </tr>
                @endforelse
                <tr id="noGuestFilterMatch" class="d-none">
                    <td colspan="5">
                        <div class="empty-state">
                            <div class="empty-state-icon"><i class="bi bi-search"></i></div>
                            <div class="fw-semibold text-dark">Data tamu tidak ditemukan</div>
                            <div class="small">Coba kata kunci lain seperti NIK atau nomor telepon.</div>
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
    const searchInput = document.getElementById('guestSearchInput');
    const rows = document.querySelectorAll('#guestsTable .guest-row');
    const noMatchRow = document.getElementById('noGuestFilterMatch');

    if (searchInput) {
        searchInput.addEventListener('input', function () {
            const q = searchInput.value.trim().toLowerCase();
            let visible = 0;
            rows.forEach(function (row) {
                const show = !q || row.dataset.search.includes(q);
                row.classList.toggle('d-none', !show);
                if (show) visible++;
            });
            if (noMatchRow && rows.length > 0) {
                noMatchRow.classList.toggle('d-none', visible > 0);
            }
        });
    }
})();
</script>
@endpush
