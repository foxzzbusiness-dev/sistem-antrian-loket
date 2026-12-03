<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tiket {{ $antrean->nomor }} • Sistem Antrian Loket</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet" crossorigin="anonymous">
    <style>
        :root {
            --biru-utama: #1d4ed8;
            --biru-gelap: #1e3a8a;
            --biru-lembut: #eff6ff;
            --biru-border: #dbeafe;
            --bg-halaman: #f4f7fb;
        }

        body {
            background-color: var(--bg-halaman);
            color: #0f172a;
        }

        .wadah-tiket {
            width: 100%;
            max-width: 350px;
        }

        .kertas-tiket {
            width: 100%;
            max-width: 88mm;
            background-color: #ffffff;
            border: 1px solid var(--biru-border);
            border-radius: 1.25rem;
            box-shadow: 0 14px 32px rgba(30, 58, 138, 0.08);
        }

        .header-tiket-biru {
            background: linear-gradient(135deg, var(--biru-gelap) 0%, var(--biru-utama) 100%);
            color: #ffffff;
            border-radius: 1.15rem 1.15rem 0.85rem 0.85rem;
        }

        .kotak-nomor-antrean {
            background-color: var(--biru-lembut);
            border: 1px solid #bfdbfe;
            border-radius: 1rem;
        }

        .nomor-antrean-teks {
            font-size: 3.75rem;
            line-height: 1.05;
            letter-spacing: -0.02em;
            color: var(--biru-gelap);
        }

        .garis-putus-biru {
            border-top: 1px dashed #cbd5e1;
        }

        .btn-biru {
            background-color: var(--biru-utama);
            border-color: var(--biru-utama);
            color: #ffffff;
        }

        .btn-biru:hover,
        .btn-biru:focus {
            background-color: var(--biru-gelap);
            border-color: var(--biru-gelap);
            color: #ffffff;
        }

        .btn-outline-biru {
            border-color: #93c5fd;
            color: var(--biru-gelap);
            background-color: #ffffff;
        }

        .btn-outline-biru:hover,
        .btn-outline-biru:focus {
            background-color: var(--biru-lembut);
            border-color: var(--biru-utama);
            color: var(--biru-gelap);
        }

        @page {
            size: 80mm auto;
            margin: 0;
        }

        @media print {
            body {
                background-color: #ffffff !important;
                padding: 0 !important;
                min-height: auto !important;
                display: block !important;
            }

            .wadah-tiket {
                max-width: 80mm !important;
                margin: 0 auto !important;
            }

            .tanpa-cetak {
                display: none !important;
            }

            .kertas-tiket {
                max-width: 80mm !important;
                box-shadow: none !important;
                border: none !important;
                border-radius: 0 !important;
            }

            .header-tiket-biru {
                background: #ffffff !important;
                color: #0f172a !important;
                border-radius: 0 !important;
                padding-bottom: 0.5rem !important;
            }

            .header-tiket-biru .teks-sub-header {
                color: #475569 !important;
            }

            .kotak-nomor-antrean {
                background-color: #ffffff !important;
                border: 1px solid #cbd5e1 !important;
            }
        }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center min-vh-100 p-3 p-sm-4">

<div class="wadah-tiket mx-auto">
    {{-- Tiket (bagian inilah yang tercetak) --}}
    <article class="kertas-tiket p-3 mx-auto text-center">
        <div class="header-tiket-biru px-3 py-3">
            <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-2"
                 style="width: 36px; height: 36px; background-color: rgba(255, 255, 255, 0.16);">
                <i class="bi bi-bank2" aria-hidden="true"></i>
            </div>
            <div class="fw-bold small">Sistem Antrian Loket</div>
            <div class="teks-sub-header" style="font-size: 0.72rem; color: #dbeafe;">
                Pelayanan Pengadilan
            </div>
        </div>

        <div class="px-2 pt-3 pb-1">
            <div class="text-secondary fw-medium" style="font-size: 0.75rem;">Nomor antrean Anda</div>

            <div class="kotak-nomor-antrean py-3 px-2 my-2">
                <div class="nomor-antrean-teks fw-bolder">{{ $antrean->nomor }}</div>
                <div class="fw-semibold small mt-1" style="color: #0f172a;">
                    {{ $antrean->layanan->nama }}
                </div>
            </div>

            <div class="garis-putus-biru my-3"></div>

            <dl class="row g-2 text-start mb-0" style="font-size: 0.78rem;">
                <dt class="col-6 text-secondary fw-normal">Tanggal</dt>
                <dd class="col-6 text-end fw-semibold mb-0" style="color: #0f172a;">
                    {{ $antrean->diterbitkan_at->translatedFormat('d M Y') }}
                </dd>

                <dt class="col-6 text-secondary fw-normal">Jam</dt>
                <dd class="col-6 text-end fw-semibold mb-0" style="color: #0f172a;">
                    {{ $antrean->diterbitkan_at->format('H.i') }} WIB
                </dd>

                <dt class="col-6 text-secondary fw-normal">Antrean di depan</dt>
                <dd class="col-6 text-end fw-semibold mb-0" style="color: #1e3a8a;">
                    {{ $menunggu }} orang
                </dd>

                <dt class="col-6 text-secondary fw-normal">Estimasi tunggu</dt>
                <dd class="col-6 text-end fw-semibold mb-0" style="color: #1e3a8a;">
                    ± {{ $menunggu * $antrean->layanan->rata_rata_menit }} menit
                </dd>
            </dl>

            <div class="garis-putus-biru my-3"></div>

            <p class="mb-0" style="font-size: 0.72rem; color: #475569; line-height: 1.5;">
                Silakan menunggu hingga nomor Anda dipanggil. Simpan tiket ini sampai selesai dilayani.
            </p>
        </div>
    </article>

    {{-- Tombol (tidak ikut tercetak) --}}
    <div class="tanpa-cetak mt-4 text-center">
        {{-- Keadaan awal: belum dicetak --}}
        <div id="aksi-awal" class="d-flex gap-2">
            <a href="{{ route('beranda') }}" class="btn btn-outline-biru flex-fill rounded-pill py-2 fw-semibold small">
                <i class="bi bi-arrow-left me-1" aria-hidden="true"></i>Kembali
            </a>
            <button type="button" id="btn-cetak" class="btn btn-biru flex-fill rounded-pill py-2 fw-semibold small">
                <i class="bi bi-printer me-1" aria-hidden="true"></i>Cetak
            </button>
        </div>

        {{-- Setelah dialog cetak ditutup: tanya apakah berhasil --}}
        <div id="aksi-konfirmasi" class="d-none">
            <div class="card border-0 shadow-sm rounded-4 p-3 mb-2" style="background-color: #ffffff; border: 1px solid #dbeafe !important;">
                <p class="small fw-semibold mb-3" style="color: #0f172a;">
                    Apakah tiket sudah keluar dari printer?
                </p>
                <div class="d-flex gap-2">
                    <button type="button" id="btn-ulang" class="btn btn-outline-biru flex-fill rounded-pill py-2 fw-semibold small">
                        <i class="bi bi-arrow-counterclockwise me-1" aria-hidden="true"></i>Cetak ulang
                    </button>
                    <a href="{{ route('beranda') }}" class="btn btn-biru flex-fill rounded-pill py-2 fw-semibold small">
                        Sudah, selesai
                    </a>
                </div>
            </div>
            <p class="mb-0" style="font-size: 0.72rem; color: #64748b;">
                Tiket tidak keluar? Tekan Cetak ulang, atau minta bantuan petugas. Nomor antrean Anda tetap <strong>{{ $antrean->nomor }}</strong>.
            </p>
        </div>

        <p class="mt-3 mb-0 small text-secondary">
            Kembali otomatis dalam <span id="hitung" class="fw-bold" style="color: #1e3a8a;">60</span> detik
        </p>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
<script>
    const urlBeranda = "{{ route('beranda') }}";
    const BATAS_DETIK = 60;
    let sisa = BATAS_DETIK;

    const awal = document.getElementById('aksi-awal');
    const konfirmasi = document.getElementById('aksi-konfirmasi');
    const hitung = document.getElementById('hitung');

    function cetak() {
        window.print();
    }

    document.getElementById('btn-cetak').addEventListener('click', cetak);
    document.getElementById('btn-ulang').addEventListener('click', cetak);

    window.addEventListener('afterprint', () => {
        awal.classList.add('d-none');
        konfirmasi.classList.remove('d-none');
        sisa = BATAS_DETIK;
    });

    ['click', 'touchstart', 'keydown'].forEach((e) => {
        document.addEventListener(e, () => {
            sisa = BATAS_DETIK;
        }, { passive: true });
    });

    setInterval(() => {
        sisa--;
        hitung.textContent = Math.max(sisa, 0);
        if (sisa <= 0) {
            window.location.href = urlBeranda;
        }
    }, 1000);
</script>
</body>
</html>