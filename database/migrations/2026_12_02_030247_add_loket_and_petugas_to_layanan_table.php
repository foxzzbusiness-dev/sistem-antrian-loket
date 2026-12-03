<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('lokets')) {
            Schema::create('lokets', function (Blueprint $table) {
                $table->id();
                $table->string('nama', 50)->unique();
                $table->string('status', 20)->default('aktif');
                $table->timestamps();
            });
        }

        Schema::table('layanan', function (Blueprint $table) {
            if (! Schema::hasColumn('layanan', 'loket_id')) {
                $table->foreignId('loket_id')
                    ->nullable()
                    ->after('kode')
                    ->constrained('lokets')
                    ->nullOnDelete();
            }

            if (! Schema::hasColumn('layanan', 'petugas_id')) {
                $table->foreignId('petugas_id')
                    ->nullable()
                    ->after('loket_id')
                    ->constrained('users')
                    ->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('layanan', function (Blueprint $table) {
            if (Schema::hasColumn('layanan', 'petugas_id')) {
                $table->dropConstrainedForeignId('petugas_id');
            }
            if (Schema::hasColumn('layanan', 'loket_id')) {
                $table->dropConstrainedForeignId('loket_id');
            }
        });
    }
};