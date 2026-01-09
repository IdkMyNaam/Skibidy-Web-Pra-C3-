<?php

namespace App\Http\Controllers;

use App\Models\Team;
use App\Models\User;
use Illuminate\Http\Request;

class TeamPlayerController extends Controller
{
    public function manage($teamId)
    {
        $team = Team::with('users')->findOrFail($teamId);

        // Only team creator or admin can manage players
        if (auth()->id() !== $team->creator_id && !auth()->user()->admin) {
            abort(403, 'Unauthorized action.');
        }

        // Get users who are not in any team
        $availableUsers = User::whereNull('team_id')
            ->orWhere('team_id', $teamId)
            ->orderBy('name')
            ->get();

        return view('teams.manage-players', compact('team', 'availableUsers'));
    }

    public function addPlayer(Request $request, $teamId)
    {
        $team = Team::findOrFail($teamId);

        // Only team creator or admin can add players
        if (auth()->id() !== $team->creator_id && !auth()->user()->admin) {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);

        $user = User::findOrFail($request->user_id);

        // Check if user is already in another team
        if ($user->team_id && $user->team_id !== $teamId) {
            return redirect()->back()->with('error', 'This player is already in another team.');
        }

        $user->team_id = $teamId;
        $user->save();

        return redirect()->back()->with('success', "Successfully added {$user->name} to the team!");
    }

    public function removePlayer($teamId, $userId)
    {
        $team = Team::findOrFail($teamId);

        // Only team creator or admin can remove players
        if (auth()->id() !== $team->creator_id && !auth()->user()->admin) {
            abort(403, 'Unauthorized action.');
        }

        $user = User::findOrFail($userId);
        $user->team_id = null;
        $user->save();

        return redirect()->back()->with('success', "Successfully removed {$user->name} from the team.");
    }
}
