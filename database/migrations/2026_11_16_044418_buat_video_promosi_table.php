<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('video_promosis', function (Blueprint $table) {
            $table->id();
            $table->string('judul', 100);
            $table->string('berkas')->nullable();
            $table->string('path')->nullable();
            $table->unsignedBigInteger('ukuran')->default(0);
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('video_promosis');
    }
};