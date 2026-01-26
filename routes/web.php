<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\BlogController;
use App\Http\Controllers\FollowController;
use App\Http\Controllers\UserController;

Route::get('/', [BlogController::class, 'index'])->name('top');

Auth::routes();

Route::resource('blogs', BlogController::class)
    ->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);

Route::resource('users', UserController::class)->only('show');

Route::post('users/{user}/follow', [FollowController::class, 'store'])->name('users.follow');
Route::delete('users/{user}/follow', [FollowController::class, 'destroy'])->name('users.unfollow');