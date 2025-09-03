<?php

namespace App\Http\Controllers;

use App\Models\MissionQuartier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class MissionQuartierController extends Controller
{
    public function creation_quartier(Request $request)
    {

        $validated = Validator::make($request->all(), [
            'desi_quartier'    => 'required|string|max:100',
            'fk_agent_create'  => 'nullable|integer|exists:mission_agents,id',
            'fk_commune'       => 'required|integer|exists:mission_communes,id',
        ])->validate();

        try {
            $validated['etat_quartier'] = 1;

            $quartier = MissionQuartier::create($validated);

            return response()->json([
                'message' => "Enregistrement effectué avec succès.",
                'data'    => $quartier,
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
