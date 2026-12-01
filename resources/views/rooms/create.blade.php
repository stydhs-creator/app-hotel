@extends('layouts.app')

@section('title', 'Tambah Kamar')
@section('topbar_title', 'Tambah Kamar')

@section('content')
<div class="page-header">
    <div>
        <h3 class="page-title">Tambah Nomor Kamar Baru</h3>
        <p class="page-subtitle">Daftarkan unit kamar baru dan tentukan tipe serta status awalnya.</p>
    </div>
    <a href="{{ route('rooms.index') }}" class="btn btn-light border">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="hotel-card p-3 p-md-4">
            <form action="{{ route('rooms.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Tipe Kamar</label>
                    <select name="room_type_id" class="form-select" required>
                        <option value="">-- Pilih Tipe Kamar --</option>
                        @foreach($roomTypes as $type)
                            <option value="{{ $type->id }}" {{ old('room_type_id') == $type->id ? 'selected' : '' }}>
                                {{ $type->nama_tipe }} (Rp {{ number_format($type->harga_per_malam, 0, ',', '.') }}/malam)
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Nomor Kamar</label>
                        <input type="text" name="nomor_kamar" class="form-control" value="{{ old('nomor_kamar') }}" placeholder="Contoh: 105" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Lantai</label>
                        <input type="number" name="lantai" class="form-control" value="{{ old('lantai', 1) }}" min="1" required>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label">Status Awal</label>
                    <select name="status" class="form-select" required>
                        <option value="tersedia" {{ old('status') == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                        <option value="maintenance" {{ old('status') == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                    </select>
                </div>

                <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                    <a href="{{ route('rooms.index') }}" class="btn btn-light border">Batal</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check2 me-1"></i> Simpan Kamar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
