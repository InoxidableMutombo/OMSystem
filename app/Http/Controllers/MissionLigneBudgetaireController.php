<?php

namespace App\Http\Controllers;

use App\Models\MissionLigneBudgetaire;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class MissionLigneBudgetaireController extends Controller
{
    public function creation_lignebudget(Request $request)
    {

        $validated = Validator::make($request->all(), [
            'designation_ligne_budget' => 'required|string|max:200',
            'montant_ligne_budget'     => 'required|numeric|min:0',
            'fk_agent_create'          => 'nullable|integer|exists:mission_agents,id',
            'fk_budgets'               => 'required|integer|exists:mission_budgets,id',
            'fk_devise'                => 'required|integer|exists:mission_devises,id',
        ])->validate();

        try {
            $validated['etat_ligne_budget'] = 1;

            $lignebudget = MissionLigneBudgetaire::create($validated);

            return response()->json([
                'message' => "Enregistrement effectué avec succès.",
                'data'    => $lignebudget,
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
