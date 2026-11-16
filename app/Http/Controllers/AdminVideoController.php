<?php

namespace App\Http\Controllers;

use App\Models\VideoPromosi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminVideoController extends Controller
{
    public function index()
    {
        return view('admin.iklan', ['daftar' => VideoPromosi::orderBy('id')->get()]);
    }

    public function simpan(Request $request)
    {
        $data = $request->validate([
            'judul' => 'required|string|max:100',
            'video' => 'required|file|mimetypes:video/mp4,video/webm|max:307200', // 300 MB
        ], [
            'judul.required' => 'Judul wajib diisi.',
            'video.required' => 'Pilih berkas video terlebih dahulu.',
            'video.mimetypes' => 'Format video harus MP4 atau WebM.',
            'video.max' => 'Ukuran video maksimal 300 MB.',
            'video.uploaded' => 'Video gagal diunggah. Cek batas upload_max_filesize di php.ini.',
        ]);

        $berkas = $request->file('video');
        $ukuran = $berkas->getSize();

        VideoPromosi::create([
            'judul' => $data['judul'],
            'berkas' => $berkas->store('video-promosi', 'public'),
            'ukuran' => $ukuran,
        ]);

        return back()->with('sukses', 'Video diunggah dan langsung tayang di layar.');
    }

    public function status(VideoPromosi $video)
    {
        $video->update(['aktif' => ! $video->aktif]);

        return back()->with('sukses', "{$video->judul} ".($video->aktif ? 'ditayangkan.' : 'dihentikan.'));
    }

    public function hapus(VideoPromosi $video)
    {
        Storage::disk('public')->delete($video->berkas);
        $video->delete();

        return back()->with('sukses', "{$video->judul} dihapus.");
    }
}