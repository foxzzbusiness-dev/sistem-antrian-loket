@extends('layouts.admin')

@section('judul', 'Laporan')
@section('judul_halaman', 'Laporan')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet" crossorigin="anonymous">
<style>
    .adm-laporan {
        --biru-gelap: #0f172a;
        --biru-utama: #2563eb;
        --biru-hover: #1d4ed8;
        --biru-lembut: #eff6ff;
        --teks-utama: #0f172a;
        --teks-sekunder: #475569;
        --teks-muted: #94a3b8;
        --garis-halus: rgba(15, 23, 42, 0.08);
        color: var(--teks-utama);
    }

    /* Hero Header */
    .adm-laporan .hero-header {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        border-radius: 22px;
        position: relative;
        overflow: hidden;
    }

    .adm-laporan .hero-header::after {
        content: "";
        position: absolute;
        top: -45%;
        right: -8%;
        width: 320px;
        height: 320px;
        background: radial-gradient(circle, rgba(37, 99, 235, 0.28) 0%, rgba(37, 99, 235, 0) 70%);
        border-radius: 50%;
        pointer-events: none;
    }

    /* Panel Utama */
    .adm-laporan .kartu-panel {
        background-color: #ffffff;
        border: 1px solid var(--garis-halus);
        border-radius: 22px;
        box-shadow: 0 10px 30px -6px rgba(15, 23, 42, 0.045);
    }

    /* Kartu Statistik Ringkas */
    .adm-laporan .kartu-ringkas {
        background-color: #ffffff;
        border: 1px solid var(--garis-halus);
        border-radius: 20px;
        padding: 1.2rem 1.25rem;
        box-shadow: 0 8px 24px -6px rgba(15, 23, 42, 0.04);
        transition: all 0.22s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .adm-laporan .kartu-ringkas:hover {
        transform: translateY(-4px);
        border-color: rgba(37, 99, 235, 0.25);
        box-shadow: 0 14px 28px -8px rgba(15, 23, 42, 0.09);
    }

    .adm-laporan .ikon-ringkas {
        width: 40px;
        height: 40px;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .adm-laporan .angka-ringkas {
        font-size: clamp(1.55rem, 2.3vw, 2.05rem);
        font-weight: 800;
        line-height: 1.05;
        letter-spacing: -0.03em;
        color: var(--teks-utama);
    }

    /* Tombol Utama & CSV */
    .adm-laporan .btn-biru-utama {
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        border: none;
        color: #ffffff;
        border-radius: 12px;
        font-size: 0.82rem;
        font-weight: 700;
        padding: 0.62rem 1.2rem;
        box-shadow: 0 6px 16px -3px rgba(37, 99, 235, 0.35);
        transition: all 0.2s ease;
    }

    .adm-laporan .btn-biru-utama:hover {
        background: linear-gradient(135deg, #1d4ed8 0%, #1e40af 100%);
        color: #ffffff;
        transform: translateY(-2px);
        box-shadow: 0 10px 20px -4px rgba(37, 99, 235, 0.42);
    }

    .adm-laporan .btn-unduh-csv {
        border-radius: 12px;
        border: 1px solid rgba(255, 255, 255, 0.2);
        background-color: rgba(255, 255, 255, 0.12);
        color: #ffffff;
        font-size: 0.82rem;
        font-weight: 700;
        padding: 0.62rem 1.15rem;
        text-decoration: none;
        backdrop-filter: blur(6px);
        transition: all 0.18s ease;
    }

    .adm-laporan .btn-unduh-csv:hover {
        background-color: #ffffff;
        border-color: #ffffff;
        color: #0f172a;
        transform: translateY(-2px);
    }

    .adm-laporan .btn-unduh-csv-outline {
        border-radius: 12px;
        border: 1px solid #bfdbfe;
        background-color: #eff6ff;
        color: #1d4ed8;
        font-size: 0.82rem;
        font-weight: 700;
        padding: 0.62rem 1.15rem;
        text-decoration: none;
        transition: all 0.16s ease;
    }

    .adm-laporan .btn-unduh-csv-outline:hover {
        background-color: #dbeafe;
        border-color: #93c5fd;
        color: #1e40af;
    }

    /* Input Tanggal & Pintasan */
    .adm-laporan .input-tanggal {
        border-radius: 12px;
        border: 1px solid rgba(15, 23, 42, 0.12);
        background-color: #f8fafc;
        font-size: 0.84rem;
        padding: 0.58rem 0.9rem;
        transition: all 0.16s ease;
    }

    .adm-laporan .input-tanggal:focus {
        background-color: #ffffff;
        border-color: var(--biru-utama);
        box-shadow: 0 0 0 0.22rem rgba(37, 99, 235, 0.14);
    }

    .adm-laporan .preset-strip {
        scrollbar-width: none;
    }

    .adm-laporan .preset-strip::-webkit-scrollbar {
        display: none;
    }

    .adm-laporan .btn-preset {
        border-radius: 999px;
        border: 1px solid #e2e8f0;
        background-color: #f8fafc;
        color: #475569;
        font-size: 0.74rem;
        font-weight: 600;
        padding: 0.34rem 0.85rem;
        text-decoration: none;
        white-space: nowrap;
        transition: all 0.15s ease;
    }

    .adm-laporan .btn-preset:hover {
        background-color: #eff6ff;
        border-color: #bfdbfe;
        color: #1d4ed8;
    }

    /* Tabel Laporan Desktop */
    .adm-laporan .tabel-lap thead th {
        background-color: #f8fafc;
        color: #64748b;
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        border-top: 1px solid var(--garis-halus);
        border-bottom: 1px solid var(--garis-halus);
        padding: 0.82rem 1.15rem;
        white-space: nowrap;
    }

    .adm-laporan .tabel-lap tbody td {
        padding: 0.9rem 1.15rem;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
        font-size: 0.84rem;
    }

    .adm-laporan .tabel-lap tbody tr {
        transition: background-color 0.15s ease;
    }

    .adm-laporan .tabel-lap tbody tr:last-child td {
        border-bottom: 0;
    }

    .adm-laporan .tabel-lap tbody tr:hover {
        background-color: #f8fafc;
    }

    /* Kartu List Mobile (< md) */
    .adm-laporan .mobile-lap-item {
        padding: 0.95rem 1rem;
        border-bottom: 1px solid #f1f5f9;
        transition: background-color 0.15s ease;
    }

    .adm-laporan .mobile-lap-item:last-child {
        border-bottom: 0;
    }

    .adm-laporan .mobile-lap-item:hover {
        background-color: #f8fafc;
    }

    /* Badge Angka */
    .adm-laporan .pill-angka {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 2.1rem;
        padding: 0.25rem 0.65rem;
        border-radius: 999px;
        font-size: 0.75rem;
        font-weight: 700;
    }

    @media (max-width: 575.98px) {
        .adm-laporan .hero-header {
            border-radius: 18px;
        }
        .adm-laporan .kartu-ringkas {
            border-radius: 16px;
            padding: 0.95rem 1rem;
        }
        .adm-laporan .kartu-panel {
            border-radius: 18px;
        }
    }
</style>
@endpush

@section('isi')
@php
    $tglDari = (isset($dari) && $dari instanceof \DateTimeInterface)
        ? \Carbon\Carbon::instance($dari)
        : \Carbon\Carbon::parse($dari ?? now())->startOfDay();

    $tglSampai = (isset($sampai) && $sampai instanceof \DateTimeInterface)
        ? \Carbon\Carbon::instance($sampai)
        : \Carbon\Carbon::parse($sampai ?? now())->endOfDay();

    $strDari = $tglDari->format('Y-m-d');
    $strSampai = $tglSampai->format('Y-m-d');

    $labelPeriode = $strDari === $strSampai
        ? $tglDari->locale('id')->translatedFormat('d F Y')
        : $tglDari->locale('id')->translatedFormat('d M Y') . ' – ' . $tglSampai->locale('id')->translatedFormat('d M Y');

    $ringkasData = is_array($ringkas ?? null) ? $ringkas : [];
    $tungguVal = data_get($ringkasData, 'tunggu');
    $durasiVal = data_get($ringkasData, 'durasi');

    $kartuRingkas = [
        [
            'label'      => 'Total tiket',
            'ket'        => 'Seluruh antrean masuk',
            'nilai'      => data_get($ringkasData, 'total', 0),
            'satuan'     => '',
            'ikon'       => 'bi-ticket-perforated-fill',
            'warna_ikon' => 'bg-primary bg-opacity-10 text-primary',
        ],
        [
            'label'      => 'Selesai',
            'ket'        => 'Berhasil dilayani',
            'nilai'      => data_get($ringkasData, 'selesai', 0),
            'satuan'     => '',
            'ikon'       => 'bi-check-circle-fill',
            'warna_ikon' => 'bg-success bg-opacity-10 text-success',
        ],
        [
            'label'      => 'Dibatalkan',
            'ket'        => 'Tiket batal / terlewat',
            'nilai'      => data_get($ringkasData, 'batal', 0),
            'satuan'     => '',
            'ikon'       => 'bi-x-circle-fill',
            'warna_ikon' => 'bg-danger bg-opacity-10 text-danger',
        ],
        [
            'label'      => 'Rata-rata tunggu',
            'ket'        => 'Waktu sebelum dipanggil',
            'nilai'      => $tungguVal !== null ? $tungguVal : '—',
            'satuan'     => $tungguVal !== null ? 'mnt' : '',
            'ikon'       => 'bi-hourglass-split',
            'warna_ikon' => 'bg-warning bg-opacity-10 text-warning',
        ],
        [
            'label'      => 'Rata-rata layanan',
            'ket'        => 'Durasi pelayanan loket',
            'nilai'      => $durasiVal !== null ? $durasiVal : '—',
            'satuan'     => $durasiVal !== null ? 'mnt' : '',
            'ikon'       => 'bi-stopwatch-fill',
            'warna_ikon' => 'bg-info bg-opacity-10 text-info',
        ],
    ];

    $dataPerLayanan = $perLayanan ?? collect();
    $dataPerLoket = $perLoket ?? collect();
    $dataPerHari = $perHari ?? collect();

    $urlUnduhCsv = \Illuminate\Support\Facades\Route::has('admin.laporan.unduh')
        ? route('admin.laporan.unduh', ['dari' => $strDari, 'sampai' => $strSampai])
        : '#';

    $hariIniStr = now()->format('Y-m-d');
    $tujuhHariStr = now()->subDays(6)->format('Y-m-d');
    $awalBulanStr = now()->startOfMonth()->format('Y-m-d');
@endphp

<div class="adm-laporan">

    {{-- Hero Header --}}
    <div class="hero-header p-3 p-sm-4 mb-4 text-white shadow-sm">
        <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3 position-relative" style="z-index: 1;">
            <div>
                <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill bg-white bg-opacity-10 text-info small fw-semibold mb-2">
                    <i class="bi bi-bar-chart-line-fill"></i>
                    <span>Analitik &amp; Rekapitulasi</span>
                </div>
                <h1 class="h4 fw-bold mb-1" style="letter-spacing: -0.02em;">Laporan Pelayanan Antrian</h1>
                <p class="text-white-50 small mb-0">
                    Periode aktif: <span class="text-white fw-semibold">{{ $labelPeriode }}</span>
                </p>
            </div>

            @if (\Illuminate\Support\Facades\Route::has('admin.laporan.unduh'))
                <div class="flex-shrink-0">
                    <a href="{{ $urlUnduhCsv }}" class="btn-unduh-csv w-100 w-lg-auto d-inline-flex align-items-center justify-content-center gap-2">
                        <i class="bi bi-file-earmark-spreadsheet-fill"></i>
                        <span>Ekspor Laporan (CSV)</span>
                    </a>
                </div>
            @endif
        </div>
    </div>

    {{-- Filter Rentang Tanggal --}}
    <form method="GET" class="kartu-panel p-3 p-sm-4 mb-4">
        <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2 mb-3">
            <div class="d-flex align-items-center gap-2">
                <span class="rounded-2 bg-primary bg-opacity-10 text-primary d-inline-flex align-items-center justify-content-center" style="width: 28px; height: 28px;">
                    <i class="bi bi-funnel-fill small"></i>
                </span>
                <h2 class="h6 fw-bold mb-0">Filter Periode Laporan</h2>
            </div>

            {{-- Pintasan Rentang Cepat --}}
            <div class="preset-strip d-flex align-items-center overflow-x-auto pb-1 pb-sm-0" style="gap: 0.4rem;">
                <a href="{{ url()->current() }}?dari={{ $hariIniStr }}&sampai={{ $hariIniStr }}" class="btn-preset">
                    Hari Ini
                </a>
                <a href="{{ url()->current() }}?dari={{ $tujuhHariStr }}&sampai={{ $hariIniStr }}" class="btn-preset">
                    7 Hari Terakhir
                </a>
                <a href="{{ url()->current() }}?dari={{ $awalBulanStr }}&sampai={{ $hariIniStr }}" class="btn-preset">
                    Bulan Ini
                </a>
            </div>
        </div>

        <div class="row g-2 g-sm-3 align-items-end">
            <div class="col-6 col-md-4 col-lg-3">
                <label for="dari" class="form-label fw-semibold mb-1" style="font-size: 0.78rem;">Dari tanggal</label>
                <input id="dari"
                       type="date"
                       name="dari"
                       value="{{ request('dari', $strDari) }}"
                       class="form-control input-tanggal">
            </div>

            <div class="col-6 col-md-4 col-lg-3">
                <label for="sampai" class="form-label fw-semibold mb-1" style="font-size: 0.78rem;">Sampai tanggal</label>
                <input id="sampai"
                       type="date"
                       name="sampai"
                       value="{{ request('sampai', $strSampai) }}"
                       class="form-control input-tanggal">
            </div>

            <div class="col-12 col-md-4 col-lg-auto d-grid d-sm-flex flex-wrap gap-2 mt-2 mt-md-0">
                <button type="submit" class="btn btn-biru-utama d-inline-flex align-items-center justify-content-center gap-2">
                    <i class="bi bi-search"></i>
                    <span>Tampilkan</span>
                </button>

                @if (\Illuminate\Support\Facades\Route::has('admin.laporan.unduh'))
                    <a href="{{ $urlUnduhCsv }}" class="btn-unduh-csv-outline d-inline-flex align-items-center justify-content-center gap-2">
                        <i class="bi bi-download" aria-hidden="true"></i>
                        <span>Unduh CSV</span>
                    </a>
                @endif
            </div>
        </div>

        @error('sampai')
            <div class="text-danger fw-medium mt-2 d-flex align-items-center gap-1" style="font-size: 0.78rem;">
                <i class="bi bi-exclamation-circle-fill"></i>
                <span>{{ $message }}</span>
            </div>
        @enderror
    </form>

    {{-- 5 Kartu Ringkasan KPI --}}
    <div class="row g-2 g-sm-3 g-md-4 mb-4">
        @foreach ($kartuRingkas as $kr)
            <div class="{{ $loop->last ? 'col-12 col-md-4 col-xl' : 'col-6 col-md-4 col-xl' }}">
                <div class="kartu-ringkas h-100 d-flex flex-column justify-content-between">
                    <div class="d-flex align-items-start justify-content-between gap-2 mb-2 mb-sm-3">
                        <div class="min-w-0">
                            <div class="fw-semibold text-truncate" style="font-size: 0.75rem; color: var(--teks-sekunder);">{{ $kr['label'] }}</div>
                            <div class="angka-ringkas mt-1">
                                {{ $kr['nilai'] }}
                                @if ($kr['satuan'] !== '')
                                    <span class="fw-semibold" style="font-size: 0.8rem; color: var(--teks-muted);">{{ $kr['satuan'] }}</span>
                                @endif
                            </div>
                        </div>
                        <span class="ikon-ringkas {{ $kr['warna_ikon'] }} {{ $loop->last ? '' : 'd-none d-sm-inline-flex' }}">
                            <i class="bi {{ $kr['ikon'] }} fs-5" aria-hidden="true"></i>
                        </span>
                    </div>
                    <div class="pt-2 border-top border-light" style="font-size: 0.71rem; color: var(--teks-muted);">
                        {{ $kr['ket'] }}
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Rekap Per Layanan & Per Loket --}}
    <div class="row g-3 g-md-4 mb-4">
        {{-- Rekap Per Layanan --}}
        <div class="col-12 col-xl-6">
            <section class="kartu-panel overflow-hidden h-100">
                <div class="p-3 p-sm-4 border-bottom d-flex align-items-center justify-content-between gap-2"
                     style="border-color: var(--garis-halus) !important;">
                    <div class="d-flex align-items-center gap-2">
                        <span class="rounded-3 bg-primary bg-opacity-10 text-primary d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width: 34px; height: 34px;">
                            <i class="bi bi-grid-fill"></i>
                        </span>
                        <div>
                            <h2 class="h6 fw-bold mb-0">Rekap Per Layanan</h2>
                            <div style="font-size: 0.73rem; color: var(--teks-muted);">Distribusi tiket berdasarkan kategori</div>
                        </div>
                    </div>
                </div>

                @if (count($dataPerLayanan) === 0)
                    <div class="text-center py-5 px-3">
                        <i class="bi bi-inbox fs-4 text-muted d-block mb-2"></i>
                        <span class="small" style="color: var(--teks-muted);">Belum ada data layanan pada rentang ini.</span>
                    </div>
                @else
                    {{-- Tampilan Mobile (< md) --}}
                    <div class="d-md-none">
                        @foreach ($dataPerLayanan as $r)
                            @php
                                $totLay = (int) data_get($r, 'total', 0);
                                $selLay = (int) data_get($r, 'selesai', 0);
                                $batLay = (int) data_get($r, 'batal', 0);
                                $persenLay = $totLay > 0 ? round(($selLay / $totLay) * 100) : 0;
                            @endphp
                            <div class="mobile-lap-item">
                                <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                                    <div class="fw-bold text-dark text-truncate">{{ data_get($r, 'nama', '-') }}</div>
                                    <span class="fw-semibold text-success flex-shrink-0" style="font-size: 0.75rem;">{{ $persenLay }}% selesai</span>
                                </div>

                                <div class="progress rounded-pill mb-2" style="height: 6px; background-color: #f1f5f9;">
                                    <div class="progress-bar bg-success rounded-pill"
                                         role="progressbar"
                                         @style(['width: ' . $persenLay . '%'])></div>
                                </div>

                                <div class="d-flex flex-wrap align-items-center gap-2 pt-1">
                                    <span class="pill-angka bg-primary bg-opacity-10 text-primary">Total: {{ $totLay }}</span>
                                    <span class="pill-angka bg-success bg-opacity-10 text-success">Selesai: {{ $selLay }}</span>
                                    <span class="pill-angka bg-danger bg-opacity-10 text-danger">Batal: {{ $batLay }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    {{-- Tampilan Desktop (>= md) --}}
                    <div class="table-responsive d-none d-md-block">
                        <table class="table tabel-lap mb-0">
                            <thead>
                                <tr>
                                    <th>Layanan</th>
                                    <th class="text-center">Total</th>
                                    <th class="text-center">Selesai</th>
                                    <th class="text-center">Batal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($dataPerLayanan as $r)
                                    @php
                                        $totLay = (int) data_get($r, 'total', 0);
                                        $selLay = (int) data_get($r, 'selesai', 0);
                                        $batLay = (int) data_get($r, 'batal', 0);
                                        $persenLay = $totLay > 0 ? round(($selLay / $totLay) * 100) : 0;
                                    @endphp
                                    <tr>
                                        <td>
                                            <div class="fw-bold text-dark">{{ data_get($r, 'nama', '-') }}</div>
                                            <div class="d-flex align-items-center gap-2 mt-1">
                                                <div class="progress flex-grow-1 rounded-pill" style="height: 5px; max-width: 110px; background-color: #f1f5f9;">
                                                    <div class="progress-bar bg-success rounded-pill"
                                                         role="progressbar"
                                                         @style(['width: ' . $persenLay . '%'])></div>
                                                </div>
                                                <span style="font-size: 0.7rem; color: var(--teks-muted);">{{ $persenLay }}% selesai</span>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <span class="pill-angka bg-primary bg-opacity-10 text-primary">{{ $totLay }}</span>
                                        </td>
                                        <td class="text-center">
                                            <span class="pill-angka bg-success bg-opacity-10 text-success">{{ $selLay }}</span>
                                        </td>
                                        <td class="text-center">
                                            <span class="pill-angka bg-danger bg-opacity-10 text-danger">{{ $batLay }}</span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </section>
        </div>

        {{-- Performa Per Loket --}}
        <div class="col-12 col-xl-6">
            <section class="kartu-panel overflow-hidden h-100">
                <div class="p-3 p-sm-4 border-bottom d-flex align-items-center justify-content-between gap-2"
                     style="border-color: var(--garis-halus) !important;">
                    <div class="d-flex align-items-center gap-2">
                        <span class="rounded-3 bg-info bg-opacity-10 text-info d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width: 34px; height: 34px;">
                            <i class="bi bi-display-fill"></i>
                        </span>
                        <div>
                            <h2 class="h6 fw-bold mb-0">Performa Per Loket</h2>
                            <div style="font-size: 0.73rem; color: var(--teks-muted);">Jumlah tiket selesai &amp; kecepatan rata-rata</div>
                        </div>
                    </div>
                </div>

                @if (count($dataPerLoket) === 0)
                    <div class="text-center py-5 px-3">
                        <i class="bi bi-display fs-4 text-muted d-block mb-2"></i>
                        <span class="small" style="color: var(--teks-muted);">Belum ada antrean selesai pada rentang ini.</span>
                    </div>
                @else
                    {{-- Tampilan Mobile (< md) --}}
                    <div class="d-md-none">
                        @foreach ($dataPerLoket as $r)
                            @php
                                $rataLoket = data_get($r, 'rata');
                            @endphp
                            <div class="mobile-lap-item d-flex align-items-center justify-content-between gap-2">
                                <div class="d-flex align-items-center gap-2 min-w-0">
                                    <span class="rounded-2 bg-light text-secondary p-2 d-inline-flex border flex-shrink-0">
                                        <i class="bi bi-shop-window small"></i>
                                    </span>
                                    <div class="min-w-0">
                                        <div class="fw-bold text-dark text-truncate">{{ data_get($r, 'nama', '-') }}</div>
                                        <div class="text-muted mt-1" style="font-size: 0.74rem;">
                                            @if ($rataLoket !== null)
                                                <i class="bi bi-clock text-warning me-1"></i>Rata-rata {{ $rataLoket }} menit
                                            @else
                                                Rata-rata durasi belum tersedia
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <span class="pill-angka bg-success bg-opacity-10 text-success flex-shrink-0">
                                    {{ data_get($r, 'selesai', 0) }} tiket
                                </span>
                            </div>
                        @endforeach
                    </div>

                    {{-- Tampilan Desktop (>= md) --}}
                    <div class="table-responsive d-none d-md-block">
                        <table class="table tabel-lap mb-0">
                            <thead>
                                <tr>
                                    <th>Loket</th>
                                    <th class="text-center">Selesai</th>
                                    <th class="text-end">Rata-rata Layanan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($dataPerLoket as $r)
                                    @php
                                        $rataLoket = data_get($r, 'rata');
                                    @endphp
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <span class="rounded-2 bg-light text-secondary p-2 d-inline-flex border">
                                                    <i class="bi bi-shop-window small"></i>
                                                </span>
                                                <span class="fw-bold text-dark">{{ data_get($r, 'nama', '-') }}</span>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <span class="pill-angka bg-success bg-opacity-10 text-success">
                                                {{ data_get($r, 'selesai', 0) }} tiket
                                            </span>
                                        </td>
                                        <td class="text-end">
                                            @if ($rataLoket !== null)
                                                <span class="badge rounded-pill bg-warning bg-opacity-10 text-warning fw-semibold px-3 py-2">
                                                    <i class="bi bi-clock me-1"></i>{{ $rataLoket }} menit
                                                </span>
                                            @else
                                                <span class="text-muted">—</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </section>
        </div>
    </div>

    {{-- Rekapitulasi Harian --}}
    <section class="kartu-panel overflow-hidden">
        <div class="p-3 p-sm-4 border-bottom d-flex flex-wrap align-items-center justify-content-between gap-2"
             style="border-color: var(--garis-halus) !important;">
            <div class="d-flex align-items-center gap-2">
                <span class="rounded-3 bg-primary bg-opacity-10 text-primary d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width: 34px; height: 34px;">
                    <i class="bi bi-calendar3"></i>
                </span>
                <div>
                    <h2 class="h6 fw-bold mb-0">Rekapitulasi Harian</h2>
                    <div style="font-size: 0.73rem; color: var(--teks-muted);">Rincian volume antrean per hari dalam periode terpilih</div>
                </div>
            </div>
            <span class="badge bg-light text-secondary border fw-normal px-3 py-2 rounded-pill">
                {{ count($dataPerHari) }} hari tercatat
            </span>
        </div>

        @if (count($dataPerHari) === 0)
            <div class="text-center py-5 px-3">
                <i class="bi bi-calendar-x fs-4 text-muted d-block mb-2"></i>
                <span class="small" style="color: var(--teks-muted);">Belum ada data harian pada rentang tanggal ini.</span>
            </div>
        @else
            {{-- Tampilan Mobile (< md) --}}
            <div class="d-md-none">
                @foreach ($dataPerHari as $r)
                    @php
                        $tglRow = data_get($r, 'tanggal');
                        if ($tglRow instanceof \DateTimeInterface) {
                            $labelTanggal = \Carbon\Carbon::instance($tglRow)->locale('id')->translatedFormat('l, j F Y');
                        } elseif (is_string($tglRow) && $tglRow !== '') {
                            $labelTanggal = \Carbon\Carbon::parse($tglRow)->locale('id')->translatedFormat('l, j F Y');
                        } else {
                            $labelTanggal = '-';
                        }

                        $totHari = (int) data_get($r, 'total', 0);
                        $selHari = (int) data_get($r, 'selesai', 0);
                        $batHari = (int) data_get($r, 'batal', 0);
                        $persenHari = $totHari > 0 ? round(($selHari / $totHari) * 100) : 0;
                    @endphp
                    <div class="mobile-lap-item">
                        <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                            <div class="d-flex align-items-center gap-2 min-w-0">
                                <i class="bi bi-calendar-check text-primary flex-shrink-0"></i>
                                <span class="fw-bold text-dark text-truncate" style="font-size: 0.86rem;">{{ $labelTanggal }}</span>
                            </div>
                            <span class="fw-bold text-success flex-shrink-0" style="font-size: 0.76rem;">{{ $persenHari }}%</span>
                        </div>

                        <div class="progress rounded-pill mb-2" style="height: 6px; background-color: #f1f5f9;">
                            <div class="progress-bar bg-success rounded-pill"
                                 role="progressbar"
                                 @style(['width: ' . $persenHari . '%'])></div>
                        </div>

                        <div class="d-flex flex-wrap align-items-center gap-2 pt-1">
                            <span class="pill-angka bg-primary bg-opacity-10 text-primary">Total: {{ $totHari }}</span>
                            <span class="pill-angka bg-success bg-opacity-10 text-success">Selesai: {{ $selHari }}</span>
                            <span class="pill-angka bg-danger bg-opacity-10 text-danger">Batal: {{ $batHari }}</span>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Tampilan Desktop (>= md) --}}
            <div class="table-responsive d-none d-md-block">
                <table class="table tabel-lap mb-0">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th class="text-center">Total</th>
                            <th class="text-center">Selesai</th>
                            <th class="text-center">Batal</th>
                            <th class="text-end">Rasio Selesai</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($dataPerHari as $r)
                            @php
                                $tglRow = data_get($r, 'tanggal');
                                if ($tglRow instanceof \DateTimeInterface) {
                                    $labelTanggal = \Carbon\Carbon::instance($tglRow)->locale('id')->translatedFormat('l, j F Y');
                                } elseif (is_string($tglRow) && $tglRow !== '') {
                                    $labelTanggal = \Carbon\Carbon::parse($tglRow)->locale('id')->translatedFormat('l, j F Y');
                                } else {
                                    $labelTanggal = '-';
                                }

                                $totHari = (int) data_get($r, 'total', 0);
                                $selHari = (int) data_get($r, 'selesai', 0);
                                $batHari = (int) data_get($r, 'batal', 0);
                                $persenHari = $totHari > 0 ? round(($selHari / $totHari) * 100) : 0;
                            @endphp
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <i class="bi bi-calendar-check text-primary"></i>
                                        <span class="fw-bold text-dark">{{ $labelTanggal }}</span>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <span class="pill-angka bg-primary bg-opacity-10 text-primary">{{ $totHari }}</span>
                                </td>
                                <td class="text-center">
                                    <span class="pill-angka bg-success bg-opacity-10 text-success">{{ $selHari }}</span>
                                </td>
                                <td class="text-center">
                                    <span class="pill-angka bg-danger bg-opacity-10 text-danger">{{ $batHari }}</span>
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex align-items-center gap-2">
                                        <div class="progress rounded-pill" style="width: 72px; height: 6px; background-color: #f1f5f9;">
                                            <div class="progress-bar bg-success rounded-pill"
                                                 role="progressbar"
                                                 @style(['width: ' . $persenHari . '%'])></div>
                                        </div>
                                        <span class="fw-semibold text-secondary" style="font-size: 0.76rem; min-width: 2.4rem;">{{ $persenHari }}%</span>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>

</div>
@endsection