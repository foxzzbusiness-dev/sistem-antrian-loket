<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use App\Models\Loket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class LayananController extends Controller
{
    public function index(Request $request)
    {
        $cari = trim((string)$request->query('q', ''));

        $query = Layanan::query();

        if ($cari !== '') {$query->where(function ($q) use ($cari) {
                $q->where('kode', 'like', "\%{$cari}%")
                  ->orWhere('nama', 'like', "%{$cari}%")
                  ->orWhere('loket', 'like', "%{$cari}%");
            });
        }

        $daftarLayanan = $query->orderBy('kode')->get();$daftarLoket = Loket::orderBy('nama')->get();

        return view('admin.layanan', [
            'daftarLayanan' => $daftarLayanan,
            'daftar'        => $daftarLayanan,
            'daftarLoket'   => $daftarLoket,
            'cari'          => $cari,
        ]);
    }

    public function store(Request $request)
    {
        $request->merge([
            'kode' => strtoupper(trim((string) $request->input('kode'))),
        ]);

        $data =$request->validate([
            'kode'      => ['required', 'string', 'max:10', 'unique:layanan,kode'],
            'nama'      => ['required', 'string', 'max:120'],
            'deskripsi' => ['nullable', 'string', 'max:500'],
            'loket_id'  => ['nullable', 'exists:loket,id'],
            'loket'     => ['nullable', 'string', 'max:50'],
        ], [
            'kode.required' => 'Kode layanan wajib diisi.',
            'kode.unique'   => 'Kode layanan sudah digunakan.',
            'nama.required' => 'Nama layanan wajib diisi.',
        ]);

        $loketObj = !empty($data['loket_id']) ? Loket::find($data['loket_id']) : null;
        $namaLoket =$loketObj ? $loketObj->nama : ($data['loket'] ?? null);

        $payload = [
            'kode'      => $data['kode'],
            'nama'      => $data['nama'],
            'deskripsi' => $data['deskripsi'] ?? null,
        ];

        if (Schema::hasColumn('layanan', 'loket')) {
            $payload['loket'] =$namaLoket;
        }
        if (Schema::hasColumn('layanan', 'ikon')) {
            $payload['ikon'] = 'layers';
        }
        if (Schema::hasColumn('layanan', 'rata_rata_menit')) {
            $payload['rata_rata_menit'] = 5;
        }
        if (Schema::hasColumn('layanan', 'loket_id')) {
            $payload['loket_id'] = $this->resolveSafeLoketId($loketObj?->id);
        }

        Layanan::create($payload);

        return redirect()->route('admin.layanan')->with('sukses', "Layanan {$data['nama']} ({$data['kode']}) berhasil ditambahkan.");
    }

    public function update(Request $request, Layanan$layanan)
    {
        $request->merge([
            'kode' => strtoupper(trim((string) $request->input('kode'))),
        ]);

        $data =$request->validate([
            'kode'      => ['required', 'string', 'max:10', Rule::unique('layanan', 'kode')->ignore($layanan->id)],
            'nama'      => ['required', 'string', 'max:120'],
            'deskripsi' => ['nullable', 'string', 'max:500'],
            'loket_id'  => ['nullable', 'exists:loket,id'],
            'loket'     => ['nullable', 'string', 'max:50'],
        ], [
            'kode.required' => 'Kode layanan wajib diisi.',
            'kode.unique'   => 'Kode layanan sudah digunakan.',
            'nama.required' => 'Nama layanan wajib diisi.',
        ]);

        $loketObj = !empty($data['loket_id']) ? Loket::find($data['loket_id']) : null;
        $namaLoket =$loketObj ? $loketObj->nama : ($data['loket'] ?? null);

        $payload = [
            'kode'      => $data['kode'],
            'nama'      => $data['nama'],
            'deskripsi' => $data['deskripsi'] ?? null,
        ];

        if (Schema::hasColumn('layanan', 'loket')) {
            $payload['loket'] =$namaLoket;
        }
        if (Schema::hasColumn('layanan', 'loket_id')) {
            $payload['loket_id'] = $this->resolveSafeLoketId($loketObj?->id);
        }

        $layanan->update($payload);

        return redirect()->route('admin.layanan')->with('sukses', "Layanan {$data['nama']} diperbarui.");
    }

    public function destroy(Layanan $layanan)
    {
        $nama =$layanan->nama;
        $layanan->delete();

        return redirect()->route('admin.layanan')->with('sukses', "Layanan {$nama} dihapus.");
    }

    /**
     * Mencegah error foreign key 1452 jika constraint layanan_loket_id_foreign
     * merujuk ke tabel 'lokets' (jamak) sementara data berada di tabel 'loket' (tunggal).
     */
    private function resolveSafeLoketId(?int $loketId): ?int
    {
        if (! $loketId) {
            return null;
        }

        $fk = DB::selectOne("
            SELECT REFERENCED_TABLE_NAME
            FROM information_schema.KEY_COLUMN_USAGE
            WHERE TABLE_SCHEMA = DATABASE()
              AND TABLE_NAME = 'layanan'
              AND COLUMN_NAME = 'loket_id'
              AND REFERENCED_TABLE_NAME IS NOT NULL
            LIMIT 1
        ");

        if ($fk && !empty($fk->REFERENCED_TABLE_NAME)) {
            $adaDiTabelRef = DB::table($fk->REFERENCED_TABLE_NAME)
                ->where('id', $loketId)
                ->exists();

            return $adaDiTabelRef ? $loketId : null;
        }

        return $loketId;
    }
}