<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Game;
use App\Models\Team;

class MatchController extends Controller
{
    public function index(Request $request)
    {
        $games = Game::with(['team1', 'team2'])->get();

        // Check if this is an API request
        if ($request->is('api/*')) {
            return response()->json(
                $games->map(function($g){
                    return [
                        'id' => $g->id,
                        'team1_id' => $g->team1_id,
                        'team1_name' => $g->team1->name,
                        'team2_id' => $g->team2_id,
                        'team2_name' => $g->team2->name,
                        'field' => $g->field,
                        'time' => $g->time,
                        'match_date' => $g->match_date,
                    ];
                })
            );
        }

        // Otherwise return the view for web
        return view('matches', compact('games'));
    }

    // Show only scheduled/unplayed matches
    public function scheduled()
    {
        $games = Game::with(['team1', 'team2'])
            ->whereNull('team1_score')
            ->whereNull('team2_score')
            ->get();

        return response()->json(
            $games->map(function($g){
                return [
                    'match_id' => $g->id,
                    'team1_id' => $g->team1_id,
                    'team1_name' => $g->team1->name,
                    'team2_id' => $g->team2_id,
                    'team2_name' => $g->team2->name,
                    'field' => $g->field,
                    'time' => $g->time,
                    'match_date' => $g->match_date,
                ];
            })
        );
    }

    // Show only completed matches with scores
    public function completed()
    {
        $games = Game::with(['team1', 'team2'])
            ->whereNotNull('team1_score')
            ->whereNotNull('team2_score')
            ->get();

        return response()->json(
            $games->map(function($g){
                return [
                    'match_id' => $g->id,
                    'team1_id' => $g->team1_id,
                    'team1_name' => $g->team1->name,
                    'team1_score' => $g->team1_score,
                    'team2_id' => $g->team2_id,
                    'team2_name' => $g->team2->name,
                    'team2_score' => $g->team2_score,
                    'field' => $g->field,
                    'time' => $g->time,
                    'match_date' => $g->match_date,
                    'winner' => $this->determineWinner($g),
                ];
            })
        );
    }

    // Helper method to determine winner
    private function determineWinner($game)
    {
        if ($game->team1_score > $game->team2_score) {
            return $game->team1->name;
        } elseif ($game->team2_score > $game->team1_score) {
            return $game->team2->name;
        } else {
            return 'Draw';
        }
    }
}
