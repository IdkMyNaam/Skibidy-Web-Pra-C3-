<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\MatchController;
use App\Http\Controllers\Api\ResultController;
use App\Http\Controllers\Api\GoalController;

Route::get('/matches', [MatchController::class, 'index']);
Route::get('/results', [ResultController::class, 'index']);
Route::get('/goals', [GoalController::class, 'index']);
