<?php

namespace Database\Seeders;

use App\Models\Subject;
use App\Models\Assignment;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SiswaDemoSeeder extends Seeder
{
    public function run(): void
    {
        // Buat akun demo guru
        $guru = User::firstOrCreate(
            ['email' => 'guru@eduflex.test'],
            [
                'name' => 'Bu Rina',
                'password' => Hash::make('password'),
                'role' => 'guru'
            ]
        );

        // Buat akun demo siswa
        User::firstOrCreate(
            ['email' => 'siswa@eduflex.test'],
            [
                'name' => 'Mahendra Winata',
                'password' => Hash::make('password'),
                'role' => 'siswa'
            ]
        );

        // Ambil atau buat mata pelajaran
        $subject = Subject::first() ?? Subject::create([
            'user_id' => $guru->id,
            'name' => 'Matematika',
            'class_name' => 'XII-IPA 1',
            'description' => 'Mata pelajaran Matematika Wajib.',
        ]);

        // Buat tugas pertama menggunakan Assignment
        Assignment::firstOrCreate(
            [
                'subject_id' => $subject->id,
                'title' => 'Tugas 1: Aljabar Linear',
            ],
            [
                'user_id' => $guru->id,
                'description' => 'Kerjakan latihan soal nomor 1–10 dan unggah dalam format PDF.',
                'due_date' => now()->addDays(5),
            ]
        );

        // Buat tugas kedua menggunakan Assignment
        Assignment::firstOrCreate(
            [
                'subject_id' => $subject->id,
                'title' => 'Tugas 2: Rangkuman Materi Limit',
            ],
            [
                'user_id' => $guru->id,
                'description' => 'Buat rangkuman rumus limit fungsi aljabar.',
                'due_date' => now()->addDays(7),
            ]
        );
    }
}
