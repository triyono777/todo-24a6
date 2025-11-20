<?php
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\TodoController;

Route::get('/health', fn() => ['status' => 'ok']);// Auth (tidak butuh token)
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Route terproteksi (butuh token)
Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('todos', TodoController::class);
    Route::post('/logout', [AuthController::class, 'logout']);
});