<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DogController;
use App\Http\Controllers\CatController;

// Rutas para Dogs
Route::get('/dogs', [DogController::class, 'index']);
Route::post('/dogs', [DogController::class, 'store']);
Route::get('/dogs/{id}', [DogController::class, 'show']);
Route::put('/dogs/{id}', [DogController::class, 'update']);
Route::delete('/dogs/{id}', [DogController::class, 'destroy']);

// Rutas para Cats
Route::get('/cats', [CatController::class, 'index']);
Route::post('/cats', [CatController::class, 'store']);
Route::get('/cats/{id}', [CatController::class, 'show']);
Route::put('/cats/{id}', [CatController::class, 'update']);
Route::delete('/cats/{id}', [CatController::class, 'destroy']);
