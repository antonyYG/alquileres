<?php

use App\Http\Controllers\BuildingController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/dashboard',[DashboardController::class,'index'])->name('home');
Route::resource('buildings',BuildingController::class);


?>