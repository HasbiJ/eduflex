<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\SubjectPostController;
use App\Http\Controllers\TeacherProfileController;
use App\Http\Controllers\LearningVideoController;
use App\Http\Controllers\AssignmentController;

// Halaman utama
Route::get('/', function () {
    return redirect()->route('login');
});

// Authentication
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register']);
});

// Route khusus Guru yang sudah login
Route::middleware(['auth', 'guru'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Logout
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
