@extends('layouts.admin')

@section('judul', 'Kelola Loket')
@section('judul_halaman', 'Kelola loket')

@push('styles')
<style>
    .adm-loket {
        --biru-utama: #2563eb;
        --biru-hover: #1d4ed8;
        --teks-utama: #0f172a;
        --teks-sekunder: #475569;
        --teks-muted: #94a3b8;
        --garis-halus: rgba(15, 23, 42, 0.08);
        color: var(--teks-utama);
    }

    .adm-loket .hero-header {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        border-radius: 22px;
        position: relative;
        overflow: hidden;
    }

    .adm-loket .kartu-stat,
    .adm-loket .kartu-panel {
        background-color: #ffffff;
        border: 1px solid var(--garis-halus);
        border-radius: 20px;
        box-shadow: 0 8px 24px -6px rgba(15, 23, 42, 0.04);
    }

    .adm-loket .btn-biru-utama,
    .modal-loket .btn-biru-utama {
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        border: none;
        color: #ffffff !important;
        border-radius: 12px;
        font-size: 0.83rem;
        font-weight: 700;
        padding: 0.65rem 1.25rem;
        box-shadow: 0 6px 16px -3px rgba(37, 99, 235, 0.35);
    }

    .adm-loket .btn-biru-utama:hover,
    .modal-loket .btn-biru-utama:hover {
        background: linear-gradient(135deg, #1d4ed8 0%, #1e40af 100%);
        color: #ffffff !important;
    }

    .adm-loket .badge-loket-kode {
        padding: 0.45rem 0.85rem;
        border-radius: 11px;
        background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
        color: #1d4ed8;
        border: 1px solid #bfdbfe;
        font-weight: 800;
        font-size: 0.85rem;
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
    }

    .modal-loket .form-control,
    .modal-loket .form-select {
        border-radius: 12px;
        border: 1px solid rgba(15, 23, 42, 0.12);
        background-color: #f8fafc;
        font-size: 0.86rem;
        padding: 0.62rem 0.88rem;
    }

    .modal-loket .form-control[readonly] {
        background-color: #eff6ff;
        border-color: #bfdbfe;
        color: #1d4ed8;
    }
</style>
@endpush

@section('isi')
@php
    $koleksiLoket = $daftar ?? collect();
    $kodeBerikutnya = $namaLoketOtomatis ?? 'Loket-001';
@endphp

<div class="adm-loket" id="halamanLoket" data-modal-error="{{ $errors->any() ? 'modalTambahLoket' : '' }}">

    {{-- Hero Header --}}
    <div class="hero-header p-3 p-sm-4 mb-4 text-white shadow-sm">
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
            <div>
                <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill bg-white bg-opacity-10 text-info small fw-semibold mb-2">
                    <i data-lucide="store" style="width: 14px; height: 14px;"></i>
                    <span>Manajemen Counter Pelayanan</span>
                </div>
                <h1 class="h4 fw-bold mb-1">Kelola Loket Pelayanan</h1>
                <p class="text-white-50 small mb-0">
                    Nomor loket otomatis berurutan (<span class="text-white fw-semibold">{{ $kodeBerikutnya }}</span> berikutnya).
                </p>
            </div>

            <div class="flex-shrink-0">
                <button type="button"
                        class="btn btn-biru-utama w-100 w-md-auto d-inline-flex align-items-center justify-content-center gap-2"
                        data-bs-toggle="modal"
                        data-bs-target="#modalTambahLoket">
                    <i data-lucide="plus-circle" style="width: 17px; height: 17px;"></i>
                    <span>Tambah {{ $kodeBerikutnya }}</span>
                </button>
            </div>
        </div>
    </div>

    {{-- Panel Daftar Loket --}}
    <div class="kartu-panel overflow-hidden">
        <div class="p-3 p-sm-4 border-bottom d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div>
                <h2 class="h6 fw-bold mb-0">Daftar Loket Terdaftar ({{ $koleksiLoket->count() }})</h2>
                <div class="text-muted" style="font-size: 0.76rem;">Klik tombol tambah untuk langsung membuat {{ $kodeBerikutnya }}</div>
            </div>
        </div>

        @if ($koleksiLoket->isEmpty())
            <div class="text-center py-5 px-3">
                <p class="text-muted small mb-3">Belum ada loket terdaftar. Klik tombol di bawah untuk membuat <strong>{{ $kodeBerikutnya }}</strong>.</p>
                <button type="button"
                        class="btn btn-sm btn-primary rounded-pill px-4"
                        data-bs-toggle="modal"
                        data-bs-target="#modalTambahLoket">
                    + Buat {{ $kodeBerikutnya }}
                </button>
            </div>
        @else
            {{-- Tampilan Mobile (< md) --}}
            <div class="d-md-none">
                @foreach ($koleksiLoket as $item)
                    <div class="p-3 border-bottom">
                        <div class="d-flex align-items-start justify-content-between gap-2 mb-2">
                            <div>
                                <span class="badge-loket-kode">
                                    <i data-lucide="store" style="width: 14px; height: 14px;"></i>
                                    <span>{{ $item->nama }}</span>
                                </span>
                                <div class="text-muted mt-2" style="font-size: 0.76rem;">
                                    Petugas: <strong>{{ $item->petugas ?: 'Belum ada' }}</strong>
                                    @if ($item->melayani)
                                        • Melayani: <strong class="text-primary">{{ $item->melayani }}</strong>
                                    @endif
                                </div>
                            </div>

                            <form method="POST" action="{{ route('admin.loket.hapus', $item) }}" class="m-0" onsubmit="return confirm('Hapus {{ $item->nama }}?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-3 px-2 py-1">
                                    <i data-lucide="trash-2" style="width: 14px; height: 14px;"></i>
                                </button>
                            </form>
                        </div>

                        <form method="POST" action="{{ route('admin.loket.status', $item) }}" class="mt-2 pt-2 border-top">
                            @csrf
                            @method('PATCH')
                            <select name="status" onchange="this.form.submit()" class="form-select form-select-sm rounded-3">
                                <option value="aktif" @selected($item->status === 'aktif')>Status: Aktif</option>
                                <option value="istirahat" @selected($item->status === 'istirahat')>Status: Istirahat</option>
                                <option value="tutup" @selected($item->status === 'tutup')>Status: Tutup</option>
                            </select>
                        </form>
                    </div>
                @endforeach
            </div>

            {{-- Tampilan Desktop (>= md) --}}
            <div class="table-responsive d-none d-md-block">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr style="font-size: 0.74rem; text-transform: uppercase;">
                            <th class="px-4 py-3">Nama Loket</th>
                            <th class="py-3">Petugas Bertugas</th>
                            <th class="py-3">Sedang Melayani</th>
                            <th class="py-3">Status</th>
                            <th class="px-4 py-3 text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($koleksiLoket as $item)
                            <tr>
                                <td class="px-4 py-3">
                                    <span class="badge-loket-kode">
                                        <i data-lucide="store" style="width: 15px; height: 15px;"></i>
                                        <span>{{ $item->nama }}</span>
                                    </span>
                                </td>
                                <td class="py-3">
                                    <span class="fw-semibold text-dark">{{ $item->petugas ?: '—' }}</span>
                                </td>
                                <td class="py-3">
                                    @if ($item->melayani)
                                        <span class="badge rounded-pill bg-primary bg-opacity-10 text-primary fw-bold px-3 py-1">
                                            {{ $item->melayani }}
                                        </span>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td class="py-3" style="width: 170px;">
                                    <form method="POST" action="{{ route('admin.loket.status', $item) }}" class="m-0">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status" onchange="this.form.submit()" class="form-select form-select-sm rounded-3">
                                            <option value="aktif" @selected($item->status === 'aktif')>Aktif</option>
                                            <option value="istirahat" @selected($item->status === 'istirahat')>Istirahat</option>
                                            <option value="tutup" @selected($item->status === 'tutup')>Tutup</option>
                                        </select>
                                    </form>
                                </td>
                                <td class="px-4 py-3 text-end">
                                    <form method="POST" action="{{ route('admin.loket.hapus', $item) }}" class="d-inline m-0" onsubmit="return confirm('Hapus {{ $item->nama }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-3" title="Hapus loket">
                                            <i data-lucide="trash-2" style="width: 14px; height: 14px;"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

</div>

{{-- Modal Tambah Loket Otomatis --}}
<div class="modal fade modal-loket" id="modalTambahLoket" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-fullscreen-sm-down">
        <div class="modal-content rounded-4 border-0 shadow-lg">
            <form method="POST" action="{{ route('admin.loket.simpan') }}">
                @csrf
                <div class="modal-header border-bottom pb-3 pt-4 px-4">
                    <div class="d-flex align-items-center gap-2">
                        <span class="rounded-3 bg-primary bg-opacity-10 text-primary d-inline-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                            <i data-lucide="store" style="width: 18px; height: 18px;"></i>
                        </span>
                        <div>
                            <h5 class="modal-title fw-bold mb-0 fs-6">Tambah Loket Baru</h5>
                            <div class="text-muted" style="font-size: 0.73rem;">Penomoran otomatis berurutan</div>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>

                <div class="modal-body p-4">
                    <div class="mb-3">
                        <div class="d-flex align-items-center justify-content-between mb-1">
                            <label for="inputNamaLoketOtomatis" class="form-label small fw-semibold mb-0">
                                Nama Loket (Otomatis)
                            </label>
                            <button type="button"
                                    id="btnToggleManualLoket"
                                    class="btn btn-link btn-sm p-0 text-decoration-none fw-semibold"
                                    style="font-size: 0.74rem;">
                                Ubah manual
                            </button>
                        </div>
                        <input type="text"
                               id="inputNamaLoketOtomatis"
                               name="nama"
                               value="{{ old('nama', $kodeBerikutnya) }}"
                               maxlength="50"
                               class="form-control fw-bold @error('nama') is-invalid @enderror"
                               readonly
                               required>
                        @error('nama')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text small">
                            Otomatis berurutan: <strong>Loket-001</strong>, <strong>Loket-002</strong>, dan seterusnya.
                        </div>
                    </div>

                    <div class="mb-0">
                        <label class="form-label small fw-semibold">Status Awal</label>
                        <select name="status" class="form-select">
                            <option value="aktif" selected>Aktif</option>
                            <option value="istirahat">Istirahat</option>
                            <option value="tutup">Tutup</option>
                        </select>
                    </div>
                </div>

                <div class="modal-footer border-top pt-3 pb-4 px-4">
                    <button type="button" class="btn btn-light border rounded-3 px-3 py-2 fw-semibold small" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-biru-utama px-4 py-2">Simpan {{ $kodeBerikutnya }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('skrip')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (window.lucide && typeof window.lucide.createIcons === 'function') {
            window.lucide.createIcons();
        }

        const btnToggle = document.getElementById('btnToggleManualLoket');
        const inputNama = document.getElementById('inputNamaLoketOtomatis');

        if (btnToggle && inputNama) {
            btnToggle.addEventListener('click', function () {
                const isReadOnly = inputNama.hasAttribute('readonly');
                if (isReadOnly) {
                    inputNama.removeAttribute('readonly');
                    inputNama.focus();
                    inputNama.select();
                    btnToggle.textContent = 'Kunci otomatis';
                } else {
                    inputNama.setAttribute('readonly', 'readonly');
                    btnToggle.textContent = 'Ubah manual';
                }
            });
        }

        const halaman = document.getElementById('halamanLoket');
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