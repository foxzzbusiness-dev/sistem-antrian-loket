@extends('layouts.admin')

@section('judul', 'Dashboard Admin')
@section('judul_halaman', 'Dashboard')

@section('isi')
@php
    $totalPetugas    = $totalPetugas ?? $jumlahPetugas ?? 0;
    $totalLoket      = $totalLoket ?? $jumlahLoket ?? 0;
    $antrianHariIni  = $antrianHariIni ?? $totalAntrian ?? 0;
    $menungguHariIni = $menungguHariIni ?? $jumlahMenunggu ?? 0;
    $selesaiHariIni  = $selesaiHariIni ?? $jumlahSelesai ?? 0;
    $daftarLoket     = $daftarLoket ?? $loket ?? collect();
    $daftarLayanan   = $daftarLayanan ?? $layanan ?? collect();

    if (! isset($videoAktif)) {
        $videoAktif = 0;
        if (
            class_exists(\App\Models\VideoPromosi::class)
            && \Illuminate\Support\Facades\Schema::hasTable('video_promosis')
        ) {
            try {
                $videoAktif = \App\Models\VideoPromosi::where('aktif', true)->count();
            } catch (\Throwable $e) {
                $videoAktif = 0;
            }
        }
    }

    $persenSelesai = $antrianHariIni > 0 ? round(($selesaiHariIni / $antrianHariIni) * 100) : 0;
@endphp

<style>
    .stat-card {
        transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
        border: 1px solid rgba(0, 0, 0, 0.05) !important;
    }
    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 24px -8px rgba(15, 23, 42, 0.08) !important;
    }
    .stat-icon {
        width: 44px;
        height: 44px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
    }
    .quick-action-item {
        transition: all 0.2s ease;
        border: 1px solid #eef0f4;
    }
    .quick-action-item:hover {
        background-color: #f8fafc !important;
        border-color: #cbd5e1;
        transform: translateX(3px);
    }
    .quick-action-primary {
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        border: none;
        transition: all 0.2s ease;
    }
    .quick-action-primary:hover {
        background: linear-gradient(135deg, #1d4ed8 0%, #1e40af 100%);
        transform: translateY(-2px);
        box-shadow: 0 8px 16px -4px rgba(37, 99, 235, 0.35);
    }
    .status-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        display: inline-block;
    }
    .status-dot.active {
        background-color: #10b981;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.2);
    }
    .status-dot.inactive {
        background-color: #94a3b8;
    }
    .table-modern thead th {
        background-color: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #64748b;
        padding-top: 0.75rem;
        padding-bottom: 0.75rem;
    }
    .table-modern tbody td {
        padding-top: 0.85rem;
        padding-bottom: 0.85rem;
        border-bottom: 1px solid #f1f5f9;
    }
    .table-modern tbody tr:last-child td {
        border-bottom: none;
    }
    .hero-banner {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        position: relative;
        overflow: hidden;
    }
    .hero-banner::after {
        content: "";
        position: absolute;
        top: -50%;
        right: -10%;
        width: 300px;
        height: 300px;
        background: radial-gradient(circle, rgba(59, 130, 246, 0.25) 0%, rgba(59, 130, 246, 0) 70%);
        border-radius: 50%;
        pointer-events: none;
    }
</style>

{{-- Banner Sambutan Ringkas --}}
<div class="hero-banner rounded-4 p-4 mb-4 text-white shadow-sm">
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 position-relative" style="z-index: 1;">
        <div>
            <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill bg-white bg-opacity-10 text-info small fw-semibold mb-2">
                <i data-lucide="activity" style="width: 14px; height: 14px;"></i>
                <span>Ringkasan Operasional Hari Ini</span>
            </div>
            <h1 class="h4 fw-bold mb-1">Selamat Datang di Panel Kendali Antrian</h1>
            <p class="text-white-50 small mb-0">
                Pantau performa loket, status pelayanan real-time, dan tayangan layar informasi dalam satu tampilan.
            </p>
        </div>
        <div class="d-flex align-items-center gap-2 bg-white bg-opacity-10 px-3 py-2 rounded-3 border border-white border-opacity-10">
            <i data-lucide="calendar" class="text-info" style="width: 18px; height: 18px;"></i>
            <div class="small">
                <div class="text-white-50" style="font-size: 0.7rem;">Tanggal Sistem</div>
                <div class="fw-semibold">{{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}</div>
            </div>
        </div>
    </div>
</div>

{{-- 4 Kartu Statistik Utama --}}
<div class="row g-4 mb-4">
    {{-- Card 1: Total Petugas --}}
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="bg-white rounded-4 p-4 shadow-sm stat-card h-100 d-flex flex-column justify-content-between">
            <div class="d-flex align-items-start justify-content-between mb-3">
                <div>
                    <span class="text-secondary fw-semibold small d-block mb-1">Total Petugas</span>
                    <div class="fs-2 fw-bold text-dark lh-1">{{ number_format((int) $totalPetugas) }}</div>
                </div>
                <span class="stat-icon bg-primary bg-opacity-10 text-primary">
                    <i data-lucide="users" style="width: 22px; height: 22px;"></i>
                </span>
            </div>
            <div class="d-flex align-items-center gap-1 text-muted small pt-2 border-top border-light">
                <i data-lucide="user-check" class="text-primary" style="width: 14px; height: 14px;"></i>
                <span>Akun petugas terdaftar</span>
            </div>
        </div>
    </div>

    {{-- Card 2: Total Loket --}}
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="bg-white rounded-4 p-4 shadow-sm stat-card h-100 d-flex flex-column justify-content-between">
            <div class="d-flex align-items-start justify-content-between mb-3">
                <div>
                    <span class="text-secondary fw-semibold small d-block mb-1">Total Loket</span>
                    <div class="fs-2 fw-bold text-dark lh-1">{{ number_format((int) $totalLoket) }}</div>
                </div>
                <span class="stat-icon bg-info bg-opacity-10 text-info">
                    <i data-lucide="store" style="width: 22px; height: 22px;"></i>
                </span>
            </div>
            <div class="d-flex align-items-center gap-1 text-muted small pt-2 border-top border-light">
                <i data-lucide="check-circle-2" class="text-info" style="width: 14px; height: 14px;"></i>
                <span>Loket pelayanan aktif</span>
            </div>
        </div>
    </div>

    {{-- Card 3: Antrian Hari Ini --}}
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="bg-white rounded-4 p-4 shadow-sm stat-card h-100 d-flex flex-column justify-content-between">
            <div class="d-flex align-items-start justify-content-between mb-2">
                <div>
                    <span class="text-secondary fw-semibold small d-block mb-1">Antrian Hari Ini</span>
                    <div class="fs-2 fw-bold text-dark lh-1">{{ number_format((int) $antrianHariIni) }}</div>
                </div>
                <span class="stat-icon bg-success bg-opacity-10 text-success">
                    <i data-lucide="ticket" style="width: 22px; height: 22px;"></i>
                </span>
            </div>
            <div class="mt-2">
                <div class="progress rounded-pill mb-2" style="height: 6px; background-color: #f1f5f9;">
                    <div class="progress-bar bg-success rounded-pill" role="progressbar"
                         @style(['width: ' . $persenSelesai . '%'])
                         aria-valuenow="{{ $persenSelesai }}" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
                <div class="d-flex justify-content-between align-items-center small">
                    <span class="text-warning fw-medium">
                        <i data-lucide="clock" style="width: 12px; height: 12px;"></i>
                        {{ number_format((int) $menungguHariIni) }} Menunggu
                    </span>
                    <span class="text-success fw-medium">
                        {{ number_format((int) $selesaiHariIni) }} Selesai ({{ $persenSelesai }}%)
                    </span>
                </div>
            </div>
        </div>
    </div>

    {{-- Card 4: Iklan TV Aktif --}}
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="bg-white rounded-4 p-4 shadow-sm stat-card h-100 d-flex flex-column justify-content-between">
            <div class="d-flex align-items-start justify-content-between mb-3">
                <div>
                    <span class="text-secondary fw-semibold small d-block mb-1">Iklan TV Aktif</span>
                    <div class="fs-2 fw-bold text-dark lh-1">{{ number_format((int) $videoAktif) }}</div>
                </div>
                <span class="stat-icon bg-warning bg-opacity-10 text-warning">
                    <i data-lucide="clapperboard" style="width: 22px; height: 22px;"></i>
                </span>
            </div>
            <div class="d-flex align-items-center justify-content-between small pt-2 border-top border-light">
                <span class="text-muted">Layar <code>/tv-iklan</code></span>
                <a href="{{ url('/tv-iklan') }}" target="_blank" class="text-decoration-none fw-semibold text-primary">
                    Pratinjau &rarr;
                </a>
            </div>
        </div>
    </div>
</div>

{{-- Bagian Bawah: Akses Cepat & Tabel Ringkasan --}}
<div class="row g-4">
    {{-- Kolom Kiri: Akses Cepat --}}
    <div class="col-12 col-lg-5">
        <div class="bg-white rounded-4 p-4 shadow-sm border border-light h-100">
            <div class="d-flex align-items-center gap-2 mb-3">
                <span class="rounded-2 bg-primary bg-opacity-10 text-primary p-1 d-inline-flex">
                    <i data-lucide="zap" style="width: 16px; height: 16px;"></i>
                </span>
                <h2 class="h6 fw-bold mb-0">Akses Cepat</h2>
            </div>

            <div class="d-grid" style="gap: 0.65rem;">
                <a href="{{ route('admin.iklan') }}" class="btn quick-action-primary text-white rounded-3 p-3 text-start d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-2 bg-white bg-opacity-20 p-2 d-inline-flex">
                            <i data-lucide="film" style="width: 18px; height: 18px;"></i>
                        </div>
                        <div>
                            <div class="fw-semibold small">Kelola Video Iklan TV</div>
                            <div class="text-white-50" style="font-size: 0.72rem;">Atur playlist promosi ruang tunggu</div>
                        </div>
                    </div>
                    <i data-lucide="arrow-right" style="width: 18px; height: 18px;"></i>
                </a>

                <a href="{{ url('/tv-iklan') }}" target="_blank" class="btn bg-primary bg-opacity-10 text-primary border-0 rounded-3 p-3 text-start d-flex align-items-center justify-content-between quick-action-item">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-2 bg-white p-2 d-inline-flex shadow-sm">
                            <i data-lucide="tv" style="width: 18px; height: 18px;"></i>
                        </div>
                        <div>
                            <div class="fw-semibold small">Buka Layar TV Iklan</div>
                            <div class="text-primary text-opacity-75" style="font-size: 0.72rem;">Buka tampilan monitor antrian publik</div>
                        </div>
                    </div>
                    <i data-lucide="external-link" style="width: 16px; height: 16px;"></i>
                </a>

                <a href="{{ route('admin.petugas') }}" class="btn bg-white rounded-3 p-3 text-start d-flex align-items-center justify-content-between quick-action-item">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-2 bg-light text-secondary p-2 d-inline-flex">
                            <i data-lucide="user-cog" style="width: 18px; height: 18px;"></i>
                        </div>
                        <div>
                            <div class="fw-semibold text-dark small">Kelola Petugas</div>
                            <div class="text-muted" style="font-size: 0.72rem;">Tambah atau atur akun operator loket</div>
                        </div>
                    </div>
                    <i data-lucide="chevron-right" class="text-muted" style="width: 16px; height: 16px;"></i>
                </a>

                <a href="{{ route('admin.loket') }}" class="btn bg-white rounded-3 p-3 text-start d-flex align-items-center justify-content-between quick-action-item">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-2 bg-light text-secondary p-2 d-inline-flex">
                            <i data-lucide="layout-grid" style="width: 18px; height: 18px;"></i>
                        </div>
                        <div>
                            <div class="fw-semibold text-dark small">Kelola Loket</div>
                            <div class="text-muted" style="font-size: 0.72rem;">Konfigurasi nomor dan jenis loket</div>
                        </div>
                    </div>
                    <i data-lucide="chevron-right" class="text-muted" style="width: 16px; height: 16px;"></i>
                </a>

                <a href="{{ route('admin.laporan') }}" class="btn bg-white rounded-3 p-3 text-start d-flex align-items-center justify-content-between quick-action-item">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-2 bg-light text-secondary p-2 d-inline-flex">
                            <i data-lucide="bar-chart-3" style="width: 18px; height: 18px;"></i>
                        </div>
                        <div>
                            <div class="fw-semibold text-dark small">Laporan Antrian</div>
                            <div class="text-muted" style="font-size: 0.72rem;">Rekapitulasi statistik &amp; riwayat layanan</div>
                        </div>
                    </div>
                    <i data-lucide="chevron-right" class="text-muted" style="width: 16px; height: 16px;"></i>
                </a>
            </div>
        </div>
    </div>

    {{-- Kolom Kanan: Ringkasan Loket & Layanan --}}
    <div class="col-12 col-lg-7">
        <div class="bg-white rounded-4 p-4 shadow-sm border border-light h-100 d-flex flex-column">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                <div class="d-flex align-items-center gap-2">
                    <span class="rounded-2 bg-primary bg-opacity-10 text-primary p-1 d-inline-flex">
                        <i data-lucide="layers" style="width: 16px; height: 16px;"></i>
                    </span>
                    <h2 class="h6 fw-bold mb-0">Ringkasan Loket &amp; Layanan</h2>
                </div>
                <span class="badge bg-light text-secondary border fw-normal px-3 py-2 rounded-pill">
                    <i data-lucide="clock" class="me-1" style="width: 12px; height: 12px;"></i>
                    {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}
                </span>
            </div>

            @if ($daftarLoket instanceof \Illuminate\Support\Collection && $daftarLoket->count() > 0)
                <div class="table-responsive rounded-3 border border-light">
                    <table class="table table-modern table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="ps-3">Loket</th>
                                <th>Petugas Bertugas</th>
                                <th class="text-end pe-3">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($daftarLoket as $itemLoket)
                                @php
                                    $isAktif = (bool) data_get($itemLoket, 'aktif', true);
                                    $namaPetugas = data_get($itemLoket, 'name') ?? data_get($itemLoket, 'petugas.name');
                                @endphp
                                <tr>
                                    <td class="ps-3">
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="rounded-2 bg-primary bg-opacity-10 text-primary fw-bold d-inline-flex align-items-center justify-content-center" style="width: 32px; height: 32px; font-size: 0.8rem;">
                                                <i data-lucide="monitor" style="width: 15px; height: 15px;"></i>
                                            </span>
                                            <span class="fw-semibold text-dark">
                                                {{ data_get($itemLoket, 'loket') ?? data_get($itemLoket, 'nama_loket') ?? data_get($itemLoket, 'nama') ?? 'Loket' }}
                                            </span>
                                        </div>
                                    </td>
                                    <td>
                                        @if ($namaPetugas)
                                            <div class="d-flex align-items-center gap-2">
                                                <span class="rounded-circle bg-secondary bg-opacity-10 text-secondary fw-semibold d-inline-flex align-items-center justify-content-center" style="width: 26px; height: 26px; font-size: 0.72rem;">
                                                    {{ strtoupper(substr($namaPetugas, 0, 1)) }}
                                                </span>
                                                <span class="text-dark small">{{ $namaPetugas }}</span>
                                            </div>
                                        @else
                                            <span class="text-muted small fst-italic">Belum ada petugas</span>
                                        @endif
                                    </td>
                                    <td class="text-end pe-3">
                                        @if ($isAktif)
                                            <span class="badge rounded-pill bg-success bg-opacity-10 text-success px-3 py-1.5 d-inline-flex align-items-center gap-2">
                                                <span class="status-dot active"></span>
                                                Aktif
                                            </span>
                                        @else
                                            <span class="badge rounded-pill bg-secondary bg-opacity-10 text-secondary px-3 py-1.5 d-inline-flex align-items-center gap-2">
                                                <span class="status-dot inactive"></span>
                                                Nonaktif
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @elseif ($daftarLayanan instanceof \Illuminate\Support\Collection && $daftarLayanan->count() > 0)
                <div class="table-responsive rounded-3 border border-light">
                    <table class="table table-modern table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="ps-3">Kode</th>
                                <th>Nama Layanan</th>
                                <th class="text-end pe-3">Antrian Menunggu</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($daftarLayanan as $itemLayanan)
                                <tr>
                                    <td class="ps-3">
                                        <span class="badge bg-primary bg-opacity-10 text-primary fw-bold px-2.5 py-1.5 rounded-2">
                                            {{ data_get($itemLayanan, 'kode', '-') }}
                                        </span>
                                    </td>
                                    <td class="fw-medium text-dark">
                                        {{ data_get($itemLayanan, 'nama') ?? data_get($itemLayanan, 'nama_layanan') ?? 'Layanan' }}
                                    </td>
                                    <td class="text-end pe-3">
                                        <span class="badge rounded-pill bg-warning bg-opacity-10 text-warning fw-semibold px-3 py-1.5">
                                            {{ (int) data_get($itemLayanan, 'menunggu_count', 0) }} antrian
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="flex-grow-1 d-flex flex-column align-items-center justify-content-center text-center p-4 bg-light bg-opacity-50 rounded-4 border border-dashed">
                    <div class="rounded-circle bg-white p-3 shadow-sm text-primary mb-3">
                        <i data-lucide="inbox" style="width: 28px; height: 28px;"></i>
                    </div>
                    <h3 class="h6 fw-bold text-dark mb-1">Belum Ada Data Loket atau Layanan</h3>
                    <p class="text-muted small mb-3" style="max-width: 360px;">
                        Dashboard siap digunakan. Mulai tambahkan loket dan petugas melalui panel akses cepat di samping untuk memantau antrian.
                    </p>
                    <a href="{{ route('admin.loket') }}" class="btn btn-sm btn-primary rounded-pill px-4">
                        + Tambah Loket Pertama
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('skrip')
<script>
    if (window.lucide && typeof window.lucide.createIcons === 'function') {
        window.lucide.createIcons();
    }
</script>
@endpush