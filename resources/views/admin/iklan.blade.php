@extends('layouts.admin')
@section('judul', 'Kelola Iklan')
@section('judul_halaman', 'Kelola iklan')

@section('isi')
<h1 class="text-2xl font-bold text-slate-900">Kelola iklan</h1>
<p class="text-xs text-slate-500 mt-1">Video yang aktif diputar berurutan di layar TV (<span class="font-medium">/call</span>), lalu kembali ke awal tanpa henti.</p>

<form method="POST" action="{{ route('admin.iklan.simpan') }}" enctype="multipart/form-data" class="mt-5 flex flex-wrap items-end gap-3 rounded-xl border border-garis bg-white p-5">
    @csrf
    <div>
        <label for="judul" class="text-xs font-semibold text-slate-800">Judul video</label>
        <input id="judul" name="judul" value="{{ old('judul') }}" required placeholder="Contoh: Lebih mudah, lebih dekat"
               class="mt-1.5 block w-64 rounded-lg border border-garis px-3 py-2.5 text-xs focus:outline-none focus:border-navy focus:ring-2 focus:ring-navy/20">
    </div>
    <div>
        <label for="video" class="text-xs font-semibold text-slate-800">Berkas video (MP4 atau WebM, maks. 300 MB)</label>
        <input id="video" type="file" name="video" accept="video/mp4,video/webm" required
               class="mt-1.5 block w-72 rounded-lg border border-garis px-3 py-2 text-xs file:mr-3 file:rounded-md file:border-0 file:bg-kanvas file:px-3 file:py-1.5 file:text-xs file:font-semibold">
    </div>
    <button class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2.5 text-xs font-semibold text-white hover:bg-blue-700">
        <i data-lucide="upload" class="w-3.5 h-3.5"></i>Unggah video
    </button>
    @if ($errors->any())
        <ul class="w-full list-disc pl-4 text-xs text-red-600">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    @endif
</form>

<div class="grid sm:grid-cols-2 xl:grid-cols-3 gap-4 mt-5">
    @forelse ($daftar as $v)
        <div class="overflow-hidden rounded-xl border border-garis bg-white">
            <video src="{{ $v->url() }}" controls preload="metadata" class="aspect-video w-full bg-slate-900"></video>
            <div class="p-4">
                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <div class="truncate text-sm font-semibold text-slate-900">{{ $v->judul }}</div>
                        <div class="mt-0.5 text-[11px] text-slate-500">{{ number_format($v->ukuran / 1048576, 1, ',', '.') }} MB • {{ $v->created_at->translatedFormat('j M Y') }}</div>
                    </div>
                    @if ($v->aktif)
                        <span class="shrink-0 rounded-full bg-emerald-50 px-2.5 py-0.5 text-[10px] font-medium text-emerald-700">Tayang</span>
                    @else
                        <span class="shrink-0 rounded-full bg-slate-100 px-2.5 py-0.5 text-[10px] font-medium text-slate-500">Dihentikan</span>
                    @endif
                </div>
                <div class="mt-3 flex gap-2">
                    <form method="POST" action="{{ route('admin.iklan.status', $v) }}" class="flex-1">@csrf
                        <button class="w-full rounded-lg border border-garis px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-kanvas">{{ $v->aktif ? 'Hentikan tayang' : 'Tayangkan' }}</button>
                    </form>
                    <form method="POST" action="{{ route('admin.iklan.hapus', $v) }}" onsubmit="return confirm('Hapus video {{ $v->judul }}?')">@csrf @method('DELETE')
                        <button title="Hapus video" aria-label="Hapus {{ $v->judul }}" class="rounded-lg border border-garis p-2 text-slate-400 hover:text-red-600"><i data-lucide="trash-2" class="w-4 h-4"></i></button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="col-span-full rounded-xl border border-garis bg-white px-5 py-12 text-center text-xs text-slate-400">Belum ada video. Unggah video pertama di atas.</div>
    @endforelse
</div>
@endsection