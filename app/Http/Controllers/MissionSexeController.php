<?php

namespace App\Http\Controllers;

use App\Models\MissionSexe;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class MissionSexeController extends Controller
{
    public function creation_sexe(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'sigle_sexe'      => 'required|string|size:1|unique:mission_sexes,sigle_sexe',
            'desi_sexe'       => 'required|string|max:15|unique:mission_sexes,desi_sexe',
            'fk_agent_create' => 'required|integer',
        ]);

        // Gestion des erreurs de validation
        if ($validator->fails()) {
            return response()->json([
                'message' => "Données invalides.",
                'errors'  => $validator->errors(),
                'code'    => 422,
            ], 422);
        }

        try {
            // Récupération des données validées
            $data = $validator->validated();

            // Mise en forme des champs
            $data['sigle_sexe'] = strtoupper($data['sigle_sexe']); // majuscule
            $data['desi_sexe']  = ucfirst(strtolower($data['desi_sexe'])); // première lettre majuscule
            $data['etat_sexe']  = 1;

            // Insertion en base
            $sexe = MissionSexe::create($data);

            return response()->json([
                'message' => "Enregistrement effectué avec succès.",
                'data'    => $sexe,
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
