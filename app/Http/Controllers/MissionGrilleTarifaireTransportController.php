<?php

namespace App\Http\Controllers;

use App\Models\MissionGrilleTarifaireTransport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class MissionGrilleTarifaireTransportController extends Controller
{
    public function creation_tariftrans(Request $request)
    {

        $validated = Validator::make($request->all(), [
            'montant_billet'         => 'nullable|numeric',
            'montant_gopass'         => 'nullable|numeric',
            'montant_axe_secondaire' => 'nullable|numeric',
            'fk_moyen_transport'     => 'required|integer|exists:mission_moyen_transports,id',
            'fk_type_billet'         => 'required|integer|exists:mission_type_billets,id',
            'fk_ville_destination'   => 'required|integer|exists:mission_villes,id',
            'fk_type_vols'           => 'required|integer|exists:mission_type_vols,id',
            'fk_devise'              => 'required|integer|exists:mission_devises,id',
        ])->validate();

        try {
            $validated['etat_billet'] = 1;

            $tariftrans = MissionGrilleTarifaireTransport::create($validated);

            return response()->json([
                'message' => "Enregistrement effectué avec succès.",
                'data'    => $tariftrans,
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
