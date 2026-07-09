<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Akun Admin default
        User::firstOrCreate(
            ['email' => 'admin@poliban.ac.id'],
            [
                'name'     => 'Administrator',
                'password' => bcrypt('password123'),
                'role'     => 'admin',
            ]
        );

        // Akun Petugas contoh
        User::firstOrCreate(
            ['email' => 'petugas@poliban.ac.id'],
            [
                'name'     => 'Petugas Akademik',
                'password' => bcrypt('password123'),
                'role'     => 'petugas',
            ]
        );

        // Akun Mobile User contoh (untuk demo login Flutter)
        User::firstOrCreate(
            ['email' => 'mahasiswa@poliban.ac.id'],
            [
                'name'     => 'Pengguna Mobile',
                'password' => bcrypt('password123'),
                'role'     => 'mobile_user',
            ]
        );
    }
}
