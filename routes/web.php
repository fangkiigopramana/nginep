<?php

use App\Http\Controllers\FindController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::resource('order', OrderController::class);
Route::resource('find', FindController::class);
Route::resource('profile', ProfileController::class);
