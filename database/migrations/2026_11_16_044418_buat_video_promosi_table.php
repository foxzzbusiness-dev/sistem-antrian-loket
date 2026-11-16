<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('video_promosi', function (Blueprint $t) {
            $t->id();
            $t->string('judul');
            $t->string('berkas');                          // path di disk public
            $t->unsignedBigInteger('ukuran')->default(0);  // byte
            $t->boolean('aktif')->default(true);
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('video_promosi');
    }
};