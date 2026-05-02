<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\TaskController;
use App\Http\Controllers\Api\UserController;
use App\Http\Middleware\CheckAdminMiddleware;
use Illuminate\Support\Facades\Route;

Route::controller(AuthController::class)->group(function () {
    Route::post('/login', 'userLogin');
    Route::post('/logout', 'userLogout')->middleware('auth:sanctum');
});


Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('task', TaskController::class)->middleware(CheckAdminMiddleware::class);
    Route::apiResource('user', UserController::class)->middleware(CheckAdminMiddleware::class);
});