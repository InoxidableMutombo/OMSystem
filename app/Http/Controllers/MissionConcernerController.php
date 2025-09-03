<?php

namespace App\Http\Controllers;

use App\Models\MissionConcerner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class MissionConcernerController extends Controller
{
    public function creation_concerner(Request $request)
    {

        $validated = Validator::make($request->all(), [
            'date_concerner'      => 'required|date|before_or_equal:today',
            'fk_agent_mission'    => 'required|integer|exists:agents,id',
            'fk_ordre_mission'    => 'required|integer|exists:ordre_missions,id',
            'fk_tarif_transport'  => 'nullable|integer|exists:tarif_transports,id',
            'fk_budget'           => 'required|integer|exists:budgets,id',
            'fk_fret_mission'     => 'nullable|integer|exists:taux_fret_missions,id',
        ])->validate();

        try {

            $concerner = MissionConcerner::create($validated);

            return response()->json([
                'message' => "Enregistrement effectué avec succès.",
                'data'    => $concerner,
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
