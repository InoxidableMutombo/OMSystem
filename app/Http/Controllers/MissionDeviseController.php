<?php

namespace App\Http\Controllers;

use App\Models\MissionDevise;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class MissionDeviseController extends Controller
{
    public function creation_devise(Request $request)
    {
        // $messages = [
        //     'sigle_devise.required' => 'Le sigle de la devise est obligatoire.',
        //     'sigle_devise.string'   => 'Le sigle de la devise doit être une chaîne de caractères.',
        //     'sigle_devise.max'      => 'Le sigle de la devise ne peut pas dépasser 10 caractères.',
        //     'sigle_devise.unique'   => 'Ce sigle de devise est déjà utilisé.',

        //     'desi_devise.required'  => 'La désignation de la devise est obligatoire.',
        //     'desi_devise.string'    => 'La désignation de la devise doit être une chaîne de caractères.',
        //     'desi_devise.max'       => 'La désignation de la devise ne peut pas dépasser 100 caractères.',
        //     'desi_devise.unique'    => 'Cette désignation de devise est déjà utilisée.',

        //     'fk_agent_create.required' => 'L’agent créateur est obligatoire.',
        //     'fk_agent_create.integer'  => 'L’agent créateur doit être un identifiant numérique.',
        //     'fk_agent_create.exists'   => 'L’agent créateur sélectionné est invalide.',
        // ];

        $validated = Validator::make($request->all(), [
            'sigle_devise'    => 'required|string|max:10|unique:mission_devises,sigle_devise',
            'desi_devise'     => 'required|string|max:100|unique:mission_devises,desi_devise',
             'fk_agent_create'  => 'required|integer',]);
        // ], $messages);

        if ($validated->fails()) {
            return response()->json([
                'message' => "Le formulaire contient des erreurs.",
                'errors'  => $validated->errors(),
                'code'    => 422,
            ], 422);
        }   

        try {
            $validated['etat_devise'] = 1;

            $devise = MissionDevise::create($validated);

            return response()->json([
                'message' => "Enregistrement effectué avec succès.",
                'data'    => $devise,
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
