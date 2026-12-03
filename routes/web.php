<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ConferenceController;
use Illuminate\Support\Facades\Route;

// Authentication
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Public: list of conferences (main page)
Route::get('/', [ConferenceController::class, 'index'])->name('conferences.index');
Route::get('/conferences', fn () => redirect()->route('conferences.index'));

// Administrator only: create / edit / delete
// (registered before the public "show" route so that "create" is not treated as a {conference} id)
Route::middleware('auth')->group(function () {
    Route::resource('conferences', ConferenceController::class)
        ->except(['index', 'show']);
});

// Public: read-only conference page
Route::get('/conferences/{conference}', [ConferenceController::class, 'show'])
    ->name('conferences.show');
