<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun admin
        User::firstOrCreate(['email' => 'admin@eduflex.com'], [
            'name'     => 'Admin EduFlex',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        // Akun guru utama
        User::firstOrCreate(['email' => 'rina@eduflex.com'], [
            'name'     => 'Bu Rina Wijaya',
            'password' => Hash::make('password'),
            'role'     => 'guru',
        ]);

        // Akun non-guru, untuk menguji penolakan akses
        User::firstOrCreate(['email' => 'siswa@eduflex.com'], [
            'name'     => 'Budi Santoso',
            'password' => Hash::make('password'),
            'role'     => 'siswa',
        ]);
    }
}
