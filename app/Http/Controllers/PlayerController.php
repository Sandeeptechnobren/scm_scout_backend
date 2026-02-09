<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Player;

class PlayerController extends Controller
{
   /**
 * @OA\Post(
 *   path="/api/players",
 *   tags={"Players"},
 *   summary="Create player (Admin / Coach only)",
 *   security={{"bearerAuth":{}}},
 *
 *   @OA\RequestBody(
 *     required=true,
 *     @OA\MediaType(
 *       mediaType="application/json",
 *       @OA\Schema(
 *         required={"name","team_id","league_id","category_id"},
 *         @OA\Property(property="name", type="string", example="Rahul Sharma"),
 *         @OA\Property(property="team_id", type="integer", example=1),
 *         @OA\Property(property="league_id", type="integer", example=2),
 *         @OA\Property(property="category_id", type="integer", example=3)
 *       )
 *     )
 *   ),
 *
 *   @OA\Response(
 *     response=200,
 *     description="Player created",
 *     @OA\JsonContent(
 *       @OA\Property(property="id", type="integer", example=1),
 *       @OA\Property(property="name", type="string", example="Rahul Sharma"),
 *       @OA\Property(property="team_id", type="integer", example=1),
 *       @OA\Property(property="league_id", type="integer", example=2),
 *       @OA\Property(property="category_id", type="integer", example=3),
 *       @OA\Property(property="created_by_user_id", type="integer", example=5),
 *       @OA\Property(property="created_at", type="string", example="2026-02-05 10:30:00")
 *     )
 *   ),
 *   @OA\Response(response=403, description="Forbidden"),
 *   @OA\Response(response=422, description="Validation error")
 * )
 */

    public function store(Request $request)
    {
        $user = auth()->user();

        // ❌ Scouts blocked
        if ($user->hasRole('scout')) {
            abort(403, 'Scouts cannot create players');
        }

        $data = $request->validate([
            'name' => 'required|string',
            'team_id' => 'required|exists:teams,id',
            'league_id' => 'required|exists:leagues,id',
            'category_id' => 'required|exists:categories,id',
        ]);

        // 🔒 Coach assignment check (SCM rule)
        if ($user->hasRole('coach')) {
            if (!$user->teams()->where('teams.id', $data['team_id'])->exists()) {
                abort(403, 'Coach not assigned to this team');
            }
        }

        $player = Player::create([
            ...$data,
            'created_by_user_id' => $user->id,
        ]);

        return response()->json($player);
    }

    /**
 * @OA\Get(
 *   path="/api/players",
 *   tags={"Players"},
 *   summary="List players (Read-only for scouts)",
 *   security={{"bearerAuth":{}}},
 *
 *   @OA\Response(
 *     response=200,
 *     description="Player list",
 *     @OA\JsonContent(
 *       type="array",
 *       @OA\Items(
 *         @OA\Property(property="id", type="integer", example=1),
 *         @OA\Property(property="name", type="string", example="Rahul Sharma"),
 *         @OA\Property(property="team_id", type="integer", example=1),
 *         @OA\Property(property="league_id", type="integer", example=2),
 *         @OA\Property(property="category_id", type="integer", example=3)
 *       )
 *     )
 *   )
 * )
 */
    public function index()
    {
        return Player::with(['team','league','category'])->get();
    }
}
