<?php

use App\Http\Controllers\CommentController;
use App\Http\Controllers\FeedController;
use App\Http\Controllers\FriendController;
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

    Route::post('/seasons/{season}/comments', [CommentController::class, 'store'])->name('comments.store');

    Route::post('/users/{user:username}/friends', [FriendController::class, 'store'])->name('friends.store');
    Route::delete('/users/{user:username}/friends', [FriendController::class, 'destroy'])->name('friends.destroy');

    Route::get('/feed', [FeedController::class, 'index'])->name('feed');
});

Route::resource('seasons', SeasonController::class)->only(['index', 'show']);