<?php

use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::prefix('posts')
    ->name('posts.')
    ->controller(PostController::class)
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/', 'store')->name('store');
        Route::get('{post:slug}', 'show')->name('show');
        Route::match(['put', 'patch'], '{post:slug}', 'update')->name('update');
        Route::delete('{post:slug}', 'destroy')->name('destroy');
    });
