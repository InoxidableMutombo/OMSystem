<?php

namespace App\Http\Controllers;

use App\Models\MissionVille;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class MissionVilleController extends Controller
{
    public function creation_ville(Request $request)
    {

        $validated = Validator::make($request->all(), [
            'sigle_ville'    => 'required|string|max:10|unique:villes,sigle_ville',
            'desi_ville'     => 'required|string|max:255',
            'fk_agent_create' => 'nullable|integer|exists:agents,id',
            'fk_province'    => 'required|integer|exists:provinces,id',
        ])->validate();

        try {
            $validated['etat_ville'] = 1;

            $ville = MissionVille::create($validated);

            return response()->json([
                'message' => "Enregistrement effectué avec succès.",
                'data'    => $ville,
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
