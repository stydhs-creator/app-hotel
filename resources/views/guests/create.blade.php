@extends('layouts.app')

@section('title', 'Registrasi Tamu')
@section('topbar_title', 'Registrasi Tamu Baru')

@section('content')
<div class="page-header">
    <div>
        <h3 class="page-title">Registrasi Tamu Baru</h3>
        <p class="page-subtitle">Masukkan data identitas sesuai KTP untuk keperluan check-in dan reservasi.</p>
    </div>
    <a href="{{ route('guests.index') }}" class="btn btn-light border">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="hotel-card p-3 p-md-4">
            <form action="{{ route('guests.store') }}" method="POST">
                @csrf
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label">NIK (16 Digit KTP)</label>
                        <input type="text" name="nik" class="form-control font-mono-code" maxlength="16" value="{{ old('nik') }}" placeholder="3201xxxxxxxxxxxx" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control" value="{{ old('nama') }}" placeholder="Nama sesuai KTP" required>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="tamu@email.com" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Nomor Telepon / WA</label>
                        <input type="text" name="nomor_telepon" class="form-control" value="{{ old('nomor_telepon') }}" placeholder="0812xxxxxxxx" required>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label">Alamat Lengkap</label>
                    <textarea name="alamat" rows="3" class="form-control" placeholder="Alamat lengkap tempat tinggal..." required>{{ old('alamat') }}</textarea>
                </div>

                <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                    <a href="{{ route('guests.index') }}" class="btn btn-light border">Batal</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check2 me-1"></i> Simpan Tamu
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
