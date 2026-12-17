<?php

use App\Http\Controllers\Api\SettingController;
use App\Http\Controllers\Api\WorkDayController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PayrollController;

Route::get('/work-days', [WorkDayController::class, 'month']);
Route::put('/work-days/{date}', [WorkDayController::class, 'upsert']);

Route::get('/settings', [SettingController::class, 'show']);
Route::put('/settings', [SettingController::class, 'update']);

Route::get('/payroll/{year}/{month}', [PayrollController::class, 'show']);
Route::put('/payroll/{year}/{month}', [PayrollController::class, 'update']);