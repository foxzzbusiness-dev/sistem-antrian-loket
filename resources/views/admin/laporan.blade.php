@extends('layouts.admin')
@section('judul', 'Laporan')
@section('judul_halaman', 'Laporan')

@section('isi')
<h1 class="text-2xl font-bold text-slate-900">Laporan layanan</h1>
<p class="text-xs text-slate-500 mt-1">Ringkasan antrean pada rentang tanggal yang dipilih.</p>

<form method="GET" class="mt-5 flex flex-wrap items-end gap-3 rounded-xl border border-garis bg-white p-5">
    <div>
        <label for="dari" class="text-xs font-semibold text-slate-800">Dari</label>
        <input id="dari" type="date" name="dari" value="{{ $dari->format('Y-m-d') }}" class="mt-1.5 block rounded-lg border border-garis px-3 py-2.5 text-xs focus:outline-none focus:border-navy">
    </div>
    <div>
        <label for="sampai" class="text-xs font-semibold text-slate-800">Sampai</label>
        <input id="sampai" type="date" name="sampai" value="{{ $sampai->format('Y-m-d') }}" class="mt-1.5 block rounded-lg border border-garis px-3 py-2.5 text-xs focus:outline-none focus:border-navy">
    </div>
    <button class="rounded-lg bg-blue-600 px-4 py-2.5 text-xs font-semibold text-white hover:bg-blue-700">Tampilkan</button>
    <a href="{{ route('admin.laporan.unduh', ['dari' => $dari->format('Y-m-d'), 'sampai' => $sampai->format('Y-m-d')]) }}"
       class="inline-flex items-center gap-2 rounded-lg border border-garis px-4 py-2.5 text-xs font-semibold text-slate-700 hover:bg-kanvas">
        <i data-lucide="download" class="w-3.5 h-3.5"></i>Unduh CSV
    </a>
    @error('sampai')<p class="w-full text-xs text-red-600">{{ $message }}</p>@enderror
</form>

<div class="grid grid-cols-2 xl:grid-cols-5 gap-4 mt-5">
    @foreach ([
        ['Total tiket', $ringkas['total'], ''],
        ['Selesai', $ringkas['selesai'], ''],
        ['Dibatalkan', $ringkas['batal'], ''],
        ['Rata-rata tunggu', $ringkas['tunggu'] ?? '—', $ringkas['tunggu'] !== null ? 'menit' : ''],
        ['Rata-rata layanan', $ringkas['durasi'] ?? '—', $ringkas['durasi'] !== null ? 'menit' : ''],
    ] as [$label, $nilai, $satuan])
        <div class="bg-white rounded-xl border border-garis px-5 py-4">
            <div class="text-[11px] text-slate-500">{{ $label }}</div>
            <div class="mt-1 text-3xl font-bold text-slate-900">{{ $nilai }} <span class="text-[11px] font-normal text-slate-400">{{ $satuan }}</span></div>
        </div>
    @endforeach
</div>

<div class="grid xl:grid-cols-2 gap-5 mt-5">
    <section class="bg-white rounded-xl border border-garis">
        <h2 class="p-5 pb-3 text-sm font-semibold text-slate-900">Per layanan</h2>
        <table class="w-full text-left text-xs">
            <thead class="bg-kanvas text-[11px] text-slate-500"><tr><th class="px-5 py-2.5 font-normal">Layanan</th><th class="px-3 py-2.5 font-normal">Total</th><th class="px-3 py-2.5 font-normal">Selesai</th><th class="px-5 py-2.5 font-normal">Batal</th></tr></thead>
            <tbody>
            @forelse ($perLayanan as $r)
                <tr class="border-t border-garis"><td class="px-5 py-2.5 font-medium text-slate-900">{{ $r->nama }}</td><td class="px-3 py-2.5">{{ $r->total }}</td><td class="px-3 py-2.5">{{ $r->selesai }}</td><td class="px-5 py-2.5">{{ $r->batal }}</td></tr>
            @empty
                <tr><td colspan="4" class="px-5 py-8 text-center text-slate-400">Belum ada data pada rentang ini.</td></tr>
            @endforelse
            </tbody>
        </table>
    </section>

    <section class="bg-white rounded-xl border border-garis">
        <h2 class="p-5 pb-3 text-sm font-semibold text-slate-900">Per loket</h2>
        <table class="w-full text-left text-xs">
            <thead class="bg-kanvas text-[11px] text-slate-500"><tr><th class="px-5 py-2.5 font-normal">Loket</th><th class="px-3 py-2.5 font-normal">Selesai</th><th class="px-5 py-2.5 font-normal">Rata-rata layanan</th></tr></thead>
            <tbody>
            @forelse ($perLoket as $r)
                <tr class="border-t border-garis"><td class="px-5 py-2.5 font-medium text-slate-900">{{ $r->nama }}</td><td class="px-3 py-2.5">{{ $r->selesai }}</td><td class="px-5 py-2.5">{{ $r->rata !== null ? $r->rata.' menit' : '—' }}</td></tr>
            @empty
                <tr><td colspan="3" class="px-5 py-8 text-center text-slate-400">Belum ada antrean selesai pada rentang ini.</td></tr>
            @endforelse
            </tbody>
        </table>
    </section>
</div>

<section class="bg-white rounded-xl border border-garis mt-5">
    <h2 class="p-5 pb-3 text-sm font-semibold text-slate-900">Per hari</h2>
    <table class="w-full text-left text-xs">
        <thead class="bg-kanvas text-[11px] text-slate-500"><tr><th class="px-5 py-2.5 font-normal">Tanggal</th><th class="px-3 py-2.5 font-normal">Total</th><th class="px-3 py-2.5 font-normal">Selesai</th><th class="px-5 py-2.5 font-normal">Batal</th></tr></thead>
        <tbody>
        @forelse ($perHari as $r)
            <tr class="border-t border-garis"><td class="px-5 py-2.5 font-medium text-slate-900">{{ $r->tanggal->translatedFormat('l, j F Y') }}</td><td class="px-3 py-2.5">{{ $r->total }}</td><td class="px-3 py-2.5">{{ $r->selesai }}</td><td class="px-5 py-2.5">{{ $r->batal }}</td></tr>
        @empty
            <tr><td colspan="4" class="px-5 py-8 text-center text-slate-400">Belum ada data pada rentang ini.</td></tr>
        @endforelse
        </tbody>
    </table>
</section>
@endsection