<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Models\League;
use App\Models\Club;
use Illuminate\Http\Request;

class MasterDataController extends Controller
{
    /**
     * Get country list
     */
    public function countries()
    {
        return response()->json([
            'success' => true,
            'data' => Country::where('is_active', 1)
                        ->orderBy('name')
                        ->get()
        ]);
    }

    /**
     * Get league list (filter by country)
     */
    public function leagues(Request $request)
    {
        $query = League::with('country')
                    ->where('is_active', 1);

        if ($request->country_id) {
            $query->where('country_id', $request->country_id);
        }

        return response()->json([
            'success' => true,
            'data' => $query->orderBy('name')->get()
        ]);
    }

    /**
     * Get club list (filter by league)
     */
    public function clubs(Request $request)
    {
        $query = Club::with('league')
                    ->where('is_active', 1);

        if ($request->league_id) {
            $query->where('league_id', $request->league_id);
        }

        return response()->json([
            'success' => true,
            'data' => $query->orderBy('name')->get()
        ]);
    }
}
