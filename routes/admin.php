<?php

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\ContentController;
use App\Http\Controllers\Admin\CurriculumController;
use App\Http\Controllers\Admin\ManagementController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AdminAuthController::class, 'login'])->middleware('throttle:5,1');
Route::post('/logout', [AdminAuthController::class, 'logout']);

Route::middleware('role:admin')->group(function () {
    Route::get('/me', [AdminAuthController::class, 'me']);
    Route::get('/stats', [ManagementController::class, 'stats']);

    // Curriculum
    Route::get('/curriculum', [CurriculumController::class, 'index']);
    Route::post('/curriculum/{type}', [CurriculumController::class, 'store']);
    Route::put('/curriculum/{type}/{id}', [CurriculumController::class, 'update']);

    // Questions & Versions
    Route::get('/questions', [ContentController::class, 'index']);
    Route::get('/questions/{id}', [ContentController::class, 'show']);
    Route::post('/questions', [ContentController::class, 'store']);
    Route::put('/versions/{id}', [ContentController::class, 'updateVersion']);
    Route::post('/questions/{id}/versions', [ContentController::class, 'createVersion']);
    Route::post('/versions/{id}/publish', [ContentController::class, 'publishVersion']);
    Route::put('/questions/{id}/active', [ContentController::class, 'toggleActive']);

    // Rules, Evaluations, Schools, Users, Logs
    Route::get('/rules', [ManagementController::class, 'rules']);
    Route::put('/blueprints/{subject}', [ManagementController::class, 'updateBlueprint']);
    Route::put('/mark-schemes/{subject}', [ManagementController::class, 'updateMarkScheme']);
    Route::put('/settings', [ManagementController::class, 'updateSettings']);

    Route::get('/evaluations', [ManagementController::class, 'evaluations']);
    Route::post('/answers/{id}/regrade', [ManagementController::class, 'regradeAnswer']);

    Route::get('/schools', [ManagementController::class, 'schools']);
    Route::post('/schools/{id}/merge', [ManagementController::class, 'mergeSchool']);
    Route::put('/exam-systems/{id}/verify', [ManagementController::class, 'verifyExamSystem']);

    Route::get('/users', [ManagementController::class, 'users']);
    Route::put('/users/{id}', [ManagementController::class, 'updateUser']);

    Route::get('/logs', [ManagementController::class, 'logs']);
});
