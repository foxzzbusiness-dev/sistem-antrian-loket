<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Layanan extends Model
{
    protected $table = 'layanan';

    protected $fillable = [
        'kode',
        'nama',
        'deskripsi',
        'ikon',
        'loket',
        'loket_id',
        'petugas_id',
        'rata_rata_menit',
    ];

    public function antrean(): HasMany
    {
        return $this->hasMany(Antrean::class, 'layanan_id');
    }

    public function loketRelasi(): BelongsTo
    {
        return $this->belongsTo(Loket::class, 'loket_id');
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }
}