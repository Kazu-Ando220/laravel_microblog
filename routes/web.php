<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BlogController;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::resource('blogs', BlogController::class)
    ->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);