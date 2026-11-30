=<?php

use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Route;

// LOGIN API
Route::post('/login', [LoginController::class, 'loginApi']);

// REGISTER API
Route::post('/register', [LoginController::class, 'register']);

// ROUTE YANG MEMERLUKAN TOKEN SANCTUM
Route::middleware('auth:sanctum')->group(function () {

    // MENGAMBIL DATA USER UNTUK DATATABLE
    Route::get('/list-users', [UserController::class, 'getData'])
        ->name('list-users');

    // CRUD USER
    Route::apiResource('users', UserController::class);

    // LOGOUT API
    Route::post('/logout', [LoginController::class, 'logoutApi']);

});