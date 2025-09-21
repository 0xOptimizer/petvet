<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ViewController;
use App\Http\Controllers\SessionController;
use App\Http\Controllers\User\ConsultationController;

Route::get('/', [ViewController::class, 'login'])->name('login');

// Auth endpoints
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected
Route::middleware(['auth'])->group(function () {
    Route::get('/schedule', [ViewController::class, 'schedule'])->name('schedule');
    Route::get('/portal', [ViewController::class, 'portal'])->name('portal');
});