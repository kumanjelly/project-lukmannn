<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\AdminProjectController;

// HALAMAN LOGIN
Route::get('/login', function () {
    return view('login');
})->name('login');

// PROSES LOGIN
Route::post('/login', [LoginController::class, 'login']);

// DASHBOARD ADMIN
Route::get('/admin', function () {
    return view('admin.home');
})->name('admin.home');

// KELOLA USER
Route::get('/admin/users', function () {
    return view('admin.users.index');
})->name('admin.users.index');

// KELOLA PROJECT
Route::get('/admin/projects', [AdminProjectController::class, 'index'])
    ->name('admin.project.index');

// LOGOUT
Route::post('/logout', function (Request $request) {
    Auth::logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('login');
})->name('logout');