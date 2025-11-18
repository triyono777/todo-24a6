<?php

use App\Http\Controllers\Api\TodoController;

Route::get('/health', fn() => ['status' => 'ok']);
Route::apiResource('todos', TodoController::class);