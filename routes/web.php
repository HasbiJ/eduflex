<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\SubjectPostController;
use App\Http\Controllers\TeacherProfileController;
use App\Http\Controllers\LearningVideoController;
use App\Http\Controllers\AssignmentController;

// =====================================
// HALAMAN AWAL
// =====================================

Route::get('/', function () {
    return redirect()->route('login');
});

// =====================================
// AUTHENTICATION
// =====================================

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->middleware('throttle:5,1');
});


// =====================================
// ROUTE KHUSUS ADMIN
// =====================================

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::resource(
            'users',
            \App\Http\Controllers\Admin\UserController::class
        )->except('show');

        Route::resource(
            'classes',
            \App\Http\Controllers\Admin\SchoolClassController::class
        )->except('show');

        Route::resource(
            'schedules',
            \App\Http\Controllers\Admin\ScheduleController::class
        )->except('show');

        Route::post('/logout', [AuthController::class, 'logout'])
            ->name('logout');
    });


// =====================================
// ROUTE KHUSUS SISWA
// =====================================

Route::middleware('auth')
    ->prefix('siswa')
    ->name('siswa.')
    ->group(function () {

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

        Route::post('/logout', [AuthController::class, 'logout'])
            ->name('logout');
    });


// =====================================
// ROUTE KHUSUS GURU
// =====================================

Route::middleware(['auth', 'guru'])->group(function () {

    // DASHBOARD
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // LOGOUT
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');


    // =====================================
    // LEARNING VIDEOS
    // =====================================

    Route::resource('learning-videos', LearningVideoController::class);


    // =====================================
    // COURSES / SUBJECTS
    // =====================================

    Route::get('/courses', [SubjectController::class, 'courses'])
        ->name('courses.index');

    Route::resource('subjects', SubjectController::class);


    // =====================================
    // MATERIALS
    // =====================================

    Route::get('/courses/{id}/materials', [SubjectController::class, 'materials'])
        ->name('courses.materials.index');

    Route::get('/courses/{id}/materials/create', [SubjectPostController::class, 'create'])
        ->name('courses.materials.create');

    Route::get('/posts/{id}/edit', [SubjectPostController::class, 'edit'])
        ->name('posts.edit');

    Route::post('/posts', [SubjectPostController::class, 'store'])
        ->name('posts.store');

    Route::put('/posts/{id}', [SubjectPostController::class, 'update'])
        ->name('posts.update');

    Route::delete('/posts/{id}', [SubjectPostController::class, 'destroy'])
        ->name('posts.destroy');


    // =====================================
    // ASSIGNMENTS
    // =====================================

    Route::get('/courses/{id}/assignments', [AssignmentController::class, 'index'])
        ->name('courses.assignments.index');

    Route::get('/courses/{id}/assignments/create', [AssignmentController::class, 'create'])
        ->name('courses.assignments.create');

    Route::post('/assignments', [AssignmentController::class, 'store'])
        ->name('assignments.store');

    Route::get('/assignments/{id}/edit', [AssignmentController::class, 'edit'])
        ->name('assignments.edit');

    Route::put('/assignments/{id}', [AssignmentController::class, 'update'])
        ->name('assignments.update');

    Route::delete('/assignments/{id}', [AssignmentController::class, 'destroy'])
        ->name('assignments.destroy');


    // =====================================
    // LEARNING VIDEOS PER COURSE
    // =====================================

    Route::get('/courses/{id}/learning-videos', [SubjectController::class, 'learningVideos'])
        ->name('courses.learning-videos.index');


    // =====================================
    // PROFILE
    // =====================================

    Route::resource('profile', TeacherProfileController::class);


});

// =====================================
// ROUTE TAMBAHAN KHUSUS SISWA
// =====================================

Route::middleware(['auth', 'siswa'])
    ->prefix('siswa')
    ->name('siswa.')
    ->group(function () {

        // Dashboard Siswa
        Route::get('/dashboard', [
            \App\Http\Controllers\Siswa\StudentDashboardController::class,
            'index'
        ])->name('dashboard');

        // Mata Pelajaran
        Route::get('/subjects', [
            \App\Http\Controllers\Siswa\StudentSubjectController::class,
            'index'
        ])->name('subjects.index');

        Route::get('/subjects/{subject}', [
            \App\Http\Controllers\Siswa\StudentSubjectController::class,
            'show'
        ])->name('subjects.show');

        // CRUD Profil Siswa
        Route::resource(
            'profile',
            \App\Http\Controllers\Siswa\StudentProfileController::class
        );

        // CRUD Pengumpulan Tugas
        Route::resource(
            'submissions',
            \App\Http\Controllers\Siswa\StudentTaskController::class
        );

        // Learning Videos Siswa
        Route::get('/learning-videos', [
            \App\Http\Controllers\Siswa\VideoCommentController::class,
            'index'
        ])->name('videos.index');

        Route::get('/learning-videos/{learningVideo}', [
            \App\Http\Controllers\Siswa\VideoCommentController::class,
            'show'
        ])->name('videos.show');

        // CRUD Komentar Video
        Route::resource(
            'video-comments',
            \App\Http\Controllers\Siswa\VideoCommentController::class
        )->only([
            'store',
            'edit',
            'update',
            'destroy'
        ]);
    });
