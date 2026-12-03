@extends('layouts.admin')

@section('judul', 'Kelola Layanan')
@section('judul_halaman', 'Kelola layanan')

@push('styles')
<style>
    .adm-layanan {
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
    .adm-layanan .hero-header {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        border-radius: 22px;
        position: relative;
        overflow: hidden;
    }

    .adm-layanan .hero-header::after {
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

    /* Kartu Statistik */
    .adm-layanan .kartu-stat {
        background-color: #ffffff;
        border: 1px solid var(--garis-halus);
        border-radius: 20px;
        padding: 1.25rem 1.35rem;
        box-shadow: 0 8px 24px -6px rgba(15, 23, 42, 0.04);
        transition: all 0.22s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .adm-layanan .kartu-stat:hover {
        transform: translateY(-4px);
        border-color: rgba(37, 99, 235, 0.25);
        box-shadow: 0 14px 28px -8px rgba(15, 23, 42, 0.09);
    }

    .adm-layanan .ikon-stat {
        width: 44px;
        height: 44px;
        border-radius: 13px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .adm-layanan .angka-stat {
        font-size: clamp(1.6rem, 2.5vw, 2.1rem);
        font-weight: 800;
        line-height: 1.05;
        letter-spacing: -0.03em;
        color: var(--teks-utama);
    }

    /* Panel Utama */
    .adm-layanan .kartu-panel {
        background-color: #ffffff;
        border: 1px solid var(--garis-halus);
        border-radius: 22px;
        box-shadow: 0 10px 30px -6px rgba(15, 23, 42, 0.045);
    }

    /* Tombol Utama */
    .adm-layanan .btn-biru-utama {
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        border: none;
        color: #ffffff;
        border-radius: 12px;
        font-size: 0.83rem;
        font-weight: 700;
        padding: 0.65rem 1.25rem;
        box-shadow: 0 6px 16px -3px rgba(37, 99, 235, 0.35);
        transition: all 0.2s ease;
    }

    .adm-layanan .btn-biru-utama:hover {
        background: linear-gradient(135deg, #1d4ed8 0%, #1e40af 100%);
        color: #ffffff;
        transform: translateY(-2px);
        box-shadow: 0 10px 20px -4px rgba(37, 99, 235, 0.42);
    }

    /* Input Pencarian */
    .adm-layanan .input-cari-wrap .form-control {
        border-radius: 12px;
        border: 1px solid rgba(15, 23, 42, 0.12);
        background-color: #f8fafc;
        font-size: 0.84rem;
        padding: 0.6rem 2.4rem 0.6rem 2.45rem;
        transition: all 0.18s ease;
    }

    .adm-layanan .input-cari-wrap .form-control:focus {
        background-color: #ffffff;
        border-color: var(--biru-utama);
        box-shadow: 0 0 0 0.22rem rgba(37, 99, 235, 0.14);
    }

    /* Badge Kode & Loket */
    .adm-layanan .badge-kode-layanan {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
        color: #1d4ed8;
        border: 1px solid #bfdbfe;
        font-weight: 800;
        font-size: 0.9rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        letter-spacing: 0.02em;
        flex-shrink: 0;
    }

    .adm-layanan .badge-loket-item {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        background-color: #f1f5f9;
        color: #475569;
        font-size: 0.74rem;
        font-weight: 600;
        padding: 0.32rem 0.7rem;
        border-radius: 9px;
        border: 1px solid #e2e8f0;
    }

    .adm-layanan .badge-loket-item.terpasang {
        background-color: #ecfdf5;
        color: #047857;
        border-color: #a7f3d0;
    }

    .adm-layanan .badge-durasi {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        background-color: #fffbeb;
        color: #b45309;
        border: 1px solid #fde68a;
        font-size: 0.74rem;
        font-weight: 600;
        padding: 0.3rem 0.7rem;
        border-radius: 999px;
    }

    /* Tabel Desktop */
    .adm-layanan .tabel-layanan thead th {
        background-color: #f8fafc;
        color: #64748b;
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        border-top: 1px solid var(--garis-halus);
        border-bottom: 1px solid var(--garis-halus);
        padding: 0.85rem 1.2rem;
        white-space: nowrap;
    }

    .adm-layanan .tabel-layanan tbody td {
        padding: 1rem 1.2rem;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
        font-size: 0.85rem;
    }

    .adm-layanan .tabel-layanan tbody tr:last-child td {
        border-bottom: 0;
    }

    .adm-layanan .tabel-layanan tbody tr:hover {
        background-color: #f8fafc;
    }

    /* Kartu List Mobile (< md) */
    .adm-layanan .mobile-layanan-item {
        padding: 1rem;
        border-bottom: 1px solid #f1f5f9;
        transition: background-color 0.15s ease;
    }

    .adm-layanan .mobile-layanan-item:last-child {
        border-bottom: 0;
    }

    .adm-layanan .mobile-layanan-item:hover {
        background-color: #f8fafc;
    }

    .adm-layanan .btn-mobile-aksi {
        border-radius: 10px;
        font-size: 0.78rem;
        font-weight: 600;
        padding: 0.48rem 0.75rem;
    }

    /* Tombol Aksi Desktop */
    .adm-layanan .btn-aksi {
        width: 35px;
        height: 35px;
        border-radius: 10px;
        border: 1px solid rgba(15, 23, 42, 0.1);
        background-color: #ffffff;
        color: #475569;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 0.16s ease;
    }

    .adm-layanan .btn-aksi:hover {
        background-color: #eff6ff;
        border-color: rgba(37, 99, 235, 0.35);
        color: #2563eb;
        transform: translateY(-1px);
    }

    .adm-layanan .btn-aksi.is-hapus:hover {
        background-color: rgba(239, 68, 68, 0.1);
        border-color: rgba(239, 68, 68, 0.35);
        color: #dc2626;
    }

    /* Input Modal */
    .modal-layanan .form-control,
    .modal-layanan .form-select {
        border-radius: 12px;
        border: 1px solid rgba(15, 23, 42, 0.12);
        background-color: #f8fafc;
        font-size: 0.85rem;
        padding: 0.6rem 0.85rem;
    }

    .modal-layanan .form-control:focus,
    .modal-layanan .form-select:focus {
        background-color: #ffffff;
        border-color: #2563eb;
        box-shadow: 0 0 0 0.22rem rgba(37, 99, 235, 0.14);
    }

    @media (max-width: 575.98px) {
        .adm-layanan .hero-header {
            border-radius: 18px;
        }
        .adm-layanan .kartu-stat {
            border-radius: 16px;
            padding: 1rem 1.1rem;
        }
        .adm-layanan .kartu-panel {
            border-radius: 18px;
        }
    }
</style>
@endpush

@section('isi')
@php
    $koleksiLayanan = $daftarLayanan ?? collect();
    $koleksiLoket = $daftarLoket ?? collect();
    $editIdError = old('_edit_id');
    $modalErrorId = $errors->any()
        ? ($editIdError ? 'modalEditLayanan' . $editIdError : 'modalTambahLayanan')
        : '';
@endphp

<div class="adm-layanan" id="halamanLayanan" data-modal-error="{{ $modalErrorId }}">

    {{-- Hero Header --}}
    <div class="hero-header p-3 p-sm-4 mb-4 text-white shadow-sm">
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 position-relative" style="z-index: 1;">
            <div>
                <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill bg-white bg-opacity-10 text-info small fw-semibold mb-2">
                    <i data-lucide="layers" style="width: 14px; height: 14px;"></i>
                    <span>Katalog &amp; Alur Antrian</span>
                </div>
                <h1 class="h4 fw-bold mb-1" style="letter-spacing: -0.02em;">Kelola Kategori Layanan</h1>
                <p class="text-white-50 small mb-0">
                    Kelola jenis layanan antrian, kode huruf panggilan, estimasi waktu pelayanan, dan penetapan loket tujuan.
                </p>
            </div>

            <div class="flex-shrink-0">
                <button type="button"
                        class="btn btn-biru-utama w-100 w-md-auto d-inline-flex align-items-center justify-content-center gap-2"
                        data-bs-toggle="modal"
                        data-bs-target="#modalTambahLayanan">
                    <i data-lucide="plus-circle" style="width: 17px; height: 17px;"></i>
                    <span>Tambah Layanan Baru</span>
                </button>
            </div>
        </div>
    </div>

    {{-- Kartu Statistik (2 kolom di HP, 3 kolom di Desktop) --}}
    <div class="row g-2 g-sm-3 g-md-4 mb-4">
        <div class="col-6 col-md-4">
            <div class="kartu-stat h-100 d-flex flex-column justify-content-between">
                <div class="d-flex align-items-start justify-content-between gap-2 mb-2 mb-sm-3">
                    <div>
                        <span class="fw-semibold d-block mb-1" style="font-size: 0.76rem; color: var(--teks-sekunder);">Total Layanan</span>
                        <div class="angka-stat">{{ number_format((int) ($totalLayanan ?? $koleksiLayanan->count())) }}</div>
                    </div>
                    <span class="ikon-stat bg-primary bg-opacity-10 text-primary d-none d-sm-inline-flex">
                        <i data-lucide="layers" style="width: 21px; height: 21px;"></i>
                    </span>
                </div>
                <div class="pt-2 border-top border-light" style="font-size: 0.72rem; color: var(--teks-muted);">
                    Kategori antrian aktif
                </div>
            </div>
        </div>

        <div class="col-6 col-md-4">
            <div class="kartu-stat h-100 d-flex flex-column justify-content-between">
                <div class="d-flex align-items-start justify-content-between gap-2 mb-2 mb-sm-3">
                    <div>
                        <span class="fw-semibold d-block mb-1" style="font-size: 0.76rem; color: var(--teks-sekunder);">Loket Terpasang</span>
                        <div class="angka-stat">{{ number_format((int) ($totalLoketTerpasang ?? 0)) }}</div>
                    </div>
                    <span class="ikon-stat bg-success bg-opacity-10 text-success d-none d-sm-inline-flex">
                        <i data-lucide="store" style="width: 21px; height: 21px;"></i>
                    </span>
                </div>
                <div class="pt-2 border-top border-light" style="font-size: 0.72rem; color: var(--teks-muted);">
                    Sudah terhubung ke loket
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="kartu-stat h-100 d-flex flex-column justify-content-between">
                <div class="d-flex align-items-start justify-content-between gap-2 mb-2 mb-sm-3">
                    <div>
                        <span class="fw-semibold d-block mb-1" style="font-size: 0.76rem; color: var(--teks-sekunder);">Rata-rata Durasi</span>
                        <div class="angka-stat">
                            {{ number_format((int) ($rataRataDurasi ?? 0)) }}
                            <span class="fs-6 fw-semibold text-secondary">menit</span>
                        </div>
                    </div>
                    <span class="ikon-stat bg-warning bg-opacity-10 text-warning">
                        <i data-lucide="clock" style="width: 21px; height: 21px;"></i>
                    </span>
                </div>
                <div class="pt-2 border-top border-light" style="font-size: 0.72rem; color: var(--teks-muted);">
                    Estimasi waktu tunggu per pengunjung
                </div>
            </div>
        </div>
    </div>

    {{-- Kartu Daftar Layanan & Pencarian --}}
    <div class="kartu-panel overflow-hidden">
        <div class="p-3 p-sm-4 border-bottom" style="border-color: var(--garis-halus) !important;">
            <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                <div>
                    <div class="d-flex align-items-center gap-2">
                        <h2 class="h6 fw-bold mb-0">Daftar Layanan</h2>
                        <span class="badge rounded-pill bg-primary bg-opacity-10 text-primary fw-semibold px-2 py-1" style="font-size: 0.72rem;">
                            {{ $koleksiLayanan->count() }} kategori
                        </span>
                    </div>
                    <p class="mb-0 mt-1" style="font-size: 0.76rem; color: var(--teks-muted);">
                        Setiap kode layanan menjadi awalan nomor antrian pengunjung (misal: A-001).
                    </p>
                </div>

                {{-- Form Pencarian --}}
                <form method="GET" action="{{ route('admin.layanan') }}" class="input-cari-wrap position-relative w-100" style="max-width: 23rem;">
                    <i data-lucide="search" class="position-absolute top-50 start-0 translate-middle-y ms-3 text-secondary" style="width: 16px; height: 16px;"></i>
                    <input type="text"
                           name="q"
                           value="{{ $cari ?? '' }}"
                           class="form-control"
                           placeholder="Cari kode, nama, atau loket...">
                    @if (!empty($cari))
                        <a href="{{ route('admin.layanan') }}"
                           title="Hapus pencarian"
                           class="position-absolute top-50 end-0 translate-middle-y me-3 text-secondary text-decoration-none d-inline-flex">
                            <i data-lucide="x-circle" style="width: 16px; height: 16px;"></i>
                        </a>
                    @endif
                </form>
            </div>
        </div>

        @if ($koleksiLayanan->isEmpty())
            <div class="text-center py-5 px-3">
                <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-light text-primary mb-3" style="width: 56px; height: 56px;">
                    <i data-lucide="layers" style="width: 26px; height: 26px;"></i>
                </div>
                <h3 class="h6 fw-bold text-dark mb-1">
                    {{ !empty($cari) ? 'Layanan Tidak Ditemukan' : 'Belum Ada Kategori Layanan' }}
                </h3>
                <p class="text-muted small mx-auto mb-3" style="max-width: 340px;">
                    {{ !empty($cari) ? 'Tidak ada layanan yang cocok dengan kata kunci "' . $cari . '".' : 'Tambahkan kategori layanan pertama agar pengunjung dapat mengambil nomor antrian.' }}
                </p>
                @if (!empty($cari))
                    <a href="{{ route('admin.layanan') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-4">
                        Reset Pencarian
                    </a>
                @else
                    <button type="button"
                            class="btn btn-sm btn-primary rounded-pill px-4"
                            data-bs-toggle="modal"
                            data-bs-target="#modalTambahLayanan">
                        + Tambah Layanan Pertama
                    </button>
                @endif
            </div>
        @else
            {{-- Tampilan Mobile (< md): Daftar Kartu Ramah Sentuh --}}
            <div class="d-md-none">
                @foreach ($koleksiLayanan as $item)
                    @php
                        $namaLoketTampil = data_get($item, 'loketRelasi.nama')
                            ?? data_get($item, 'loket')
                            ?? null;
                    @endphp
                    <div class="mobile-layanan-item">
                        <div class="d-flex align-items-start justify-content-between gap-2 mb-2">
                            <div class="d-flex align-items-center gap-2 min-w-0">
                                <span class="badge-kode-layanan">{{ $item->kode }}</span>
                                <div class="min-w-0 lh-sm">
                                    <div class="fw-bold text-dark text-truncate" style="font-size: 0.9rem;">{{ $item->nama }}</div>
                                    @if (!empty($item->deskripsi))
                                        <div class="text-muted text-truncate mt-1" style="font-size: 0.75rem;">{{ $item->deskripsi }}</div>
                                    @else
                                        <div class="text-muted mt-1" style="font-size: 0.73rem;">Ikon: {{ $item->ikon ?? 'ticket' }}</div>
                                    @endif
                                </div>
                            </div>

                            <span class="badge-durasi flex-shrink-0">
                                <i data-lucide="clock" style="width: 11px; height: 11px;"></i>
                                <span>{{ (int) ($item->rata_rata_menit ?? 5) }} mnt</span>
                            </span>
                        </div>

                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 pt-2 mt-2 border-top border-light">
                            <div>
                                @if ($namaLoketTampil && $namaLoketTampil !== '-')
                                    <span class="badge-loket-item terpasang">
                                        <i data-lucide="store" style="width: 13px; height: 13px;"></i>
                                        <span>{{ $namaLoketTampil }}</span>
                                    </span>
                                @else
                                    <span class="badge-loket-item">
                                        <i data-lucide="minus-circle" style="width: 13px; height: 13px;"></i>
                                        <span>Belum ada loket</span>
                                    </span>
                                @endif
                            </div>

                            <div class="d-flex align-items-center gap-2">
                                <button type="button"
                                        class="btn btn-outline-primary btn-mobile-aksi d-inline-flex align-items-center gap-1"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalEditLayanan{{ $item->id }}">
                                    <i data-lucide="pencil" style="width: 13px; height: 13px;"></i>
                                    <span>Edit</span>
                                </button>

                                <form method="POST"
                                      action="{{ route('admin.layanan.destroy', $item->id) }}"
                                      class="m-0"
                                      onsubmit="return confirm('Hapus layanan {{ $item->kode }} - {{ $item->nama }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="btn btn-outline-danger btn-mobile-aksi d-inline-flex align-items-center gap-1">
                                        <i data-lucide="trash-2" style="width: 13px; height: 13px;"></i>
                                        <span>Hapus</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Tampilan Desktop (>= md): Tabel Lengkap --}}
            <div class="table-responsive d-none d-md-block">
                <table class="table tabel-layanan mb-0">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Nama Layanan</th>
                            <th>Loket Tujuan</th>
                            <th>Estimasi Durasi</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($koleksiLayanan as $item)
                            @php
                                $namaLoketTampil = data_get($item, 'loketRelasi.nama')
                                    ?? data_get($item, 'loket')
                                    ?? null;
                            @endphp
                            <tr>
                                <td>
                                    <span class="badge-kode-layanan">{{ $item->kode }}</span>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="rounded-2 bg-light text-secondary p-2 d-inline-flex align-items-center justify-content-center border">
                                            <i data-lucide="{{ $item->ikon ?? 'ticket' }}" style="width: 15px; height: 15px;"></i>
                                        </span>
                                        <div>
                                            <div class="fw-bold text-dark">{{ $item->nama }}</div>
                                            @if (!empty($item->deskripsi))
                                                <div class="text-muted" style="font-size: 0.76rem;">{{ $item->deskripsi }}</div>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @if ($namaLoketTampil && $namaLoketTampil !== '-')
                                        <span class="badge-loket-item terpasang">
                                            <i data-lucide="store" style="width: 13px; height: 13px;"></i>
                                            <span>{{ $namaLoketTampil }}</span>
                                        </span>
                                    @else
                                        <span class="badge-loket-item">
                                            <i data-lucide="minus-circle" style="width: 13px; height: 13px;"></i>
                                            <span>Belum ditentukan</span>
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge-durasi">
                                        <i data-lucide="clock" style="width: 12px; height: 12px;"></i>
                                        <span>{{ (int) ($item->rata_rata_menit ?? 5) }} menit</span>
                                    </span>
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex align-items-center gap-2">
                                        <button type="button"
                                                title="Edit layanan"
                                                aria-label="Edit {{ $item->nama }}"
                                                class="btn-aksi"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalEditLayanan{{ $item->id }}">
                                            <i data-lucide="pencil" style="width: 15px; height: 15px;"></i>
                                        </button>

                                        <form method="POST"
                                              action="{{ route('admin.layanan.destroy', $item->id) }}"
                                              class="m-0"
                                              onsubmit="return confirm('Hapus layanan {{ $item->kode }} - {{ $item->nama }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    title="Hapus layanan"
                                                    aria-label="Hapus {{ $item->nama }}"
                                                    class="btn-aksi is-hapus">
                                                <i data-lucide="trash-2" style="width: 15px; height: 15px;"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        {{-- Footer Panel --}}
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 border-top px-3 px-sm-4 py-3 bg-light bg-opacity-50"
             style="border-color: var(--garis-halus) !important; font-size: 0.78rem; color: var(--teks-sekunder);">
            <span>Menampilkan <strong>{{ $koleksiLayanan->count() }}</strong> dari <strong>{{ $totalLayanan ?? $koleksiLayanan->count() }}</strong> layanan</span>
            <span class="text-muted">Urutan berdasarkan kode layanan</span>
        </div>
    </div>

</div>

{{-- Modal Tambah Layanan --}}
<div class="modal fade modal-layanan" id="modalTambahLayanan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-fullscreen-sm-down">
        <div class="modal-content rounded-4 border-0 shadow-lg">
            <form method="POST" action="{{ route('admin.layanan.store') }}">
                @csrf
                <div class="modal-header border-bottom pb-3 pt-4 px-4">
                    <div class="d-flex align-items-center gap-2">
                        <span class="rounded-3 bg-primary bg-opacity-10 text-primary d-inline-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                            <i data-lucide="folder-plus" style="width: 18px; height: 18px;"></i>
                        </span>
                        <div>
                            <h5 class="modal-title fw-bold mb-0 fs-6">Tambah Layanan Baru</h5>
                            <div class="text-muted" style="font-size: 0.73rem;">Isi detail kategori antrian baru</div>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>

                <div class="modal-body p-4">
                    @if ($errors->any() && !$editIdError)
                        <div class="alert alert-danger rounded-3 border-0 py-2 px-3 small mb-3">
                            <ul class="mb-0 ps-3">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="row g-3">
                        <div class="col-12 col-sm-4">
                            <label class="form-label small fw-semibold">Kode <span class="text-danger">*</span></label>
                            <input type="text"
                                   name="kode"
                                   value="{{ !$editIdError ? old('kode') : '' }}"
                                   maxlength="10"
                                   class="form-control text-uppercase fw-bold @error('kode') is-invalid @enderror"
                                   placeholder="A"
                                   required>
                            @error('kode')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12 col-sm-8">
                            <label class="form-label small fw-semibold">Nama layanan <span class="text-danger">*</span></label>
                            <input type="text"
                                   name="nama"
                                   value="{{ !$editIdError ? old('nama') : '' }}"
                                   maxlength="120"
                                   class="form-control @error('nama') is-invalid @enderror"
                                   placeholder="Contoh: Administrasi"
                                   required>
                            @error('nama')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Deskripsi</label>
                            <input type="text"
                                   name="deskripsi"
                                   value="{{ !$editIdError ? old('deskripsi') : '' }}"
                                   maxlength="255"
                                   class="form-control"
                                   placeholder="Keterangan singkat layanan">
                        </div>

                        <div class="col-12">
                            <label class="form-label small fw-semibold">Loket yang melayani</label>
                            <select name="loket_id" class="form-select @error('loket_id') is-invalid @enderror">
                                <option value="">-- Pilih loket dari database --</option>
                                @foreach ($koleksiLoket as $loketItem)
                                    <option value="{{ data_get($loketItem, 'id') }}" @selected(!$editIdError && old('loket_id') == data_get($loketItem, 'id'))>
                                        {{ data_get($loketItem, 'nama', 'Loket #' . data_get($loketItem, 'id')) }}{{ !empty(data_get($loketItem, 'status')) ? ' (' . ucfirst(data_get($loketItem, 'status')) . ')' : '' }}
                                    </option>
                                @endforeach
                            </select>
                            @error('loket_id')
                                <div class="invalid-feedback">Loket tujuan yang dipilih tidak valid atau belum terdaftar di database.</div>
                            @enderror
                            @if ($koleksiLoket->isEmpty())
                                <div class="form-text text-warning small mt-1">
                                    Belum ada data loket. Tambahkan dulu di menu <a href="{{ route('admin.loket') }}" class="fw-bold text-decoration-underline">Kelola loket</a>.
                                </div>
                            @endif
                        </div>

                        <div class="col-12 col-sm-6">
                            <label class="form-label small fw-semibold">Estimasi durasi (menit)</label>
                            <input type="number" name="rata_rata_menit" value="{{ !$editIdError ? old('rata_rata_menit', 5) : 5 }}" min="1" max="240" class="form-control">
                        </div>

                        <div class="col-12 col-sm-6">
                            <label class="form-label small fw-semibold">Ikon (Lucide)</label>
                            <input type="text" name="ikon" value="{{ !$editIdError ? old('ikon', 'ticket') : 'ticket' }}" class="form-control" placeholder="ticket">
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-top pt-3 pb-4 px-4">
                    <button type="button" class="btn btn-light border rounded-3 px-3 py-2 fw-semibold small" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-biru-utama px-4 py-2">Simpan Layanan</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal Edit Layanan --}}
@foreach ($koleksiLayanan as $item)
    @php
        $sedangEditIni = (string) $editIdError === (string) $item->id;
    @endphp
    <div class="modal fade modal-layanan" id="modalEditLayanan{{ $item->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-fullscreen-sm-down">
            <div class="modal-content rounded-4 border-0 shadow-lg">
                <form method="POST" action="{{ route('admin.layanan.update', $item->id) }}">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="_edit_id" value="{{ $item->id }}">
                    <div class="modal-header border-bottom pb-3 pt-4 px-4">
                        <div class="d-flex align-items-center gap-2">
                            <span class="rounded-3 bg-primary bg-opacity-10 text-primary d-inline-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                                <i data-lucide="edit-3" style="width: 18px; height: 18px;"></i>
                            </span>
                            <div>
                                <h5 class="modal-title fw-bold mb-0 fs-6">Edit Layanan {{ $item->kode }}</h5>
                                <div class="text-muted" style="font-size: 0.73rem;">Perbarui informasi kategori layanan</div>
                            </div>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>

                    <div class="modal-body p-4">
                        @if ($errors->any() && $sedangEditIni)
                            <div class="alert alert-danger rounded-3 border-0 py-2 px-3 small mb-3">
                                <ul class="mb-0 ps-3">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="row g-3">
                            <div class="col-12 col-sm-4">
                                <label class="form-label small fw-semibold">Kode <span class="text-danger">*</span></label>
                                <input type="text"
                                       name="kode"
                                       value="{{ $sedangEditIni ? old('kode', $item->kode) : $item->kode }}"
                                       maxlength="10"
                                       class="form-control text-uppercase fw-bold"
                                       required>
                            </div>
                            <div class="col-12 col-sm-8">
                                <label class="form-label small fw-semibold">Nama layanan <span class="text-danger">*</span></label>
                                <input type="text"
                                       name="nama"
                                       value="{{ $sedangEditIni ? old('nama', $item->nama) : $item->nama }}"
                                       maxlength="120"
                                       class="form-control"
                                       required>
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-semibold">Deskripsi</label>
                                <input type="text"
                                       name="deskripsi"
                                       value="{{ $sedangEditIni ? old('deskripsi', $item->deskripsi) : $item->deskripsi }}"
                                       maxlength="255"
                                       class="form-control">
                            </div>

                            <div class="col-12">
                                <label class="form-label small fw-semibold">Loket yang melayani</label>
                                <select name="loket_id" class="form-select @error('loket_id') is-invalid @enderror">
                                    <option value="">-- Pilih loket dari database --</option>
                                    @foreach ($koleksiLoket as $loketItem)
                                        @php
                                            $loketTerpilih = $sedangEditIni ? old('loket_id', $item->loket_id) : $item->loket_id;
                                        @endphp
                                        <option value="{{ data_get($loketItem, 'id') }}" @selected($loketTerpilih == data_get($loketItem, 'id'))>
                                            {{ data_get($loketItem, 'nama', 'Loket #' . data_get($loketItem, 'id')) }}{{ !empty(data_get($loketItem, 'status')) ? ' (' . ucfirst(data_get($loketItem, 'status')) . ')' : '' }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('loket_id')
                                    <div class="invalid-feedback">Loket tujuan yang dipilih tidak valid atau belum terdaftar di database.</div>
                                @enderror
                            </div>

                            <div class="col-12 col-sm-6">
                                <label class="form-label small fw-semibold">Estimasi durasi (menit)</label>
                                <input type="number" name="rata_rata_menit" value="{{ $sedangEditIni ? old('rata_rata_menit', $item->rata_rata_menit ?? 5) : ($item->rata_rata_menit ?? 5) }}" min="1" max="240" class="form-control">
                            </div>

                            <div class="col-12 col-sm-6">
                                <label class="form-label small fw-semibold">Ikon (Lucide)</label>
                                <input type="text" name="ikon" value="{{ $sedangEditIni ? old('ikon', $item->ikon ?? 'ticket') : ($item->ikon ?? 'ticket') }}" class="form-control">
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer border-top pt-3 pb-4 px-4">
                        <button type="button" class="btn btn-light border rounded-3 px-3 py-2 fw-semibold small" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-biru-utama px-4 py-2">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endforeach
@endsection

@push('skrip')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (window.lucide && typeof window.lucide.createIcons === 'function') {
            window.lucide.createIcons();
        }

        const halaman = document.getElementById('halamanLayanan');
        const targetModalId = halaman ? halaman.getAttribute('data-modal-error') : '';

        if (targetModalId) {
            const elModal = document.getElementById(targetModalId);
            if (elModal && window.bootstrap && window.bootstrap.Modal) {
                window.bootstrap.Modal.getOrCreateInstance(elModal).show();
            }
        }
    });
</script>
@endpush