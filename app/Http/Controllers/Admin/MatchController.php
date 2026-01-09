<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Game;
use App\Models\Team;
use Carbon\Carbon;

class MatchController extends Controller
{
    public function __construct()
    {
        // Ensure only admins can access these methods
        $this->middleware(function ($request, $next) {
            if (!auth()->user()->admin) {
                abort(403, 'Unauthorized action. Admin access required.');
            }
            return $next($request);
        });
    }

    public function create()
    {
        $teams = Team::all();
        return view('admin.matches.create', compact('teams'));
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'team1_id' => 'required|exists:teams,id|different:team2_id',
                'team2_id' => 'required|exists:teams,id',
                'match_date' => 'required|date',
                'field' => 'required|string|max:255',
                'referee_id' => 'nullable|integer',
                'match_time' => 'required',
            ]);

            $dateTime = $request->match_date . ' ' . $request->match_time . ':00';

            $game = Game::create([
                'team1_id' => $request->team1_id,
                'team2_id' => $request->team2_id,
                'match_date' => $request->match_date,
                'field' => $request->field,
                'referee_id' => $request->referee_id ?? 1,
                'time' => $dateTime,
            ]);

            if ($game) {
                return redirect()->route('matches.index')->with('success', 'Match created successfully!');
            } else {
                return redirect()->back()->with('error', 'Failed to create match');
            }

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error: ' . $e->getMessage())->withInput();
        }
    }

    public function editScore($id)
    {
        $game = Game::with(['team1', 'team2'])->findOrFail($id);
        return view('admin.matches.edit-score', compact('game'));
    }

    public function updateScore(Request $request, $id)
    {
        $request->validate([
            'team1_score' => 'required|integer|min:0',
            'team2_score' => 'required|integer|min:0',
        ]);

        $game = Game::findOrFail($id);

        $game->update([
            'team1_score' => $request->team1_score,
            'team2_score' => $request->team2_score,
        ]);

        $this->assignPoints($game);

        return redirect()->route('matches.index')->with('success', 'Score updated successfully!');
    }

    private function assignPoints(Game $game)
    {
        $team1 = Team::find($game->team1_id);
        $team2 = Team::find($game->team2_id);

        if ($game->team1_score > $game->team2_score) {
            $team1->increment('points', 3);
        } elseif ($game->team2_score > $game->team1_score) {
            $team2->increment('points', 3);
        } else {
            $team1->increment('points', 1);
            $team2->increment('points', 1);
        }
    }

    public function showGenerateForm()
    {
        $teamCount = Team::count();
        return view('admin.matches.generate', compact('teamCount'));
    }

    public function generateSchedule(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'start_time' => 'required',
            'match_duration' => 'required|integer|min:15|max:180',
            'number_of_fields' => 'required|integer|min:1|max:10',
            'field_location' => 'required|string|max:255',
        ]);

        try {
            $teams = Team::all();

            if ($teams->count() < 2) {
                return redirect()->back()->with('error', 'You need at least 2 teams to generate a schedule.');
            }

            // Delete existing matches without scores
            Game::whereNull('team1_score')->whereNull('team2_score')->delete();

            // Generate all possible match combinations (half competition)
            $matches = [];
            $teamArray = $teams->toArray();

            for ($i = 0; $i < count($teamArray); $i++) {
                for ($j = $i + 1; $j < count($teamArray); $j++) {
                    $matches[] = [
                        'team1_id' => $teamArray[$i]['id'],
                        'team2_id' => $teamArray[$j]['id'],
                    ];
                }
            }

            // Calculate time slots
            $numberOfFields = $request->number_of_fields;
            $matchDuration = $request->match_duration; // in minutes
            $startDateTime = Carbon::parse($request->start_date . ' ' . $request->start_time);

            $currentTime = $startDateTime->copy();
            $fieldCounter = 1;

            // Assign matches to time slots and fields
            foreach ($matches as $index => $match) {
                // Calculate which time slot this match belongs to
                $timeSlot = floor($index / $numberOfFields);
                $matchTime = $startDateTime->copy()->addMinutes($timeSlot * $matchDuration);

                // Calculate field number (cycles through available fields)
                $fieldNumber = ($index % $numberOfFields) + 1;
                $fieldName = $request->field_location . ' - Field ' . $fieldNumber;

                Game::create([
                    'team1_id' => $match['team1_id'],
                    'team2_id' => $match['team2_id'],
                    'match_date' => $matchTime->toDateString(),
                    'time' => $matchTime->toDateTimeString(),
                    'field' => $fieldName,
                    'referee_id' => 1,
                ]);
            }

            $matchCount = count($matches);
            return redirect()->route('matches.index')
                ->with('success', "Successfully generated {$matchCount} matches!");

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error generating schedule: ' . $e->getMessage())
                ->withInput();
        }
    }
}
