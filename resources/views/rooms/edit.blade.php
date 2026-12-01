@extends('layouts.app')

@section('title', 'Edit Kamar')
@section('topbar_title', 'Edit Kamar')

@section('content')
<div class="page-header">
    <div>
        <h3 class="page-title">Edit Data Kamar {{ $room->nomor_kamar }}</h3>
        <p class="page-subtitle">Perbarui tipe, lantai, nomor, atau status ketersediaan kamar.</p>
    </div>
    <a href="{{ route('rooms.index') }}" class="btn btn-light border">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="hotel-card p-3 p-md-4">
            <form action="{{ route('rooms.update', $room->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="form-label">Tipe Kamar</label>
                    <select name="room_type_id" class="form-select" required>
                        @foreach($roomTypes as $type)
                            <option value="{{ $type->id }}" {{ old('room_type_id', $room->room_type_id) == $type->id ? 'selected' : '' }}>
                                {{ $type->nama_tipe }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Nomor Kamar</label>
                        <input type="text" name="nomor_kamar" class="form-control" value="{{ old('nomor_kamar', $room->nomor_kamar) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Lantai</label>
                        <input type="number" name="lantai" class="form-control" value="{{ old('lantai', $room->lantai) }}" min="1" required>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label">Status Kamar</label>
                    <select name="status" class="form-select" required>
                        <option value="tersedia" {{ old('status', $room->status) == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                        <option value="terisi" {{ old('status', $room->status) == 'terisi' ? 'selected' : '' }}>Terisi</option>
                        <option value="maintenance" {{ old('status', $room->status) == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                    </select>
                </div>

                <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                    <a href="{{ route('rooms.index') }}" class="btn btn-light border">Batal</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check2 me-1"></i> Perbarui Kamar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
