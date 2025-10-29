<?php

use App\Http\Controllers\ReparationController;
use App\Http\Controllers\TechnicienController;
use App\Http\Controllers\VehiculeController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Véhicules
Route::resource('vehicules', VehiculeController::class);

// Techniciens
Route::resource('techniciens', TechnicienController::class);

// Réparations
Route::resource('reparations', ReparationController::class);

