<?php

namespace App\Http\Controllers;

use App\Models\MissionCommune;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class MissionCommuneController extends Controller
{
    public function creation_commune(Request $request)
    {

        $validated = Validator::make($request->all(), [
            'desi_commune'     => 'required|string|max:100',
            'fk_agent_create'  => 'nullable|integer|exists:mission_agents,id',
            'fk_ville'         => 'required|integer|exists:mission_villes,id',
        ])->validate();

        try {
            $validated['etat_commune'] = 1;

            $commune = MissionCommune::create($validated);

            return response()->json([
                'message' => "Enregistrement effectué avec succès.",
                'data'    => $commune,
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
