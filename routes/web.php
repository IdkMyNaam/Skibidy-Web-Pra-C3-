<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\TeamPlayerController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\MatchController;
use App\Http\Controllers\Api\ResultController;
use App\Http\Controllers\Api\GoalController;
use App\Http\Controllers\Admin\MatchController as AdminMatchController;
use App\Http\Controllers\Admin\UserController as AdminUserController;

Route::get('/', function () {
    return view('home');
});

Route::get('/dashboard', function () {
    // Load the user's team with teammates
    auth()->user()->load('team.users');
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/teams', function () {
    return view('teams');
})->middleware(['auth', 'verified'])->name('teams');

// Auth routes - NO DUPLICATES
Route::middleware(['auth'])->group(function () {
    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Admin match routes
    Route::get('/admin/matches/create', [AdminMatchController::class, 'create'])->name('admin.matches.create');
    Route::post('/admin/matches', [AdminMatchController::class, 'store'])->name('admin.matches.store');

    // Score routes
    Route::get('/admin/matches/{id}/edit-score', [AdminMatchController::class, 'editScore'])->name('admin.matches.edit-score');
    Route::patch('/admin/matches/{id}/score', [AdminMatchController::class, 'updateScore'])->name('admin.matches.update-score');

    // Generate schedule routes
    Route::get('/admin/matches/generate', [AdminMatchController::class, 'showGenerateForm'])->name('admin.matches.generate');
    Route::post('/admin/matches/generate', [AdminMatchController::class, 'generateSchedule'])->name('admin.matches.generate.store');

    // Admin user management routes
    Route::get('/admin/users', [AdminUserController::class, 'index'])->name('admin.users.index');
    Route::patch('/admin/users/{id}/toggle-admin', [AdminUserController::class, 'toggleAdmin'])->name('admin.users.toggle-admin');

    // Team players routes
    Route::get('/teams/{team}/manage-players', [TeamPlayerController::class, 'manage'])->name('teams.manage-players');
    Route::post('/teams/{team}/add-player', [TeamPlayerController::class, 'addPlayer'])->name('teams.add-player');
    Route::delete('/teams/{team}/remove-player/{user}', [TeamPlayerController::class, 'removePlayer'])->name('teams.remove-player');
});

// Team resource routes
Route::resource('teams', TeamController::class);

// Public matches route
Route::get('/matches', [MatchController::class, 'index'])->name('matches.index');

// API Routes
Route::prefix('api')->group(function () {
    Route::get('/matches', [MatchController::class, 'index']); // All matches
    Route::get('/matches/scheduled', [MatchController::class, 'scheduled']); // Only scheduled/unplayed
    Route::get('/matches/completed', [MatchController::class, 'completed']); // Only completed with scores
    Route::get('/results', [ResultController::class, 'index']);
    Route::get('/goals', [GoalController::class, 'index']);
});

require __DIR__.'/auth.php';
