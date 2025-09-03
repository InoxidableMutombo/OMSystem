<?php

namespace App\Http\Controllers;

use App\Models\MissionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class MissionServiceController extends Controller
{
    public function creation_service(Request $request)
    {

        $validated = Validator::make($request->all(), [
            'desi_service'    => 'required|string|max:100',
            'fk_agent_create' => 'nullable|integer|exists:mission_agents,id',
            'fk_direction'    => 'required|integer|exists:mission_directions,id',
        ])->validate();

        try {
            $validated['etat_service'] = 1;

            $service = MissionService::create($validated);

            return response()->json([
                'message' => "Enregistrement effectué avec succès.",
                'data'    => $service,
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
