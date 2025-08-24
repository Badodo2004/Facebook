<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('ai');
});

use App\Http\Controllers\LoginController;

Route::get('/login', [LoginController::class, 'showLoginForm']);
Route::post('/login', [LoginController::class, 'login'])->name('login.submit');

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.submit');