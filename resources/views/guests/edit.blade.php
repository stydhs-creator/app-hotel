@extends('layouts.app')

@section('title', 'Edit Data Tamu')
@section('topbar_title', 'Edit Data Tamu')

@section('content')
<div class="page-header">
    <div>
        <h3 class="page-title">Edit Data Tamu</h3>
        <p class="page-subtitle">Perbarui informasi kontak atau identitas tamu {{ $guest->nama }}.</p>
    </div>
    <a href="{{ route('guests.index') }}" class="btn btn-light border">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="hotel-card p-3 p-md-4">
            <form action="{{ route('guests.update', $guest->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label">NIK (16 Digit KTP)</label>
                        <input type="text" name="nik" class="form-control font-mono-code" maxlength="16" value="{{ old('nik', $guest->nik) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control" value="{{ old('nama', $guest->nama) }}" required>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email', $guest->email) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Nomor Telepon / WA</label>
                        <input type="text" name="nomor_telepon" class="form-control" value="{{ old('nomor_telepon', $guest->nomor_telepon) }}" required>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label">Alamat Lengkap</label>
                    <textarea name="alamat" rows="3" class="form-control" required>{{ old('alamat', $guest->alamat) }}</textarea>
                </div>

                <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                    <a href="{{ route('guests.index') }}" class="btn btn-light border">Batal</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check2 me-1"></i> Perbarui Data
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
