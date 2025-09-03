<?php

namespace App\Http\Controllers;

use App\Models\MissionTauxEchange;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class MissionTauxEchangeController extends Controller
{
    public function creation_tauxechange(Request $request)
    {

        $validated = Validator::make($request->all(), [
            'taux_jour'            => 'required|numeric|min:0',
            'fk_agent_create'      => 'nullable|integer|exists:mission_agents,id',
            'fk_devise_locale'     => 'required|integer|exists:mission_devises,id',
            'fk_devise_etrangere'  => 'required|integer|exists:mission_devises,id|different:fk_devise_locale',
        ])->validate();

        try {
            $validated['etat_taux_echange'] = 1;

            $tauxechange = MissionTauxEchange::create($validated);

            return response()->json([
                'message' => "Enregistrement effectué avec succès.",
                'data'    => $tauxechange,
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
