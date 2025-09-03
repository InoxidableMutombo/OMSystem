<?php

namespace App\Http\Controllers;

use App\Models\MissionAvenue;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class MissionAvenueController extends Controller
{
    public function creation_avenue(Request $request)
    {

        $validated = Validator::make($request->all(), [
            'desi_avenue' => 'required|string|max:100|unique:designations,desi_avenue',
            'fk_agent_create' => 'nullable|integer|exists:mission_agents,id',
            'fk_quartier' => 'required|integer|exists:mission_quartiers,id',
        ])->validate();

        try {
            $validated['etat_avenue'] = 1;

            $avenue = MissionAvenue::create($validated);

            return response()->json([
                'message' => "Enregistrement effectué avec succès.",
                'data'    => $avenue,
                'code'    => 201,
            ], 201);
        } catch (\Throwable $e) {
            return response()->json([
                'message' => "Échec de l’enregistrement.",
                'error'   => $e->getMessage(),
                'code'    => 500,
            ], 500);
        }
    }
}
