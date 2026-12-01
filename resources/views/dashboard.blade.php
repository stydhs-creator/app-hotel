@extends('layouts.app')

@section('title', 'Dashboard - Sistem Reservasi Hotel')
@section('topbar_title', 'Dashboard Operasional')

@section('content')
@php
    $occupancyRate = $totalKamar > 0 ? round(($kamarTerisi / $totalKamar) * 100) : 0;
    $kamarLainnya = max(0, $totalKamar - $kamarTersedia - $kamarTerisi);
@endphp

<div class="page-header">
    <div>
        <h3 class="page-title">Halo, {{ auth()->user()->name }}</h3>
        <p class="page-subtitle">Ringkasan operasional kamar dan aktivitas reservasi hotel hari ini.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('guests.create') }}" class="btn btn-light border">
            <i class="bi bi-person-plus me-1"></i> Registrasi Tamu
        </a>
        <a href="{{ route('bookings.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Buat Reservasi Baru
        </a>
    </div>
</div>

<!-- KPI Cards -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="kpi-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="kpi-label">Total Kamar</div>
                    <div class="kpi-value">{{ $totalKamar }}</div>
                </div>
                <div class="kpi-icon-box" style="background: #f1f5f9; color: #334155;">
                    <i class="bi bi-buildings"></i>
                </div>
            </div>
            <div class="kpi-foot">
                @if($kamarLainnya > 0)
                    Termasuk {{ $kamarLainnya }} kamar maintenance
                @else
                    Seluruh unit terdaftar aktif
                @endif
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="kpi-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="kpi-label">Kamar Tersedia</div>
                    <div class="kpi-value text-success">{{ $kamarTersedia }}</div>
                </div>
                <div class="kpi-icon-box" style="background: #ecfdf5; color: #059669;">
                    <i class="bi bi-door-open"></i>
                </div>
            </div>
            <div class="kpi-foot">Siap ditempati tamu baru</div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="kpi-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="kpi-label">Kamar Terisi</div>
                    <div class="kpi-value text-danger">{{ $kamarTerisi }}</div>
                </div>
                <div class="kpi-icon-box" style="background: #fef2f2; color: #dc2626;">
                    <i class="bi bi-key"></i>
                </div>
            </div>
            <div class="kpi-foot">Okupansi saat ini {{ $occupancyRate }}%</div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="kpi-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="kpi-label">Reservasi Aktif</div>
                    <div class="kpi-value text-primary">{{ $reservasiAktif }}</div>
                </div>
                <div class="kpi-icon-box" style="background: #eff6ff; color: #2563eb;">
                    <i class="bi bi-calendar2-check"></i>
                </div>
            </div>
            <div class="kpi-foot">Status Dipesan &amp; Check-In</div>
        </div>
    </div>
</div>

<!-- Occupancy Overview & Quick Navigation -->
<div class="row g-3 mb-4">
    <div class="col-lg-8">
        <div class="hotel-card p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <div>
                    <h6 class="fw-bold mb-1">Tingkat Hunian Kamar (Occupancy Rate)</h6>
                    <p class="small text-muted mb-0">{{ $kamarTerisi }} dari {{ $totalKamar }} kamar sedang terisi oleh tamu.</p>
                </div>
                <span class="fs-4 fw-bold text-primary">{{ $occupancyRate }}%</span>
            </div>
            <div class="progress" style="height: 12px; border-radius: 999px; background-color: #e2e8f0;">
                <div class="progress-bar" role="progressbar" style="width: {{ $occupancyRate }}%; border-radius: 999px; background: linear-gradient(90deg, #2563eb, #3b82f6);" aria-valuenow="{{ $occupancyRate }}" aria-valuemin="0" aria-valuemax="100"></div>
            </div>
            <div class="d-flex flex-wrap gap-4 mt-3 small text-muted">
                <span><i class="bi bi-circle-fill text-success me-1" style="font-size: 0.55rem;"></i> Tersedia: <strong class="text-dark">{{ $kamarTersedia }}</strong></span>
                <span><i class="bi bi-circle-fill text-danger me-1" style="font-size: 0.55rem;"></i> Terisi: <strong class="text-dark">{{ $kamarTerisi }}</strong></span>
                @if($kamarLainnya > 0)
                <span><i class="bi bi-circle-fill text-warning me-1" style="font-size: 0.55rem;"></i> Maintenance: <strong class="text-dark">{{ $kamarLainnya }}</strong></span>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="hotel-card p-3 p-md-4 h-100">
            <h6 class="fw-bold mb-3">Akses Cepat</h6>
            <div class="d-grid gap-2">
                <a href="{{ route('bookings.index') }}" class="btn btn-light border text-start d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-journal-bookmark text-primary me-2"></i> Kelola Semua Reservasi</span>
                    <i class="bi bi-arrow-right text-muted"></i>
                </a>
                <a href="{{ route('rooms.index') }}" class="btn btn-light border text-start d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-door-closed text-success me-2"></i> Cek Ketersediaan Kamar</span>
                    <i class="bi bi-arrow-right text-muted"></i>
                </a>
                @if(auth()->user()->role === 'admin')
                <a href="{{ route('reports.index') }}" class="btn btn-light border text-start d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-bar-chart text-warning me-2"></i> Lihat Laporan REST API</span>
                    <i class="bi bi-arrow-right text-muted"></i>
                </a>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Recent Bookings Table -->
<div class="hotel-card">
    <div class="hotel-card-header">
        <h5 class="hotel-card-title">
            <i class="bi bi-clock-history text-primary"></i>
            Reservasi Terbaru
        </h5>
        <a href="{{ route('bookings.index') }}" class="btn btn-sm btn-light border">
            Lihat Semua <i class="bi bi-arrow-right ms-1"></i>
        </a>
    </div>
    <div class="table-responsive">
        <table class="table hotel-table align-middle">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Tamu</th>
                    <th>Check-In</th>
                    <th>Check-Out</th>
                    <th>Total Harga</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentBookings as $booking)
                @php
                    $guestInitials = collect(explode(' ', trim($booking->guest->nama ?? '')))
                        ->filter()->take(2)
                        ->map(fn ($p) => strtoupper(substr($p, 0, 1)))
                        ->implode('') ?: 'T';
                    $statusClass = match($booking->status) {
                        'dipesan' => 'status-dipesan',
                        'checkin' => 'status-checkin',
                        'checkout' => 'status-checkout',
                        'batal' => 'status-batal',
                        default => 'status-batal',
                    };
                @endphp
                <tr>
                    <td>
                        <span class="font-mono-code fw-semibold text-dark">{{ $booking->kode_booking }}</span>
                    </td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <span class="avatar-initials">{{ $guestInitials }}</span>
                            <span class="fw-semibold">{{ $booking->guest->nama }}</span>
                        </div>
                    </td>
                    <td>{{ \Carbon\Carbon::parse($booking->tanggal_checkin)->format('d M Y') }}</td>
                    <td>{{ \Carbon\Carbon::parse($booking->tanggal_checkout)->format('d M Y') }}</td>
                    <td class="fw-semibold">Rp {{ number_format($booking->total_harga, 0, ',', '.') }}</td>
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
                            <div class="empty-state-icon"><i class="bi bi-calendar-x"></i></div>
                            <div class="fw-semibold text-dark">Belum ada data reservasi</div>
                            <div class="small">Buat reservasi pertama untuk mulai mencatat tamu hotel.</div>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
