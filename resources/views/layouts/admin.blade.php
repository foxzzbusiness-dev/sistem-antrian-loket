@php
    \Carbon\Carbon::setLocale('id');
    $menu = [
        ['layout-dashboard', 'Dashboard', route('admin.dashboard'), request()->routeIs('admin.dashboard')],
        ['users', 'Kelola petugas', route('admin.petugas'), request()->routeIs('admin.petugas*')],
        ['store', 'Kelola loket', route('admin.loket'), request()->routeIs('admin.loket*')],
        ['layers', 'Kelola layanan', route('admin.layanan'), request()->routeIs('admin.layanan*')],
        ['bar-chart-3', 'Laporan', route('admin.laporan'), request()->routeIs('admin.laporan*')],
        ['clapperboard', 'Kelola iklan', route('admin.iklan'), request()->routeIs('admin.iklan*')],
    ];
    $urlLayarTv = \Illuminate\Support\Facades\Route::has('call') ? route('call') : url('/call');
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul', 'Dashboard Admin') • Portal Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    @stack('styles')
    <style>
        :root {
            --biru-utama: #2563eb;
            --biru-hover: #1d4ed8;
            --biru-gelap: #0f172a;
            --biru-navy: #13294b;
            --biru-soft: rgba(37, 99, 235, 0.09);
            --biru-border: #dbeafe;
            --bg-kanvas: #f1f5f9;
            --teks-utama: #0f172a;
            --teks-sekunder: #475569;
            --teks-muted: #94a3b8;
            --garis-halus: rgba(15, 23, 42, 0.08);
        }

        *, *::before, *::after {
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            background:
                radial-gradient(circle at 10% 5%, rgba(37, 99, 235, 0.06), transparent 40%),
                radial-gradient(circle at 92% 12%, rgba(15, 23, 42, 0.05), transparent 38%),
                var(--bg-kanvas);
            color: var(--teks-utama);
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* Sidebar Desktop */
        .sidebar-biru {
            width: 260px;
            flex-shrink: 0;
            background: linear-gradient(180deg, #0b1324 0%, #0f172a 55%, #162238 100%);
            color: #ffffff;
            border-right: 1px solid rgba(255, 255, 255, 0.07);
            box-shadow: 8px 0 30px rgba(15, 23, 42, 0.08);
            z-index: 1030;
        }

        .brand-box {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            box-shadow: 0 8px 18px rgba(37, 99, 235, 0.35);
            transition: transform 0.2s ease;
        }

        .brand-anchor:hover .brand-box {
            transform: scale(1.04);
        }

        .sidebar-section-label {
            font-size: 0.65rem;
            letter-spacing: 0.09em;
            color: rgba(148, 163, 184, 0.7);
            text-transform: uppercase;
            font-weight: 700;
            padding: 0 0.75rem;
        }

        .nav-link-admin {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.72rem 0.9rem;
            border-radius: 12px;
            font-size: 0.83rem;
            font-weight: 600;
            color: rgba(226, 232, 240, 0.75);
            text-decoration: none;
            transition: all 0.18s ease;
            position: relative;
        }

        .nav-link-admin:hover {
            background-color: rgba(255, 255, 255, 0.07);
            color: #ffffff;
            transform: translateX(3px);
        }

        .nav-link-admin.is-aktif {
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            color: #ffffff;
            box-shadow: 0 8px 18px -4px rgba(37, 99, 235, 0.45);
        }

        .nav-link-admin.is-aktif::after {
            content: "";
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background-color: #93c5fd;
            margin-left: auto;
        }

        .sidebar-divider {
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            margin: 0.65rem 0.5rem;
        }

        .btn-keluar-sidebar {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.6rem;
            padding: 0.72rem 0.95rem;
            border-radius: 12px;
            border: 1px solid rgba(248, 113, 113, 0.25);
            background-color: rgba(239, 68, 68, 0.08);
            color: #fca5a5;
            font-size: 0.82rem;
            font-weight: 600;
            transition: all 0.18s ease;
        }

        .btn-keluar-sidebar:hover {
            background-color: rgba(239, 68, 68, 0.2);
            border-color: rgba(248, 113, 113, 0.5);
            color: #ffffff;
        }

        /* Topbar */
        .topbar-admin {
            background: rgba(255, 255, 255, 0.88);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border-bottom: 1px solid var(--garis-halus);
            min-height: 68px;
            z-index: 1020;
        }

        .breadcrumb-pill {
            background-color: #f8fafc;
            border: 1px solid rgba(15, 23, 42, 0.07);
            border-radius: 999px;
            padding: 0.4rem 0.95rem;
            font-size: 0.8rem;
        }

        .btn-tv-topbar {
            background-color: #eff6ff;
            border: 1px solid #bfdbfe;
            color: #1d4ed8;
            border-radius: 999px;
            padding: 0.44rem 1rem;
            font-size: 0.78rem;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.16s ease;
        }

        .btn-tv-topbar:hover {
            background-color: #2563eb;
            border-color: #2563eb;
            color: #ffffff;
            transform: translateY(-1px);
        }

        .profil-chip {
            background-color: #ffffff;
            border: 1px solid rgba(15, 23, 42, 0.09);
            border-radius: 999px;
            padding: 0.32rem 0.9rem 0.32rem 0.38rem;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
        }

        .avatar-admin {
            width: 34px;
            height: 34px;
            border-radius: 999px;
            background: linear-gradient(135deg, #0f172a 0%, #2563eb 100%);
            color: #ffffff;
            font-size: 0.78rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        /* Tombol Hamburger Mobile & Offcanvas Drawer */
        .btn-menu-mobile-admin {
            height: 40px;
            border-radius: 12px;
            border: 1px solid rgba(15, 23, 42, 0.1);
            background-color: #f8fafc;
            color: var(--teks-utama);
            padding: 0 0.85rem;
            font-size: 0.8rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.45rem;
            transition: all 0.16s ease;
        }

        .btn-menu-mobile-admin:hover,
        .btn-menu-mobile-admin:focus {
            background-color: #eff6ff;
            border-color: #bfdbfe;
            color: #1d4ed8;
        }

        .offcanvas-admin {
            width: 285px !important;
            background: linear-gradient(180deg, #0b1324 0%, #0f172a 55%, #162238 100%);
            color: #ffffff;
            border-left: 1px solid rgba(255, 255, 255, 0.08);
        }

        .btn-tv-drawer {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.55rem;
            width: 100%;
            padding: 0.72rem 0.95rem;
            border-radius: 12px;
            background-color: rgba(59, 130, 246, 0.14);
            border: 1px solid rgba(96, 165, 250, 0.3);
            color: #93c5fd;
            font-size: 0.82rem;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.18s ease;
        }

        .btn-tv-drawer:hover {
            background-color: #2563eb;
            border-color: #2563eb;
            color: #ffffff;
        }

        /* Flash Alert */
        .alert-sukses-custom {
            background-color: #ecfdf5;
            color: #065f46;
            border: none;
            border-left: 4px solid #10b981;
            border-radius: 16px;
            box-shadow: 0 8px 20px -6px rgba(16, 185, 129, 0.16);
            font-size: 0.86rem;
        }

        .alert-galat-custom {
            background-color: #fef2f2;
            color: #991b1b;
            border: none;
            border-left: 4px solid #ef4444;
            border-radius: 16px;
            box-shadow: 0 8px 20px -6px rgba(239, 68, 68, 0.16);
            font-size: 0.86rem;
        }

        .alert-icon-badge {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        /* Kontainer Konten Maksimal agar Rapi di Layar Lebar */
        .admin-container {
            max-width: 1440px;
            width: 100%;
            margin: 0 auto;
        }
    </style>
</head>
<body class="d-flex min-vh-100">

    {{-- Sidebar Desktop --}}
    <aside class="sidebar-biru d-none d-lg-flex flex-column position-sticky top-0 vh-100 px-3 py-4">
        {{-- Brand Logo --}}
        <a href="{{ route('admin.dashboard') }}" class="brand-anchor d-flex align-items-center gap-3 px-2 text-decoration-none">
            <span class="brand-box">
                <i data-lucide="shield-check" style="width: 20px; height: 20px;"></i>
            </span>
            <div class="lh-sm">
                <div class="fw-bold fs-6 text-white" style="letter-spacing: -0.01em;">Portal Admin</div>
                <div class="text-uppercase fw-semibold" style="font-size: 0.63rem; letter-spacing: 0.11em; color: #60a5fa;">
                    Sistem Antrian
                </div>
            </div>
        </a>

        <div class="sidebar-divider my-3"></div>

        {{-- Menu Utama --}}
        <div class="sidebar-section-label mb-2">Menu Utama</div>
        <nav class="d-flex flex-column gap-1">
            @foreach ($menu as [$ikon, $label, $url, $aktif])
                @if ($label === 'Laporan')
                    <div class="sidebar-divider"></div>
                    <div class="sidebar-section-label mb-1">Analitik &amp; Media</div>
                @endif
                <a href="{{ $url }}" class="nav-link-admin {{ $aktif ? 'is-aktif' : '' }}">
                    <i data-lucide="{{ $ikon }}" style="width: 17px; height: 17px;" class="flex-shrink-0"></i>
                    <span>{{ $label }}</span>
                </a>
            @endforeach
        </nav>

        {{-- Footer Sidebar & Tombol Keluar --}}
        <div class="mt-auto pt-3">
            <div class="rounded-3 p-3 mb-3" style="background-color: rgba(255, 255, 255, 0.04); border: 1px solid rgba(255, 255, 255, 0.06);">
                <div class="d-flex align-items-center gap-2 text-white-50" style="font-size: 0.72rem;">
                    <i data-lucide="calendar" class="text-info" style="width: 14px; height: 14px;"></i>
                    <span>{{ \Carbon\Carbon::now()->translatedFormat('d M Y') }}</span>
                </div>
            </div>

            <form method="POST" action="{{ route('keluar') }}" class="m-0">
                @csrf
                <button type="submit" class="btn-keluar-sidebar">
                    <i data-lucide="log-out" style="width: 16px; height: 16px;" class="flex-shrink-0"></i>
                    <span>Keluar Sesi</span>
                </button>
            </form>
        </div>
    </aside>

    {{-- Offcanvas Menu Drawer untuk HP & Tablet (< lg) --}}
    <div class="offcanvas offcanvas-end offcanvas-admin d-lg-none" tabindex="-1" id="drawerMenuAdmin" aria-labelledby="drawerMenuAdminLabel">
        <div class="offcanvas-header border-bottom border-white border-opacity-10 px-4 py-3">
            <div class="d-flex align-items-center gap-3" id="drawerMenuAdminLabel">
                <span class="brand-box" style="width: 36px; height: 36px; border-radius: 10px;">
                    <i data-lucide="shield-check" style="width: 18px; height: 18px;"></i>
                </span>
                <div class="lh-sm">
                    <div class="fw-bold text-white" style="font-size: 0.92rem;">Portal Admin</div>
                    <div class="text-uppercase fw-semibold" style="font-size: 0.6rem; letter-spacing: 0.1em; color: #60a5fa;">
                        Menu Navigasi
                    </div>
                </div>
            </div>
            <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="offcanvas" aria-label="Tutup Menu"></button>
        </div>

        <div class="offcanvas-body d-flex flex-column px-3 py-3">
            {{-- Info Profil & Tanggal di dalam Drawer --}}
            <div class="rounded-3 p-3 mb-3 d-flex align-items-center justify-content-between gap-2"
                 style="background-color: rgba(255, 255, 255, 0.05); border: 1px solid rgba(255, 255, 255, 0.08);">
                <div class="d-flex align-items-center gap-2 min-w-0">
                    <span class="avatar-admin">
                        {{ strtoupper(mb_substr(auth()->user()->name ?? 'A', 0, 1)) }}
                    </span>
                    <div class="lh-sm text-truncate">
                        <div class="fw-bold text-white text-truncate" style="font-size: 0.82rem;">{{ auth()->user()->name ?? 'Admin' }}</div>
                        <div style="font-size: 0.68rem; color: #94a3b8;">{{ \Carbon\Carbon::now()->translatedFormat('d M Y') }}</div>
                    </div>
                </div>
            </div>

            {{-- Daftar Menu Utama --}}
            <div class="sidebar-section-label mb-2">Menu Utama</div>
            <nav class="d-flex flex-column gap-1">
                @foreach ($menu as [$ikon, $label, $url, $aktif])
                    @if ($label === 'Laporan')
                        <div class="sidebar-divider"></div>
                        <div class="sidebar-section-label mb-1">Analitik &amp; Media</div>
                    @endif
                    <a href="{{ $url }}" class="nav-link-admin {{ $aktif ? 'is-aktif' : '' }}">
                        <i data-lucide="{{ $ikon }}" style="width: 17px; height: 17px;" class="flex-shrink-0"></i>
                        <span>{{ $label }}</span>
                    </a>
                @endforeach
            </nav>

            {{-- Aksi Tambahan & Keluar di Bawah Drawer --}}
            <div class="mt-auto pt-3 d-flex flex-column gap-2">
                <a href="{{ $urlLayarTv }}" target="_blank" class="btn-tv-drawer">
                    <i data-lucide="tv" style="width: 16px; height: 16px;"></i>
                    <span>Buka Layar TV</span>
                </a>

                <form method="POST" action="{{ route('keluar') }}" class="m-0">
                    @csrf
                    <button type="submit" class="btn-keluar-sidebar">
                        <i data-lucide="log-out" style="width: 16px; height: 16px;" class="flex-shrink-0"></i>
                        <span>Keluar Sesi</span>
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- Wrapper Konten Utama --}}
    <div class="flex-grow-1 d-flex flex-column min-w-0">

        {{-- Topbar --}}
        <header class="topbar-admin sticky-top px-3 px-md-4 px-xl-5 d-flex align-items-center justify-content-between gap-2">
            {{-- Kiri: Brand Mobile + Breadcrumb --}}
            <div class="d-flex align-items-center gap-2 min-w-0">
                <a href="{{ route('admin.dashboard') }}" class="brand-box d-lg-none text-decoration-none" style="width: 36px; height: 36px; border-radius: 10px;">
                    <i data-lucide="shield-check" style="width: 18px; height: 18px;"></i>
                </a>

                <div class="breadcrumb-pill d-inline-flex align-items-center gap-2 text-truncate">
                    <span class="text-secondary fw-medium d-none d-sm-inline">Administrasi</span>
                    <i data-lucide="chevron-right" class="d-none d-sm-inline" style="width: 14px; height: 14px; color: var(--teks-muted);"></i>
                    <span class="fw-bold text-dark text-truncate">@yield('judul_halaman', 'Dashboard')</span>
                </div>
            </div>

            {{-- Kanan Desktop: Pintasan TV + Profil Admin --}}
            <div class="d-none d-lg-flex align-items-center gap-3 flex-shrink-0">
                <a href="{{ $urlLayarTv }}" target="_blank" class="btn-tv-topbar d-inline-flex align-items-center gap-2">
                    <i data-lucide="tv" style="width: 14px; height: 14px;"></i>
                    <span>Layar TV</span>
                </a>

                <div class="profil-chip d-inline-flex align-items-center gap-2">
                    <span class="avatar-admin">
                        {{ strtoupper(mb_substr(auth()->user()->name ?? 'A', 0, 1)) }}
                    </span>
                    <div class="lh-sm text-start pe-1">
                        <div class="fw-bold text-dark" style="font-size: 0.79rem;">{{ auth()->user()->name ?? 'Admin' }}</div>
                        <div style="font-size: 0.67rem; color: var(--teks-muted);">Administrator</div>
                    </div>
                </div>
            </div>

            {{-- Kanan HP/Tablet (< lg): 1 Tombol Menu Drawer --}}
            <button type="button"
                    class="btn btn-menu-mobile-admin d-lg-none flex-shrink-0"
                    data-bs-toggle="offcanvas"
                    data-bs-target="#drawerMenuAdmin"
                    aria-controls="drawerMenuAdmin"
                    aria-label="Buka Menu">
                <i data-lucide="menu" style="width: 18px; height: 18px;"></i>
                <span>Menu</span>
            </button>
        </header>

        {{-- Area Konten Halaman --}}
        <main class="flex-grow-1 p-3 p-md-4 p-xl-5">
            <div class="admin-container">

                {{-- Notifikasi Sukses (Hilang Otomatis 4 Detik) --}}
                @if (session('sukses'))
                    <div id="alertSukses"
                         class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-3 alert-sukses-custom px-4 py-3 mb-4"
                         role="alert">
                        <span class="alert-icon-badge" style="background-color: #d1fae5; color: #059669;">
                            <i data-lucide="check-circle-2" style="width: 18px; height: 18px;"></i>
                        </span>
                        <div class="flex-grow-1 lh-sm">
                            <div class="fw-bold mb-1" style="font-size: 0.82rem;">Berhasil</div>
                            <div>{{ session('sukses') }}</div>
                        </div>
                        <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Tutup"></button>
                    </div>
                @endif

                {{-- Notifikasi Galat Sesi --}}
                @if (session('galat'))
                    <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-3 alert-galat-custom px-4 py-3 mb-4"
                         role="alert">
                        <span class="alert-icon-badge" style="background-color: #fee2e2; color: #dc2626;">
                            <i data-lucide="alert-triangle" style="width: 18px; height: 18px;"></i>
                        </span>
                        <div class="flex-grow-1 lh-sm">
                            <div class="fw-bold mb-1" style="font-size: 0.82rem;">Terjadi Kesalahan</div>
                            <div>{{ session('galat') }}</div>
                        </div>
                        <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Tutup"></button>
                    </div>
                @endif

                @yield('isi')
            </div>
        </main>

        {{-- Footer Ringkas --}}
        <footer class="px-4 px-xl-5 py-3 border-top bg-white bg-opacity-50 text-center text-md-start" style="border-color: var(--garis-halus) !important; font-size: 0.75rem; color: var(--teks-muted);">
            <div class="admin-container d-flex flex-column flex-md-row align-items-center justify-content-between gap-2">
                <span>&copy; {{ date('Y') }} Portal Administrasi Sistem Antrian.</span>
                <span>Semua perubahan tersimpan secara otomatis ke sistem.</span>
            </div>
        </footer>
    </div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/lucide@0.460.0/dist/umd/lucide.min.js"
        onerror="this.onerror=null;this.src='https://unpkg.com/lucide@0.460.0/dist/umd/lucide.min.js';"></script>
<script>
    (function () {
        function renderIkon() {
            try {
                if (window.lucide && typeof window.lucide.createIcons === 'function') {
                    window.lucide.createIcons();
                }
            } catch (e) {
                console.warn('Lucide belum siap:', e);
            }
        }

        function aturAutoHideAlert() {
            const elSukses = document.getElementById('alertSukses');
            if (!elSukses) return;

            setTimeout(function () {
                if (window.bootstrap && window.bootstrap.Alert) {
                    const bsAlert = window.bootstrap.Alert.getOrCreateInstance(elSukses);
                    bsAlert.close();
                } else {
                    elSukses.classList.remove('show');
                    setTimeout(function () {
                        elSukses.remove();
                    }, 200);
                }
            }, 4000);
        }

        function jalankan() {
            renderIkon();
            aturAutoHideAlert();
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', jalankan);
        } else {
            jalankan();
        }
    })();
</script>
@stack('skrip')
</body>
</html>