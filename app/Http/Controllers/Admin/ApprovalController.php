<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class ApprovalController extends Controller
{
    /**
     * @OA\Post(
     *     path="/api/users/{id}/approve",
     *     tags={"Admin - User Approval"},
     *     summary="Approve a user",
     *     description="Approve a pending user account",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="User ID to approve",
     *         @OA\Schema(type="integer", example=2)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="User approved successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="User approved")
     *         )
     *     ),
     *     @OA\Response(response=401, description="Unauthenticated"),
     *     @OA\Response(response=403, description="Permission denied"),
     *     @OA\Response(response=404, description="User not found")
     * )
     */
    public function approve($id)
    {
        $user = User::findOrFail($id);
        $user->update(['status' => 'approved']);

        return response()->json([
            'message' => 'User approved'
        ]);
    }

    /**
     * @OA\Post(
     *     path="/api/users/{id}/reject",
     *     tags={"Admin - User Approval"},
     *     summary="Reject a user",
     *     description="Reject a pending user account",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="User ID to reject",
     *         @OA\Schema(type="integer", example=3)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="User rejected successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="User rejected")
     *         )
     *     ),
     *     @OA\Response(response=401, description="Unauthenticated"),
     *     @OA\Response(response=403, description="Permission denied"),
     *     @OA\Response(response=404, description="User not found")
     * )
     */
    public function reject($id)
    {
        $user = User::findOrFail($id);
        $user->update(['status' => 'rejected']);

        return response()->json([
            'message' => 'User rejected'
        ]);
    }

    /**
     * @OA\Get(
     *     path="/api/users/pending",
     *     tags={"Admin - User Approval"},
     *     summary="Get pending users list",
     *     description="Fetch all users with pending status",
     *     security={{"bearerAuth":{}}},
     *     @OA\Response(
     *         response=200,
     *         description="Pending users list",
     *         @OA\JsonContent(
     *             type="array",
     *             @OA\Items(
     *                 @OA\Property(property="id", type="integer", example=2),
     *                 @OA\Property(property="name", type="string", example="Invited User"),
     *                 @OA\Property(property="email", type="string", example="user@gmail.com"),
     *                 @OA\Property(property="status", type="string", example="pending"),
     *                 @OA\Property(property="role", type="string", example="scout"),
     *                 @OA\Property(property="created_at", type="string", example="2026-02-03 09:40:15")
     *             )
     *         )
     *     ),
     *     @OA\Response(response=401, description="Unauthenticated"),
     *     @OA\Response(response=403, description="Permission denied")
     * )
     */
    public function pending()
    {
        return User::where('status', 'pending')->get();
    }
}
