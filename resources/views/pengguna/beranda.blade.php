@extends('layouts.pengguna')
@section('judul', 'Ambil Tiket • Sistem Antrian Loket')

@push('styles')
<style>
    /* Kartu Layanan */
    .kartu-layanan {
        background-color: #ffffff;
        border: 1px solid rgba(15, 23, 42, 0.08);
        border-radius: 20px;
        box-shadow: 0 8px 24px -6px rgba(15, 23, 42, 0.05);
        transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
    }

    .kartu-layanan:hover {
        transform: translateY(-4px);
        border-color: #93c5fd;
        box-shadow: 0 16px 32px -8px rgba(37, 99, 235, 0.14) !important;
    }

    .badge-kode-biru {
        width: 44px;
        height: 44px;
        border-radius: 13px;
        background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
        color: #1d4ed8;
        border: 1px solid #bfdbfe;
        font-size: 1.05rem;
        font-weight: 800;
        flex-shrink: 0;
    }

    .badge-loket-biru {
        background-color: #ecfdf5;
        color: #047857;
        border: 1px solid #a7f3d0;
        font-size: 0.72rem;
        font-weight: 700;
        max-width: 100%;
    }

    .judul-layanan-card {
        color: #0f172a;
        letter-spacing: -0.01em;
        font-size: 1.08rem;
        line-height: 1.3;
    }

    .deskripsi-layanan-card {
        font-size: 0.82rem;
        line-height: 1.55;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .garis-pemisah-biru {
        border-top: 1px solid #f1f5f9;
    }

    .btn-ambil-tiket {
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        border: none;
        color: #ffffff;
        border-radius: 13px;
        padding: 0.7rem 1rem;
        font-size: 0.85rem;
        font-weight: 700;
        box-shadow: 0 8px 18px -4px rgba(37, 99, 235, 0.35);
        transition: all 0.18s ease;
    }

    .btn-ambil-tiket:hover,
    .btn-ambil-tiket:focus {
        background: linear-gradient(135deg, #1d4ed8 0%, #1e40af 100%);
        color: #ffffff;
        transform: translateY(-1.5px);
        box-shadow: 0 12px 22px -4px rgba(37, 99, 235, 0.45);
    }

    .btn-ambil-tiket:active {
        transform: scale(0.98);
    }

    /* Penyesuaian khusus HP agar 2 card sejajar tetap lega & mudah dibaca */
    @media (max-width: 575.98px) {
        .kartu-layanan {
            border-radius: 16px;
        }

        .badge-kode-biru {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            font-size: 0.92rem;
        }

        .badge-loket-biru {
            font-size: 0.65rem;
            padding: 0.25rem 0.55rem !important;
        }

        .judul-layanan-card {
            font-size: 0.9rem;
        }

        .deskripsi-layanan-card {
            font-size: 0.74rem;
            -webkit-line-clamp: 2;
        }

        .btn-ambil-tiket {
            padding: 0.6rem 0.65rem;
            font-size: 0.78rem;
            border-radius: 11px;
        }
    }

    /* Empty State */
    .empty-state-card {
        background-color: #ffffff;
        border: 1px solid rgba(15, 23, 42, 0.08);
        border-radius: 24px;
        box-shadow: 0 10px 30px -6px rgba(15, 23, 42, 0.05);
    }

    .empty-icon-ring {
        width: 64px;
        height: 64px;
        border-radius: 20px;
        background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
        border: 1px solid #bfdbfe;
        color: #1d4ed8;
    }

    .btn-outline-biru {
        border: 1px solid #bfdbfe;
        background-color: #eff6ff;
        color: #1d4ed8;
        font-size: 0.8rem;
        font-weight: 700;
        border-radius: 999px;
        transition: all 0.18s ease;
    }

    .btn-outline-biru:hover {
        background-color: #dbeafe;
        color: #1e3a8a;
    }
</style>
@endpush

@section('isi')
<h1 class="visually-hidden">Pilih Layanan dan Ambil Tiket Antrean</h1>

{{-- Notifikasi Galat --}}
@if (session('galat'))
    <div class="alert alert-danger alert-dismissible fade show rounded-4 border-0 px-4 py-3 mb-4 d-flex align-items-center gap-3"
         role="alert"
         style="background-color: #fef2f2; color: #991b1b; border-left: 4px solid #ef4444 !important; box-shadow: 0 8px 20px -6px rgba(239, 68, 68, 0.16); font-size: 0.86rem;">
        <i class="bi bi-exclamation-triangle-fill fs-5 flex-shrink-0 text-danger" aria-hidden="true"></i>
        <div class="flex-grow-1">{{ session('galat') }}</div>
        <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
@endif

{{-- Notifikasi Sukses (Hilang Otomatis 4 Detik) --}}
@if (session('sukses'))
    <div id="alertTiketSukses"
         class="alert alert-success alert-dismissible fade show rounded-4 border-0 px-4 py-3 mb-4 d-flex align-items-center gap-3"
         role="status"
         style="background-color: #ecfdf5; color: #065f46; border-left: 4px solid #10b981 !important; box-shadow: 0 8px 20px -6px rgba(16, 185, 129, 0.16); font-size: 0.86rem;">
        <i class="bi bi-check-circle-fill fs-5 flex-shrink-0 text-success" aria-hidden="true"></i>
        <div class="flex-grow-1">{{ session('sukses') }}</div>
        <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
@endif

{{-- Daftar Layanan atau Empty State --}}
@if ($daftarLayanan->isEmpty())
    <div class="empty-state-card py-5 px-4 text-center">
        <div class="empty-icon-ring d-inline-flex align-items-center justify-content-center mb-3">
            <i class="bi bi-inbox fs-3" aria-hidden="true"></i>
        </div>
        <h2 class="h6 fw-bold mb-1" style="color: #0f172a;">Belum ada layanan/loket</h2>
        <p class="small mx-auto mb-3" style="color: #64748b; max-width: 310px; line-height: 1.6;">
            Belum ada layanan/loket yang tersedia saat ini. Silakan hubungi petugas di loket informasi.
        </p>
        <a href="{{ route('beranda') }}" class="btn btn-outline-biru px-4 py-2">
            <i class="bi bi-arrow-clockwise me-1" aria-hidden="true"></i>Muat Ulang
        </a>
    </div>
@else
    {{-- Grid 2 Kolom di HP (row-cols-2), 3 Kolom di Tablet/Desktop (row-cols-md-3) --}}
    <div class="row row-cols-2 row-cols-md-3 g-2 g-sm-3 g-md-4">
        @foreach ($daftarLayanan as $l)
            @php
                $namaLoket = data_get($l, 'loketRelasi.nama') ?? $l->loket ?? null;
            @endphp
            <div class="col">
                <div class="card kartu-layanan h-100">
                    <div class="card-body d-flex flex-column p-3 p-sm-4">
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2 mb-sm-3">
                            <span class="badge-kode-biru d-inline-flex align-items-center justify-content-center">
                                {{ $l->kode ?? '•' }}
                            </span>

                            @if (! empty($namaLoket))
                                <span class="badge badge-loket-biru rounded-pill px-3 py-2 text-truncate">
                                    <i class="bi bi-geo-alt-fill me-1" aria-hidden="true"></i>{{ $namaLoket }}
                                </span>
                            @endif
                        </div>

                        <h2 class="judul-layanan-card fw-bold mb-1 mb-sm-2">
                            {{ $l->nama }}
                        </h2>

                        @if (! empty($l->deskripsi))
                            <p class="deskripsi-layanan-card mb-3 mb-sm-4" style="color: #475569;">
                                {{ $l->deskripsi }}
                            </p>
                        @else
                            <p class="deskripsi-layanan-card mb-3 mb-sm-4" style="color: #94a3b8;">
                                Layanan antrean resmi untuk keperluan {{ strtolower($l->nama) }}.
                            </p>
                        @endif

                        <div class="mt-auto pt-2 pt-sm-3 garis-pemisah-biru">
                            @if (! empty($l->rata_rata_menit))
                                <div class="d-flex align-items-center justify-content-between mb-2 mb-sm-3" style="font-size: 0.74rem; color: #64748b;">
                                    <span class="d-none d-sm-inline">
                                        <i class="bi bi-clock me-1 text-primary" aria-hidden="true"></i>Estimasi
                                    </span>
                                    <span class="badge rounded-pill bg-light text-dark border px-2 py-1 fw-semibold ms-auto ms-sm-0">
                                        <i class="bi bi-clock me-1 text-primary d-sm-none" aria-hidden="true"></i>&plusmn; {{ $l->rata_rata_menit }} mnt
                                    </span>
                                </div>
                            @endif

                            <form method="POST"
                                  action="{{ route('antrean.ambil', $l) }}"
                                  class="form-ambil-tiket m-0">
                                @csrf
                                <button type="submit" class="btn btn-ambil-tiket w-100 d-inline-flex align-items-center justify-content-center gap-1 gap-sm-2">
                                    <i class="bi bi-ticket-perforated-fill" aria-hidden="true"></i>
                                    <span>Ambil Tiket</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection

@push('skrip')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Auto-hide pesan sukses dalam 4 detik
        const elSukses = document.getElementById('alertTiketSukses');
        if (elSukses) {
            setTimeout(function () {
                if (window.bootstrap && window.bootstrap.Alert) {
                    window.bootstrap.Alert.getOrCreateInstance(elSukses).close();
                } else {
                    elSukses.classList.remove('show');
                    setTimeout(function () { elSukses.remove(); }, 200);
                }
            }, 4000);
        }

        // Loading state saat tombol Ambil Tiket ditekan
        document.querySelectorAll('.form-ambil-tiket').forEach(function (form) {
            form.addEventListener('submit', function () {
                const btn = form.querySelector('button[type="submit"]');
                if (btn) {
                    btn.disabled = true;
                    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" aria-hidden="true"></span>Memproses...';
                }
            });
        });
    });
</script>
@endpush