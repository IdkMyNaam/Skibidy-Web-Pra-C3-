<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Goal;

class GoalController extends Controller
{
    public function index()
    {
        $matchId = request('MATCH_ID');

        $goals = Goal::with(['player'])->where('match_id', $matchId)->get();

        return response()->json(
            $goals->map(function($g){
                return [
                    'id' => $g->id,
                    'match_id' => $g->match_id,
                    'minute' => $g->minute,
                    'player_id' => $g->player_id,
                    'player_team' => $g->player->team_id,
                    'player_name' => $g->player->name
                ];
            })
        );
    }
}
