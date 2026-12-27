<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\SubjectPostController;
use App\Http\Controllers\TeacherProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LearningVideoController;

// ===== Route khusus ADMIN =====
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('users', \App\Http\Controllers\Admin\UserController::class)->except('show');
    Route::resource('classes', \App\Http\Controllers\Admin\SchoolClassController::class)->except('show');
    Route::resource('schedules', \App\Http\Controllers\Admin\ScheduleController::class)->except('show');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

// ===== Route khusus SISWA =====
Route::middleware('auth')->prefix('siswa')->name('siswa.')->group(function () {
    Route::get('/jadwal', function () {
        $user = auth()->user();
        abort_unless($user->role === 'siswa', 403);

        $schedules = \App\Models\Schedule::with('teacher')
            ->where('school_class_id', $user->school_class_id)
            ->orderByRaw("CASE hari WHEN 'Senin' THEN 1 WHEN 'Selasa' THEN 2 WHEN 'Rabu' THEN 3 WHEN 'Kamis' THEN 4 WHEN 'Jumat' THEN 5 ELSE 6 END")
            ->orderBy('jam_mulai')
            ->get();

        return view('siswa.jadwal', compact('user', 'schedules'));
    })->name('jadwal');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

// Halaman awal diarahkan ke login
Route::get('/', fn () => redirect()->route('login'));

// ===== Route untuk tamu (belum login) =====
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,1');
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