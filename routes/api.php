<?php

use App\Http\Controllers\MejaController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\PegawaiController;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->name('api.v1.')
    ->middleware(['throttle:60,1', 'menu.api', 'role:'.User::ROLE_ADMIN.','.User::ROLE_USER])
    ->group(function (): void {
        Route::get('menu', [MenuController::class, 'apiIndex'])->name('menu.index');
        Route::get('menu/{menu}', [MenuController::class, 'apiShow'])->name('menu.show');

        Route::get('meja', [MejaController::class, 'apiIndex'])->name('meja.index');
        Route::get('meja/{meja}', [MejaController::class, 'apiShow'])->name('meja.show');

        Route::get('pegawai', [PegawaiController::class, 'apiIndex'])->name('pegawai.index');
        Route::get('pegawai/{pegawai}', [PegawaiController::class, 'apiShow'])->name('pegawai.show');

        Route::middleware('role:'.User::ROLE_ADMIN)->group(function (): void {
            Route::apiResource('menu', MenuController::class)->only(['store', 'update', 'destroy']);
            Route::apiResource('meja', MejaController::class)->only(['store', 'update', 'destroy']);
            Route::apiResource('pegawai', PegawaiController::class)->only(['store', 'update', 'destroy']);
        });
    });
