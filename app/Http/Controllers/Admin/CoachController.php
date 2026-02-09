<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class CoachController extends Controller
{
    /**
     * Assign a local coach to a team
     * Only SCM Admin
     */
    public function assignTeam(Request $request, $coachId)
    {
        $request->validate([
            'team_id' => 'required|exists:teams,id',
        ]);

        // only local_coach allowed
        $coach = User::role('local_coach')->findOrFail($coachId);

        // assign without removing existing teams
        $coach->teams()->syncWithoutDetaching([$request->team_id]);

        return response()->json([
            'message' => 'Coach assigned to team successfully'
        ]);
    }

    /**
     * Show coach with assigned teams
     * Only SCM Admin
     */
    public function show($id)
    {
        $coach = User::role('local_coach')
            ->with('teams:id,name')
            ->findOrFail($id);

        return response()->json([
            'id'    => $coach->id,
            'name'  => $coach->name,
            'email' => $coach->email,
            'teams' => $coach->teams
        ]);
    }

    /**
     * Remove coach from a team
     * Only SCM Admin
     */
    public function removeTeam(Request $request, $coachId)
    {
        $request->validate([
            'team_id' => 'required|exists:teams,id',
        ]);

        $coach = User::role('local_coach')->findOrFail($coachId);

        $coach->teams()->detach($request->team_id);

        return response()->json([
            'message' => 'Coach removed from team successfully'
        ]);
    }
}
