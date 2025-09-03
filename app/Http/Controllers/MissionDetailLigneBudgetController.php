<?php

namespace App\Http\Controllers;

use App\Models\MissionDetailLigneBudget;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class MissionDetailLigneBudgetController extends Controller
{
    public function creation_detail_lignebudget(Request $request)
    {

        $validated = Validator::make($request->all(), [
            'designation_detail_ligne_budget' => 'required|string|max:250',
            'montant_detail_ligne_budget'     => 'required|numeric',
            'fk_agent_create'                 => 'nullable|integer|exists:mission_agents,id',
            'fk_budgets'                      => 'required|integer|exists:mission_budgets,id',
            'fk_ligne_budget'                 => 'required|integer|exists:mission_ligne_budgetaires,id',
            'fk_devise'                       => 'required|integer|exists:mission_devises,id',
            'fk_taux_echange'                 => 'nullable|integer|exists:mission_taux_echanges,id',
        ])->validate();

        try {
            $validated['etat_detail_ligne_budget'] = 1;

            $detaillignebudget = MissionDetailLigneBudget::create($validated);

            return response()->json([
                'message' => "Enregistrement effectué avec succès.",
                'data'    => $detaillignebudget,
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
