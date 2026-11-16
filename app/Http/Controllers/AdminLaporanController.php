<?php

namespace App\Http\Controllers;

use App\Models\Antrean;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AdminLaporanController extends Controller
{
    private function rentang(Request $r): array
    {
        $r->validate(['dari' => 'nullable|date', 'sampai' => 'nullable|date|after_or_equal:dari']);

        return [
            Carbon::parse($r->input('dari') ?: today()->subDays(6))->startOfDay(),
            Carbon::parse($r->input('sampai') ?: today())->endOfDay(),
        ];
    }

    private function menit($dari, $sampai): ?int
    {
        return $dari && $sampai ? (int) round($dari->diffInMinutes($sampai)) : null;
    }

    private function rata($koleksi): ?int
    {
        $koleksi = $koleksi->filter(fn ($m) => $m !== null);

        return $koleksi->isEmpty() ? null : (int) round($koleksi->avg());
    }

    public function index(Request $request)
    {
        [$dari, $sampai] = $this->rentang($request);
        $tiket = Antrean::with('layanan')->whereBetween('diterbitkan_at', [$dari, $sampai])->get();
        $selesai = $tiket->where('status', 'selesai');

        $ringkas = [
            'total' => $tiket->count(),
            'selesai' => $selesai->count(),
            'batal' => $tiket->where('status', 'batal')->count(),
            'tunggu' => $this->rata($tiket->map(fn ($a) => $this->menit($a->diterbitkan_at, $a->dimulai_at))),
            'durasi' => $this->rata($selesai->map(fn ($a) => $this->menit($a->dimulai_at, $a->selesai_at))),
        ];

        $perLayanan = $tiket->groupBy(fn ($a) => $a->layanan->nama)->map(fn ($g, $nama) => (object) [
            'nama' => $nama,
            'total' => $g->count(),
            'selesai' => $g->where('status', 'selesai')->count(),
            'batal' => $g->where('status', 'batal')->count(),
        ])->values();

        $perLoket = $selesai->filter(fn ($a) => $a->loket)->groupBy('loket')->map(fn ($g, $nama) => (object) [
            'nama' => $nama,
            'selesai' => $g->count(),
            'rata' => $this->rata($g->map(fn ($a) => $this->menit($a->dimulai_at, $a->selesai_at))),
        ])->sortKeys()->values();

        $perHari = $tiket->groupBy(fn ($a) => $a->diterbitkan_at->format('Y-m-d'))->map(fn ($g, $tgl) => (object) [
            'tanggal' => Carbon::parse($tgl),
            'total' => $g->count(),
            'selesai' => $g->where('status', 'selesai')->count(),
            'batal' => $g->where('status', 'batal')->count(),
        ])->sortKeys()->values();

        return view('admin.laporan', compact('dari', 'sampai', 'ringkas', 'perLayanan', 'perLoket', 'perHari'));
    }

    public function unduh(Request $request)
    {
        [$dari, $sampai] = $this->rentang($request);
        $tiket = Antrean::with('layanan')->whereBetween('diterbitkan_at', [$dari, $sampai])
            ->orderBy('diterbitkan_at')->get();

        $nama = 'laporan-antrean-'.$dari->format('Ymd').'-'.$sampai->format('Ymd').'.csv';

        return response()->streamDownload(function () use ($tiket) {
            $f = fopen('php://output', 'w');
            fwrite($f, "\xEF\xBB\xBF"); // agar Excel membaca UTF-8
            fputcsv($f, ['Tanggal', 'Nomor', 'Layanan', 'Loket', 'Status', 'Masuk', 'Mulai', 'Selesai', 'Tunggu (menit)', 'Durasi layanan (menit)'], ';', '"', '');

            foreach ($tiket as $a) {
                fputcsv($f, [
                    $a->diterbitkan_at->format('d/m/Y'),
                    $a->nomor,
                    $a->layanan->nama,
                    $a->loket ?? '',
                    ucfirst($a->status),
                    $a->diterbitkan_at->format('H.i'),
                    $a->dimulai_at?->format('H.i') ?? '',
                    $a->selesai_at?->format('H.i') ?? '',
                    $this->menit($a->diterbitkan_at, $a->dimulai_at) ?? '',
                    $this->menit($a->dimulai_at, $a->selesai_at) ?? '',
                ], ';', '"', '');
            }

            fclose($f);
        }, $nama, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}