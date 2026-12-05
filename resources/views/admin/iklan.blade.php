@extends('layouts.admin')

@section('judul', 'Kelola Iklan')
@section('judul_halaman', 'Kelola iklan')

@push('styles')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet" crossorigin="anonymous">
<style>
    .adm-iklan {
        --biru-gelap: #0f172a;
        --biru-utama: #2563eb;
        --biru-hover: #1d4ed8;
        --biru-lembut: #eff6ff;
        --teks-utama: #0f172a;
        --teks-sekunder: #475569;
        --teks-muted: #94a3b8;
        --garis-halus: rgba(15, 23, 42, 0.08);
        font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        color: var(--teks-utama);
    }

    /* Hero Header */
    .adm-iklan .hero-header {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        border-radius: 22px;
        position: relative;
        overflow: hidden;
    }

    .adm-iklan .hero-header::after {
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

    /* Panel Unggah */
    .adm-iklan .kartu-panel {
        background-color: #ffffff;
        border: 1px solid var(--garis-halus);
        border-radius: 22px;
        box-shadow: 0 10px 30px -6px rgba(15, 23, 42, 0.045);
    }

    /* Kartu Video */
    .adm-iklan .kartu-video {
        background-color: #ffffff;
        border: 1.5px solid var(--garis-halus);
        border-radius: 22px;
        overflow: hidden;
        box-shadow: 0 8px 24px -6px rgba(15, 23, 42, 0.04);
        transition: all 0.22s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .adm-iklan .kartu-video:hover {
        transform: translateY(-4px);
        border-color: rgba(37, 99, 235, 0.25);
        box-shadow: 0 16px 32px -8px rgba(15, 23, 42, 0.09);
    }

    .adm-iklan .kartu-video.is-tayang {
        border-color: #93c5fd;
        box-shadow: 0 12px 28px -6px rgba(37, 99, 235, 0.14);
    }

    .adm-iklan .video-wrapper {
        position: relative;
        background-color: #090d16;
    }

    .adm-iklan .badge-overlay-video {
        position: absolute;
        top: 12px;
        left: 12px;
        z-index: 2;
        backdrop-filter: blur(8px);
    }

    /* Tombol Utama & Pratinjau TV */
    .adm-iklan .btn-biru-utama {
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        border: none;
        color: #ffffff;
        border-radius: 12px;
        font-size: 0.82rem;
        font-weight: 700;
        padding: 0.62rem 1.2rem;
        box-shadow: 0 6px 16px -3px rgba(37, 99, 235, 0.35);
        transition: all 0.2s ease;
        white-space: nowrap;
    }

    .adm-iklan .btn-biru-utama:hover {
        background: linear-gradient(135deg, #1d4ed8 0%, #1e40af 100%);
        color: #ffffff;
        transform: translateY(-2px);
        box-shadow: 0 10px 20px -4px rgba(37, 99, 235, 0.42);
    }

    .adm-iklan .btn-tv-preview {
        border-radius: 12px;
        border: 1px solid rgba(255, 255, 255, 0.2);
        background-color: rgba(255, 255, 255, 0.12);
        color: #ffffff;
        font-size: 0.8rem;
        font-weight: 700;
        padding: 0.55rem 1rem;
        text-decoration: none;
        backdrop-filter: blur(6px);
        transition: all 0.18s ease;
    }

    .adm-iklan .btn-tv-preview:hover {
        background-color: #ffffff;
        border-color: #ffffff;
        color: #0f172a;
        transform: translateY(-2px);
    }

    /* Tombol Toggle Tayang */
    .adm-iklan .btn-toggle-tayang {
        border-radius: 11px;
        border: 1px solid #bfdbfe;
        background-color: #eff6ff;
        color: #1d4ed8;
        font-size: 0.8rem;
        font-weight: 700;
        padding: 0.52rem 0.9rem;
        transition: all 0.16s ease;
    }

    .adm-iklan .btn-toggle-tayang:hover {
        background-color: #2563eb;
        border-color: #2563eb;
        color: #ffffff;
    }

    .adm-iklan .btn-toggle-tayang.sedang-tayang {
        border-color: #fde68a;
        background-color: #fffbeb;
        color: #b45309;
    }

    .adm-iklan .btn-toggle-tayang.sedang-tayang:hover {
        background-color: #f59e0b;
        border-color: #f59e0b;
        color: #ffffff;
    }

    /* Tombol Hapus Video */
    .adm-iklan .btn-hapus-video {
        width: 38px;
        height: 38px;
        border-radius: 11px;
        border: 1px solid rgba(15, 23, 42, 0.12);
        background-color: #ffffff;
        color: #64748b;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        transition: all 0.16s ease;
    }

    .adm-iklan .btn-hapus-video:hover {
        background-color: rgba(239, 68, 68, 0.1);
        border-color: rgba(239, 68, 68, 0.35);
        color: #dc2626;
        transform: translateY(-1px);
    }

    /* Input Form */
    .adm-iklan .input-iklan {
        border-radius: 12px;
        border: 1px solid rgba(15, 23, 42, 0.12);
        background-color: #f8fafc;
        font-size: 0.84rem;
        padding: 0.58rem 0.9rem;
        max-width: 100%;
        transition: all 0.16s ease;
    }

    .adm-iklan .input-iklan:focus {
        background-color: #ffffff;
        border-color: var(--biru-utama);
        box-shadow: 0 0 0 0.22rem rgba(37, 99, 235, 0.14);
    }

    /* Pill Status */
    .adm-iklan .pill-tayang {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.32rem 0.75rem;
        border-radius: 999px;
        font-size: 0.72rem;
        font-weight: 700;
        background-color: rgba(16, 185, 129, 0.92);
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.35);
        white-space: nowrap;
    }

    .adm-iklan .pill-tayang .titik-live {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background-color: #ffffff;
        display: inline-block;
    }

    .adm-iklan .pill-dihentikan {
        display: inline-flex;
        align-items: center;
        gap: 0.38rem;
        padding: 0.32rem 0.75rem;
        border-radius: 999px;
        font-size: 0.72rem;
        font-weight: 600;
        background-color: rgba(15, 23, 42, 0.78);
        color: #cbd5e1;
        white-space: nowrap;
    }
</style>
@endpush

@section('isi')
@php
    $daftarVideo = $daftar ?? collect();
    $urlSimpanIklan = \Illuminate\Support\Facades\Route::has('admin.iklan.simpan')
        ? route('admin.iklan.simpan')
        : '#';
    $adaRouteStatusIklan = \Illuminate\Support\Facades\Route::has('admin.iklan.status');
    $adaRouteHapusIklan = \Illuminate\Support\Facades\Route::has('admin.iklan.hapus');

    $koleksiVideo = $daftarVideo instanceof \Illuminate\Support\Collection ? $daftarVideo : collect($daftarVideo);
    $totalVideo = $koleksiVideo->count();
    $totalTayang = $koleksiVideo->filter(fn ($item) => (bool) data_get($item, 'aktif', false))->count();
@endphp

<div class="adm-iklan" id="halamanIklan">

    {{-- Hero Header --}}
    <div class="hero-header p-4 mb-4 text-white shadow-sm">
        <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3 position-relative" style="z-index: 1;">
            <div>
                <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill bg-white bg-opacity-10 text-info small fw-semibold mb-2">
                    <i class="bi bi-tv-fill"></i>
                    <span>Media &amp; Informasi Ruang Tunggu</span>
                </div>
                <h1 class="h4 fw-bold mb-1" style="letter-spacing: -0.02em;">Kelola Video Iklan TV</h1>
                <p class="text-white-50 small mb-0">
                    Video berstatus <strong class="text-white">Tayang</strong> diputar berurutan secara otomatis di layar TV (<code class="text-info">/call</code>) tanpa henti.
                </p>
            </div>

            <div class="d-flex flex-wrap align-items-center gap-2">
                <div class="bg-white bg-opacity-10 border border-white border-opacity-10 rounded-3 px-3 py-2 text-center" style="min-width: 86px;">
                    <div class="fw-bold fs-5 text-info lh-1">{{ $totalTayang }}</div>
                    <div class="text-white-50 mt-1" style="font-size: 0.7rem;">Tayang</div>
                </div>
                <div class="bg-white bg-opacity-10 border border-white border-opacity-10 rounded-3 px-3 py-2 text-center" style="min-width: 86px;">
                    <div class="fw-bold fs-5 text-white lh-1">{{ $totalVideo }}</div>
                    <div class="text-white-50 mt-1" style="font-size: 0.7rem;">Total Video</div>
                </div>
                <a href="{{ url('/call') }}" target="_blank" class="btn-tv-preview d-inline-flex align-items-center gap-2 ms-sm-1">
                    <i class="bi bi-box-arrow-up-right"></i>
                    <span>Buka Layar TV</span>
                </a>
            </div>
        </div>
    </div>

    {{-- Form Unggah Video --}}
    <form method="POST"
          action="{{ $urlSimpanIklan }}"
          enctype="multipart/form-data"
          id="formUnggahIklan"
          class="kartu-panel p-4 mb-4">
        @csrf
        <div class="d-flex align-items-center gap-2 mb-3">
            <span class="rounded-2 bg-primary bg-opacity-10 text-primary d-inline-flex align-items-center justify-content-center" style="width: 28px; height: 28px;">
                <i class="bi bi-cloud-arrow-up-fill small"></i>
            </span>
            <h2 class="h6 fw-bold mb-0">Unggah Video Promosi Baru</h2>
        </div>

        <div class="row g-3 align-items-end">
            <div class="col-12 col-md-6 col-lg-4">
                <label for="judul" class="form-label fw-semibold mb-1" style="font-size: 0.78rem;">Judul video</label>
                <input id="judul"
                       name="judul"
                       type="text"
                       value="{{ old('judul') }}"
                       required
                       placeholder="Contoh: Lebih mudah, lebih dekat"
                       class="form-control input-iklan">
            </div>

            <div class="col-12 col-md-6 col-lg-5">
                <label for="video" class="form-label fw-semibold mb-1 text-truncate d-block" style="font-size: 0.78rem;">
                    Berkas video (MP4 / WebM, maks. 300 MB)
                </label>
                <input id="video"
                       type="file"
                       name="video"
                       accept="video/mp4,video/webm"
                       required
                       class="form-control input-iklan">
            </div>

            <div class="col-12 col-lg-3">
                <button type="submit" id="btnUnggahIklan" class="btn btn-biru-utama d-inline-flex align-items-center gap-2 w-100 justify-content-center">
                    <i class="bi bi-cloud-upload" aria-hidden="true"></i>
                    <span>Unggah Video</span>
                </button>
            </div>
        </div>
    </form>

    {{-- Header Daftar Video --}}
    <div class="d-flex align-items-center justify-content-between mb-3 px-1">
        <div class="d-flex align-items-center gap-2">
            <h2 class="h6 fw-bold mb-0">Daftar Playlist Video</h2>
            <span class="badge rounded-pill bg-primary bg-opacity-10 text-primary fw-semibold px-2.5 py-1" style="font-size: 0.72rem;">
                {{ $totalVideo }} video
            </span>
        </div>
        <span style="font-size: 0.76rem; color: var(--teks-muted);">Format didukung: MP4, WebM</span>
    </div>

    {{-- Grid Daftar Video --}}
    <div class="row g-3 g-md-4">
        @forelse ($daftarVideo as $v)
            @php
                $judulVideo = (string) data_get($v, 'judul', 'Video Iklan');
                $aktifVideo = (bool) data_get($v, 'aktif', false);
                $ukuranBytes = (float) data_get($v, 'ukuran', 0);
                $ukuranMb = number_format($ukuranBytes / 1048576, 1, ',', '.');

                $createdAt = data_get($v, 'created_at');
                if ($createdAt instanceof \DateTimeInterface) {
                    $labelTglVideo = \Carbon\Carbon::instance($createdAt)->locale('id')->translatedFormat('j M Y');
                } elseif (is_string($createdAt) && $createdAt !== '') {
                    $labelTglVideo = \Carbon\Carbon::parse($createdAt)->locale('id')->translatedFormat('j M Y');
                } else {
                    $labelTglVideo = '-';
                }

                $urlVideo = method_exists($v, 'url') ? $v->url() : (string) data_get($v, 'url', '');
                $pesanHapusVideo = 'Hapus video ' . $judulVideo . '?';
            @endphp
            <div class="col-12 col-sm-6 col-xl-4">
                <div class="kartu-video {{ $aktifVideo ? 'is-tayang' : '' }} h-100 d-flex flex-column justify-content-between">
                    {{-- Preview Video + Badge Overlay --}}
                    <div class="video-wrapper">
                        <div class="badge-overlay-video">
                            @if ($aktifVideo)
                                <span class="pill-tayang">
                                    <span class="titik-live"></span>
                                    <span>Tayang</span>
                                </span>
                            @else
                                <span class="pill-dihentikan">
                                    <i class="bi bi-pause-circle-fill" aria-hidden="true"></i>
                                    <span>Dihentikan</span>
                                </span>
                            @endif
                        </div>

                        <div class="ratio ratio-16x9 bg-dark">
                            <video src="{{ $urlVideo }}" controls preload="metadata" class="w-100 h-100 object-fit-cover"></video>
                        </div>
                    </div>

                    {{-- Detail & Kontrol Video --}}
                    <div class="p-4 flex-grow-1 d-flex flex-column justify-content-between gap-3">
                        <div>
                            <div class="fw-bold text-dark text-truncate" title="{{ $judulVideo }}" style="font-size: 0.95rem;">
                                {{ $judulVideo }}
                            </div>
                            <div class="d-flex flex-wrap align-items-center gap-2 mt-2" style="font-size: 0.75rem; color: var(--teks-muted);">
                                <span class="badge bg-light text-secondary border fw-medium px-2 py-1">
                                    <i class="bi bi-hdd me-1"></i>{{ $ukuranMb }} MB
                                </span>
                                <span>
                                    <i class="bi bi-calendar3 me-1"></i>{{ $labelTglVideo }}
                                </span>
                            </div>
                        </div>

                        <div class="d-flex align-items-center gap-2 pt-2 border-top border-light">
                            @if ($adaRouteStatusIklan)
                                <form method="POST"
                                      action="{{ route('admin.iklan.status', $v) }}"
                                      class="flex-grow-1 m-0">
                                    @csrf
                                    <button type="submit"
                                            class="btn-toggle-tayang {{ $aktifVideo ? 'sedang-tayang' : '' }} w-100 d-inline-flex align-items-center justify-content-center gap-2">
                                        @if ($aktifVideo)
                                            <i class="bi bi-pause-fill"></i>
                                            <span>Hentikan Tayang</span>
                                        @else
                                            <i class="bi bi-play-fill"></i>
                                            <span>Tayangkan</span>
                                        @endif
                                    </button>
                                </form>
                            @endif

                            @if ($adaRouteHapusIklan)
                                <form method="POST"
                                      action="{{ route('admin.iklan.hapus', $v) }}"
                                      data-konfirmasi="{{ $pesanHapusVideo }}"
                                      class="m-0">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            title="Hapus video"
                                            aria-label="Hapus {{ $judulVideo }}"
                                            class="btn-hapus-video">
                                        <i class="bi bi-trash3" aria-hidden="true"></i>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="kartu-panel px-4 py-5 text-center">
                    <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-light text-primary mb-3" style="width: 56px; height: 56px;">
                        <i class="bi bi-film fs-4"></i>
                    </div>
                    <h3 class="h6 fw-bold text-dark mb-1">Belum Ada Video Iklan</h3>
                    <p class="small mx-auto mb-0" style="color: var(--teks-muted); max-width: 360px;">
                        Unggah berkas video MP4 atau WebM pertama Anda melalui formulir di atas untuk mulai menayangkannya di layar ruang tunggu.
                    </p>
                </div>
            </div>
        @endforelse
    </div>

</div>
@endsection

@push('skrip')
<script>
    (function () {
        const formUnggah = document.getElementById('formUnggahIklan');
        const btnUnggah = document.getElementById('btnUnggahIklan');

        if (formUnggah && btnUnggah) {
            formUnggah.addEventListener('submit', function () {
                btnUnggah.disabled = true;
                btnUnggah.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span>Mengunggah...</span>';
            });
        }

        document.addEventListener('submit', function (e) {
            const form = e.target.closest('form[data-konfirmasi]');
            if (!form) return;

            e.preventDefault();
            const pesan = form.getAttribute('data-konfirmasi') || 'Lanjutkan tindakan ini?';

            Swal.fire({
                title: 'Konfirmasi Hapus',
                text: pesan,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        }, true);
    })();
</script>
@endpush