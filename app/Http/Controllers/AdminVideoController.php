<?php

namespace App\Http\Controllers;

use App\Models\VideoPromosi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class AdminVideoController extends Controller
{
    public function index()
    {
        $daftar = VideoPromosi::query()
            ->orderBy('id')
            ->get();

        return view('admin.iklan', compact('daftar'));
    }

    public function simpan(Request $request)
    {
        $data = $request->validate([
            'judul' => ['required', 'string', 'max:100'],
            'video' => ['required', 'file', 'mimetypes:video/mp4,video/webm', 'max:307200'], // 300 MB
        ], [
            'judul.required'  => 'Judul wajib diisi.',
            'video.required'  => 'Pilih berkas video terlebih dahulu.',
            'video.mimetypes' => 'Format video harus MP4 atau WebM.',
            'video.max'       => 'Ukuran video maksimal 300 MB.',
            'video.uploaded'  => 'Video gagal diunggah. Cek batas upload_max_filesize di php.ini.',
        ]);

        $berkas = $request->file('video');
        $pathBerkas = $berkas ? $berkas->store('video-promosi', 'public') : false;

        if (! $pathBerkas) {
            return back()
                ->withInput()
                ->with('galat', 'Berkas video gagal disimpan ke penyimpanan.');
        }

        $payload = [
            'judul'  => $data['judul'],
            'ukuran' => (int) ($berkas?->getSize() ?? 0),
            'aktif'  => true,
        ];

        $model = new VideoPromosi();
        $tabel = $model->getTable();

        if (Schema::hasColumn($tabel, 'berkas')) {
            $payload['berkas'] = $pathBerkas;
        }

        if (Schema::hasColumn($tabel, 'path')) {
            $payload['path'] = $pathBerkas;
        }

        if (! isset($payload['berkas']) && ! isset($payload['path'])) {
            $payload['berkas'] = $pathBerkas;
            $payload['path'] = $pathBerkas;
        }

        VideoPromosi::create($payload);

        return back()->with('sukses', 'Video diunggah dan langsung tayang di layar.');
    }

    public function status(VideoPromosi $video)
    {
        $aktifBaru = ! (bool) $video->aktif;
        $video->update(['aktif' => $aktifBaru]);

        $judul = (string) ($video->judul ?? 'Video');

        return back()->with('sukses', "{$judul} ".($aktifBaru ? 'ditayangkan.' : 'dihentikan.'));
    }

    public function hapus(VideoPromosi $video)
    {
        $lokasiFile = (string) ($video->berkas ?? $video->path ?? '');
        if ($lokasiFile !== '') {
            Storage::disk('public')->delete($lokasiFile);
        }

        $judul = (string) ($video->judul ?? 'Video');
        $video->delete();

        return back()->with('sukses', "{$judul} dihapus.");
    }
}