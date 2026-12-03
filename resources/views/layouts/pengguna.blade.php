<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('judul', 'Sistem Antrian Loket') • Pelayanan Pengadilan</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet" crossorigin="anonymous">
    @stack('styles')
    <style>
        :root {
            --biru-gelap: #0f172a;
            --biru-utama: #2563eb;
            --biru-hover: #1d4ed8;
            --biru-lembut: #eff6ff;
            --biru-border: #dbeafe;
            --bg-halaman: #f1f5f9;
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
                radial-gradient(circle at 12% 6%, rgba(37, 99, 235, 0.07), transparent 42%),
                radial-gradient(circle at 88% 12%, rgba(15, 23, 42, 0.05), transparent 38%),
                var(--bg-halaman);
            color: var(--teks-utama);
            overflow-x: hidden;
        }

        /* Navbar */
        .navbar-publik {
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border-bottom: 1px solid var(--garis-halus);
            min-height: 66px;
            z-index: 1030;
        }

        .logo-pengadilan {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            background: linear-gradient(135deg, #0f172a 0%, #2563eb 100%);
            color: #ffffff;
            font-size: 1.1rem;
            box-shadow: 0 8px 18px -4px rgba(37, 99, 235, 0.35);
            transition: transform 0.2s ease;
        }

        .navbar-brand:hover .logo-pengadilan {
            transform: scale(1.04);
        }

        /* Tombol Desktop */
        .btn-biru,
        .btn-biru-utama {
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            border: none;
            color: #ffffff;
            font-size: 0.82rem;
            font-weight: 700;
            padding: 0.52rem 1.25rem;
            border-radius: 999px;
            box-shadow: 0 6px 16px -3px rgba(37, 99, 235, 0.35);
            transition: all 0.18s ease;
        }

        .btn-biru:hover,
        .btn-biru:focus,
        .btn-biru-utama:hover,
        .btn-biru-utama:focus {
            background: linear-gradient(135deg, #1d4ed8 0%, #1e40af 100%);
            color: #ffffff;
            transform: translateY(-1.5px);
            box-shadow: 0 10px 20px -4px rgba(37, 99, 235, 0.42);
        }

        .btn-tv-publik {
            border: 1px solid rgba(15, 23, 42, 0.12);
            background-color: #ffffff;
            color: var(--teks-sekunder);
            font-size: 0.8rem;
            font-weight: 600;
            padding: 0.48rem 1.05rem;
            border-radius: 999px;
            transition: all 0.18s ease;
        }

        .btn-tv-publik:hover,
        .btn-tv-publik:focus {
            background-color: #eff6ff;
            border-color: #bfdbfe;
            color: #1d4ed8;
            transform: translateY(-1px);
        }

        /* Tombol & Dropdown Menu HP */
        .btn-mobile-menu {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            border: 1px solid rgba(15, 23, 42, 0.1);
            background-color: #f8fafc;
            color: var(--teks-utama);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            transition: all 0.16s ease;
        }

        .btn-mobile-menu:hover,
        .btn-mobile-menu:focus {
            background-color: #eff6ff;
            border-color: #bfdbfe;
            color: #1d4ed8;
        }

        .dropdown-menu-mobile {
            border-radius: 18px;
            border: 1px solid rgba(15, 23, 42, 0.08);
            box-shadow: 0 16px 36px -8px rgba(15, 23, 42, 0.16);
            padding: 0.5rem;
            min-width: 195px;
        }

        .dropdown-menu-mobile .dropdown-item {
            border-radius: 12px;
            padding: 0.65rem 0.9rem;
            font-size: 0.84rem;
            font-weight: 600;
            color: var(--teks-utama);
            display: flex;
            align-items: center;
            gap: 0.65rem;
        }

        .dropdown-menu-mobile .dropdown-item:hover,
        .dropdown-menu-mobile .dropdown-item:active {
            background-color: #eff6ff;
            color: #1d4ed8;
        }

        /* Kontainer Konten */
        .publik-container {
            max-width: 1200px;
            width: 100%;
            margin: 0 auto;
        }

        /* Footer */
        .footer-publik {
            background-color: rgba(255, 255, 255, 0.88);
            backdrop-filter: blur(10px);
            border-top: 1px solid var(--garis-halus);
            font-size: 0.76rem;
            color: var(--teks-muted);
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">

    {{-- Navbar Utama --}}
    <nav class="navbar navbar-publik sticky-top py-2">
        <div class="container publik-container d-flex align-items-center justify-content-between gap-2 flex-nowrap">
            {{-- Brand Logo --}}
            <a class="navbar-brand fw-bold d-flex align-items-center gap-2 text-dark m-0 min-w-0" href="{{ route('beranda') }}">
                <span class="logo-pengadilan d-inline-flex align-items-center justify-content-center flex-shrink-0">
                    <i class="bi bi-bank2" aria-hidden="true"></i>
                </span>
                <span class="d-flex flex-column lh-sm min-w-0">
                    <span class="text-truncate" style="font-size: 0.95rem; letter-spacing: -0.01em;">Sistem Antrian Loket</span>
                    <span class="fw-medium text-truncate" style="font-size: 0.7rem; color: var(--teks-muted);">
                        Pelayanan Pengadilan &bull; Kota Metro
                    </span>
                </span>
            </a>

            {{-- Desktop (>= md): Tombol Layar TV & Login --}}
            <div class="d-none d-md-flex align-items-center gap-2 flex-shrink-0">
                <a href="{{ route('call') }}"
                   target="_blank"
                   class="btn btn-tv-publik d-inline-flex align-items-center gap-2">
                    <i class="bi bi-display text-primary" aria-hidden="true"></i>
                    <span>Layar TV</span>
                </a>

                @auth
                    <a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('petugas.portal') }}"
                       class="btn btn-biru-utama d-inline-flex align-items-center gap-2">
                        <i class="bi bi-speedometer2" aria-hidden="true"></i>
                        <span>Dashboard</span>
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="btn btn-biru-utama d-inline-flex align-items-center gap-2">
                        <i class="bi bi-box-arrow-in-right" aria-hidden="true"></i>
                        <span>Login</span>
                    </a>
                @endauth
            </div>

            {{-- Mobile (< md): Tombol Menu Dropdown berisi Layar TV & Login --}}
            <div class="dropdown d-md-none flex-shrink-0">
                <button class="btn btn-mobile-menu"
                        type="button"
                        data-bs-toggle="dropdown"
                        aria-expanded="false"
                        aria-label="Menu Navigasi">
                    <i class="bi bi-list" aria-hidden="true"></i>
                </button>
                <ul class="dropdown-menu dropdown-menu-end dropdown-menu-mobile mt-2">
                    <li>
                        <a class="dropdown-item" href="{{ route('call') }}" target="_blank">
                            <span class="rounded-2 bg-primary bg-opacity-10 text-primary p-1 d-inline-flex">
                                <i class="bi bi-display" aria-hidden="true"></i>
                            </span>
                            <span>Layar TV</span>
                        </a>
                    </li>
                    <li><hr class="dropdown-divider my-1 opacity-50"></li>
                    @auth
                        <li>
                            <a class="dropdown-item" href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('petugas.portal') }}">
                                <span class="rounded-2 bg-primary bg-opacity-10 text-primary p-1 d-inline-flex">
                                    <i class="bi bi-speedometer2" aria-hidden="true"></i>
                                </span>
                                <span>Dashboard</span>
                            </a>
                        </li>
                    @else
                        <li>
                            <a class="dropdown-item" href="{{ route('login') }}">
                                <span class="rounded-2 bg-primary bg-opacity-10 text-primary p-1 d-inline-flex">
                                    <i class="bi bi-box-arrow-in-right" aria-hidden="true"></i>
                                </span>
                                <span>Login</span>
                            </a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    {{-- Konten Utama --}}
    <main class="container publik-container px-3 px-sm-4 py-3 py-md-5 flex-grow-1">
        @yield('isi')
    </main>

    {{-- Footer --}}
    <footer class="footer-publik py-3 px-3 mt-auto">
        <div class="container publik-container d-flex flex-column flex-sm-row align-items-center justify-content-between gap-1 text-center text-sm-start">
            <div class="d-flex align-items-center justify-content-center gap-2">
                <i class="bi bi-bank2 text-primary" aria-hidden="true"></i>
                <span class="fw-semibold text-secondary">Sistem Antrian Loket Pengadilan</span>
            </div>
            <div>
                &copy; {{ date('Y') }} Pengadilan Kota Metro. Seluruh hak dilindungi.
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    @stack('skrip')
</body>
</html>