<?php

use App\Http\Controllers\MejaController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\SessionController;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('guest')->group(function (): void {
    Route::get('login', [SessionController::class, 'create'])->name('login');
    Route::post('login', [SessionController::class, 'store'])
        ->middleware('throttle:20,1')->name('login.store');
    Route::get('register', [RegisterController::class, 'create'])->name('register');
    Route::post('register', [RegisterController::class, 'store'])
        ->middleware('throttle:20,1')->name('register.store');
});

Route::middleware('auth')->group(function (): void {
    Route::post('logout', [SessionController::class, 'destroy'])->name('logout');

    Route::get('menu', [MenuController::class, 'index'])
        ->middleware('role:'.User::ROLE_ADMIN.','.User::ROLE_USER)->name('menu.index');
    Route::resource('menu', MenuController::class)
        ->except(['index', 'show'])->middleware('role:'.User::ROLE_ADMIN);

    Route::get('meja', [MejaController::class, 'index'])
        ->middleware('role:'.User::ROLE_ADMIN.','.User::ROLE_USER)->name('meja.index');
    Route::resource('meja', MejaController::class)
        ->except(['index', 'show'])->middleware('role:'.User::ROLE_ADMIN);

    Route::get('pegawai', [PegawaiController::class, 'index'])
        ->middleware('role:'.User::ROLE_ADMIN.','.User::ROLE_USER)->name('pegawai.index');
    Route::resource('pegawai', PegawaiController::class)
        ->except(['index', 'create', 'show'])->middleware('role:'.User::ROLE_ADMIN);
});

<<<<<<< HEAD
// Endpoint API untuk praktikum deployment
Route::get('/api/menus', function () {
    return \App\Models\Menu::all();
=======
Route::get('/api/meja', function () {
    return \App\Models\Meja::all();
>>>>>>> 58b0604458285f32577ff2193a35ca0f6397c0e3
});
