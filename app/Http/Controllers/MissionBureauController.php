<?php

namespace App\Http\Controllers;

use App\Models\MissionBureau;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class MissionBureauController extends Controller
{
    public function creation_bureau(Request $request)
    {

        $validated = Validator::make($request->all(), [
            'sigle_bureau'     => 'required|string|max:15',
            'desi_bureau' => 'required|string|max:100|unique:designations,desi_bureau',
            'etat_bureau'      => 'nullable|integer',
            'fk_agent_create'  => 'nullable|integer|exists:mission_agents,id',
            'fk_service'       => 'required|integer|exists:mission_services,id',
        ])->validate();

        try {
            $validated['etat_bureau'] = 1;

            $bureau = MissionBureau::create($validated);

            return response()->json([
                'message' => "Enregistrement effectué avec succès.",
                'data'    => $bureau,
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
