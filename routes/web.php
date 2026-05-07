<?php

use App\Http\Controllers\ClientProjectController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::resource('client-projects', ClientProjectController::class);
