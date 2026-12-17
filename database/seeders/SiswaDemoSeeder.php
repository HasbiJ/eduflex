<?php

namespace Database\Seeders;

use App\Models\Subject;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SiswaDemoSeeder extends Seeder
{
    public function run(): void
    {
        // Buat akun demo guru & siswa jika belum ada
        $guru = User::firstOrCreate(
            ['email' => 'guru@eduflex.test'],
            ['name' => 'Bu Rina', 'password' => Hash::make('password'), 'role' => 'guru']
        );

        User::firstOrCreate(
            ['email' => 'siswa@eduflex.test'],
            ['name' => 'Mahendra Winata', 'password' => Hash::make('password'), 'role' => 'siswa']
        );

        // Buat 1 mata pelajaran contoh jika tabel subjects masih kosong
        $subject = Subject::first() ?? Subject::create([
            'user_id'     => $guru->id,
            'name'        => 'Matematika',
            'class_name'  => 'XII-IPA 1',
            'description' => 'Mata pelajaran Matematika Wajib.',
        ]);

        // Buat 2 contoh tugas untuk mata pelajaran tersebut
        Task::firstOrCreate(
            ['title' => 'Tugas 1: Aljabar Linear'],
            [
                'subject_id'  => $subject->id,
                'description' => 'Kerjakan latihan soal nomor 1–10 dan unggah dalam format PDF.',
                'deadline'    => now()->addDays(5),
            ]
        );

        Task::firstOrCreate(
            ['title' => 'Tugas 2: Rangkuman Materi Limit'],
            [
                'subject_id'  => $subject->id,
                'description' => 'Buat rangkuman rumus limit fungsi aljabar.',
                'deadline'    => now()->addDays(7),
            ]
        );
    }
}