<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::post('/login', [App\Http\Controllers\AuthController::class, 'login']);
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [App\Http\Controllers\AuthController::class, 'logout']);
    Route::get('/me', [App\Http\Controllers\AuthController::class, 'me']);

    Route::apiResource('tasks', App\Http\Controllers\TaskController::class);
    Route::get('/task-statuses', [App\Http\Controllers\TaskController::class, 'statuses']);
    
    Route::apiResource('users', App\Http\Controllers\UserController::class);
    Route::patch('/users/{id}/toggle-availability', [App\Http\Controllers\UserController::class, 'toggleAvailability']);
});
