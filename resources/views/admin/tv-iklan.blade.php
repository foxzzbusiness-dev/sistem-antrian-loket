<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Layar TV Iklan</title>
    <style>
        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html, body {
            width: 100vw;
            height: 100vh;
            overflow: hidden;
            background: #000000;
        }

        video {
            width: 100vw;
            height: 100vh;
            object-fit: cover;
            display: block;
            background: #000000;
        }

        video::-webkit-media-controls,
        video::-webkit-media-controls-enclosure,
        video::-webkit-media-controls-panel {
            display: none !important;
            -webkit-appearance: none;
        }
    </style>
</head>
<body>
@php
    $susunUrl = function ($item): string {
        if (is_string($item)) {
            return trim($item);
        }
        if (is_array($item) && !empty($item['url'])) {
            return (string) $item['url'];
        }
        if (is_object($item) && method_exists($item, 'url')) {
            $u = (string) $item->url();
            if ($u !== '') {
                return $u;
            }
        }
        $lokasi = (string) (data_get($item, 'berkas') ?? data_get($item, 'path') ?? data_get($item, 'url') ?? '');
        if ($lokasi === '') {
            return '';
        }
        if (str_starts_with($lokasi, 'http://') || str_starts_with($lokasi, 'https://') || str_starts_with($lokasi, '/')) {
            return $lokasi;
        }
        $bersih = preg_replace('#^public/#', '', ltrim($lokasi, '/')) ?? ltrim($lokasi, '/');
        return asset('storage/' . $bersih);
    };

    $playlist = collect($iklan ?? $daftar ?? [])
        ->map(fn ($item) => $susunUrl($item))
        ->filter(fn ($url) => $url !== '')
        ->values()
        ->all();
@endphp

<video id="tvVideo"
       autoplay
       playsinline
       preload="auto"
       disablepictureinpicture
       controlslist="nodownload nofullscreen noremoteplayback"></video>

<script id="playlistData" type="application/json">@json($playlist)</script>
<script>
(function () {
    const video = document.getElementById('tvVideo');
    const dataEl = document.getElementById('playlistData');
    let daftar = [];

    try {
        const parsed = JSON.parse(dataEl ? dataEl.textContent : '[]');
        if (Array.isArray(parsed)) {
            daftar = parsed.filter(Boolean);
        }
    } catch (e) {
        daftar = [];
    }

    if (!video || !daftar.length) return;

    video.disablePictureInPicture = true;
    let indeks = 0;

    function aktifkanSuara() {
        video.muted = false;
        video.volume = 1;
    }

    function putarVideo(keIndeks) {
        indeks = ((keIndeks % daftar.length) + daftar.length) % daftar.length;
        video.loop = daftar.length === 1;
        video.src = daftar[indeks];
        video.load();
        aktifkanSuara();

        const janjiPutar = video.play();
        if (janjiPutar && typeof janjiPutar.catch === 'function') {
            janjiPutar.catch(function () {
                video.muted = true;
                video.play().catch(function () {});
            });
        }
    }

    video.addEventListener('ended', function () {
        if (daftar.length > 1) {
            putarVideo(indeks + 1);
        } else {
            video.currentTime = 0;
            aktifkanSuara();
            video.play().catch(function () {});
        }
    });

    video.addEventListener('error', function () {
        if (daftar.length > 1) {
            setTimeout(function () {
                putarVideo(indeks + 1);
            }, 800);
        }
    });

    document.addEventListener('pointerdown', function () {
        aktifkanSuara();
        if (video.paused) {
            video.play().catch(function () {});
        }
    }, { once: true });

    putarVideo(0);
})();
</script>
</body>
</html>