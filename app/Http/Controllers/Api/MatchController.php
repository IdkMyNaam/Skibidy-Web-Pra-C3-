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

        return response()->json(
            $games->map(function($g){
                return [
                    'id' => $g->id,
                    'team1_id' => $g->team1_id,
                    'team1_name' => $g->team1->name,
                    'team2_id' => $g->team2_id,
                    'team2_name' => $g->team2->name,
                ];
            })
        );
    }
}
