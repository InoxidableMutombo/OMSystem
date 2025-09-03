<?php

namespace App\Http\Controllers;

use App\Models\MissionAgent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class MissionAgentController extends Controller
{
    public function creation_agent(Request $request)
    {

        $validated = Validator::make($request->all(), [
            'matricule'        => 'required|string|unique:agents,matricule|max:50',
            'noms_agent'       => 'required|string|max:255',
            'date_naissance'   => 'required|date|before:today',
            'date_engagement'  => 'required|date|before_or_equal:today',
            'telephone_agent'  => 'nullable|string|max:20',
            'mail_agent'       => 'nullable|email|max:255',
            'numero'           => 'nullable|string|max:50',
            'login_agent'      => 'required|string|unique:agents,login_agent|max:100',
            'mot_passe_agent'  => 'required|string|min:6|confirmed',
            'fk_agent_create'  => 'nullable|integer|exists:agents,id',
            'fk_type_agent'    => 'required|integer|exists:type_agents,id',
            'fk_grade'         => 'required|integer|exists:grades,id',
            'fk_fonction'      => 'required|integer|exists:fonctions,id',
            'fk_bureau'        => 'nullable|integer|exists:bureaux,id',
            'fk_province'      => 'nullable|integer|exists:provinces,id',
            'fk_ville'         => 'nullable|integer|exists:villes,id',
            'fk_commune'       => 'nullable|integer|exists:communes,id',
            'fk_quartier'      => 'nullable|integer|exists:quartiers,id',
            'fk_avenue'        => 'nullable|integer|exists:avenues,id',
            'fk_niveau_etude'  => 'nullable|integer|exists:niveau_etudes,id',
            'fk_sexe'          => 'required|integer|exists:sexes,id',
            'fk_etat_civil'    => 'nullable|integer|exists:etat_civils,id',
        ])->validate();

        try {
            $validated['etat_agent'] = 1;

            $agent = MissionAgent::create($validated);

            return response()->json([
                'message' => "Enregistrement effectué avec succès.",
                'data'    => $agent,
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
