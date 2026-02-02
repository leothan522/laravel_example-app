<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('web.index');

Route::view('home', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('home');

require __DIR__.'/settings.php';
