<?php

namespace App\Http\Controllers;

use App\Models\MissionMoyenTransport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class MissionMoyenTransportController extends Controller
{
    public function creation_moyentrans(Request $request)
    {

        $validated = Validator::make($request->all(), [
            'desi_moyen_transport' => 'required|string|max:100',
            'fk_agent_create'      => 'nullable|integer|exists:mission_agents,id',
        ])->validate();

        try {
            $validated['etat_moyen_transport'] = 1;

            $moyentrans = MissionMoyenTransport::create($validated);

            return response()->json([
                'message' => "Enregistrement effectué avec succès.",
                'data'    => $moyentrans,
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
