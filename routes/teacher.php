<?php

use App\Http\Controllers\Teacher\TeacherController;
use Illuminate\Support\Facades\Route;

Route::middleware('role:teacher')->group(function () {
    Route::get('/evaluations', [TeacherController::class, 'evaluations']);
    Route::post('/answers/{id}/override', [TeacherController::class, 'overrideAnswer']);
    Route::get('/appeals', [TeacherController::class, 'appeals']);
    Route::put('/appeals/{id}', [TeacherController::class, 'resolveAppeal']);
});
