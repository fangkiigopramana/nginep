<?php

use App\Http\Controllers\BoardingHouseController;
use App\Http\Controllers\FindController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('boarding-house/room-available', [BoardingHouseController::class, 'roomsAvailable'])->name('boarding-house.room-available');
Route::get('boarding-house/customer-information', [BoardingHouseController::class, 'custInformation'])->name('boarding-house.customer-information');
Route::resource('boarding-house', BoardingHouseController::class);
Route::resource('order', OrderController::class);
Route::resource('find', FindController::class);
Route::resource('profile', ProfileController::class);
