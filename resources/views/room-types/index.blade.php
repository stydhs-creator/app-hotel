@extends('layouts.app')

@section('title', 'Tipe Kamar')
@section('topbar_title', 'Tipe Kamar')

@section('content')
<div class="page-header">
    <div>
        <h3 class="page-title">Daftar Tipe Kamar</h3>
        <p class="page-subtitle">Atur kategori kamar, tarif per malam, kapasitas tamu, dan fasilitasnya.</p>
    </div>
    <a href="{{ route('room-types.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Tambah Tipe Kamar
    </a>
</div>

<div class="hotel-card">
    <div class="hotel-card-header">
        <h6 class="hotel-card-title">
            <i class="bi bi-tags text-primary"></i>
            Kategori &amp; Tarif Kamar ({{ $roomTypes->count() }})
        </h6>
    </div>
    <div class="table-responsive">
        <table class="table hotel-table align-middle">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama Tipe</th>
                    <th>Harga / Malam</th>
                    <th>Kapasitas</th>
                    <th>Fasilitas</th>
                    <th>Jumlah Unit</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($roomTypes as $type)
                @php
                    $facilities = collect(explode(',', (string) $type->fasilitas))
                        ->map(fn ($f) => trim($f))
                        ->filter();
                @endphp
                <tr>
                    <td class="text-muted fw-semibold">{{ $loop->iteration }}</td>
                    <td class="fw-bold text-dark">{{ $type->nama_tipe }}</td>
                    <td class="fw-semibold text-primary">Rp {{ number_format($type->harga_per_malam, 0, ',', '.') }}</td>
                    <td>
                        <span class="badge bg-light text-dark border">
                            <i class="bi bi-person me-1"></i>{{ $type->kapasitas }} Orang
                        </span>
                    </td>
                    <td>
                        @if($facilities->isNotEmpty())
                            <div class="d-flex flex-wrap gap-1">
                                @foreach($facilities as $facility)
                                    <span class="badge bg-light text-secondary border fw-normal">{{ $facility }}</span>
                                @endforeach
                            </div>
                        @else
                            <span class="text-muted small">-</span>
                        @endif
                    </td>
                    <td>
                        <span class="room-chip">{{ $type->rooms_count ?? $type->rooms->count() }} Kamar</span>
                    </td>
                    <td class="text-end">
                        <div class="d-inline-flex gap-1">
                            <a href="{{ route('room-types.edit', $type->id) }}" class="btn btn-sm btn-light border text-warning-emphasis">
                                <i class="bi bi-pencil-square me-1"></i> Edit
                            </a>
                            <form action="{{ route('room-types.destroy', $type->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus tipe kamar ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-light border text-danger" title="Hapus Tipe Kamar">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7">
                        <div class="empty-state">
                            <div class="empty-state-icon"><i class="bi bi-tags"></i></div>
                            <div class="fw-semibold text-dark">Belum ada data tipe kamar</div>
                            <div class="small">Buat tipe kamar seperti Standard, Deluxe, atau Suite untuk menentukan harga kamar.</div>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
