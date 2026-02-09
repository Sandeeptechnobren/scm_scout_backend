<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class InviteController extends Controller
{
    /**
     * @OA\Post(
     *     path="/api/users/invite",
     *     tags={"Admin - User Management"},
     *     summary="Invite a new user",
     *     description="Admin can invite a new user with a role. User will be created with pending status.",
     *     security={{"bearerAuth":{}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"email","role"},
     *             @OA\Property(
     *                 property="email",
     *                 type="string",
     *                 format="email",
     *                 example="scout1@gmail.com"
     *             ),
     *             @OA\Property(
     *                 property="role",
     *                 type="string",
     *                 example="scout",
     *                 enum={"scm_admin","local_coach","scout","player"}
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="User invited successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="User invited"),
     *             @OA\Property(property="temp_password", type="string", example="Ab3xP9QwZ2")
     *         )
     *     ),
     *     @OA\Response(response=401, description="Unauthenticated"),
     *     @OA\Response(response=403, description="Permission denied"),
     *     @OA\Response(response=422, description="Validation error")
     * )
     */
    public function invite(Request $request)
    {
        $request->validate([
            'email' => 'required|email|unique:users,email',
            'role'  => 'required|in:scm_admin,local_coach,scout,player',
        ]);

        $password = Str::random(10);

        $user = User::create([
            'name'     => 'Invited User',
            'email'    => $request->email,
            'password' => bcrypt($password),
            'status'   => 'pending',
        ]);

        $user->assignRole($request->role);

        return response()->json([
            'message'       => 'User invited',
            'temp_password' => $password,
        ]);
    }
}
