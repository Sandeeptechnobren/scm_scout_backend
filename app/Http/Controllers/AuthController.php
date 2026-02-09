<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
   /**
 * @OA\Post(
 *   path="/api/scouts/signup",
 *   tags={"Scout"},
 *   summary="Scout self signup",
 *   @OA\RequestBody(
 *     required=true,
 *     @OA\MediaType(
 *       mediaType="application/json",
 *       @OA\Schema(
 *         required={"name","email","password"},
 *         @OA\Property(property="name", type="string", example="John Scout"),
 *         @OA\Property(property="email", type="string", example="scout2@gmail.com"),
 *         @OA\Property(property="password", type="string", example="password123")
 *       )
 *     )
 *   ),
 *   @OA\Response(response=200, description="Signup successful"),
 *   @OA\Response(response=422, description="Validation error")
 * )
 */
public function scoutSignup(Request $request)
{
    $data = $request->validate([
        'name'     => 'required|string',
        'email'    => 'required|email|unique:users,email',
        'password' => 'required|min:6',
    ]);

    $user = User::create([
        'name'     => $data['name'],
        'email'    => $data['email'],
        'password' => bcrypt($data['password']),
        'status'   => 'pending', // admin approval required
    ]);

    $user->assignRole('scout');

    return response()->json([
        'message' => 'Scout registered successfully. Awaiting admin approval.'
    ]);
}
   /**
 * @OA\Post(
 *     path="/api/login",
 *     tags={"Auth"},
 *     summary="User login",
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\JsonContent(
 *             required={"email","password"},
 *             @OA\Property(property="email", type="string", example="admin@gmail.com"),
 *             @OA\Property(property="password", type="string", example="password")
 *         )
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Login successful"
 *     )
 * )
 */
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (
            !$user ||
            !Hash::check($request->password, $user->password)
        ) {
            return response()->json([
                'message' => 'Invalid credentials'
            ], 401);
        }

        // ? approval check
        if ($user->status !== 'approved') {
            return response()->json([
                'message' => 'Account not approved yet'
            ], 403);
        }

        $token = $user->createToken('scm_scout_token')->plainTextToken;

        return response()->json([
            'token' => $token,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'email_verified_at' => $user->email_verified_at,
                'created_at' => $user->created_at,
                'updated_at' => $user->updated_at,
                'status' => $user->status,
                'role' => $user->getRoleNames()->first(), 
                
            ]
        ]);
    }
/**
 * @OA\Post(
 *     path="/api/logout",
 *     tags={"Auth"},
 *     summary="Logout current user",
 *     description="Revokes the current access token of the authenticated user",
 *     security={{"bearerAuth":{}}},
 *     @OA\Response(
 *         response=200,
 *         description="Logout successful",
 *         @OA\JsonContent(
 *             @OA\Property(property="message", type="string", example="Logged out successfully")
 *         )
 *     ),
 *     @OA\Response(
 *         response=401,
 *         description="Unauthenticated"
 *     )
 * )
 */
    
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Logged out successfully'
        ]);
    }
}
