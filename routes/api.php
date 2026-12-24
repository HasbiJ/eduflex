<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\Guru\LearningVideoApiController;
use App\Http\Controllers\Api\Guru\MaterialApiController;
use App\Http\Controllers\Api\Guru\AssignmentApiController;

// LOGIN API
Route::post('/login', [AuthApiController::class, 'login']);

// ROUTE YANG MEMBUTUHKAN AUTENTIKASI
Route::middleware('auth:sanctum')->group(function () {

    // INFORMASI USER
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // LOGOUT API
    Route::post('/logout', [AuthApiController::class, 'logout']);

    // KHUSUS GURU
    Route::middleware('guru.api')->group(function () {

        // LEARNING VIDEO
Route::apiResource(
    'guru/learning-videos',
    LearningVideoApiController::class
)->names([
    'index' => 'api.guru.learning-videos.index',
    'store' => 'api.guru.learning-videos.store',
    'show' => 'api.guru.learning-videos.show',
    'update' => 'api.guru.learning-videos.update',
    'destroy' => 'api.guru.learning-videos.destroy',
]);
        // MATERI PEMBELAJARAN
        Route::get('/guru/materials', [
            MaterialApiController::class, 'index'
        ]);

        Route::post('/guru/materials', [
            MaterialApiController::class, 'store'
        ]);

        Route::put('/guru/materials/{id}', [
            MaterialApiController::class, 'update'
        ]);


        Route::delete('/guru/materials/{id}', [
            MaterialApiController::class, 'destroy'
        ]);

        // ASSIGNMENT / TUGAS
        Route::get('/guru/assignments', [
            AssignmentApiController::class, 'index'
        ]);

        Route::post('/guru/assignments', [
            AssignmentApiController::class, 'store'
        ]);

        Route::put('/guru/assignments/{id}', [
            AssignmentApiController::class, 'update'
        ]);
        
        Route::delete('/guru/assignments/{id}', [
            AssignmentApiController::class, 'destroy'
        ]);

    });

});
