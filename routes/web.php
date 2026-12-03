<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ConferenceController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::get('/', [ConferenceController::class, 'index'])->name('conferences.index');
Route::get('/conferences', fn () => redirect()->route('conferences.index'));

Route::middleware('auth')->group(function () {
    Route::resource('conferences', ConferenceController::class)
        ->except(['index', 'show']);
});

Route::get('/conferences/{conference}', [ConferenceController::class, 'show'])
    ->name('conferences.show');
