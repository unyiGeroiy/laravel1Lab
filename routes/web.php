<?php

use App\Http\Controllers\SeasonController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/seasons');

Route::middleware('auth')->group(function () {
    Route::resource('seasons', SeasonController::class)->except(['index', 'show']);

    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/{user:username}', [UserController::class, 'show'])->name('users.show');
});

Route::resource('seasons', SeasonController::class)->only(['index', 'show']);