<?php

namespace App\Http\Controllers;

use App\Models\Antrean;
use App\Models\Loket;
use App\Models\User;
use Illuminate\Http\Request;

class AdminLoketController extends Controller
{
    public function index()
    {
        $daftar = Loket::orderBy('nama')->get()->map(function (Loket $l) {
            $l->petugas = User::where('role', 'petugas')->where('loket', $l->nama)->value('name');
            $l->melayani = Antrean::where('status', 'dilayani')->where('loket', $l->nama)->value('nomor');

            return $l;
        });

        $namaLoketOtomatis = $this->buatNamaLoketOtomatis();

        return view('admin.loket', compact('daftar', 'namaLoketOtomatis'));
    }

    public function simpan(Request $request)
    {
        $namaOtomatis = $this->buatNamaLoketOtomatis();

        $request->merge([
            'nama' => trim((string) $request->input('nama')) ?: $namaOtomatis,
        ]);

        $data = $request->validate([
            'nama' => 'required|string|max:50|unique:loket,nama',
            'status' => 'required|in:aktif,istirahat,tutup',
        ], [
            'nama.required' => 'Nama loket wajib diisi.',
            'nama.unique' => 'Nama loket sudah ada.',
        ]);

        Loket::create($data);

        return back()->with('sukses', "{$data['nama']} ditambahkan.");
    }

    public function status(Request $request, Loket $loket)
    {
        $data = $request->validate(['status' => 'required|in:aktif,istirahat,tutup']);

        if ($data['status'] !== 'aktif' && $this->sedangMelayani($loket)) {
            return back()->with('galat', "{$loket->nama} sedang melayani antrean. Selesaikan dulu.");
        }

        $loket->update($data);

        return back()->with('sukses', "Status {$loket->nama} diubah.");
    }

    public function hapus(Loket $loket)
    {
        if ($this->sedangMelayani($loket) || User::where('loket', $loket->nama)->exists()) {
            return back()->with('galat', "{$loket->nama} masih dipakai petugas atau sedang melayani. Pindahkan petugasnya dulu.");
        }

        $loket->delete();

        return back()->with('sukses', "{$loket->nama} dihapus.");
    }

    private function buatNamaLoketOtomatis(): string
    {
        $nomorTerbesar = 0;

        foreach (Loket::pluck('nama') as $nama) {
            if (preg_match('/^loket[-\s]?0*(\d+)$/i', trim((string) $nama), $cocok)) {
                $angka = (int) $cocok[1];
                if ($angka > $nomorTerbesar) {
                    $nomorTerbesar = $angka;
                }
            }
        }

        return 'Loket-' . str_pad((string) ($nomorTerbesar + 1), 3, '0', STR_PAD_LEFT);
    }

    private function sedangMelayani(Loket $loket): bool
    {
        return Antrean::where('status', 'dilayani')->where('loket', $loket->nama)->exists();
    }
}