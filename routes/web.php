<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CoffeeController;

// Halaman 1: Splash Screen
Route::get('/', function () {
    return view('coffee.splash');
})->name('splash');

// Halaman 2: Sign Up
Route::get('/signup', function () {
    return view('coffee.signup');
})->name('signup');

// Halaman 3: Detail / Product View
Route::get('/detail', function () {
    return view('coffee.detail');
})->name('detail');

// Halaman 4: Home Dashboard (Sekarang melewati Controller)
Route::get('/home', [CoffeeController::class, 'home'])->name('home');// Baris route lama...
Route::get('/detail', function () {
    return view('coffee.detail');
})->name('detail');

Route::get('/home', [CoffeeController::class, 'home'])->name('home');

// TAMBAHKAN BARIS BARU INI DI PALING BAWAH:
Route::post('/signup', [CoffeeController::class, 'storeUser'])->name('register.store');// TAMBAHKAN BARIS BARU INI DI PALING BAWAH:
Route::post('/logout', [CoffeeController::class, 'logout'])->name('logout');