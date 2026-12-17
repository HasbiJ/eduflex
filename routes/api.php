<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Guru\LearningVideoApiController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::middleware(['auth:sanctum', 'guru.api'])->group(function () {
    Route::apiResource(
        'guru/learning-videos',
        LearningVideoApiController::class
    );
});