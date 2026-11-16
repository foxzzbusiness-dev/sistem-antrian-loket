<?php

namespace App\Http\Controllers;

use App\Models\Antrean;
use App\Models\Loket;
use App\Models\VideoPromosi;

class DisplayController extends Controller
{
    public function index()
    {
        return view('pengguna.call');
    }

    /** Dipanggil layar TV tiap 3 detik. */
    public function data()
    {
        $hariIni = fn () => Antrean::with('layanan')->whereDate('diterbitkan_at', today());

        $dipanggil = $hariIni()->whereIn('status', ['dilayani', 'selesai'])
            ->whereNotNull('dipanggil_at')->orderByDesc('dipanggil_at')->first();

        $loket = Loket::orderBy('nama')->get()->map(function (Loket $lk) use ($hariIni) {
            $a = $hariIni()->where('status', 'dilayani')->where('loket', $lk->nama)->first();

            return [
                'nama' => $lk->nama,
                'status' => $a ? 'melayani' : $lk->status,
                'nomor' => $a?->nomor,
                'layanan' => $a?->layanan->nama,
            ];
        });

        $berikutnya = $hariIni()->where('status', 'menunggu')
            ->orderBy('diterbitkan_at')->orderBy('id')->take(4)->get()
            ->map(fn ($a, $i) => [
                'nomor' => $a->nomor,
                'estimasi' => $i === 0 ? 'Segera dipanggil' : '± '.($i * $a->layanan->rata_rata_menit).' menit',
            ]);

        $video = VideoPromosi::where('aktif', true)->orderBy('id')->get()
            ->map(fn ($v) => ['id' => $v->id, 'judul' => $v->judul, 'url' => $v->url()]);

        return response()->json([
            'dipanggil' => $dipanggil ? [
                'kunci' => $dipanggil->id.'-'.$dipanggil->dipanggil_at->timestamp,
                'nomor' => $dipanggil->nomor,
                'layanan' => $dipanggil->layanan->nama,
                'loket' => $dipanggil->loket,
            ] : null,
            'loket' => $loket,
            'berikutnya' => $berikutnya,
            'video' => $video,
        ]);
    }
}