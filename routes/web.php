<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TeamController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\MatchController;
use App\Http\Controllers\Api\ResultController;
use App\Http\Controllers\Api\GoalController;

use function Symfony\Component\Translation\t;

Route::get('/', function () {
    return view('home');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/teams', function () {
    return view('teams');
})->middleware(['auth', 'verified'])->name('teams');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::resource('teams', TeamController::class);


Route::get('/matches', [MatchController::class, 'index']);
Route::get('/results', [ResultController::class, 'index']);
Route::get('/goals', [GoalController::class, 'index']);

require __DIR__.'/auth.php';
