<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Portal Loket Petugas • Sistem Antrian Loket</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    <style>
        :root {
            --bg-canvas: #f1f5f9;
            --bg-surface: #ffffff;
            --bg-soft: #f8fafc;
            --ink-primary: #0f172a;
            --ink-secondary: #475569;
            --ink-muted: #94a3b8;
            --line-subtle: rgba(15, 23, 42, 0.08);
            --biru-gelap: #0f172a;
            --biru-utama: #2563eb;
            --biru-hover: #1d4ed8;
            --biru-soft: rgba(37, 99, 235, 0.08);
            --amber-utama: #d97706;
            --amber-soft: rgba(245, 158, 11, 0.12);
            --emerald-utama: #059669;
            --rose-utama: #dc2626;
        }

        *, *::before, *::after {
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            background:
                radial-gradient(circle at 10% 6%, rgba(37, 99, 235, 0.07), transparent 42%),
                radial-gradient(circle at 92% 12%, rgba(15, 23, 42, 0.05), transparent 38%),
                var(--bg-canvas);
            color: var(--ink-primary);
            min-height: 100vh;
        }

        /* Topbar */
        .topbar-aesthetic {
            background: rgba(255, 255, 255, 0.88);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border-bottom: 1px solid var(--line-subtle);
            z-index: 1020;
        }

        .brand-mark {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            background: linear-gradient(135deg, #0f172a 0%, #2563eb 100%);
            color: #ffffff;
            box-shadow: 0 6px 16px rgba(37, 99, 235, 0.25);
        }

        .btn-pill-soft {
            border-radius: 999px;
            border: 1px solid rgba(15, 23, 42, 0.1);
            background-color: #ffffff;
            color: var(--ink-secondary);
            font-weight: 600;
            transition: all 0.18s ease;
        }

        .btn-pill-soft:hover {
            background-color: #eff6ff;
            border-color: #bfdbfe;
            color: #1d4ed8;
            transform: translateY(-1px);
        }

        .btn-tv-iklan {
            border-radius: 999px;
            border: none;
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            color: #ffffff;
            font-weight: 700;
            box-shadow: 0 6px 16px -3px rgba(37, 99, 235, 0.35);
            transition: all 0.18s ease;
        }

        .btn-tv-iklan:hover {
            background: linear-gradient(135deg, #1d4ed8 0%, #1e40af 100%);
            color: #ffffff;
            transform: translateY(-1px);
        }

        .btn-logout-soft {
            border-radius: 999px;
            border: 1px solid rgba(220, 38, 38, 0.22);
            background-color: rgba(220, 38, 38, 0.06);
            color: var(--rose-utama);
            font-weight: 600;
            transition: all 0.18s ease;
        }

        .btn-logout-soft:hover {
            background-color: #dc2626;
            border-color: #dc2626;
            color: #ffffff;
        }

        .user-chip {
            background-color: #f8fafc;
            border: 1px solid rgba(15, 23, 42, 0.09);
            border-radius: 999px;
            padding: 0.35rem 0.9rem 0.35rem 0.45rem;
            font-size: 0.78rem;
            font-weight: 600;
            color: var(--ink-primary);
        }

        .user-avatar-mini {
            width: 26px;
            height: 26px;
            border-radius: 50%;
            background: linear-gradient(135deg, #0f172a 0%, #2563eb 100%);
            color: #ffffff;
            font-size: 0.7rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        /* Kartu Utama */
        .card-aesthetic {
            background-color: var(--bg-surface);
            border: 1px solid var(--line-subtle);
            border-radius: 24px;
            box-shadow: 0 12px 32px -6px rgba(15, 23, 42, 0.05);
        }

        .loket-badge-header {
            background-color: #eff6ff;
            border: 1px solid #bfdbfe;
            color: #1d4ed8;
            font-size: 0.76rem;
            font-weight: 700;
            padding: 0.35rem 0.85rem;
            border-radius: 999px;
        }

        .sync-badge {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            color: #64748b;
            font-size: 0.72rem;
            font-weight: 600;
            padding: 0.32rem 0.75rem;
            border-radius: 999px;
        }

        /* Layar Nomor Panggilan (Hero Stage) */
        .hero-stage {
            background: linear-gradient(145deg, #0b1324 0%, #0f172a 45%, #1d4ed8 100%);
            border-radius: 22px;
            color: #ffffff;
            position: relative;
            overflow: hidden;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.14), 0 16px 32px -8px rgba(15, 23, 42, 0.28);
        }

        .hero-stage::before {
            content: "";
            position: absolute;
            width: 280px;
            height: 280px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(59, 130, 246, 0.28), transparent 70%);
            top: -95px;
            right: -65px;
            pointer-events: none;
        }

        .hero-stage::after {
            content: "";
            position: absolute;
            width: 210px;
            height: 210px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(16, 185, 129, 0.16), transparent 70%);
            bottom: -85px;
            left: -50px;
            pointer-events: none;
        }

        .status-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.38rem 0.9rem;
            border-radius: 999px;
            font-size: 0.75rem;
            font-weight: 700;
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.16);
            color: #ffffff;
            position: relative;
            z-index: 1;
            backdrop-filter: blur(6px);
        }

        .status-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            display: inline-block;
        }

        .status-dot-aktif {
            background-color: #10b981;
            box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.28);
        }

        .status-dot-menunggu {
            background-color: #fbbf24;
            box-shadow: 0 0 0 4px rgba(251, 191, 36, 0.22);
        }

        .nomor-display {
            font-size: clamp(3.75rem, 7.5vw, 5.5rem);
            font-weight: 800;
            letter-spacing: -0.03em;
            line-height: 1;
            position: relative;
            z-index: 1;
            text-shadow: 0 6px 20px rgba(0, 0, 0, 0.25);
        }

        .meta-layanan-chip {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.14);
            border-radius: 12px;
            padding: 0.45rem 1rem;
            position: relative;
            z-index: 1;
        }

        /* Tombol Kontrol Petugas */
        .action-btn {
            border-radius: 15px;
            padding: 0.9rem 1rem;
            font-size: 0.82rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            transition: all 0.18s ease;
            width: 100%;
        }

        .action-btn:not(:disabled):hover {
            transform: translateY(-2px);
        }

        .btn-panggil {
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            border: none;
            color: #ffffff;
            box-shadow: 0 8px 18px -4px rgba(37, 99, 235, 0.38);
        }

        .btn-panggil:not(:disabled):hover {
            background: linear-gradient(135deg, #1d4ed8 0%, #1e40af 100%);
            color: #ffffff;
            box-shadow: 0 12px 22px -4px rgba(37, 99, 235, 0.45);
        }

        .btn-ulang {
            background-color: #fffbeb;
            border: 1.5px solid #fde68a;
            color: #b45309;
        }

        .btn-ulang:not(:disabled):hover {
            background-color: #fef3c7;
            border-color: #fcd34d;
            color: #92400e;
        }

        .btn-selesai {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            border: none;
            color: #ffffff;
            box-shadow: 0 8px 18px -4px rgba(16, 185, 129, 0.35);
        }

        .btn-selesai:not(:disabled):hover {
            background: linear-gradient(135deg, #059669 0%, #047857 100%);
            color: #ffffff;
            box-shadow: 0 12px 22px -4px rgba(16, 185, 129, 0.42);
        }

        .action-btn:disabled {
            opacity: 0.42;
            cursor: not-allowed;
            box-shadow: none;
            transform: none !important;
        }

        /* Daftar Antrean Menunggu */
        .queue-item {
            border-radius: 16px;
            padding: 0.9rem 1.05rem;
            transition: all 0.16s ease;
        }

        .queue-item-next {
            background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
            border: 1.5px solid #93c5fd;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.08);
        }

        .queue-item-normal {
            background-color: var(--bg-soft);
            border: 1px solid var(--line-subtle);
        }

        .queue-item-normal:hover {
            background-color: #f1f5f9;
        }

        .nomor-chip-list {
            min-width: 4.4rem;
            padding: 0.35rem 0.65rem;
            border-radius: 11px;
            font-weight: 800;
            font-size: 1.05rem;
            text-align: center;
            letter-spacing: -0.02em;
        }

        .queue-item-next .nomor-chip-list {
            background-color: #2563eb;
            color: #ffffff;
        }

        .queue-item-normal .nomor-chip-list {
            background-color: #ffffff;
            border: 1px solid #e2e8f0;
            color: var(--ink-primary);
        }

        .next-badge {
            background: linear-gradient(135deg, #0f172a 0%, #2563eb 100%);
            color: #ffffff;
            font-size: 0.66rem;
            font-weight: 700;
            padding: 0.22rem 0.65rem;
            border-radius: 999px;
            letter-spacing: 0.03em;
        }

        .queue-scroll {
            max-height: 30rem;
            overflow-y: auto;
        }

        .queue-scroll::-webkit-scrollbar {
            width: 5px;
        }

        .queue-scroll::-webkit-scrollbar-thumb {
            background: rgba(15, 23, 42, 0.15);
            border-radius: 999px;
        }

        .alert-aesthetic {
            border-radius: 16px;
            border: none;
            font-size: 0.85rem;
            font-weight: 500;
            box-shadow: 0 8px 20px -6px rgba(15, 23, 42, 0.08);
        }
    </style>
</head>
<body class="d-flex flex-column">
@php
    $namaPetugas = (string) (data_get($petugas ?? null, 'name') ?? data_get($petugas ?? null, 'nama') ?? 'Petugas');
    $loketPetugas = data_get($petugas ?? null, 'loket');
    $antreanAktif = $aktif ?? null;
    $daftarMenunggu = $menunggu ?? collect();
    $jumlahMenunggu = is_countable($daftarMenunggu) ? count($daftarMenunggu) : 0;

    $dimulaiAt = data_get($antreanAktif, 'dimulai_at');
    $teksMulai = $dimulaiAt instanceof \DateTimeInterface
        ? \Carbon\Carbon::instance($dimulaiAt)->format('H.i')
        : (is_string($dimulaiAt) && $dimulaiAt !== '' ? \Carbon\Carbon::parse($dimulaiAt)->format('H.i') : '--.--');
    $timestampMulai = $dimulaiAt instanceof \DateTimeInterface
        ? \Carbon\Carbon::instance($dimulaiAt)->timestamp
        : (is_string($dimulaiAt) && $dimulaiAt !== '' ? \Carbon\Carbon::parse($dimulaiAt)->timestamp : 0);
@endphp

{{-- Topbar --}}
<header class="topbar-aesthetic sticky-top">
    <div class="container py-3 d-flex align-items-center justify-content-between gap-3" style="max-width: 76rem;">
        <div class="d-flex align-items-center gap-3">
            <span class="brand-mark d-inline-flex align-items-center justify-content-center flex-shrink-0">
                <i data-lucide="headset" style="width: 19px; height: 19px;"></i>
            </span>
            <div class="lh-sm">
                <div class="d-flex align-items-center gap-2">
                    <h1 class="h6 fw-bold mb-0" style="color: var(--ink-primary);">Portal Loket Petugas</h1>
                    @if ($loketPetugas)
                        <span class="badge rounded-pill bg-primary bg-opacity-10 text-primary d-none d-md-inline-block" style="font-size: 0.68rem;">
                            {{ $loketPetugas }}
                        </span>
                    @endif
                </div>
                <div class="d-none d-sm-block mt-0.5" style="font-size: 0.72rem; color: var(--ink-muted);">
                    Sistem Antrian Loket Pengadilan &bull; Kota Metro
                </div>
            </div>
        </div>

        <div class="d-flex align-items-center gap-2 flex-wrap justify-content-end">
            @if (\Illuminate\Support\Facades\Route::has('tv.iklan'))
                <a href="{{ route('tv.iklan') }}"
                   target="_blank"
                   class="btn btn-tv-iklan btn-sm px-3 py-2 d-inline-flex align-items-center gap-1.5 text-decoration-none"
                   style="font-size: 0.76rem; gap: 0.4rem;">
                    <i data-lucide="tv" style="width: 14px; height: 14px;"></i>
                    <span>TV Iklan</span>
                </a>
            @endif

            @if (\Illuminate\Support\Facades\Route::has('beranda'))
                <a href="{{ route('beranda') }}"
                   class="btn btn-pill-soft btn-sm px-3 py-2 d-none d-sm-inline-flex align-items-center gap-1.5 text-decoration-none"
                   style="font-size: 0.76rem; gap: 0.4rem;">
                    <i data-lucide="home" style="width: 14px; height: 14px;"></i>
                    <span>Beranda</span>
                </a>
            @endif

            <span class="user-chip d-none d-md-inline-flex align-items-center gap-2">
                <span class="user-avatar-mini">{{ strtoupper(mb_substr($namaPetugas, 0, 1)) }}</span>
                <span>{{ $namaPetugas }}</span>
            </span>

            @if (\Illuminate\Support\Facades\Route::has('keluar'))
                <form method="POST" action="{{ route('keluar') }}" class="m-0">
                    @csrf
                    <button type="submit"
                            class="btn btn-logout-soft btn-sm px-3 py-2 d-inline-flex align-items-center gap-1.5"
                            style="font-size: 0.76rem; gap: 0.4rem;">
                        <i data-lucide="log-out" style="width: 14px; height: 14px;"></i>
                        <span>Keluar</span>
                    </button>
                </form>
            @endif
        </div>
    </div>
</header>

{{-- Konten Utama --}}
<main class="flex-grow-1 container py-4 py-md-5" style="max-width: 76rem;">
    @if (session('sukses'))
        <div class="alert alert-aesthetic alert-success alert-dismissible fade show d-flex align-items-center gap-2 px-4 py-3 mb-4" role="alert">
            <i data-lucide="check-circle-2" style="width: 18px; height: 18px;" class="flex-shrink-0"></i>
            <div class="flex-grow-1">{{ session('sukses') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    @if (session('galat'))
        <div class="alert alert-aesthetic alert-danger alert-dismissible fade show d-flex align-items-center gap-2 px-4 py-3 mb-4" role="alert">
            <i data-lucide="alert-triangle" style="width: 18px; height: 18px;" class="flex-shrink-0"></i>
            <div class="flex-grow-1">{{ session('galat') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    <div id="portal">
        @if (! $loketPetugas)
            <div class="card-aesthetic px-4 py-5 text-center">
                <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3"
                     style="width: 58px; height: 58px; background-color: var(--biru-soft); color: var(--biru-utama);">
                    <i data-lucide="compass" style="width: 26px; height: 26px;"></i>
                </div>
                <h2 class="h6 fw-bold mb-1" style="color: var(--ink-primary);">Akun Anda Belum Ditempatkan di Loket</h2>
                <p class="mb-0 mx-auto" style="font-size: 0.82rem; color: var(--ink-secondary); max-width: 380px;">
                    Silakan hubungi administrator untuk mengatur penugasan loket Anda sebelum mulai memanggil antrean.
                </p>
            </div>
        @else
            <div class="row g-4 align-items-start">

                {{-- Panel Kiri: Layar Panggilan & Kontrol Loket --}}
                <div class="col-lg-7">
                    <section class="card-aesthetic p-4 p-sm-5">
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
                            <div class="d-flex align-items-center gap-2">
                                <span class="loket-badge-header d-inline-flex align-items-center gap-1.5" style="gap: 0.4rem;">
                                    <i data-lucide="monitor" style="width: 14px; height: 14px;"></i>
                                    <span>{{ $loketPetugas }}</span>
                                </span>
                                <h2 class="h6 fw-bold mb-0 d-none d-sm-inline" style="color: var(--ink-primary);">
                                    Panel Panggilan
                                </h2>
                            </div>

                            <span class="sync-badge d-inline-flex align-items-center gap-1.5" style="gap: 0.35rem;">
                                <i data-lucide="refresh-cw" style="width: 12px; height: 12px;"></i>
                                <span>Sinkron 5 dtk</span>
                            </span>
                        </div>

                        {{-- Hero Stage Nomor Antrean --}}
                        <div class="hero-stage text-center py-5 px-4">
                            <div class="status-pill">
                                @if ($antreanAktif)
                                    <span class="status-dot status-dot-aktif"></span>
                                    <span>Sedang Melayani Pengunjung</span>
                                @else
                                    <span class="status-dot status-dot-menunggu"></span>
                                    <span>Loket Siap &bull; Belum Ada Antrean Aktif</span>
                                @endif
                            </div>

                            <div class="nomor-display mt-3">{{ data_get($antreanAktif, 'nomor') ?? '—' }}</div>

                            @if ($antreanAktif)
                                <div class="mt-3">
                                    <div class="meta-layanan-chip">
                                        <i data-lucide="layers" style="width: 15px; height: 15px; color: #93c5fd;"></i>
                                        <span class="fw-bold" style="font-size: 0.88rem; color: #ffffff;">
                                            {{ data_get($antreanAktif, 'layanan.nama') ?? '-' }}
                                        </span>
                                    </div>
                                </div>
                                <div class="mt-2.5 d-flex align-items-center justify-content-center gap-2" style="font-size: 0.78rem; color: rgba(255, 255, 255, 0.78); position: relative; z-index: 1; margin-top: 0.65rem;">
                                    <span>Mulai pukul <strong>{{ $teksMulai }}</strong></span>
                                    <span>&bull;</span>
                                    <span>Durasi <strong id="durasi" data-mulai="{{ $timestampMulai }}">00:00</strong></span>
                                </div>
                            @else
                                <div class="mt-3" style="font-size: 0.8rem; color: rgba(255, 255, 255, 0.68); position: relative; z-index: 1;">
                                    Tekan tombol <strong>Panggil Berikutnya</strong> di bawah untuk memanggil nomor antrean.
                                </div>
                            @endif
                        </div>

                        {{-- 3 Tombol Aksi Utama --}}
                        <div class="row g-2.5 mt-3" style="--bs-gutter-y: 0.75rem; --bs-gutter-x: 0.75rem;">
                            <div class="col-12 col-sm-4">
                                <form method="POST" action="{{ \Illuminate\Support\Facades\Route::has('petugas.panggil') ? route('petugas.panggil') : '#' }}" class="m-0">
                                    @csrf
                                    <button type="submit"
                                            @disabled($antreanAktif || $jumlahMenunggu === 0)
                                            class="action-btn btn-panggil">
                                        <i data-lucide="megaphone" style="width: 16px; height: 16px;"></i>
                                        <span>Panggil Berikutnya</span>
                                    </button>
                                </form>
                            </div>

                            <div class="col-6 col-sm-4">
                                <form method="POST" action="{{ \Illuminate\Support\Facades\Route::has('petugas.ulang') ? route('petugas.ulang') : '#' }}" class="m-0">
                                    @csrf
                                    <button type="submit"
                                            @disabled(! $antreanAktif)
                                            class="action-btn btn-ulang">
                                        <i data-lucide="volume-2" style="width: 16px; height: 16px;"></i>
                                        <span>Panggil Ulang</span>
                                    </button>
                                </form>
                            </div>

                            <div class="col-6 col-sm-4">
                                <form method="POST" action="{{ \Illuminate\Support\Facades\Route::has('petugas.selesai') ? route('petugas.selesai') : '#' }}" class="m-0">
                                    @csrf
                                    <button type="submit"
                                            @disabled(! $antreanAktif)
                                            class="action-btn btn-selesai">
                                        <i data-lucide="check-circle-2" style="width: 16px; height: 16px;"></i>
                                        <span>Selesaikan</span>
                                    </button>
                                </form>
                            </div>
                        </div>

                        <div class="d-flex align-items-center justify-content-center gap-1.5 mt-4 pt-3 border-top border-light" style="font-size: 0.75rem; color: var(--ink-muted); gap: 0.4rem;">
                            <i data-lucide="info" style="width: 14px; height: 14px;"></i>
                            <span>Selesaikan layanan yang aktif sebelum memanggil nomor antrean berikutnya.</span>
                        </div>
                    </section>
                </div>

                {{-- Panel Kanan: Daftar Antrean Menunggu --}}
                <div class="col-lg-5">
                    <section class="card-aesthetic p-4">
                        <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom border-light">
                            <div class="d-flex align-items-center gap-2">
                                <span class="rounded-2 bg-primary bg-opacity-10 text-primary p-1.5 d-inline-flex">
                                    <i data-lucide="users" style="width: 16px; height: 16px;"></i>
                                </span>
                                <h2 class="h6 fw-bold mb-0" style="color: var(--ink-primary);">Antrean Menunggu</h2>
                            </div>
                            <span class="badge rounded-pill px-3 py-1.5"
                                  style="background-color: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; font-size: 0.74rem; font-weight: 700;">
                                {{ $jumlahMenunggu }} antrean
                            </span>
                        </div>

                        @if ($jumlahMenunggu === 0)
                            <div class="rounded-4 px-4 py-5 text-center" style="background-color: var(--bg-soft); border: 1.5px dashed rgba(15, 23, 42, 0.12);">
                                <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-white shadow-sm text-muted mb-2.5" style="width: 44px; height: 44px;">
                                    <i data-lucide="inbox" style="width: 20px; height: 20px;"></i>
                                </div>
                                <p class="fw-bold mb-1" style="font-size: 0.85rem; color: var(--ink-primary);">Belum ada antrean menunggu</p>
                                <p class="mb-0" style="font-size: 0.75rem; color: var(--ink-secondary);">
                                    Tiket baru yang diambil pengunjung akan otomatis muncul di sini.
                                </p>
                            </div>
                        @else
                            <ul class="list-unstyled queue-scroll d-flex flex-column mb-0 pe-1" style="gap: 0.65rem;">
                                @foreach ($daftarMenunggu as $i => $a)
                                    @php
                                        $diterbitkanAt = data_get($a, 'diterbitkan_at');
                                        $teksMasuk = $diterbitkanAt instanceof \DateTimeInterface
                                            ? \Carbon\Carbon::instance($diterbitkanAt)->format('H.i')
                                            : (is_string($diterbitkanAt) && $diterbitkanAt !== '' ? \Carbon\Carbon::parse($diterbitkanAt)->format('H.i') : '--.--');
                                    @endphp
                                    <li class="queue-item d-flex align-items-center justify-content-between gap-2 {{ $i === 0 ? 'queue-item-next' : 'queue-item-normal' }}">
                                        <div class="d-flex align-items-center gap-3 min-w-0">
                                            <span class="nomor-chip-list flex-shrink-0">
                                                {{ data_get($a, 'nomor') ?? '-' }}
                                            </span>
                                            <div class="min-w-0">
                                                <div class="fw-bold text-dark text-truncate" style="font-size: 0.84rem;">
                                                    {{ data_get($a, 'layanan.nama') ?? '-' }}
                                                </div>
                                                <div class="d-flex align-items-center gap-1 mt-0.5" style="font-size: 0.72rem; color: var(--ink-muted);">
                                                    <i data-lucide="clock" style="width: 11px; height: 11px;"></i>
                                                    <span>Masuk {{ $teksMasuk }}</span>
                                                </div>
                                            </div>
                                        </div>

                                        @if ($i === 0)
                                            <span class="next-badge flex-shrink-0">Berikutnya</span>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </section>
                </div>

            </div>
        @endif
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/lucide@0.460.0/dist/umd/lucide.min.js"
        onerror="this.onerror=null;this.src='https://unpkg.com/lucide@0.460.0/dist/umd/lucide.min.js';"></script>
<script>
    (function () {
        const portal = document.getElementById('portal');
        let bekerja = false;

        function renderIkon() {
            try {
                if (window.lucide && typeof window.lucide.createIcons === 'function') {
                    window.lucide.createIcons();
                }
            } catch (e) {
                console.warn('Lucide belum siap:', e);
            }
        }

        function perbaruiDurasi() {
            const el = document.getElementById('durasi');
            if (!el) return;

            const mulai = Number(el.getAttribute('data-mulai') || 0);
            if (!mulai) return;

            const detik = Math.max(0, Math.floor(Date.now() / 1000) - mulai);
            const menit = String(Math.floor(detik / 60)).padStart(2, '0');
            const sisaDetik = String(detik % 60).padStart(2, '0');
            el.textContent = menit + ':' + sisaDetik;
        }

        async function segarkan() {
            if (bekerja || !portal || document.hidden) return;

            try {
                const res = await fetch(window.location.href, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    credentials: 'same-origin',
                    cache: 'no-store'
                });

                if (res.redirected && res.url.includes('/login')) {
                    window.location.reload();
                    return;
                }

                if (!res.ok) return;

                const html = await res.text();
                const doc = new DOMParser().parseFromString(html, 'text/html');
                const baru = doc.getElementById('portal');

                if (baru && !bekerja) {
                    portal.innerHTML = baru.innerHTML;
                    renderIkon();
                    perbaruiDurasi();
                }
            } catch (e) {
                // Coba lagi 5 detik kemudian
            }
        }

        document.addEventListener('submit', function (e) {
            if (e.defaultPrevented) return;
            bekerja = true;
            const tombol = e.target.querySelectorAll('button');
            tombol.forEach(function (b) {
                b.disabled = true;
            });
        });

        function mulai() {
            renderIkon();
            perbaruiDurasi();
            setInterval(perbaruiDurasi, 1000);
            setInterval(segarkan, 5000);
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', mulai);
        } else {
            mulai();
        }
    })();
</script>
</body>
</html>