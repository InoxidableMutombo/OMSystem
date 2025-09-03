<?php

namespace App\Http\Controllers;

use App\Models\MissionTauxFretMission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class MissionTauxFretMissionController extends Controller
{
    public function creation_tauxfretmis(Request $request)
    {

        $validated = Validator::make($request->all(), [
            'montant_taux_jour'        => 'required|numeric|min:0',
            'montant_taux_jour_pro'    => 'nullable|numeric|min:0',
            'fk_agent_create'          => 'nullable|integer|exists:mission_agents,id',
            'fk_devise'                => 'required|integer|exists:mission_devises,id',
            'fk_grade'                 => 'required|integer|exists:mission_grades,id',
        ])->validate();

        try {
            $validated['etat_taux_fret_mission'] = 1;

            $tauxfretmis = MissionTauxFretMission::create($validated);

            return response()->json([
                'message' => "Enregistrement effectué avec succès.",
                'data'    => $tauxfretmis,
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
