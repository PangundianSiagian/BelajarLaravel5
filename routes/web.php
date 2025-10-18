<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MotorController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\auth\UserController;

// Rute untuk pengguna yang belum login
Route::middleware('guest')->group(function () {
    Route::get('/', function () { return redirect()->route('login'); });
    Route::get('/login', [UserController::class, 'showLogin'])->name('login');
    Route::post('/login', [UserController::class, 'login']);
    Route::get('/register', [UserController::class, 'showRegister'])->name('register');
    Route::post('/register', [UserController::class, 'register']);
});

// Rute untuk pengguna yang sudah login
Route::middleware('auth')->group(function () {
    Route::get('/home', [HomeController::class, 'index'])->name('home');
    Route::get('/motor/tambah', [MotorController::class, 'create'])->name('motor.create');
    Route::post('/motor/store', [MotorController::class, 'store'])->name('motor.store');
    Route::get('/motor/edit/{id}', [MotorController::class, 'edit'])->name('motor.edit');
    Route::put('/motor/update/{id}', [MotorController::class, 'update'])->name('motor.update');
    Route::delete('/motor/destroy/{id}', [MotorController::class, 'destroy'])->name('motor.destroy');
    Route::get('/about', [AboutController::class, 'about'])->name('about');
    Route::post('/logout', [UserController::class, 'logout'])->name('logout');
});