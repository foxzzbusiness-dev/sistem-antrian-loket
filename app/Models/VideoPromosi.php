<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VideoPromosi extends Model
{
    protected $table = 'video_promosi';
    protected $guarded = [];
    protected $casts = ['aktif' => 'boolean'];

    public function url(): string
    {
        return '/storage/'.$this->berkas;
    }
}