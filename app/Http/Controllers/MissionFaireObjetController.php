<?php

namespace App\Http\Controllers;

use App\Models\MissionFaireObjet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class MissionFaireObjetController extends Controller
{
    public function creation_faireobjet(Request $request)
    {

        $validated = Validator::make($request->all(), [
            'date_faire_objet'           => 'required|date|before_or_equal:today',
            'fk_detail_ligne_budgets'    => 'required|integer|exists:detail_ligne_budgets,id',
            'fk_ordre_mission'           => 'required|integer|exists:ordre_missions,id',
        ])->validate();

        try {

            $faireobjet = MissionFaireObjet::create($validated);

            return response()->json([
                'message' => "Enregistrement effectué avec succès.",
                'data'    => $faireobjet,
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
