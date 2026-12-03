<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Support\Facades\Storage;

class VideoPromosi extends Model
{
    protected $table = 'video_promosis';

    protected $fillable = [
        'judul',
        'path',
        'ukuran',
        'aktif',
    ];

    protected $casts = [
        'aktif'  => 'boolean',
        'ukuran' => 'integer',
    ];

    public function url(): string
    {
        $rawPath = (string) ($this->getAttribute('path') ?? $this->getAttribute('file') ?? '');

        if ($rawPath !== '') {
            if (
                str_starts_with($rawPath, 'http://') ||
                str_starts_with($rawPath, 'https://') ||
                str_starts_with($rawPath, '/')
            ) {
                return $rawPath;
            }

            $cleanPath = preg_replace('#^public/#', '', ltrim($rawPath, '/')) ?? ltrim($rawPath, '/');

            /** @var FilesystemAdapter $disk */
            $disk = Storage::disk('public');

            return (string) $disk->url($cleanPath);
        }

        return (string) ($this->getAttribute('url') ?? '');
    }
}