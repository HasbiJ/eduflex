<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\Guru\LearningVideoApiController;
use App\Http\Controllers\Api\Guru\MaterialApiController;
use App\Http\Controllers\Api\Guru\AssignmentApiController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::middleware(['auth:sanctum', 'guru.api'])->group(function () {

    // LEARNING VIDEO (sudah ada)
    Route::apiResource(
        'guru/learning-videos',
        LearningVideoApiController::class
    );

    // MATERI PEMBELAJARAN
    Route::get('/guru/materials', [
        MaterialApiController::class, 'index'
    ]);

    Route::post('/guru/materials', [
        MaterialApiController::class, 'store'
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

    Route::delete('/guru/assignments/{id}', [
        AssignmentApiController::class, 'destroy'
    ]);

});