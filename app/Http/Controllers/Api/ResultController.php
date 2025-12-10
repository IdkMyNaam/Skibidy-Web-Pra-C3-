<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Game;

class ResultController extends Controller
{
    public function index()
    {
        $games = Game::with(['team1', 'team2'])->get();

        return response()->json(
            $games->map(function($g){
                $winner = null;

                if (!is_null($g->team1_score) && !is_null($g->team2_score)) {
                    if ($g->team1_score > $g->team2_score) {
                        $winner = $g->team1_id;
                    } elseif ($g->team2_score > $g->team1_score) {
                        $winner = $g->team2_id;
                    }
                }

                return [
                    'id' => $g->id,
                    'team1_id' => $g->team1_id,
                    'team1_name' => $g->team1->name,
                    'team1_score' => $g->team1_score,
                    'team2_id' => $g->team2_id,
                    'team2_name' => $g->team2->name,
                    'team2_score' => $g->team2_score,
                    'winner_id' => $winner
                ];
            })
        );
    }
}
