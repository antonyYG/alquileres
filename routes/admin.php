<?php

use App\Http\Controllers\BuildingController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\ContractsController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/dashboard',[DashboardController::class,'index'])->name('home');
Route::resource('buildings',BuildingController::class);
Route::post('buildings/{building}/commercial-spaces', [BuildingController::class, 'storeCommercialSpace'])->name('buildings.commercial-spaces.store');
Route::get('/clients',[ClientController::class,'index'])->name('clients.index');
Route::get('/clients/create',[ClientController::class,'create'])->name('clients.create');
Route::post('/clients',[ClientController::class,'store'])->name('clients.store');
Route::get('/clients/check-dni',[ClientController::class, 'checkDni'])->name('clients.check-dni');
Route::post('/clients/import',[ClientController::class,'importClient'])->name('clients.import');
Route::resource('contracts', ContractsController::class);

Route::get('/buildings/{building:bui_slug}/commercial-spaces',[ContractsController::class,'getCommercialSpaces'])->name('contracts.get-commercial-spaces');

?>
