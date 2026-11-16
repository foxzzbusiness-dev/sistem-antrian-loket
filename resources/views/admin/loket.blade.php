@extends('layouts.admin')
@section('judul', 'Kelola Loket')
@section('judul_halaman', 'Kelola loket')

@section('isi')
<h1 class="text-2xl font-bold text-slate-900">Kelola loket</h1>
<p class="text-xs text-slate-500 mt-1">Atur loket yang tersedia dan statusnya. Loket yang istirahat atau tutup tidak bisa dipakai memanggil antrean.</p>

<form method="POST" action="{{ route('admin.loket.simpan') }}" class="mt-5 flex flex-wrap items-end gap-3 rounded-xl border border-garis bg-white p-5">
    @csrf
    <div>
        <label for="nama" class="text-xs font-semibold text-slate-800">Nama loket</label>
        <input id="nama" name="nama" value="{{ old('nama') }}" required placeholder="Contoh: Loket 05"
               class="mt-1.5 block w-56 rounded-lg border border-garis px-3 py-2.5 text-xs focus:outline-none focus:border-navy focus:ring-2 focus:ring-navy/20">
    </div>
    <div>
        <label for="status" class="text-xs font-semibold text-slate-800">Status awal</label>
        <select id="status" name="status" class="mt-1.5 block rounded-lg border border-garis px-3 py-2.5 text-xs focus:outline-none focus:border-navy">
            <option value="aktif">Aktif</option><option value="istirahat">Istirahat</option><option value="tutup">Tutup</option>
        </select>
    </div>
    <button class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2.5 text-xs font-semibold text-white hover:bg-blue-700">
        <i data-lucide="plus" class="w-3.5 h-3.5"></i>Tambah loket
    </button>
    @error('nama')<p class="w-full text-xs text-red-600">{{ $message }}</p>@enderror
</form>

<div class="grid sm:grid-cols-2 xl:grid-cols-4 gap-4 mt-5">
    @forelse ($daftar as $l)
        @php
            $warna = ['aktif' => 'bg-emerald-500', 'istirahat' => 'bg-amber-400', 'tutup' => 'bg-slate-300'][$l->status];
        @endphp
        <div class="rounded-xl border border-garis bg-white p-5">
            <div class="flex items-start justify-between">
                <div>
                    <div class="text-base font-bold text-slate-900">{{ $l->nama }}</div>
                    <div class="mt-1 text-[11px] text-slate-500">{{ $l->petugas ?? 'Belum ada petugas' }}</div>
                </div>
                <span class="mt-1 h-2.5 w-2.5 rounded-full {{ $warna }}"></span>
            </div>

            <div class="mt-4 rounded-lg bg-kanvas px-3 py-2 text-[11px] text-slate-600">
                {{ $l->melayani ? 'Melayani '.$l->melayani : 'Tidak sedang melayani' }}
            </div>

            <div class="mt-4 flex items-center gap-2">
                <form method="POST" action="{{ route('admin.loket.status', $l) }}" class="flex-1">@csrf
                    <select name="status" onchange="this.form.submit()" aria-label="Status {{ $l->nama }}"
                            class="w-full rounded-lg border border-garis px-3 py-2 text-xs focus:outline-none focus:border-navy">
                        @foreach (['aktif' => 'Aktif', 'istirahat' => 'Istirahat', 'tutup' => 'Tutup'] as $k => $v)
                            <option value="{{ $k }}" @selected($l->status === $k)>{{ $v }}</option>
                        @endforeach
                    </select>
                </form>
                <form method="POST" action="{{ route('admin.loket.hapus', $l) }}" onsubmit="return confirm('Hapus {{ $l->nama }}?')">@csrf @method('DELETE')
                    <button title="Hapus loket" aria-label="Hapus {{ $l->nama }}" class="rounded-lg border border-garis p-2 text-slate-400 hover:text-red-600"><i data-lucide="trash-2" class="w-4 h-4"></i></button>
                </form>
            </div>
        </div>
    @empty
        <div class="col-span-full rounded-xl border border-garis bg-white px-5 py-12 text-center text-xs text-slate-400">Belum ada loket. Tambahkan loket pertama di atas.</div>
    @endforelse
</div>
@endsection