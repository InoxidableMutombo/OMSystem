<?php

namespace App\Http\Controllers;

use App\Models\MissionOrdreMission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class MissionOrdreMissionController extends Controller
{
    public function creation_ordre_mission(Request $request)
    {

        $validated = Validator::make($request->all(), [
            'reference_ordre_mission' => 'required|string|max:50|unique:mission_ordres_missions,reference_ordre_mission',
            'obget_ordre_mission'     => 'required|string|max:250',
            'date_ordre_mission'      => 'required|date',
            'date_depart'             => 'required|date|after_or_equal:date_ordre_mission',
            'date_retour'             => 'required|date|after_or_equal:date_depart',
            'duree_mission'           => 'nullable|integer|min:1',
            'etat_ordre_mission'      => 'nullable|integer',
            'fk_agent_create'         => 'nullable|integer|exists:mission_agents,id',
        ])->validate();

        try {
            $validated['etat_ordre_mission'] = 1;

            $ordremission = MissionOrdreMission::create($validated);

            return response()->json([
                'message' => "Enregistrement effectué avec succès.",
                'data'    => $ordremission,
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
