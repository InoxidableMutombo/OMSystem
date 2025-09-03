<?php

namespace App\Http\Controllers;

use App\Models\MissionDirection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class MissionDirectionController extends Controller
{
    public function creation_direction(Request $request)
    {

        $validated = Validator::make($request->all(), [
            'desi_direction'    => 'required|string|max:100',
            'fk_agent_create'   => 'nullable|integer|exists:mission_agents,id',
        ])->validate();

        try {
            $validated['etat_direction'] = 1;

            $direction = MissionDirection::create($validated);

            return response()->json([
                'message' => "Enregistrement effectué avec succès.",
                'data'    => $direction,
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
