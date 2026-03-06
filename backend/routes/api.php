<?php

use App\Http\Controllers\Api\CourseController;
use App\Http\Controllers\Api\LessonController;
use App\Http\Controllers\Api\ProgressController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/courses', [CourseController::class, 'index']);
    Route::post('/courses', [CourseController::class, 'store']);

    Route::get('/courses/{course}/lessons', [LessonController::class, 'index']);
    Route::post('/lessons/{lesson}/complete', [ProgressController::class, 'markAsCompleted']);
});
