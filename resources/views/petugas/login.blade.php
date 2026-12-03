@php
    $urlLoginPetugas = \Illuminate\Support\Facades\Route::has('login')
        ? route('login')
        : (\Illuminate\Support\Facades\Route::has('petugas.login') ? route('petugas.login') : url('/login'));

    $urlLoginAdmin = \Illuminate\Support\Facades\Route::has('admin.login')
        ? route('admin.login')
        : (\Illuminate\Support\Facades\Route::has('login.admin') ? route('login.admin') : url('/admin/login'));

    $sedangLoginAdmin = request()->routeIs('admin.*')
        || str_contains(strtolower((string) ($aksi ?? request()->url())), 'admin');
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $judul ?? ($sedangLoginAdmin ? 'Login Admin - Sistem Antrian Loket' : 'Login Petugas - Sistem Antrian Loket') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --biru-gelap: #0f172a;
            --biru-navy: #14365a;
            --biru-utama: #2563eb;
            --biru-hover: #1d4ed8;
            --kanvas: #f8fafc;
            --garis: #e2e8f0;
        }

        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            background-color: #ffffff;
            color: #0f172a;
        }

        .text-navy {
            color: var(--biru-gelap);
        }

        /* Tombol Login Utama */
        .btn-login-utama {
            background: linear-gradient(135deg, #0f172a 0%, #1d4ed8 100%);
            border: none;
            color: #ffffff;
            font-weight: 700;
            font-size: 0.9rem;
            padding: 0.72rem 1.25rem;
            border-radius: 13px;
            box-shadow: 0 8px 20px -4px rgba(29, 78, 216, 0.35);
            transition: all 0.2s ease;
        }

        .btn-login-utama:hover,
        .btn-login-utama:focus {
            background: linear-gradient(135deg, #1e293b 0%, #1e40af 100%);
            color: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 12px 24px -4px rgba(29, 78, 216, 0.42);
        }

        .btn-beranda {
            border-radius: 999px;
            border: 1px solid var(--garis);
            background-color: #f8fafc;
            color: #475569;
            font-size: 0.8rem;
            font-weight: 600;
            padding: 0.44rem 1rem;
            transition: all 0.16s ease;
        }

        .btn-beranda:hover {
            background-color: #eff6ff;
            border-color: #bfdbfe;
            color: #1d4ed8;
        }

        /* Tombol Ganti Peran (Admin / Petugas) */
        .btn-ganti-peran {
            border-radius: 999px;
            border: 1px solid #bfdbfe;
            background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
            color: #1d4ed8;
            font-size: 0.8rem;
            font-weight: 700;
            padding: 0.44rem 1.05rem;
            box-shadow: 0 4px 12px -2px rgba(37, 99, 235, 0.16);
            transition: all 0.18s ease;
        }

        .btn-ganti-peran:hover {
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            border-color: #1d4ed8;
            color: #ffffff;
            transform: translateY(-1px);
            box-shadow: 0 8px 18px -4px rgba(37, 99, 235, 0.32);
        }

        /* Panel Kiri (Visual & Deskripsi Instansi) */
        .panel-kiri {
            min-height: 100vh;
            position: relative;
            overflow: hidden;
            background-color: #0b1324;
        }

        .panel-kiri-foto {
            position: absolute;
            inset: 0;
            background-image: url('https://images.unsplash.com/photo-1589829545856-d10d557cf95f?auto=format&fit=crop&w=1400&q=80');
            background-size: cover;
            background-position: center;
            filter: saturate(0.75) contrast(1.06);
            transform: scale(1.03);
            z-index: 0;
        }

        .panel-kiri-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(
                160deg,
                rgba(11, 19, 36, 0.92) 0%,
                rgba(15, 23, 42, 0.86) 48%,
                rgba(29, 78, 216, 0.78) 100%
            );
            z-index: 1;
        }

        .panel-kiri-isi {
            position: relative;
            z-index: 2;
        }

        .brand-logo-box {
            width: 42px;
            height: 42px;
            border-radius: 13px;
            background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 8px 18px rgba(37, 99, 235, 0.35);
        }

        .kartu-deskripsi-layanan {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border: 1px solid rgba(255, 255, 255, 0.16);
            border-radius: 1.35rem;
            box-shadow: 0 20px 40px rgba(6, 15, 26, 0.32);
        }

        .poin-layanan-item {
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.11);
            border-radius: 1rem;
            padding: 0.8rem 0.95rem;
            transition: background-color 0.2s ease;
        }

        .poin-layanan-item:hover {
            background: rgba(255, 255, 255, 0.1);
        }

        .ikon-poin-layanan {
            width: 36px;
            height: 36px;
            border-radius: 0.75rem;
            background: rgba(59, 130, 246, 0.22);
            border: 1px solid rgba(147, 197, 253, 0.25);
            color: #bfdbfe;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .badge-instansi {
            background-color: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: #e0f2fe;
            font-size: 0.72rem;
            letter-spacing: 0.04em;
        }

        /* Input Form Kanan */
        .login-icon-badge {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
            border: 1px solid #bfdbfe;
            color: #1d4ed8;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .role-pill-aktif {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            background-color: #eff6ff;
            border: 1px solid #bfdbfe;
            color: #1d4ed8;
            font-size: 0.72rem;
            font-weight: 700;
            padding: 0.28rem 0.75rem;
            border-radius: 999px;
        }

        .input-group-custom {
            border-radius: 13px;
            overflow: hidden;
            border: 1px solid var(--garis);
            background-color: #f8fafc;
            transition: all 0.18s ease;
        }

        .input-group-custom:focus-within {
            background-color: #ffffff;
            border-color: var(--biru-utama);
            box-shadow: 0 0 0 0.22rem rgba(37, 99, 235, 0.14);
        }

        .input-group-custom .input-group-text {
            background-color: transparent;
            border: none;
            color: #64748b;
            padding-left: 0.95rem;
            padding-right: 0.5rem;
        }

        .input-group-custom .form-control {
            background-color: transparent;
            border: none;
            box-shadow: none !important;
            font-size: 0.9rem;
            padding: 0.68rem 0.75rem;
            color: #0f172a;
        }

        .input-group-custom .btn-toggle-sandi {
            background-color: transparent;
            border: none;
            color: #64748b;
            padding: 0 0.9rem;
        }

        .input-group-custom .btn-toggle-sandi:hover {
            color: #1d4ed8;
        }

        .box-info-keamanan {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 0.85rem 1rem;
            font-size: 0.76rem;
            color: #475569;
            line-height: 1.55;
        }
    </style>
</head>
<body>
<div class="container-fluid p-0">
    <div class="row g-0 min-vh-100">

        {{-- Panel Kiri: Deskripsi Layanan Pengadilan --}}
        <aside class="col-lg-6 col-xl-5 d-none d-lg-flex flex-column text-white p-5 panel-kiri">
            <div class="panel-kiri-foto" aria-hidden="true"></div>
            <div class="panel-kiri-overlay" aria-hidden="true"></div>

            <div class="panel-kiri-isi d-flex flex-column h-100">
                {{-- Header Instansi --}}
                <div class="d-flex align-items-center gap-3">
                    <span class="brand-logo-box">
                        <i data-lucide="landmark" style="width: 20px; height: 20px;"></i>
                    </span>
                    <div class="lh-sm">
                        <div class="fw-bold" style="font-size: 0.95rem;">Sistem Antrian Loket</div>
                        <div class="text-white-50" style="font-size: 0.75rem;">Pelayanan Pengadilan &bull; Kota Metro</div>
                    </div>
                </div>

                {{-- Konten Utama Panel Kiri --}}
                <div class="my-auto py-4">
                    <span class="badge badge-instansi rounded-pill px-3 py-2 d-inline-flex align-items-center gap-2 fw-semibold">
                        <i data-lucide="scale" style="width: 14px; height: 14px;"></i>
                        <span>{{ $badge ?? 'Layanan Terpadu Pengadilan' }}</span>
                    </span>

                    <h1 class="h2 fw-extrabold mt-3 lh-sm" style="letter-spacing: -0.025em;">
                        PELAYANAN PERADILAN YANG TERTIB &amp; TERUKUR
                    </h1>

                    <div class="kartu-deskripsi-layanan p-4 mt-4" style="max-width: 29rem;">
                        <div class="fw-bold mb-2 d-flex align-items-center gap-2" style="font-size: 0.92rem; color: #e0f2fe;">
                            <i data-lucide="building-2" style="width: 17px; height: 17px;"></i>
                            <span>Tentang Layanan Loket Pengadilan</span>
                        </div>
                        <p class="mb-3" style="font-size: 0.84rem; line-height: 1.65; color: rgba(255, 255, 255, 0.88);">
                            Portal ini memfasilitasi pengelolaan antrean pencari keadilan dan pemohon layanan di lingkungan pengadilan secara tertib, terjadwal, dan akuntabel—mulai dari pendaftaran perkara, informasi, hingga pengambilan salinan produk hukum.
                        </p>

                        <div class="d-flex flex-column gap-2">
                            <div class="poin-layanan-item d-flex align-items-start gap-3">
                                <span class="ikon-poin-layanan mt-1">
                                    <i data-lucide="clock-4" style="width: 17px; height: 17px;"></i>
                                </span>
                                <div class="lh-sm">
                                    <div class="fw-bold" style="font-size: 0.82rem;">Alur Antrean Terstruktur</div>
                                    <div class="mt-1" style="font-size: 0.75rem; color: rgba(255, 255, 255, 0.76);">
                                        Pemanggilan nomor antrean berjalan berurutan sesuai jenis layanan dan loket bertugas.
                                    </div>
                                </div>
                            </div>

                            <div class="poin-layanan-item d-flex align-items-start gap-3">
                                <span class="ikon-poin-layanan mt-1">
                                    <i data-lucide="file-check-2" style="width: 17px; height: 17px;"></i>
                                </span>
                                <div class="lh-sm">
                                    <div class="fw-bold" style="font-size: 0.82rem;">Kepastian &amp; Keterbukaan Informasi</div>
                                    <div class="mt-1" style="font-size: 0.75rem; color: rgba(255, 255, 255, 0.76);">
                                        Mendukung standar pelayanan publik pengadilan yang ramah, transparan, dan profesional.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Footer Panel Kiri --}}
                <div class="mt-auto pt-3">
                    <div class="d-flex justify-content-between border-top border-white border-opacity-25 pt-3 fw-semibold" style="font-size: 0.76rem; color: rgba(255, 255, 255, 0.82);">
                        <span>Tertib</span>
                        <span>Transparan</span>
                        <span>Akuntabel</span>
                    </div>
                    <div class="mt-2" style="font-size: 0.68rem; letter-spacing: 0.07em; color: rgba(255, 255, 255, 0.55);">
                        SISTEM ANTRIAN LOKET PENGADILAN &bull; KOTA METRO
                    </div>
                </div>
            </div>
        </aside>

        {{-- Panel Kanan: Form Login --}}
        <main class="col-lg-6 col-xl-7 d-flex flex-column bg-white px-4 px-sm-5 py-4">
            {{-- Topbar Panel Kanan: Tombol Beranda & Tombol Ganti Peran --}}
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                <a href="{{ route('beranda') }}"
                   class="btn btn-beranda d-inline-flex align-items-center gap-2 text-decoration-none">
                    <i data-lucide="arrow-left" style="width: 15px; height: 15px;"></i>
                    <span>Kembali ke Beranda</span>
                </a>

                @if ($sedangLoginAdmin)
                    <a href="{{ $urlLoginPetugas }}"
                       class="btn btn-ganti-peran d-inline-flex align-items-center gap-2 text-decoration-none">
                        <i data-lucide="headset" style="width: 15px; height: 15px;"></i>
                        <span>Login sebagai Petugas</span>
                    </a>
                @else
                    <a href="{{ $urlLoginAdmin }}"
                       class="btn btn-ganti-peran d-inline-flex align-items-center gap-2 text-decoration-none">
                        <i data-lucide="shield-check" style="width: 15px; height: 15px;"></i>
                        <span>Login sebagai Admin</span>
                    </a>
                @endif
            </div>

            {{-- Form Center --}}
            <div class="flex-grow-1 d-flex align-items-center justify-content-center py-5">
                <div class="w-100" style="max-width: 24.5rem;">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="login-icon-badge">
                            <i data-lucide="{{ $sedangLoginAdmin ? 'shield-check' : 'lock-keyhole' }}" style="width: 22px; height: 22px;"></i>
                        </div>

                        <span class="role-pill-aktif">
                            <i data-lucide="{{ $sedangLoginAdmin ? 'shield' : 'user-check' }}" style="width: 13px; height: 13px;"></i>
                            <span>{{ $sedangLoginAdmin ? 'Portal Administrator' : 'Portal Petugas Loket' }}</span>
                        </span>
                    </div>

                    <h2 class="h4 fw-extrabold text-navy mb-1" style="letter-spacing: -0.02em;">Selamat datang kembali</h2>
                    <p class="text-secondary small mb-4">
                        {{ $deskripsi ?? ($sedangLoginAdmin ? 'Silakan masuk menggunakan akun Administrator resmi Anda.' : 'Silakan masuk menggunakan akun Petugas Loket resmi Anda.') }}
                    </p>

                    @if ($errors->any())
                        <div class="alert alert-danger rounded-3 border-0 py-2 px-3 small d-flex align-items-center gap-2 mb-3" role="alert">
                            <i data-lucide="alert-circle" style="width: 16px; height: 16px;" class="flex-shrink-0"></i>
                            <span>{{ $errors->first() }}</span>
                        </div>
                    @endif

                    <form method="POST" action="{{ $aksi }}">
                        @csrf

                        <div class="mb-3">
                            <label for="username" class="form-label small fw-semibold text-dark mb-1">Nama pengguna</label>
                            <div class="input-group input-group-custom">
                                <span class="input-group-text">
                                    <i data-lucide="user" style="width: 17px; height: 17px;"></i>
                                </span>
                                <input id="username"
                                       name="username"
                                       type="text"
                                       value="{{ old('username') }}"
                                       autocomplete="username"
                                       autofocus
                                       required
                                       placeholder="Masukkan nama pengguna"
                                       class="form-control">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="sandi" class="form-label small fw-semibold text-dark mb-1">Kata sandi</label>
                            <div class="input-group input-group-custom">
                                <span class="input-group-text">
                                    <i data-lucide="lock" style="width: 17px; height: 17px;"></i>
                                </span>
                                <input id="sandi"
                                       name="password"
                                       type="password"
                                       autocomplete="current-password"
                                       required
                                       placeholder="Masukkan kata sandi"
                                       class="form-control">
                                <button type="button"
                                        id="lihat"
                                        aria-label="Tampilkan kata sandi"
                                        class="btn btn-toggle-sandi d-inline-flex align-items-center">
                                    <span id="s-lihat"><i data-lucide="eye" style="width: 17px; height: 17px;"></i></span>
                                    <span id="s-sembunyi" class="d-none"><i data-lucide="eye-off" style="width: 17px; height: 17px;"></i></span>
                                </button>
                            </div>
                        </div>

                        <div class="d-flex align-items-center justify-content-between small mb-4">
                            <div class="form-check m-0">
                                <input id="ingat"
                                       type="checkbox"
                                       name="ingat"
                                       value="1"
                                       class="form-check-input"
                                       @checked(old('ingat'))>
                                <label for="ingat" class="form-check-label text-secondary">Ingat sesi saya</label>
                            </div>
                        </div>

                        <button type="submit" id="btnSubmitLogin" class="btn btn-login-utama w-100 d-inline-flex align-items-center justify-content-center gap-2">
                            <i data-lucide="log-in" style="width: 17px; height: 17px;"></i>
                            <span>{{ $sedangLoginAdmin ? 'Masuk sebagai Admin' : 'Masuk sebagai Petugas' }}</span>
                        </button>
                    </form>

                    {{-- Tautan Alternatif Bawah Form --}}
                    <div class="text-center mt-3 pt-2">
                        @if ($sedangLoginAdmin)
                            <span class="text-secondary" style="font-size: 0.78rem;">Bukan administrator?</span>
                            <a href="{{ $urlLoginPetugas }}" class="fw-bold text-primary text-decoration-none ms-1" style="font-size: 0.78rem;">
                                Login sebagai Petugas &rarr;
                            </a>
                        @else
                            <span class="text-secondary" style="font-size: 0.78rem;">Masuk ke panel pengelolaan?</span>
                            <a href="{{ $urlLoginAdmin }}" class="fw-bold text-primary text-decoration-none ms-1" style="font-size: 0.78rem;">
                                Login sebagai Admin &rarr;
                            </a>
                        @endif
                    </div>

                    <div class="box-info-keamanan d-flex gap-2 mt-3">
                        <i data-lucide="shield-check" class="flex-shrink-0 mt-1 text-primary" style="width: 18px; height: 18px;"></i>
                        <span>Akses khusus aparatur dan petugas berwenang. Jaga kerahasiaan akun Anda dan keluar setelah selesai bertugas.</span>
                    </div>
                </div>
            </div>

            {{-- Footer Panel Kanan --}}
            <p class="text-center text-muted mb-0" style="font-size: 0.74rem;">
                &copy; {{ date('Y') }} Sistem Antrian Loket Pengadilan &bull; Seluruh hak dilindungi.
            </p>
        </main>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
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

        function aturKataSandi() {
            const sandi = document.getElementById('sandi');
            const tombolLihat = document.getElementById('lihat');
            const ikonLihat = document.getElementById('s-lihat');
            const ikonSembunyi = document.getElementById('s-sembunyi');

            if (!sandi || !tombolLihat || !ikonLihat || !ikonSembunyi) return;

            tombolLihat.addEventListener('click', function () {
                const tampil = sandi.type === 'password';
                sandi.type = tampil ? 'text' : 'password';
                ikonLihat.classList.toggle('d-none', tampil);
                ikonSembunyi.classList.toggle('d-none', !tampil);
            });
        }

        function jalankan() {
            renderIkon();
            aturKataSandi();
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', jalankan);
        } else {
            jalankan();
        }
    })();
</script>
</body>
</html>