<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Panggilan Antrean • Sistem Antrian Loket</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet" crossorigin="anonymous">
    <style>
        :root {
            --biru-utama: #1d4ed8;
            --biru-gelap: #172554;
            --biru-royal: #1e40af;
            --biru-lembut: #f4f8ff;
            --biru-border: #dbeafe;
            --bg-layar: #e9eff8;
            --teks-utama: #0f172a;
            --teks-sekunder: #64748b;
        }

        * {
            box-sizing: border-box;
        }

        html, body {
            height: 100%;
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            background:
                radial-gradient(circle at 12% 10%, rgba(29, 78, 216, 0.08), transparent 42%),
                radial-gradient(circle at 92% 16%, rgba(23, 37, 84, 0.07), transparent 40%),
                var(--bg-layar);
            color: var(--teks-utama);
        }

        .ikon-brand-biru {
            width: 48px;
            height: 48px;
            background: linear-gradient(135deg, var(--biru-gelap), var(--biru-utama));
            color: #ffffff;
            border-radius: 0.9rem;
            display: grid;
            place-items: center;
            flex-shrink: 0;
            box-shadow: 0 8px 18px rgba(29, 78, 216, 0.22);
        }

        .panel-panggilan-biru {
            background: linear-gradient(145deg, #0f172a 0%, var(--biru-gelap) 48%, #1e3a8a 82%, var(--biru-utama) 100%);
            color: #ffffff;
            border: 1px solid rgba(255, 255, 255, 0.16);
            border-radius: 1.75rem;
            box-shadow: 0 22px 48px rgba(15, 23, 42, 0.18);
            position: relative;
            overflow: hidden;
            transition: box-shadow 0.35s ease, transform 0.35s ease;
        }

        .panel-panggilan-biru::before {
            content: "";
            position: absolute;
            width: 380px;
            height: 380px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(147, 197, 253, 0.24), transparent 70%);
            top: -130px;
            right: -90px;
            pointer-events: none;
        }

        .panel-panggilan-sorot {
            box-shadow: 0 0 0 8px rgba(147, 197, 253, 0.65), 0 24px 52px rgba(29, 78, 216, 0.35) !important;
        }

        .label-panggilan-atas {
            font-size: clamp(1rem, 1.45vw, 1.35rem);
            letter-spacing: 0.16em;
            color: #bfdbfe;
            position: relative;
            z-index: 1;
        }

        .nomor-panggil-utama {
            font-size: clamp(6rem, 13.5vw, 11.5rem);
            font-weight: 800;
            line-height: 0.98;
            letter-spacing: -0.04em;
            position: relative;
            z-index: 1;
        }

        .nama-layanan-besar {
            font-size: clamp(1.5rem, 2.5vw, 2.35rem);
            font-weight: 600;
            line-height: 1.25;
            color: #e0ecff;
            position: relative;
            z-index: 1;
        }

        .tujuan-loket-box {
            margin-top: clamp(1.25rem, 2.6vw, 2.25rem);
            padding-top: clamp(1.1rem, 2.2vw, 1.85rem);
            border-top: 1px solid rgba(255, 255, 255, 0.2);
            position: relative;
            z-index: 1;
        }

        .teks-silakan-menuju {
            font-size: clamp(1.35rem, 2.2vw, 2rem);
            font-weight: 500;
            color: #bfdbfe;
        }

        .badge-loket-besar {
            font-size: clamp(1rem, 1.5vw, 1.35rem);
            padding: 0.55rem 1.25rem;
            background-color: rgba(255, 255, 255, 0.16);
            color: #ffffff;
            letter-spacing: 0.1em;
        }

        .nomor-loket-tujuan {
            font-size: clamp(3.75rem, 7.2vw, 6.25rem);
            font-weight: 800;
            line-height: 1;
            letter-spacing: -0.03em;
            color: #ffffff;
        }

        .catatan-bawah-besar {
            font-size: clamp(1rem, 1.4vw, 1.25rem);
            color: #bfdbfe;
            position: relative;
            z-index: 1;
        }

        .panel-putih-biru {
            background-color: rgba(255, 255, 255, 0.94);
            backdrop-filter: blur(10px);
            border: 1px solid var(--biru-border);
            border-radius: 1.15rem;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.04);
        }

        .panel-antrean-loket {
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.97) 0%, #f8fbff 100%);
            border: 1px solid var(--biru-border);
            border-radius: 1.65rem;
            box-shadow: 0 18px 38px rgba(15, 23, 42, 0.07);
        }

        .header-loket-kanan {
            background: linear-gradient(135deg, var(--biru-gelap) 0%, var(--biru-royal) 100%);
            color: #ffffff;
            border-radius: 1.25rem;
            padding: 1.15rem 1.25rem;
            box-shadow: 0 10px 22px rgba(23, 37, 84, 0.16);
        }

        .judul-loket-kanan {
            font-size: clamp(1.15rem, 1.45vw, 1.4rem);
            font-weight: 800;
            letter-spacing: -0.015em;
        }

        .subjudul-loket-kanan {
            font-size: clamp(0.85rem, 1vw, 0.98rem);
            color: #bfdbfe;
        }

        .badge-jumlah-loket {
            font-size: clamp(0.85rem, 1vw, 1rem);
            padding: 0.45rem 0.9rem;
            background-color: rgba(255, 255, 255, 0.16);
            color: #ffffff;
            border: 1px solid rgba(255, 255, 255, 0.24);
        }

        .kartu-loket-modern {
            background-color: #ffffff;
            border: 1.5px solid #dbeafe;
            border-radius: 1.3rem;
            padding: 1.1rem 1.2rem;
            box-shadow: 0 6px 18px rgba(15, 23, 42, 0.04);
            transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
        }

        .kartu-loket-modern.is-melayani {
            background: linear-gradient(135deg, #ffffff 0%, #eff6ff 100%);
            border-color: #3b82f6;
            box-shadow: 0 12px 26px rgba(29, 78, 216, 0.14);
        }

        .nomor-loket-badge {
            min-width: 58px;
            height: 58px;
            padding: 0 0.75rem;
            border-radius: 1.05rem;
            background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
            border: 1px solid #bfdbfe;
            color: var(--biru-gelap);
            font-weight: 800;
            font-size: clamp(1.15rem, 1.4vw, 1.4rem);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .kartu-loket-modern.is-melayani .nomor-loket-badge {
            background: linear-gradient(135deg, var(--biru-gelap) 0%, var(--biru-utama) 100%);
            border-color: transparent;
            color: #ffffff;
            box-shadow: 0 6px 14px rgba(29, 78, 216, 0.25);
        }

        .nama-loket-kanan {
            font-size: clamp(1.1rem, 1.4vw, 1.35rem);
            font-weight: 800;
            line-height: 1.2;
            color: var(--teks-utama);
        }

        .layanan-loket-kanan {
            font-size: clamp(0.88rem, 1.1vw, 1.05rem);
            font-weight: 500;
            line-height: 1.3;
            color: var(--teks-sekunder);
        }

        .label-antrean-kanan {
            font-size: clamp(0.72rem, 0.85vw, 0.85rem);
            font-weight: 700;
            letter-spacing: 0.08em;
            color: var(--teks-sekunder);
        }

        .antrean-loket-besar {
            font-size: clamp(2.1rem, 3.1vw, 2.95rem);
            font-weight: 800;
            line-height: 1;
            letter-spacing: -0.03em;
            color: var(--biru-gelap);
        }

        .status-badge-kanan {
            font-size: clamp(0.82rem, 0.98vw, 0.95rem);
            padding: 0.42rem 0.8rem;
        }

        .daftar-antrean-loket {
            overflow-y: auto;
            min-height: 0;
        }

        .daftar-antrean-loket::-webkit-scrollbar {
            width: 6px;
        }

        .daftar-antrean-loket::-webkit-scrollbar-thumb {
            background: rgba(30, 58, 138, 0.18);
            border-radius: 999px;
        }

        @media (min-width: 992px) {
            .layar-tv-utama {
                height: 100vh;
                overflow: hidden;
            }
        }
    </style>
</head>
<body>

<div class="layar-tv-utama container-fluid p-3 p-lg-4">
    <div class="row g-3 g-lg-4 h-100">

        {{-- Kiri: Panggilan Utama --}}
        <section class="col-12 col-lg-7 col-xl-8 d-flex flex-column gap-3 h-100" style="min-height: 0;">
            <header class="panel-putih-biru px-4 py-3 d-flex align-items-center justify-content-between gap-3">
                <div class="d-flex align-items-center gap-3">
                    <span class="ikon-brand-biru">
                        <i class="bi bi-bank2 fs-4" aria-hidden="true"></i>
                    </span>
                    <div class="lh-sm">
                        <div class="fw-bold fs-5 text-dark">Sistem Antrian Loket</div>
                        <div class="small text-secondary">Pelayanan Pengadilan</div>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-3">
                    <button id="tombolSuara"
                            type="button"
                            class="btn btn-sm rounded-pill px-3 py-2 fw-semibold d-inline-flex align-items-center gap-2 border"
                            style="background-color: #eff6ff; color: #1e3a8a; border-color: #bfdbfe !important;"
                            title="Status suara pengumuman">
                        <i id="ikonSuara" class="bi bi-volume-up-fill" aria-hidden="true"></i>
                        <span id="teksSuara">Suara Aktif</span>
                    </button>

                    <div class="text-end lh-sm">
                        <div id="jam" class="fs-2 fw-extrabold" style="color: #172554;">--.--</div>
                        <div class="d-flex align-items-center justify-content-end gap-2 small text-secondary">
                            <span id="titik" class="rounded-circle d-inline-block bg-success" style="width: 8px; height: 8px;"></span>
                            <span id="tanggal"></span>
                        </div>
                    </div>
                </div>
            </header>

            <div id="banner" class="panel-panggilan-biru px-4 py-4 px-md-5 text-center flex-grow-1 d-flex flex-column justify-content-center" style="min-height: 0;">
                <div class="label-panggilan-atas d-flex align-items-center justify-content-center gap-2 fw-bold text-uppercase">
                    <i class="bi bi-megaphone-fill" aria-hidden="true"></i>
                    <span>Nomor Antrean Dipanggil</span>
                </div>

                <div id="nomor" class="nomor-panggil-utama my-3 my-xl-4">—</div>
                <div id="layanan" class="nama-layanan-besar">Belum ada panggilan</div>

                <div class="tujuan-loket-box d-flex flex-wrap align-items-center justify-content-center gap-3 gap-md-4">
                    <span class="teks-silakan-menuju">Silakan menuju</span>
                    <span class="badge rounded-pill fw-bold badge-loket-besar">
                        LOKET
                    </span>
                    <span id="loketTujuan" class="nomor-loket-tujuan">—</span>
                </div>

                <div class="catatan-bawah-besar mt-3 mt-xl-4">
                    Mohon siapkan tiket antrean dan dokumen Anda
                </div>
            </div>
        </section>

        {{-- Kanan: Daftar Antrean Per Loket --}}
        <section class="col-12 col-lg-5 col-xl-4 h-100" style="min-height: 0;">
            <div class="panel-antrean-loket w-100 h-100 p-3 p-md-4 d-flex flex-column gap-3" style="min-height: 0;">
                <div class="header-loket-kanan d-flex align-items-center justify-content-between gap-2">
                    <div class="d-flex align-items-center gap-2.5">
                        <span class="d-inline-flex align-items-center justify-content-center rounded-3"
                              style="width: 44px; height: 44px; background-color: rgba(255, 255, 255, 0.16); color: #ffffff;">
                            <i class="bi bi-grid-1x2-fill fs-5" aria-hidden="true"></i>
                        </span>
                        <div class="lh-sm">
                            <h2 class="judul-loket-kanan mb-0 text-white">Antrean Per Loket</h2>
                            <div class="subjudul-loket-kanan">Status &amp; nomor aktif tiap loket</div>
                        </div>
                    </div>
                    <span id="jumlahLoket" class="badge rounded-pill fw-bold badge-jumlah-loket">
                        0 Loket
                    </span>
                </div>

                <div id="antreanPerLoket" class="daftar-antrean-loket d-flex flex-column gap-3 flex-grow-1 pe-1"></div>
            </div>
        </section>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
<script>
    const URL_DATA = "{{ route('call.data') }}";
    const STATUS = {
        melayani:  ['Melayani',  'bg-primary text-white'],
        aktif:     ['Siaga',     'bg-info-subtle text-info-emphasis border border-info-subtle'],
        istirahat: ['Istirahat', 'bg-warning-subtle text-warning-emphasis border border-warning-subtle'],
        tutup:     ['Tutup',     'bg-secondary-subtle text-secondary border border-secondary-subtle'],
    };
    const ANGKA = ['nol', 'satu', 'dua', 'tiga', 'empat', 'lima', 'enam', 'tujuh', 'delapan', 'sembilan'];

    const $ = (id) => document.getElementById(id);
    const esc = (s) => String(s ?? '').replace(/[&<>"']/g, (c) => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#39;'
    }[c]));

    // ---------- Suara otomatis aktif ----------
    let suaraAktif = true;
    let antreanSuara = [];
    let sedangBicara = false;

    function perbaruiTombolSuara() {
        const ikon = $('ikonSuara');
        const teks = $('teksSuara');
        const btn = $('tombolSuara');
        if (!ikon || !teks || !btn) return;

        if (suaraAktif) {
            ikon.className = 'bi bi-volume-up-fill';
            teks.textContent = 'Suara Aktif';
            btn.style.backgroundColor = '#eff6ff';
            btn.style.color = '#1e3a8a';
            btn.style.borderColor = '#bfdbfe';
        } else {
            ikon.className = 'bi bi-volume-mute-fill';
            teks.textContent = 'Suara Mati';
            btn.style.backgroundColor = '#f1f5f9';
            btn.style.color = '#475569';
            btn.style.borderColor = '#cbd5e1';
        }
    }

    $('tombolSuara')?.addEventListener('click', () => {
        suaraAktif = !suaraAktif;
        if (!suaraAktif && 'speechSynthesis' in window) {
            speechSynthesis.cancel();
            antreanSuara = [];
            sedangBicara = false;
        } else if (suaraAktif) {
            prosesAntreanSuara();
        }
        perbaruiTombolSuara();
    });

    function eja(nomor) {
        const [huruf, angka = ''] = String(nomor ?? '').split('-');
        return huruf + ' ' + [...angka].map((c) => ANGKA[c] ?? c).join(' ');
    }

    function prosesAntreanSuara() {
        if (!suaraAktif || !('speechSynthesis' in window) || sedangBicara || !antreanSuara.length) return;

        const teks = antreanSuara.shift();
        sedangBicara = true;

        try {
            speechSynthesis.cancel();
            const u = new SpeechSynthesisUtterance(teks);
            u.lang = 'id-ID';
            u.rate = 0.9;
            u.onend = () => {
                sedangBicara = false;
                setTimeout(prosesAntreanSuara, 250);
            };
            u.onerror = () => {
                sedangBicara = false;
                setTimeout(prosesAntreanSuara, 250);
            };
            speechSynthesis.speak(u);
        } catch (e) {
            sedangBicara = false;
        }
    }

    function umumkan(p) {
        if (!suaraAktif || !('speechSynthesis' in window) || !p?.nomor) return;
        const no = parseInt(String(p.loket || '').replace(/\D/g, ''), 10);
        const teks = `Nomor antrean ${eja(p.nomor)}, silakan menuju ${p.loket ? 'loket ' + (isNaN(no) ? p.loket : no) : 'loket'}`;
        antreanSuara.push(teks);
        prosesAntreanSuara();
    }

    document.addEventListener('pointerdown', () => {
        if (suaraAktif && 'speechSynthesis' in window && !sedangBicara && antreanSuara.length) {
            prosesAntreanSuara();
        }
    }, { once: true });

    function sorot() {
        const b = $('banner');
        if (!b) return;
        b.classList.add('panel-panggilan-sorot');
        setTimeout(() => b.classList.remove('panel-panggilan-sorot'), 5000);
    }

    // ---------- Data ----------
    let kunci;

    function formatKodeLoket(nama, index) {
        const angka = String(nama ?? '').match(/\d+/);
        if (angka) {
            return angka[0].padStart(2, '0');
        }
        return String(index + 1).padStart(2, '0');
    }

    function tampil(d) {
        if (!d || typeof d !== 'object') return;

        const p = d.dipanggil ?? null;
        $('nomor').textContent = p?.nomor ? p.nomor : '—';
        $('layanan').textContent = p?.layanan ? p.layanan : 'Belum ada panggilan';
        $('loketTujuan').textContent = p?.loket ? String(p.loket).replace(/^Loket\s*/i, '') : '—';

        if (kunci !== undefined && p && p.kunci !== kunci) {
            umumkan(p);
            sorot();
        }
        kunci = p ? p.kunci : null;

        const daftarLoket = Array.isArray(d.loket) ? d.loket : [];
        $('jumlahLoket').textContent = `${daftarLoket.length} Loket`;

        $('antreanPerLoket').innerHTML = daftarLoket.length
            ? daftarLoket.map((l, idx) => {
                const [label, warna] = STATUS[l.status] ?? STATUS.tutup;
                const sedangAktif = Boolean(l.nomor) || l.status === 'melayani';
                const kodeLoket = formatKodeLoket(l.nama, idx);

                return `
                    <div class="kartu-loket-modern ${sedangAktif ? 'is-melayani' : ''}">
                        <div class="d-flex align-items-center justify-content-between gap-3">
                            <div class="d-flex align-items-center gap-3 min-w-0">
                                <span class="nomor-loket-badge">${esc(kodeLoket)}</span>
                                <div class="min-w-0">
                                    <div class="nama-loket-kanan text-truncate">${esc(l.nama)}</div>
                                    <div class="layanan-loket-kanan text-truncate mt-0.5">
                                        ${esc(l.layanan || (l.nomor ? 'Sedang dilayani' : 'Menunggu panggilan'))}
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex align-items-center gap-3 flex-shrink-0">
                                <div class="text-end">
                                    <div class="label-antrean-kanan text-uppercase">
                                        Antrean
                                    </div>
                                    <div class="antrean-loket-besar mt-0.5">${esc(l.nomor ?? '—')}</div>
                                </div>
                                <span class="badge rounded-pill fw-bold status-badge-kanan ${warna}">
                                    ${esc(label)}
                                </span>
                            </div>
                        </div>
                    </div>
                `;
            }).join('')
            : `
                <div class="h-100 d-flex align-items-center justify-content-center text-center text-secondary p-4">
                    <div>
                        <i class="bi bi-inbox fs-2"></i>
                        <div class="fs-6 mt-2">Belum ada data antrean per loket</div>
                    </div>
                </div>
            `;
    }

    async function muat() {
        try {
            const r = await fetch(URL_DATA, { cache: 'no-store' });
            if (!r.ok) throw new Error('HTTP ' + r.status);
            tampil(await r.json());
            $('titik').className = 'rounded-circle d-inline-block bg-success';
        } catch (e) {
            $('titik').className = 'rounded-circle d-inline-block bg-danger';
        }
    }

    function perbaruiWaktu() {
        const n = new Date();
        $('jam').textContent = n.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }).replace(':', '.');
        $('tanggal').textContent = n.toLocaleDateString('id-ID', {
            weekday: 'long',
            day: 'numeric',
            month: 'long',
            year: 'numeric'
        });
    }

    perbaruiTombolSuara();
    perbaruiWaktu();
    setInterval(perbaruiWaktu, 1000);

    muat();
    setInterval(muat, 3000);
</script>
</body>
</html>