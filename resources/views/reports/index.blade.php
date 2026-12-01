@extends('layouts.app')

@section('title', 'Laporan Reservasi (REST API)')
@section('topbar_title', 'Laporan Operasional API')

@section('content')
<div class="page-header">
    <div>
        <h3 class="page-title">Laporan Operasional Hotel</h3>
        <p class="page-subtitle">Ringkasan pendapatan, transaksi selesai, dan tingkat okupansi dari REST API.</p>
    </div>
    <div class="d-flex align-items-center gap-2 flex-wrap">
        <span class="badge bg-light text-dark border font-mono-code px-3 py-2">
            <i class="bi bi-hdd-network text-primary me-1"></i>
            {{ rtrim(config('services.hotel_api.url', env('API_URL', 'http://127.0.0.1:8011/api')), '/') }}/reports
        </span>
        <a href="{{ route('reports.index') }}" class="btn btn-light border btn-sm">
            <i class="bi bi-arrow-clockwise me-1"></i> Muat Ulang
        </a>
    </div>
</div>

@if(!empty($apiError))
    <div class="hotel-card p-4 border-danger-subtle">
        <div class="d-flex align-items-start gap-3">
            <div class="kpi-icon-box bg-danger-subtle text-danger">
                <i class="bi bi-wifi-off"></i>
            </div>
            <div>
                <h5 class="fw-bold text-danger mb-1">Koneksi Server API Gagal</h5>
                <p class="mb-2 text-dark">{{ $apiError }}</p>
                <div class="small text-muted">
                    Pastikan server API berjalan di terminal kedua dengan perintah:
                    <code class="font-mono-code bg-light px-2 py-1 rounded border text-dark">php artisan serve --port=8011</code>
                </div>
            </div>
        </div>
    </div>
@else
    @php
        $okupansi = $summary['okupansi_persen'] ?? 0;
    @endphp
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="kpi-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="kpi-label">Total Pendapatan (Check-In &amp; Check-Out)</div>
                        <div class="kpi-value text-success fs-3">Rp {{ number_format($summary['total_pendapatan'] ?? 0, 0, ',', '.') }}</div>
                    </div>
                    <div class="kpi-icon-box" style="background: #ecfdf5; color: #059669;">
                        <i class="bi bi-cash-stack"></i>
                    </div>
                </div>
                <div class="kpi-foot">Akumulasi nilai reservasi aktif &amp; selesai</div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="kpi-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="kpi-label">Total Transaksi Selesai</div>
                        <div class="kpi-value fs-3">{{ $summary['total_checkout'] ?? 0 }} Reservasi</div>
                    </div>
                    <div class="kpi-icon-box" style="background: #f1f5f9; color: #334155;">
                        <i class="bi bi-check2-circle"></i>
                    </div>
                </div>
                <div class="kpi-foot">Reservasi dengan status check-out</div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="kpi-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="kpi-label">Tingkat Okupansi Kamar</div>
                        <div class="kpi-value text-primary fs-3">{{ $okupansi }}%</div>
                    </div>
                    <div class="kpi-icon-box" style="background: #eff6ff; color: #2563eb;">
                        <i class="bi bi-pie-chart"></i>
                    </div>
                </div>
                <div class="progress mt-2" style="height: 6px; border-radius: 999px;">
                    <div class="progress-bar bg-primary" style="width: {{ min(100, max(0, $okupansi)) }}%"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="hotel-card">
        <div class="hotel-card-header">
            <h6 class="hotel-card-title">
                <i class="bi bi-table text-primary"></i>
                Data Transaksi dari API ({{ count($bookingsReport) }})
            </h6>
        </div>
        <div class="table-responsive">
            <table class="table hotel-table align-middle">
                <thead>
                    <tr>
                        <th>Kode Booking</th>
                        <th>Tamu</th>
                        <th>Check-In</th>
                        <th>Check-Out</th>
                        <th>Total Harga</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bookingsReport as $row)
                    @php
                        $rowStatus = $row['status'] ?? 'unknown';
                        $statusClass = match($rowStatus) {
                            'dipesan' => 'status-dipesan',
                            'checkin' => 'status-checkin',
                            'checkout' => 'status-checkout',
                            'batal' => 'status-batal',
                            default => 'status-batal',
                        };
                    @endphp
                    <tr>
                        <td class="font-mono-code fw-bold text-dark">{{ $row['kode_booking'] }}</td>
                        <td class="fw-semibold">{{ $row['guest']['nama'] ?? '-' }}</td>
                        <td>{{ $row['tanggal_checkin'] }}</td>
                        <td>{{ $row['tanggal_checkout'] }}</td>
                        <td class="fw-semibold">Rp {{ number_format($row['total_harga'], 0, ',', '.') }}</td>
                        <td><span class="status-pill {{ $statusClass }}">{{ $rowStatus }}</span></td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6">
                            <div class="empty-state">
                                <div class="empty-state-icon"><i class="bi bi-inbox"></i></div>
                                <div class="fw-semibold text-dark">Tidak ada data laporan dari API</div>
                                <div class="small">Data transaksi akan muncul setelah ada reservasi yang tercatat.</div>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endif
@endsection
