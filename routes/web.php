<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BlogController;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

// ブログ機能 (一覧表示・新規投稿・編集・削除)
Route::resource('blogs', BlogController::class);