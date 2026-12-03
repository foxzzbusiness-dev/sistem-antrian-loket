<?php

namespace App\Http\Controllers;

use App\Models\Antrean;
use App\Models\Loket;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class PetugasController extends Controller
{
    private function hariIni()
    {
        return Antrean::whereDate('diterbitkan_at', today());
    }

    private function aktifDi(?string $loket): ?Antrean
    {
        return $loket
            ? Antrean::with('layanan')->where('status', 'dilayani')->where('loket', $loket)->first()
            : null;
    }

    // =========================================================================
    // BAGIAN PORTAL PETUGAS LOKET
    // =========================================================================

    public function portal(Request $request)
    {
        $petugas = $request->user();

        // Sinyal "portal sedang dibuka" untuk pemantauan admin
        User::whereKey($petugas->id)->update(['terakhir_aktif_at' => now()]);

        return view('petugas.portal', [
            'petugas' => $petugas,
            'aktif' => $this->aktifDi($petugas->loket),
            'menunggu' => $this->hariIni()->with('layanan')->where('status', 'menunggu')
                ->orderBy('diterbitkan_at')->orderBy('id')->get(),
        ]);
    }

    public function panggil(Request $request)
    {
        $petugas = $request->user();

        if (! $petugas->loket) {
            return back()->with('galat', 'Akun Anda belum ditempatkan di loket.');
        }
        $lk = Loket::where('nama', $petugas->loket)->first();
        if ($lk && $lk->status !== 'aktif') {
            return back()->with('galat', "{$petugas->loket} sedang {$lk->status}. Hubungi admin untuk mengaktifkannya.");
        }

        $hasil = DB::transaction(function () use ($petugas) {
            if ($this->aktifDi($petugas->loket)) {
                return 'aktif';
            }

            $next = $this->hariIni()->where('status', 'menunggu')
                ->orderBy('diterbitkan_at')->orderBy('id')->lockForUpdate()->first();

            if (! $next) {
                return 'kosong';
            }

            $next->update([
                'status' => 'dilayani',
                'loket' => $petugas->loket,
                'dimulai_at' => now(),
                'dipanggil_at' => now(),
            ]);

            return $next;
        });

        return match (true) {
            $hasil === 'aktif' => back()->with('galat', 'Selesaikan layanan yang sedang berjalan dulu.'),
            $hasil === 'kosong' => back()->with('galat', 'Tidak ada antrean yang menunggu.'),
            default => back()->with('sukses', "Memanggil {$hasil->nomor} ke {$petugas->loket}."),
        };
    }

    public function ulang(Request $request)
    {
        $aktif = $this->aktifDi($request->user()->loket);

        if (! $aktif) {
            return back()->with('galat', 'Belum ada antrean yang sedang dilayani.');
        }

        $aktif->update(['dipanggil_at' => now()]);

        return back()->with('sukses', "Memanggil ulang {$aktif->nomor} ke {$aktif->loket}.");
    }

    public function selesai(Request $request)
    {
        $aktif = $this->aktifDi($request->user()->loket);

        if (! $aktif) {
            return back()->with('galat', 'Belum ada antrean yang sedang dilayani.');
        }

        $aktif->update(['status' => 'selesai', 'selesai_at' => now()]);

        return back()->with('sukses', "Layanan {$aktif->nomor} diselesaikan.");
    }

    /** Batalkan antrean menunggu, atau antrean yang sedang dilayani di loket sendiri. */
    public function batal(Request $request, Antrean $antrean)
    {
        $sah = $antrean->status === 'menunggu'
            || ($antrean->status === 'dilayani' && $antrean->loket === $request->user()->loket);

        if (! $sah) {
            return back()->with('galat', 'Antrean ini tidak bisa dibatalkan.');
        }

        $antrean->update(['status' => 'batal', 'selesai_at' => now()]);

        return back()->with('sukses', "Antrean {$antrean->nomor} dibatalkan.");
    }

    // =========================================================================
    // BAGIAN ADMIN: KELOLA AKUN PETUGAS (/admin/petugas)
    // =========================================================================

    public function index(Request $request)
    {
        $cari = trim((string) $request->query('q', ''));

        $query = User::where('role', 'petugas');

        if ($cari !== '') {
            $query->where(function ($q) use ($cari) {
                $q->where('name', 'like', "%{$cari}%")
                  ->orWhere('email', 'like', "%{$cari}%")
                  ->orWhere('loket', 'like', "%{$cari}%");

                if (Schema::hasColumn('users', 'username')) {
                    $q->orWhere('username', 'like', "%{$cari}%");
                }
                if (Schema::hasColumn('users', 'kode')) {
                    $q->orWhere('kode', 'like', "%{$cari}%");
                }
            });
        }

        $daftar = $query->orderBy('name')->get();
        $daftarLoket = Loket::orderBy('nama')->get();

        return view('admin.petugas', compact('daftar', 'daftarLoket', 'cari'));
    }

    public function simpan(Request $request)
    {
        $data = $request->validate([
            'kode'              => ['nullable', 'string', 'max:20'],
            'name'              => ['required', 'string', 'max:120'],
            'email'             => ['required', 'email', 'max:150', 'unique:users,email'],
            'username'          => ['nullable', 'string', 'max:60'],
            'password'          => ['required', 'string', 'min:4'],
            'loket'             => ['nullable', 'string', 'max:50'],
            'jam_mulai_shift'   => ['required', 'string'],
            'jam_selesai_shift' => ['required', 'string'],
        ]);

        $kodeUpper = !empty($data['kode']) ? strtoupper(trim($data['kode'])) : null;

        $payload = [
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => $data['password'],
            'role'     => 'petugas',
            'loket'    => $data['loket'] ?? null,
        ];

        if (Schema::hasColumn('users', 'kode')) {
            $payload['kode'] = $kodeUpper;
        }
        if (Schema::hasColumn('users', 'username')) {
            $payload['username'] = $data['username'] ?? null;
        }
        if (Schema::hasColumn('users', 'jam_mulai_shift')) {
            $payload['jam_mulai_shift'] = $data['jam_mulai_shift'];
        }
        if (Schema::hasColumn('users', 'jam_selesai_shift')) {
            $payload['jam_selesai_shift'] = $data['jam_selesai_shift'];
        }
        if (Schema::hasColumn('users', 'aktif')) {
            $payload['aktif'] = true;
        }

        User::create($payload);

        return redirect()->route('admin.petugas')->with('sukses', "Petugas {$data['name']} berhasil ditambahkan.");
    }

    public function ubah(Request $request, User $petugas)
    {
        $data = $request->validate([
            'kode'              => ['nullable', 'string', 'max:20'],
            'name'              => ['required', 'string', 'max:120'],
            'email'             => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($petugas->id)],
            'username'          => ['nullable', 'string', 'max:60'],
            'password'          => ['nullable', 'string', 'min:4'],
            'loket'             => ['nullable', 'string', 'max:50'],
            'aktif'             => ['nullable', 'in:0,1'],
            'jam_mulai_shift'   => ['required', 'string'],
            'jam_selesai_shift' => ['required', 'string'],
        ]);

        $kodeUpper = !empty($data['kode']) ? strtoupper(trim($data['kode'])) : null;

        $payload = [
            'name'  => $data['name'],
            'email' => $data['email'],
            'role'  => 'petugas',
            'loket' => $data['loket'] ?? null,
        ];

        if (!empty($data['password'])) {
            $payload['password'] = $data['password'];
        }
        if (Schema::hasColumn('users', 'kode')) {
            $payload['kode'] = $kodeUpper;
        }
        if (Schema::hasColumn('users', 'username')) {
            $payload['username'] = $data['username'] ?? null;
        }
        if (Schema::hasColumn('users', 'jam_mulai_shift')) {
            $payload['jam_mulai_shift'] = $data['jam_mulai_shift'];
        }
        if (Schema::hasColumn('users', 'jam_selesai_shift')) {
            $payload['jam_selesai_shift'] = $data['jam_selesai_shift'];
        }
        if (Schema::hasColumn('users', 'aktif')) {
            $payload['aktif'] = ($data['aktif'] ?? '1') === '1';
        }

        $petugas->update($payload);

        return redirect()->route('admin.petugas')->with('sukses', "Data petugas {$data['name']} diperbarui.");
    }

    public function hapus(User $petugas)
    {
        $nama = $petugas->name;
        $petugas->delete();

        return redirect()->route('admin.petugas')->with('sukses', "Petugas {$nama} dihapus.");
    }
}