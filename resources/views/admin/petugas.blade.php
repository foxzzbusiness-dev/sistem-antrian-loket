@extends('layouts.admin')

@section('judul', 'Kelola Petugas')
@section('judul_halaman', 'Kelola petugas')

@push('styles')
<style>
    .adm-petugas {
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
    .adm-petugas .hero-header {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        border-radius: 22px;
        position: relative;
        overflow: hidden;
    }

    .adm-petugas .hero-header::after {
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
    .adm-petugas .kartu-stat {
        background-color: #ffffff;
        border: 1px solid var(--garis-halus);
        border-radius: 20px;
        padding: 1.25rem 1.35rem;
        box-shadow: 0 8px 24px -6px rgba(15, 23, 42, 0.04);
        transition: all 0.22s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .adm-petugas .kartu-stat:hover {
        transform: translateY(-4px);
        border-color: rgba(37, 99, 235, 0.25);
        box-shadow: 0 14px 28px -8px rgba(15, 23, 42, 0.09);
    }

    .adm-petugas .ikon-stat {
        width: 44px;
        height: 44px;
        border-radius: 13px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .adm-petugas .angka-stat {
        font-size: clamp(1.6rem, 2.5vw, 2.1rem);
        font-weight: 800;
        line-height: 1.05;
        letter-spacing: -0.03em;
        color: var(--teks-utama);
    }

    /* Panel Utama */
    .adm-petugas .kartu-panel {
        background-color: #ffffff;
        border: 1px solid var(--garis-halus);
        border-radius: 22px;
        box-shadow: 0 10px 30px -6px rgba(15, 23, 42, 0.045);
    }

    /* Tombol Utama */
    .adm-petugas .btn-biru-utama,
    .modal-petugas .btn-biru-utama {
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        border: none;
        color: #ffffff !important;
        border-radius: 12px;
        font-size: 0.83rem;
        font-weight: 700;
        padding: 0.65rem 1.25rem;
        box-shadow: 0 6px 16px -3px rgba(37, 99, 235, 0.35);
        transition: all 0.2s ease;
    }

    .adm-petugas .btn-biru-utama:hover,
    .modal-petugas .btn-biru-utama:hover {
        background: linear-gradient(135deg, #1d4ed8 0%, #1e40af 100%);
        color: #ffffff !important;
        transform: translateY(-2px);
        box-shadow: 0 10px 20px -4px rgba(37, 99, 235, 0.42);
    }

    /* Input Pencarian */
    .adm-petugas .input-cari-wrap .form-control {
        border-radius: 12px;
        border: 1px solid rgba(15, 23, 42, 0.12);
        background-color: #f8fafc;
        font-size: 0.84rem;
        padding: 0.6rem 2.4rem 0.6rem 2.45rem;
        transition: all 0.18s ease;
    }

    .adm-petugas .input-cari-wrap .form-control:focus {
        background-color: #ffffff;
        border-color: var(--biru-utama);
        box-shadow: 0 0 0 0.22rem rgba(37, 99, 235, 0.14);
    }

    /* Avatar & Kode Petugas */
    .adm-petugas .avatar-petugas {
        width: 40px;
        height: 40px;
        border-radius: 12px;
        background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
        color: #1d4ed8;
        border: 1px solid #bfdbfe;
        font-weight: 800;
        font-size: 0.85rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    /* Badge Loket, Shift & Status */
    .adm-petugas .badge-loket {
        display: inline-flex;
        align-items: center;
        gap: 0.38rem;
        background-color: #eff6ff;
        color: #1d4ed8;
        border: 1px solid #bfdbfe;
        font-size: 0.74rem;
        font-weight: 600;
        padding: 0.3rem 0.68rem;
        border-radius: 9px;
    }

    .adm-petugas .badge-loket.kosong {
        background-color: #f1f5f9;
        color: #64748b;
        border-color: #e2e8f0;
    }

    .adm-petugas .badge-shift {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        background-color: #f8fafc;
        color: #334155;
        border: 1px solid #e2e8f0;
        font-size: 0.73rem;
        font-weight: 600;
        padding: 0.3rem 0.65rem;
        border-radius: 9px;
    }

    .adm-petugas .badge-status {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        font-size: 0.74rem;
        font-weight: 700;
        padding: 0.3rem 0.72rem;
        border-radius: 999px;
    }

    .adm-petugas .badge-status.aktif {
        background-color: #ecfdf5;
        color: #047857;
        border: 1px solid #a7f3d0;
    }

    .adm-petugas .badge-status.nonaktif {
        background-color: #fef2f2;
        color: #b91c1c;
        border: 1px solid #fecaca;
    }

    .adm-petugas .dot-status {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background-color: currentColor;
    }

    /* Tabel Desktop */
    .adm-petugas .tabel-petugas thead th {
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

    .adm-petugas .tabel-petugas tbody td {
        padding: 1rem 1.2rem;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
        font-size: 0.85rem;
    }

    .adm-petugas .tabel-petugas tbody tr:last-child td {
        border-bottom: 0;
    }

    .adm-petugas .tabel-petugas tbody tr:hover {
        background-color: #f8fafc;
    }

    /* Kartu List Mobile (< md) */
    .adm-petugas .mobile-petugas-item {
        padding: 1rem;
        border-bottom: 1px solid #f1f5f9;
        transition: background-color 0.15s ease;
    }

    .adm-petugas .mobile-petugas-item:last-child {
        border-bottom: 0;
    }

    .adm-petugas .mobile-petugas-item:hover {
        background-color: #f8fafc;
    }

    .adm-petugas .btn-mobile-aksi {
        border-radius: 10px;
        font-size: 0.78rem;
        font-weight: 600;
        padding: 0.48rem 0.75rem;
    }

    /* Tombol Aksi Desktop */
    .adm-petugas .btn-aksi {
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

    .adm-petugas .btn-aksi:hover {
        background-color: #eff6ff;
        border-color: rgba(37, 99, 235, 0.35);
        color: #2563eb;
        transform: translateY(-1px);
    }

    .adm-petugas .btn-aksi.is-hapus:hover {
        background-color: rgba(239, 68, 68, 0.1);
        border-color: rgba(239, 68, 68, 0.35);
        color: #dc2626;
    }

    /* Modal */
    .modal-petugas .form-control,
    .modal-petugas .form-select {
        border-radius: 12px;
        border: 1px solid rgba(15, 23, 42, 0.12);
        background-color: #f8fafc;
        font-size: 0.85rem;
        padding: 0.6rem 0.85rem;
    }

    .modal-petugas .form-control:focus,
    .modal-petugas .form-select:focus {
        background-color: #ffffff;
        border-color: #2563eb;
        box-shadow: 0 0 0 0.22rem rgba(37, 99, 235, 0.14);
    }

    @media (max-width: 575.98px) {
        .adm-petugas .hero-header {
            border-radius: 18px;
        }
        .adm-petugas .kartu-stat {
            border-radius: 16px;
            padding: 1rem 1.1rem;
        }
        .adm-petugas .kartu-panel {
            border-radius: 18px;
        }
    }
</style>
@endpush

@section('isi')
@php
    // Membaca semua kemungkinan nama variabel koleksi dari Controller
    $koleksiPetugas = $daftarPetugas ?? $daftar ?? $petugas ?? $users ?? collect();
    $koleksiLoket = $daftarLoket ?? $lokets ?? $loket ?? collect();

    // Fallback ambil langsung dari DB jika controller tidak mengirim daftar loket
    if ($koleksiLoket->isEmpty() && class_exists(\App\Models\Loket::class)) {
        $koleksiLoket = \App\Models\Loket::orderBy('nama')->get();
    }

    $routeStorePetugas = \Illuminate\Support\Facades\Route::has('admin.petugas.simpan')
        ? route('admin.petugas.simpan')
        : (\Illuminate\Support\Facades\Route::has('admin.petugas.store')
            ? route('admin.petugas.store')
            : url('/admin/petugas'));

    $jumlahTotal = $totalPetugas ?? $jumlahSemua ?? (method_exists($koleksiPetugas, 'total') ? $koleksiPetugas->total() : $koleksiPetugas->count());
    $jumlahAktif = $totalPetugasAktif ?? $jumlahAktif ?? $koleksiPetugas->filter(function ($p) {
        $status = data_get($p, 'status');
        $aktif = data_get($p, 'aktif', data_get($p, 'is_active'));
        return $status === 'aktif' || $aktif === true || $aktif === 1 || ($status === null && $aktif === null);
    })->count();
    $jumlahBertugas = $totalLoketTerisi ?? $jumlahOnline ?? $koleksiPetugas->filter(function ($p) {
        return !empty(data_get($p, 'loket_id')) || !empty(data_get($p, 'loket'));
    })->count();

    $editIdError = old('_edit_id');
    $modalErrorId = $errors->any()
        ? ($editIdError ? 'modalEditPetugas' . $editIdError : 'modalTambahPetugas')
        : '';
@endphp

<div class="adm-petugas" id="halamanPetugas" data-modal-error="{{ $modalErrorId }}">

    {{-- Hero Header --}}
    <div class="hero-header p-3 p-sm-4 mb-4 text-white shadow-sm">
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 position-relative" style="z-index: 1;">
            <div>
                <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill bg-white bg-opacity-10 text-info small fw-semibold mb-2">
                    <i data-lucide="users" style="width: 14px; height: 14px;"></i>
                    <span>Manajemen Operator Loket</span>
                </div>
                <h1 class="h4 fw-bold mb-1" style="letter-spacing: -0.02em;">Kelola Akun Petugas</h1>
                <p class="text-white-50 small mb-0">
                    Atur akun login petugas loket, penempatan loket pelayanan, jadwal shift, serta status keaktifan petugas.
                </p>
            </div>

            <div class="flex-shrink-0">
                <button type="button"
                        class="btn btn-biru-utama w-100 w-md-auto d-inline-flex align-items-center justify-content-center gap-2"
                        data-bs-toggle="modal"
                        data-bs-target="#modalTambahPetugas">
                    <i data-lucide="user-plus" style="width: 17px; height: 17px;"></i>
                    <span>Tambah Petugas Baru</span>
                </button>
            </div>
        </div>
    </div>

    {{-- Kartu Statistik --}}
    <div class="row g-2 g-sm-3 g-md-4 mb-4">
        <div class="col-6 col-md-4">
            <div class="kartu-stat h-100 d-flex flex-column justify-content-between">
                <div class="d-flex align-items-start justify-content-between gap-2 mb-2 mb-sm-3">
                    <div>
                        <span class="fw-semibold d-block mb-1" style="font-size: 0.76rem; color: var(--teks-sekunder);">Total Petugas</span>
                        <div class="angka-stat">{{ number_format((int) $jumlahTotal) }}</div>
                    </div>
                    <span class="ikon-stat bg-primary bg-opacity-10 text-primary d-none d-sm-inline-flex">
                        <i data-lucide="users" style="width: 21px; height: 21px;"></i>
                    </span>
                </div>
                <div class="pt-2 border-top border-light" style="font-size: 0.72rem; color: var(--teks-muted);">
                    Akun petugas terdaftar
                </div>
            </div>
        </div>

        <div class="col-6 col-md-4">
            <div class="kartu-stat h-100 d-flex flex-column justify-content-between">
                <div class="d-flex align-items-start justify-content-between gap-2 mb-2 mb-sm-3">
                    <div>
                        <span class="fw-semibold d-block mb-1" style="font-size: 0.76rem; color: var(--teks-sekunder);">Petugas Aktif</span>
                        <div class="angka-stat">{{ number_format((int) $jumlahAktif) }}</div>
                    </div>
                    <span class="ikon-stat bg-success bg-opacity-10 text-success d-none d-sm-inline-flex">
                        <i data-lucide="user-check" style="width: 21px; height: 21px;"></i>
                    </span>
                </div>
                <div class="pt-2 border-top border-light" style="font-size: 0.72rem; color: var(--teks-muted);">
                    Dapat masuk ke portal loket
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="kartu-stat h-100 d-flex flex-column justify-content-between">
                <div class="d-flex align-items-start justify-content-between gap-2 mb-2 mb-sm-3">
                    <div>
                        <span class="fw-semibold d-block mb-1" style="font-size: 0.76rem; color: var(--teks-sekunder);">Penempatan Loket</span>
                        <div class="angka-stat">{{ number_format((int) $jumlahBertugas) }}</div>
                    </div>
                    <span class="ikon-stat bg-info bg-opacity-10 text-info">
                        <i data-lucide="store" style="width: 21px; height: 21px;"></i>
                    </span>
                </div>
                <div class="pt-2 border-top border-light" style="font-size: 0.72rem; color: var(--teks-muted);">
                    Petugas sudah terhubung ke loket
                </div>
            </div>
        </div>
    </div>

    {{-- Kartu Daftar Petugas & Pencarian --}}
    <div class="kartu-panel overflow-hidden">
        <div class="p-3 p-sm-4 border-bottom" style="border-color: var(--garis-halus) !important;">
            <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                <div>
                    <div class="d-flex align-items-center gap-2">
                        <h2 class="h6 fw-bold mb-0">Daftar Petugas</h2>
                        <span class="badge rounded-pill bg-primary bg-opacity-10 text-primary fw-semibold px-2 py-1" style="font-size: 0.72rem;">
                            {{ $koleksiPetugas->count() }} akun
                        </span>
                    </div>
                    <p class="mb-0 mt-1" style="font-size: 0.76rem; color: var(--teks-muted);">
                        Gunakan email atau nama pengguna dan kata sandi untuk masuk pada halaman Login Petugas.
                    </p>
                </div>

                {{-- Form Pencarian --}}
                <form method="GET" action="{{ route('admin.petugas') }}" class="input-cari-wrap position-relative w-100" style="max-width: 23rem;">
                    <i data-lucide="search" class="position-absolute top-50 start-0 translate-middle-y ms-3 text-secondary" style="width: 16px; height: 16px;"></i>
                    <input type="text"
                           name="q"
                           value="{{ $cari ?? request('q', '') }}"
                           class="form-control"
                           placeholder="Cari nama, email, username, atau loket...">
                    @if (!empty($cari ?? request('q')))
                        <a href="{{ route('admin.petugas') }}"
                           title="Hapus pencarian"
                           class="position-absolute top-50 end-0 translate-middle-y me-3 text-secondary text-decoration-none d-inline-flex">
                            <i data-lucide="x-circle" style="width: 16px; height: 16px;"></i>
                        </a>
                    @endif
                </form>
            </div>
        </div>

        @if ($koleksiPetugas->isEmpty())
            <div class="text-center py-5 px-3">
                <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-light text-primary mb-3" style="width: 56px; height: 56px;">
                    <i data-lucide="users" style="width: 26px; height: 26px;"></i>
                </div>
                <h3 class="h6 fw-bold text-dark mb-1">
                    {{ !empty($cari ?? request('q')) ? 'Petugas Tidak Ditemukan' : 'Belum Ada Data Petugas' }}
                </h3>
                <p class="text-muted small mx-auto mb-3" style="max-width: 340px;">
                    {{ !empty($cari ?? request('q')) ? 'Tidak ada akun petugas yang cocok dengan "' . ($cari ?? request('q')) . '".' : 'Tambahkan akun petugas pertama agar loket pelayanan dapat dioperasikan.' }}
                </p>
                @if (!empty($cari ?? request('q')))
                    <a href="{{ route('admin.petugas') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-4">
                        Reset Pencarian
                    </a>
                @else
                    <button type="button"
                            class="btn btn-sm btn-primary rounded-pill px-4"
                            data-bs-toggle="modal"
                            data-bs-target="#modalTambahPetugas">
                        + Tambah Petugas Pertama
                    </button>
                @endif
            </div>
        @else
            {{-- Tampilan Mobile (< md): Daftar Kartu Ramah Sentuh --}}
            <div class="d-md-none">
                @foreach ($koleksiPetugas as $item)
                    @php
                        $namaPetugas = data_get($item, 'name') ?? data_get($item, 'nama') ?? 'Petugas';
                        $kodePetugas = data_get($item, 'kode');
                        $emailPetugas = data_get($item, 'email') ?? '-';
                        $usernamePetugas = data_get($item, 'username');
                        $loketPetugas = data_get($item, 'loketRelasi.nama') ?? data_get($item, 'loket.nama') ?? data_get($item, 'loket');
                        $shiftMulaiRaw = data_get($item, 'jam_mulai_shift') ?? data_get($item, 'shift_mulai') ?? data_get($item, 'jam_mulai');
                        $shiftSelesaiRaw = data_get($item, 'jam_selesai_shift') ?? data_get($item, 'shift_selesai') ?? data_get($item, 'jam_selesai');
                        $shiftMulai = $shiftMulaiRaw ? \Illuminate\Support\Str::substr((string) $shiftMulaiRaw, 0, 5) : null;
                        $shiftSelesai = $shiftSelesaiRaw ? \Illuminate\Support\Str::substr((string) $shiftSelesaiRaw, 0, 5) : null;

                        $statusRaw = data_get($item, 'status');
                        $aktifRaw = data_get($item, 'aktif', data_get($item, 'is_active'));
                        $isAktif = $statusRaw !== null
                            ? ($statusRaw === 'aktif')
                            : ($aktifRaw === null ? true : (bool) $aktifRaw);

                        $routeDestroyPetugas = \Illuminate\Support\Facades\Route::has('admin.petugas.hapus')
                            ? route('admin.petugas.hapus', $item->id)
                            : (\Illuminate\Support\Facades\Route::has('admin.petugas.destroy')
                                ? route('admin.petugas.destroy', $item->id)
                                : url('/admin/petugas/' . $item->id));
                    @endphp
                    <div class="mobile-petugas-item">
                        <div class="d-flex align-items-start justify-content-between gap-2 mb-2">
                            <div class="d-flex align-items-center gap-2 min-w-0">
                                <span class="avatar-petugas">
                                    {{ $kodePetugas ?: strtoupper(mb_substr($namaPetugas, 0, 1)) }}
                                </span>
                                <div class="min-w-0 lh-sm">
                                    <div class="fw-bold text-dark text-truncate" style="font-size: 0.9rem;">{{ $namaPetugas }}</div>
                                    <div class="text-muted text-truncate mt-1" style="font-size: 0.75rem;">
                                        {{ $emailPetugas }}
                                        @if (!empty($usernamePetugas))
                                            <span> • @</span>{{ $usernamePetugas }}
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <span class="badge-status {{ $isAktif ? 'aktif' : 'nonaktif' }} flex-shrink-0">
                                <span class="dot-status"></span>
                                <span>{{ $isAktif ? 'Aktif' : 'Nonaktif' }}</span>
                            </span>
                        </div>

                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 pt-2 mt-2 border-top border-light">
                            <div class="d-flex flex-wrap align-items-center gap-1">
                                @if (!empty($loketPetugas) && $loketPetugas !== '-')
                                    <span class="badge-loket">
                                        <i data-lucide="store" style="width: 13px; height: 13px;"></i>
                                        <span>{{ $loketPetugas }}</span>
                                    </span>
                                @else
                                    <span class="badge-loket kosong">
                                        <i data-lucide="minus-circle" style="width: 13px; height: 13px;"></i>
                                        <span>Belum ada loket</span>
                                    </span>
                                @endif

                                @if ($shiftMulai && $shiftSelesai)
                                    <span class="badge-shift">
                                        <i data-lucide="clock" style="width: 12px; height: 12px;"></i>
                                        <span>{{ $shiftMulai }} - {{ $shiftSelesai }}</span>
                                    </span>
                                @endif
                            </div>

                            <div class="d-flex align-items-center gap-2">
                                <button type="button"
                                        class="btn btn-outline-primary btn-mobile-aksi d-inline-flex align-items-center gap-1"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalEditPetugas{{ $item->id }}">
                                    <i data-lucide="pencil" style="width: 13px; height: 13px;"></i>
                                    <span>Edit</span>
                                </button>

                                <form method="POST"
                                      action="{{ $routeDestroyPetugas }}"
                                      class="m-0"
                                      onsubmit="return confirm('Hapus akun petugas {{ $namaPetugas }}?');">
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
                <table class="table tabel-petugas mb-0">
                    <thead>
                        <tr>
                            <th>Petugas</th>
                            <th>Email &amp; Username</th>
                            <th>Loket &amp; Shift</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($koleksiPetugas as $item)
                            @php
                                $namaPetugas = data_get($item, 'name') ?? data_get($item, 'nama') ?? 'Petugas';
                                $kodePetugas = data_get($item, 'kode');
                                $emailPetugas = data_get($item, 'email') ?? '-';
                                $usernamePetugas = data_get($item, 'username');
                                $loketPetugas = data_get($item, 'loketRelasi.nama') ?? data_get($item, 'loket.nama') ?? data_get($item, 'loket');
                                $shiftMulaiRaw = data_get($item, 'jam_mulai_shift') ?? data_get($item, 'shift_mulai') ?? data_get($item, 'jam_mulai');
                                $shiftSelesaiRaw = data_get($item, 'jam_selesai_shift') ?? data_get($item, 'shift_selesai') ?? data_get($item, 'jam_selesai');
                                $shiftMulai = $shiftMulaiRaw ? \Illuminate\Support\Str::substr((string) $shiftMulaiRaw, 0, 5) : null;
                                $shiftSelesai = $shiftSelesaiRaw ? \Illuminate\Support\Str::substr((string) $shiftSelesaiRaw, 0, 5) : null;

                                $statusRaw = data_get($item, 'status');
                                $aktifRaw = data_get($item, 'aktif', data_get($item, 'is_active'));
                                $isAktif = $statusRaw !== null
                                    ? ($statusRaw === 'aktif')
                                    : ($aktifRaw === null ? true : (bool) $aktifRaw);

                                $routeDestroyPetugas = \Illuminate\Support\Facades\Route::has('admin.petugas.hapus')
                                    ? route('admin.petugas.hapus', $item->id)
                                    : (\Illuminate\Support\Facades\Route::has('admin.petugas.destroy')
                                        ? route('admin.petugas.destroy', $item->id)
                                        : url('/admin/petugas/' . $item->id));
                            @endphp
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="avatar-petugas">
                                            {{ $kodePetugas ?: strtoupper(mb_substr($namaPetugas, 0, 1)) }}
                                        </span>
                                        <div>
                                            <div class="fw-bold text-dark">{{ $namaPetugas }}</div>
                                            @if ($kodePetugas)
                                                <div class="text-muted" style="font-size: 0.72rem;">Kode: {{ $kodePetugas }}</div>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="text-dark" style="font-size: 0.82rem;">{{ $emailPetugas }}</div>
                                    @if (!empty($usernamePetugas))
                                        <div class="font-monospace text-muted" style="font-size: 0.74rem;">@<span>{{ $usernamePetugas }}</span></div>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex flex-wrap align-items-center gap-1">
                                        @if (!empty($loketPetugas) && $loketPetugas !== '-')
                                            <span class="badge-loket">
                                                <i data-lucide="store" style="width: 13px; height: 13px;"></i>
                                                <span>{{ $loketPetugas }}</span>
                                            </span>
                                        @else
                                            <span class="badge-loket kosong">
                                                <i data-lucide="minus-circle" style="width: 13px; height: 13px;"></i>
                                                <span>Belum ditetapkan</span>
                                            </span>
                                        @endif

                                        @if ($shiftMulai && $shiftSelesai)
                                            <span class="badge-shift">
                                                <i data-lucide="clock" style="width: 12px; height: 12px;"></i>
                                                <span>{{ $shiftMulai }} - {{ $shiftSelesai }}</span>
                                            </span>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <span class="badge-status {{ $isAktif ? 'aktif' : 'nonaktif' }}">
                                        <span class="dot-status"></span>
                                        <span>{{ $isAktif ? 'Aktif' : 'Nonaktif' }}</span>
                                    </span>
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex align-items-center gap-2">
                                        <button type="button"
                                                title="Edit petugas"
                                                aria-label="Edit {{ $namaPetugas }}"
                                                class="btn-aksi"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalEditPetugas{{ $item->id }}">
                                            <i data-lucide="pencil" style="width: 15px; height: 15px;"></i>
                                        </button>

                                        <form method="POST"
                                              action="{{ $routeDestroyPetugas }}"
                                              class="m-0"
                                              onsubmit="return confirm('Hapus akun petugas {{ $namaPetugas }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    title="Hapus petugas"
                                                    aria-label="Hapus {{ $namaPetugas }}"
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

        {{-- Footer Panel & Paginasi --}}
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 border-top px-3 px-sm-4 py-3 bg-light bg-opacity-50"
             style="border-color: var(--garis-halus) !important; font-size: 0.78rem; color: var(--teks-sekunder);">
            <span>Menampilkan <strong>{{ $koleksiPetugas->count() }}</strong> dari <strong>{{ $jumlahTotal }}</strong> petugas</span>
            @if (method_exists($koleksiPetugas, 'links'))
                <div class="m-0">
                    {{ $koleksiPetugas->withQueryString()->links() }}
                </div>
            @else
                <span class="text-muted">Role: Petugas Loket</span>
            @endif
        </div>
    </div>

</div>

{{-- Modal Tambah Petugas --}}
<div class="modal fade modal-petugas" id="modalTambahPetugas" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-fullscreen-sm-down">
        <div class="modal-content rounded-4 border-0 shadow-lg">
            <form method="POST" action="{{ $routeStorePetugas }}">
                @csrf
                <div class="modal-header border-bottom pb-3 pt-4 px-4">
                    <div class="d-flex align-items-center gap-2">
                        <span class="rounded-3 bg-primary bg-opacity-10 text-primary d-inline-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                            <i data-lucide="user-plus" style="width: 18px; height: 18px;"></i>
                        </span>
                        <div>
                            <h5 class="modal-title fw-bold mb-0 fs-6">Tambah Petugas Baru</h5>
                            <div class="text-muted" style="font-size: 0.73rem;">Buat akun login dan jadwal shift operator</div>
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
                            <label class="form-label small fw-semibold">Kode</label>
                            <input type="text"
                                   name="kode"
                                   value="{{ !$editIdError ? old('kode') : '' }}"
                                   maxlength="15"
                                   class="form-control text-uppercase fw-bold @error('kode') is-invalid @enderror"
                                   placeholder="PTG-01">
                            @error('kode')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 col-sm-8">
                            <label class="form-label small fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text"
                                   name="name"
                                   value="{{ !$editIdError ? old('name') : '' }}"
                                   maxlength="120"
                                   class="form-control @error('name') is-invalid @enderror"
                                   placeholder="Contoh: Budi Santoso"
                                   required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 col-sm-6">
                            <label class="form-label small fw-semibold">Email <span class="text-danger">*</span></label>
                            <input type="email"
                                   name="email"
                                   value="{{ !$editIdError ? old('email') : '' }}"
                                   maxlength="150"
                                   class="form-control @error('email') is-invalid @enderror"
                                   placeholder="Contoh: loket1@antrian.id"
                                   required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 col-sm-6">
                            <label class="form-label small fw-semibold">Username</label>
                            <input type="text"
                                   name="username"
                                   value="{{ !$editIdError ? old('username') : '' }}"
                                   maxlength="60"
                                   class="form-control @error('username') is-invalid @enderror"
                                   placeholder="Contoh: loket1">
                            @error('username')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label small fw-semibold">Kata Sandi <span class="text-danger">*</span></label>
                            <input type="password"
                                   name="password"
                                   minlength="4"
                                   class="form-control @error('password') is-invalid @enderror"
                                   placeholder="Minimal 4 karakter"
                                   required>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label small fw-semibold">Loket Penugasan</label>
                            <select name="loket" class="form-select @error('loket') is-invalid @enderror">
                                <option value="">-- Pilih loket tugas --</option>
                                @foreach ($koleksiLoket as $loketItem)
                                    @php
                                        $namaOpsiLoket = is_string($loketItem) ? $loketItem : data_get($loketItem, 'nama');
                                    @endphp
                                    @if ($namaOpsiLoket)
                                        <option value="{{ $namaOpsiLoket }}" @selected(!$editIdError && old('loket') == $namaOpsiLoket)>
                                            {{ $namaOpsiLoket }}
                                        </option>
                                    @endif
                                @endforeach
                            </select>
                            @error('loket')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-6">
                            <label class="form-label small fw-semibold">Jam Mulai Shift <span class="text-danger">*</span></label>
                            <input type="time"
                                   name="jam_mulai_shift"
                                   data-shift-mulai
                                   value="{{ !$editIdError ? old('jam_mulai_shift', old('shift_mulai', old('jam_mulai', '08:00'))) : '08:00' }}"
                                   class="form-control @if($errors->has('jam_mulai_shift') || $errors->has('shift_mulai') || $errors->has('jam_mulai')) is-invalid @endif"
                                   required>
                        </div>

                        <div class="col-6">
                            <label class="form-label small fw-semibold">Jam Selesai Shift <span class="text-danger">*</span></label>
                            <input type="time"
                                   name="jam_selesai_shift"
                                   data-shift-selesai
                                   value="{{ !$editIdError ? old('jam_selesai_shift', old('shift_selesai', old('jam_selesai', '16:00'))) : '16:00' }}"
                                   class="form-control @if($errors->has('jam_selesai_shift') || $errors->has('shift_selesai') || $errors->has('jam_selesai')) is-invalid @endif"
                                   required>
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-top pt-3 pb-4 px-4">
                    <button type="button" class="btn btn-light border rounded-3 px-3 py-2 fw-semibold small" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-biru-utama px-4 py-2">Simpan Petugas</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal Edit Petugas --}}
@foreach ($koleksiPetugas as $item)
    @php
        $sedangEditIni = (string) $editIdError === (string) $item->id;
        $kodeEdit = data_get($item, 'kode') ?? '';
        $namaEdit = data_get($item, 'name') ?? data_get($item, 'nama') ?? '';
        $emailEdit = data_get($item, 'email') ?? '';
        $usernameEdit = data_get($item, 'username') ?? '';
        $loketEdit = data_get($item, 'loketRelasi.nama') ?? data_get($item, 'loket.nama') ?? data_get($item, 'loket') ?? '';

        $mulaiRawEdit = data_get($item, 'jam_mulai_shift') ?? data_get($item, 'shift_mulai') ?? data_get($item, 'jam_mulai') ?? '08:00';
        $selesaiRawEdit = data_get($item, 'jam_selesai_shift') ?? data_get($item, 'shift_selesai') ?? data_get($item, 'jam_selesai') ?? '16:00';
        $mulaiEdit = \Illuminate\Support\Str::substr((string) $mulaiRawEdit, 0, 5);
        $selesaiEdit = \Illuminate\Support\Str::substr((string) $selesaiRawEdit, 0, 5);

        $statusRaw = data_get($item, 'status');
        $aktifRaw = data_get($item, 'aktif', data_get($item, 'is_active'));
        $isAktifEdit = $statusRaw !== null
            ? ($statusRaw === 'aktif')
            : ($aktifRaw === null ? true : (bool) $aktifRaw);

        $routeUpdatePetugas = \Illuminate\Support\Facades\Route::has('admin.petugas.ubah')
            ? route('admin.petugas.ubah', $item->id)
            : (\Illuminate\Support\Facades\Route::has('admin.petugas.update')
                ? route('admin.petugas.update', $item->id)
                : url('/admin/petugas/' . $item->id));
    @endphp
    <div class="modal fade modal-petugas" id="modalEditPetugas{{ $item->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-fullscreen-sm-down">
            <div class="modal-content rounded-4 border-0 shadow-lg">
                <form method="POST" action="{{ $routeUpdatePetugas }}">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="_edit_id" value="{{ $item->id }}">
                    <div class="modal-header border-bottom pb-3 pt-4 px-4">
                        <div class="d-flex align-items-center gap-2">
                            <span class="rounded-3 bg-primary bg-opacity-10 text-primary d-inline-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                                <i data-lucide="user-cog" style="width: 18px; height: 18px;"></i>
                            </span>
                            <div>
                                <h5 class="modal-title fw-bold mb-0 fs-6">Edit Akun Petugas</h5>
                                <div class="text-muted" style="font-size: 0.73rem;">Perbarui profil, email, shift, dan loket tugas</div>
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
                                <label class="form-label small fw-semibold">Kode</label>
                                <input type="text"
                                       name="kode"
                                       value="{{ $sedangEditIni ? old('kode', $kodeEdit) : $kodeEdit }}"
                                       maxlength="15"
                                       class="form-control text-uppercase fw-bold">
                            </div>

                            <div class="col-12 col-sm-8">
                                <label class="form-label small fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text"
                                       name="name"
                                       value="{{ $sedangEditIni ? old('name', $namaEdit) : $namaEdit }}"
                                       maxlength="120"
                                       class="form-control"
                                       required>
                            </div>

                            <div class="col-12 col-sm-6">
                                <label class="form-label small fw-semibold">Email <span class="text-danger">*</span></label>
                                <input type="email"
                                       name="email"
                                       value="{{ $sedangEditIni ? old('email', $emailEdit) : $emailEdit }}"
                                       maxlength="150"
                                       class="form-control"
                                       required>
                            </div>

                            <div class="col-12 col-sm-6">
                                <label class="form-label small fw-semibold">Username</label>
                                <input type="text"
                                       name="username"
                                       value="{{ $sedangEditIni ? old('username', $usernameEdit) : $usernameEdit }}"
                                       maxlength="60"
                                       class="form-control">
                            </div>

                            <div class="col-12">
                                <label class="form-label small fw-semibold">Kata Sandi Baru <span class="text-muted fw-normal">(kosongkan jika tidak diubah)</span></label>
                                <input type="password"
                                       name="password"
                                       minlength="4"
                                       class="form-control"
                                       placeholder="Isi hanya jika ingin ganti kata sandi">
                            </div>

                            <div class="col-12 col-sm-7">
                                <label class="form-label small fw-semibold">Loket Penugasan</label>
                                @php
                                    $loketTerpilih = $sedangEditIni ? old('loket', $loketEdit) : $loketEdit;
                                @endphp
                                <select name="loket" class="form-select">
                                    <option value="">-- Pilih loket tugas --</option>
                                    @foreach ($koleksiLoket as $loketItem)
                                        @php
                                            $namaOpsiLoket = is_string($loketItem) ? $loketItem : data_get($loketItem, 'nama');
                                        @endphp
                                        @if ($namaOpsiLoket)
                                            <option value="{{ $namaOpsiLoket }}" @selected($loketTerpilih == $namaOpsiLoket)>
                                                {{ $namaOpsiLoket }}
                                            </option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-12 col-sm-5">
                                <label class="form-label small fw-semibold">Status Akun</label>
                                @php
                                    $aktifTerpilih = $sedangEditIni ? (string) old('aktif', $isAktifEdit ? '1' : '0') : ($isAktifEdit ? '1' : '0');
                                @endphp
                                <select name="aktif" class="form-select">
                                    <option value="1" @selected($aktifTerpilih === '1')>Aktif</option>
                                    <option value="0" @selected($aktifTerpilih === '0')>Nonaktif</option>
                                </select>
                            </div>

                            <div class="col-6">
                                <label class="form-label small fw-semibold">Jam Mulai Shift <span class="text-danger">*</span></label>
                                <input type="time"
                                       name="jam_mulai_shift"
                                       data-shift-mulai
                                       value="{{ $sedangEditIni ? old('jam_mulai_shift', old('shift_mulai', old('jam_mulai', $mulaiEdit))) : $mulaiEdit }}"
                                       class="form-control"
                                       required>
                            </div>

                            <div class="col-6">
                                <label class="form-label small fw-semibold">Jam Selesai Shift <span class="text-danger">*</span></label>
                                <input type="time"
                                       name="jam_selesai_shift"
                                       data-shift-selesai
                                       value="{{ $sedangEditIni ? old('jam_selesai_shift', old('shift_selesai', old('jam_selesai', $selesaiEdit))) : $selesaiEdit }}"
                                       class="form-control"
                                       required>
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

        // Sinkronisasi otomatis alias field jam shift saat form dikirim
        document.querySelectorAll('.modal-petugas form').forEach(function (form) {
            form.addEventListener('submit', function () {
                const inputMulai = form.querySelector('[data-shift-mulai]');
                const inputSelesai = form.querySelector('[data-shift-selesai]');

                if (inputMulai && inputMulai.value) {
                    ['shift_mulai', 'jam_mulai'].forEach(function (alias) {
                        let hidden = form.querySelector('input[type="hidden"][name="' + alias + '"]');
                        if (!hidden) {
                            hidden = document.createElement('input');
                            hidden.type = 'hidden';
                            hidden.name = alias;
                            form.appendChild(hidden);
                        }
                        hidden.value = inputMulai.value;
                    });
                }

                if (inputSelesai && inputSelesai.value) {
                    ['shift_selesai', 'jam_selesai'].forEach(function (alias) {
                        let hidden = form.querySelector('input[type="hidden"][name="' + alias + '"]');
                        if (!hidden) {
                            hidden = document.createElement('input');
                            hidden.type = 'hidden';
                            hidden.name = alias;
                            form.appendChild(hidden);
                        }
                        hidden.value = inputSelesai.value;
                    });
                }
            });
        });

        const halaman = document.getElementById('halamanPetugas');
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