<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin Utama',
                'username' => 'admin',
                'kode' => null,
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'loket' => null,
                'shift_mulai' => '08:00',
                'shift_selesai' => '16:00',
                'aktif' => true,
            ]
        );
    }
}