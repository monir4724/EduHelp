<?php

use App\Http\Controllers\Jobs\SchedulerController;
use Illuminate\Support\Facades\Route;

Route::post('/autosubmit', [SchedulerController::class, 'autosubmit']);
Route::post('/grade', [SchedulerController::class, 'grade']);
Route::post('/remind', [SchedulerController::class, 'remind']);
