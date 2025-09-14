<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ActorController;

Route::get('/actors',  [ActorController::class, 'index'])->name('actors.index');
Route::post('/actors', [ActorController::class, 'store'])->name('actors.store');