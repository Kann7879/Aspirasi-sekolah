<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // ADMIN
        User::create([
            'name' => 'Admin Sekolah',
            'email' => 'admin@sekolah.test',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        // SISWA
        User::create([
            'name' => 'Siswa Test',
            'email' => 'siswa@sekolah.test',
            'password' => Hash::make('siswa123'),
            'role' => 'siswa',
        ]);
    }
}
