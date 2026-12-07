<?php

use App\Http\Controllers\SeasonController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/seasons');

Route::middleware('auth')->group(function () {
    Route::resource('seasons', SeasonController::class)->except(['index', 'show']);

    Route::patch('/seasons/{season}/restore', [SeasonController::class, 'restore'])
        ->name('seasons.restore')
        ->withTrashed()
        ->can('restore-season');

    Route::delete('/seasons/{season}/force', [SeasonController::class, 'forceDelete'])
        ->name('seasons.force-delete')
        ->withTrashed()
        ->can('force-delete-season');

    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/{user:username}', [UserController::class, 'show'])->name('users.show');
});

Route::resource('seasons', SeasonController::class)->only(['index', 'show']);