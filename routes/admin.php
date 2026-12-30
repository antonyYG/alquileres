<?php

use App\Http\Controllers\BuildingController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/dashboard',[DashboardController::class,'index'])->name('home');
Route::resource('buildings',BuildingController::class);
Route::post('buildings/{building}/commercial-spaces', [BuildingController::class, 'storeCommercialSpace'])->name('buildings.commercial-spaces.store');


?>