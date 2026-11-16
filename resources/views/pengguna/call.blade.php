<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Panggilan Antrean • Sistem Antrian Loket</title>
    @include('partials.aset')
</head>
<body class="bg-kanvas font-sans text-slate-800 antialiased overflow-hidden">

{{-- Satu sentuhan agar browser mengizinkan suara pengumuman --}}
<div id="mulai" class="fixed inset-0 z-50 grid place-items-center bg-navy text-center text-white cursor-pointer">
    <div>
        <i data-lucide="volume-2" class="w-12 h-12 mx-auto"></i>
        <div class="mt-4 text-2xl font-bold">Sentuh layar untuk mengaktifkan suara pengumuman</div>
        <div class="mt-1 text-sm text-white/60">Cukup satu kali setiap layar ini dibuka</div>
    </div>
</div>

<div class="h-screen p-6 grid gap-6 lg:grid-cols-[1.35fr_1fr]">

    {{-- Kiri: panggilan --}}
    <section class="flex min-h-0 flex-col gap-5">
        <header class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <span class="w-10 h-10 rounded-lg bg-navy text-white grid place-items-center"><i data-lucide="layout-dashboard" class="w-5 h-5"></i></span>
                <span class="leading-tight">
                    <span class="block text-base font-bold text-slate-900">Sistem Antrian Loket</span>
                    <span class="block text-xs text-slate-500">Mal Pelayanan Publik • Kota Bandung</span>
                </span>
            </div>
            <div class="text-right leading-tight">
                <div id="jam" class="text-3xl font-bold text-slate-900">--.--</div>
                <div class="flex items-center justify-end gap-1.5 text-xs text-slate-500">
                    <span id="titik" class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span><span id="tanggal"></span>
                </div>
            </div>
        </header>

        <div id="banner" class="rounded-3xl bg-navy px-8 py-8 text-center text-white transition-shadow duration-500">
            <div class="flex items-center justify-center gap-2 text-xs font-semibold tracking-widest text-white/70">
                <i data-lucide="volume-2" class="w-4 h-4"></i>NOMOR ANTREAN DIPANGGIL
            </div>
            <div id="nomor" class="mt-3 text-[8rem] font-extrabold leading-none tracking-tight">—</div>
            <div id="layanan" class="mt-2 text-lg text-white/80">Belum ada panggilan</div>
            <div class="mt-5 flex items-center justify-center gap-4 border-t border-white/20 pt-5">
                <span class="text-lg text-white/70">Silakan menuju</span>
                <span class="text-lg font-semibold">LOKET</span>
                <span id="loketTujuan" class="text-6xl font-extrabold leading-none">—</span>
            </div>
            <div class="mt-4 text-sm text-white/60">Mohon siapkan tiket antrean dan dokumen Anda</div>
        </div>

        <div id="loket" class="grid grid-cols-2 gap-3 xl:grid-cols-4"></div>

        <div class="flex items-center gap-6 rounded-2xl border border-garis bg-white px-6 py-4">
            <div class="shrink-0 text-sm font-bold text-slate-900">Antrean berikutnya</div>
            <div id="berikutnya" class="flex flex-1 items-center justify-between gap-4"></div>
        </div>
    </section>

    {{-- Kanan: video promosi (diputar berulang tanpa henti) --}}
    <section class="relative min-h-0 overflow-hidden rounded-3xl bg-slate-900">
        <video id="video" class="absolute inset-0 h-full w-full object-cover" autoplay muted playsinline></video>
        <div id="videoKosong" class="absolute inset-0 hidden grid place-items-center p-8 text-center text-white/60">
            <div>
                <i data-lucide="clapperboard" class="w-12 h-12 mx-auto"></i>
                <div class="mt-3 text-sm">Belum ada video promosi yang aktif</div>
            </div>
        </div>
    </section>
</div>

<script>
    lucide.createIcons();

    const URL_DATA = @json(route('call.data'));
    const STATUS = {
        melayani:  ['Melayani',  'bg-emerald-50 text-emerald-700'],
        aktif:     ['Siaga',     'bg-sky-50 text-sky-700'],
        istirahat: ['Istirahat', 'bg-amber-50 text-amber-700'],
        tutup:     ['Tutup',     'bg-slate-100 text-slate-500'],
    };
    const ANGKA = ['nol', 'satu', 'dua', 'tiga', 'empat', 'lima', 'enam', 'tujuh', 'delapan', 'sembilan'];

    const $ = (id) => document.getElementById(id);
    const esc = (s) => String(s ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

    // ---------- Suara ----------
    let suaraAktif = false;
    $('mulai').addEventListener('click', () => {
        suaraAktif = true;
        $('mulai').remove();
        if ('speechSynthesis' in window) speechSynthesis.speak(new SpeechSynthesisUtterance(''));
        $('video').play().catch(() => {});
    });

    function eja(nomor) {                       // "A-021" → "A nol dua satu"
        const [huruf, angka = ''] = nomor.split('-');
        return huruf + ' ' + [...angka].map((c) => ANGKA[c] ?? c).join(' ');
    }

    function umumkan(p) {
        if (!suaraAktif || !('speechSynthesis' in window)) return;
        const no = parseInt((p.loket || '').replace(/\D/g, ''), 10);
        const teks = `Nomor antrean ${eja(p.nomor)}, silakan menuju ${p.loket ? 'loket ' + (isNaN(no) ? p.loket : no) : 'loket'}`;
        speechSynthesis.cancel();
        const u = new SpeechSynthesisUtterance(teks);
        u.lang = 'id-ID';
        u.rate = 0.9;
        speechSynthesis.speak(u);
    }

    function sorot() {
        const b = $('banner');
        b.classList.add('shadow-[0_0_0_10px_rgba(52,211,153,0.5)]');
        setTimeout(() => b.classList.remove('shadow-[0_0_0_10px_rgba(52,211,153,0.5)]'), 5000);
    }

    // ---------- Video: urut, ulang dari awal, tanpa henti ----------
    const video = $('video');
    let daftar = [], idx = 0;

    function putar() {
        video.loop = daftar.length === 1;
        video.src = daftar[idx].url;
        video.play().catch(() => {});
    }

    function aturVideo(list) {
        const sama = list.length === daftar.length && list.every((v, i) => v.id === daftar[i].id);
        if (sama) return;

        const sedangDiputar = daftar[idx]?.id;
        daftar = list;
        $('videoKosong').classList.toggle('hidden', list.length > 0);
        video.classList.toggle('hidden', list.length === 0);

        if (!list.length) { video.removeAttribute('src'); video.load(); return; }

        const i = list.findIndex((v) => v.id === sedangDiputar);
        if (i >= 0) { idx = i; video.loop = list.length === 1; return; }  // yang sedang tayang tidak terputus
        idx = 0;
        putar();
    }

    video.addEventListener('ended', () => { idx = (idx + 1) % daftar.length; putar(); });
    video.addEventListener('error', () => {
        if (daftar.length > 1) setTimeout(() => { idx = (idx + 1) % daftar.length; putar(); }, 2000);
    });

    // ---------- Data ----------
    let kunci;   // undefined = belum pernah memuat (tidak diumumkan saat layar baru dibuka)

    function tampil(d) {
        const p = d.dipanggil;
        $('nomor').textContent = p ? p.nomor : '—';
        $('layanan').textContent = p ? p.layanan : 'Belum ada panggilan';
        $('loketTujuan').textContent = p && p.loket ? p.loket.replace(/^Loket\s*/i, '') : '—';

        if (kunci !== undefined && p && p.kunci !== kunci) { umumkan(p); sorot(); }
        kunci = p ? p.kunci : null;

        $('loket').innerHTML = d.loket.map((l) => {
            const [label, warna] = STATUS[l.status] ?? STATUS.tutup;
            return `<div class="rounded-2xl border border-garis bg-white p-4">
                <div class="flex items-center justify-between text-xs">
                    <span class="font-semibold text-slate-900">${esc(l.nama)}</span>
                    <span class="rounded-full px-2 py-0.5 text-[10px] font-medium ${warna}">${label}</span>
                </div>
                <div class="mt-2 text-2xl font-bold text-slate-900">${esc(l.nomor ?? '—')}</div>
                <div class="truncate text-[11px] text-slate-500">${esc(l.layanan ?? '')}</div>
            </div>`;
        }).join('');

        $('berikutnya').innerHTML = d.berikutnya.length
            ? d.berikutnya.map((b) => `<div><div class="text-xl font-bold text-slate-900">${esc(b.nomor)}</div><div class="text-[11px] text-slate-500">${esc(b.estimasi)}</div></div>`).join('')
            : '<span class="text-sm text-slate-400">Tidak ada antrean menunggu</span>';

        aturVideo(d.video);
    }

    async function muat() {
        try {
            const r = await fetch(URL_DATA, { cache: 'no-store' });
            if (!r.ok) throw new Error();
            tampil(await r.json());
            $('titik').className = 'w-1.5 h-1.5 rounded-full bg-emerald-500';
        } catch (e) {
            $('titik').className = 'w-1.5 h-1.5 rounded-full bg-red-500';   // terputus, coba lagi otomatis
        }
    }

    muat();
    setInterval(muat, 3000);

    // ---------- Jam ----------
    setInterval(() => {
        const n = new Date();
        $('jam').textContent = n.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }).replace(':', '.');
        $('tanggal').textContent = n.toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' });
    }, 1000);
</script>
</body>
</html>