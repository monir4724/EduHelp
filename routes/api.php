<?php

use App\Http\Controllers\Student\AttemptController;
use App\Http\Controllers\Student\AuthController;
use App\Http\Controllers\Student\DashboardController;
use App\Http\Controllers\Student\MistakePlanController;
use App\Http\Controllers\Student\ProfileSyllabusController;
use App\Http\Controllers\Student\ResultController;
use Illuminate\Support\Facades\Route;

Route::middleware('web')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::middleware('role:student')->group(function () {
        Route::delete('/account', [AuthController::class, 'deleteAccount']);

        // Profile, Schools, Curriculum, Exams, Chapters
        Route::get('/profile', [ProfileSyllabusController::class, 'getProfile']);
        Route::put('/profile', [ProfileSyllabusController::class, 'updateProfile']);
        Route::get('/schools', [ProfileSyllabusController::class, 'searchSchools']);
        Route::post('/schools', [ProfileSyllabusController::class, 'storeSchool']);
        Route::get('/curriculum', [ProfileSyllabusController::class, 'getCurriculum']);
        Route::get('/exams', [ProfileSyllabusController::class, 'getExams']);
        Route::post('/exams', [ProfileSyllabusController::class, 'storeExams']);
        Route::put('/exams/{id}', [ProfileSyllabusController::class, 'updateExam']);
        Route::put('/exams/{id}/chapters', [ProfileSyllabusController::class, 'updateExamChapters']);
        Route::get('/chapters/{id}', [ProfileSyllabusController::class, 'getChapter']);
        Route::put('/chapters/{id}/progress', [ProfileSyllabusController::class, 'updateChapterProgress']);

        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index']);

        // Attempts & Answers
        Route::post('/attempts', [AttemptController::class, 'store']);
        Route::get('/attempts/{id}', [AttemptController::class, 'show']);
        Route::post('/attempts/{id}/sections/{section}/start', [AttemptController::class, 'startSection']);
        Route::put('/attempts/{id}/answers/{part}', [AttemptController::class, 'saveAnswer']);
        Route::post('/answers/{id}/images', [AttemptController::class, 'uploadImage']);
        Route::delete('/images/{id}', [AttemptController::class, 'deleteImage']);
        Route::post('/attempts/{id}/sections/{section}/submit', [AttemptController::class, 'submitSection']);
        Route::post('/attempts/{id}/submit', [AttemptController::class, 'submitAttempt']);

        // Results, Closures, Appeals
        Route::get('/attempts/{id}/result', [ResultController::class, 'show']);
        Route::post('/questions/{id}/close', [ResultController::class, 'closeQuestion']);
        Route::post('/answers/{id}/appeal', [ResultController::class, 'appealAnswer']);

        // Mistakes, Plan, Notifications
        Route::get('/mistakes', [MistakePlanController::class, 'mistakes']);
        Route::get('/plan', [MistakePlanController::class, 'plan']);
        Route::put('/plan/{id}', [MistakePlanController::class, 'updatePlan']);
        Route::get('/notifications', [MistakePlanController::class, 'notifications']);
        Route::put('/notifications/{id}/read', [MistakePlanController::class, 'markNotificationRead']);
    });
});
