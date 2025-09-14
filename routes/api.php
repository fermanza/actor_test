<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PromptController;
use App\Http\Controllers\ActorController;

Route::get('/actors/prompt-validation', PromptController::class);
Route::get('/actors', [ActorController::class, 'jsonIndex']);
Route::post('/actors', [ActorController::class, 'storeApi']);