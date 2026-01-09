<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Game;
use App\Models\Team;

class MatchController extends Controller
{
    public function index()
    {
        $games = Game::with(['team1', 'team2'])->get();

        // Return a view instead of JSON for web routes
        return view('matches', compact('games'));
    }
}
