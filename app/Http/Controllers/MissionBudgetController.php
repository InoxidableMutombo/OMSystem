<?php

namespace App\Http\Controllers;

use App\Models\MissionBudget;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class MissionBudgetController extends Controller
{
    public function creation_budget(Request $request)
    {

        $validated = Validator::make($request->all(), [
            'reference_budget'        => 'required|string|max:150',
            'date_vote_budget'        => 'nullable|date',
            'date_debut_budget'       => 'nullable|date',
            'date_fin_budget'         => 'nullable|date|after_or_equal:date_debut_budget',
            'excercice_budget'        => 'nullable|integer',
            'montant_budget'          => 'nullable|numeric',
            'montant_sortie'          => 'nullable|numeric',
            'montant_solde_budget'    => 'nullable|numeric',
            'fk_agent_create'         => 'nullable|integer|exists:mission_agents,id',
            'fk_devise'               => 'nullable|integer|exists:mission_devises,id',
        ])->validate();

        try {
            $validated['etat_budget'] = 1;

            $budget = MissionBudget::create($validated);

            return response()->json([
                'message' => "Enregistrement effectué avec succès.",
                'data'    => $budget,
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
