@extends('layouts.app')

@section('title', 'Edit Tipe Kamar')
@section('topbar_title', 'Edit Tipe Kamar')

@section('content')
<div class="page-header">
    <div>
        <h3 class="page-title">Edit Tipe Kamar</h3>
        <p class="page-subtitle">Perbarui tarif, kapasitas, maupun daftar fasilitas untuk tipe {{ $roomType->nama_tipe }}.</p>
    </div>
    <a href="{{ route('room-types.index') }}" class="btn btn-light border">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="hotel-card p-3 p-md-4">
            <form action="{{ route('room-types.update', $roomType->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="form-label">Nama Tipe Kamar</label>
                    <input type="text" name="nama_tipe" class="form-control" value="{{ old('nama_tipe', $roomType->nama_tipe) }}" required>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Harga per Malam</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light text-muted fw-semibold">Rp</span>
                            <input type="number" name="harga_per_malam" class="form-control" value="{{ old('harga_per_malam', $roomType->harga_per_malam) }}" min="0" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Kapasitas (Orang)</label>
                        <input type="number" name="kapasitas" class="form-control" value="{{ old('kapasitas', $roomType->kapasitas) }}" min="1" required>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label">Fasilitas</label>
                    <textarea name="fasilitas" rows="3" class="form-control">{{ old('fasilitas', $roomType->fasilitas) }}</textarea>
                    <div class="form-text">Pisahkan dengan tanda koma (,) agar tampil rapi sebagai label fasilitas.</div>
                </div>

                <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                    <a href="{{ route('room-types.index') }}" class="btn btn-light border">Batal</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check2 me-1"></i> Perbarui Tipe Kamar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
