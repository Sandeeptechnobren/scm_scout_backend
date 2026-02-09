<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class ScoutController extends Controller
{
    /**
     * Deactivate scout account
     */
    public function remove($id)
    {
        $scout = User::role('scout')->findOrFail($id);

        $scout->update([
            'status' => 'inactive'
        ]);

        return response()->json([
            'message' => 'Scout removed successfully'
        ]);
    }
}
