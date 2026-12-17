<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\SubjectPostController;
use App\Http\Controllers\TeacherProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LearningVideoController;

// Halaman awal diarahkan ke login
Route::get('/', fn () => redirect()->route('login'));

// ===== Route untuk tamu (belum login) =====
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// ===== Route khusus GURU (harus login + role guru) =====
Route::middleware(['auth', 'guru'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::resource('learning-videos', LearningVideoController::class);

    // ==================================================
    // AREA KERJA ANGGOTA 1 : SUBJECTS
    // ==================================================
    Route::resource('subjects', SubjectController::class);
    Route::resource('posts', SubjectPostController::class)->only(['store', 'update', 'destroy']);

    // ==================================================
    // AREA KERJA : PROFIL GURU
    // ==================================================
    Route::resource('profile', TeacherProfileController::class);

    // ==================================================
    // Anggota 2: Route::resource('learning-videos', LearningVideoController::class);
    // Anggota 3: Route::resource('attendance', AttendanceController::class);
    // Route::get('/schedule', [ScheduleController::class, 'index']);
});

// ===== Route Logout untuk semua user yang sudah login =====
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

// ===== Route khusus SISWA (harus login + role siswa) =====
Route::middleware(['auth', 'siswa'])
    ->prefix('siswa')
    ->name('siswa.')
    ->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\Siswa\StudentDashboardController::class, 'index'])->name('dashboard');
        Route::get('/subjects', [\App\Http\Controllers\Siswa\StudentSubjectController::class, 'index'])->name('subjects.index');
        Route::get('/subjects/{subject}', [\App\Http\Controllers\Siswa\StudentSubjectController::class, 'show'])->name('subjects.show');

        // 1. CRUD LENGKAP PROFIL SISWA
        Route::resource('profile', \App\Http\Controllers\Siswa\StudentProfileController::class);

        // 2. CRUD LENGKAP PENGUMPULAN TUGAS SISWA
        Route::resource('submissions', \App\Http\Controllers\Siswa\StudentTaskController::class);

        // 3. CRUD LENGKAP VIDEO & KOMENTAR SISWA
        Route::get('/learning-videos', [\App\Http\Controllers\Siswa\VideoCommentController::class, 'index'])->name('videos.index');
        Route::get('/learning-videos/{learningVideo}', [\App\Http\Controllers\Siswa\VideoCommentController::class, 'show'])->name('videos.show');
        Route::resource('video-comments', \App\Http\Controllers\Siswa\VideoCommentController::class)->only(['store', 'edit', 'update', 'destroy']);
    });