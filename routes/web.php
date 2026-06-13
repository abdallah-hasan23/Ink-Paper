<?php

use App\Http\Controllers\Dashboard\PostController;
use Illuminate\Support\Facades\Route;

Route::get('/dashboard', function () {
    return view('dashboard.main');
});

Route::resource('dashboard/posts', PostController::class)->names('dashboard.posts');
