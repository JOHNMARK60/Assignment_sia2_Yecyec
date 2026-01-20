<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Middleware\CheckRole;

Route::get('/', function () {
    return view('welcome');
});

/* LOGIN ROUTES */
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/* USER DASHBOARD */
Route::get('/dashboard', function () {
    return "Welcome! You are logged in.";
})->middleware('auth');

/* ADMIN DASHBOARD */
Route::get('/admin-dashboard', function () {
    return "WELCOME ADMIN!.";
})->middleware(CheckRole::class . ':admin');
