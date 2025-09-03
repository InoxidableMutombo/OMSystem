<?php

namespace App\Http\Controllers;

use App\Models\MissionEtatCivil;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class MissionEtatCivilController extends Controller
{
    public function creation_etat_civil(Request $request)
    {
        $messages = [
            'sigle_etatcivil.required' => 'Le sigle état civil est obligatoire.',
            'sigle_etatcivil.string'   => 'Le sigle état civil doit être une chaîne de caractères.',
            'sigle_etatcivil.size'     => 'Le sigle état civil doit contenir exactement 1 caractère.',
            'sigle_etatcivil.unique'   => 'Le sigle état civil est déjà utilisé.',

            'desi_etatcivil.required'  => 'La désignation état civil est obligatoire.',
            'desi_etatcivil.string'    => 'La désignation état civil doit être une chaîne de caractères.',
            'desi_etatcivil.max'       => 'La désignation état civil ne peut pas dépasser 15 caractères.',
            'desi_etatcivil.unique'    => 'La désignation état civil est déjà utilisée.',

            'fk_agent_create.required' => 'L’agent créateur est obligatoire.',
            'fk_agent_create.integer'  => 'L’agent créateur doit être un identifiant numérique.',
        ];

        $validator = Validator::make($request->all(), [
            'sigle_etatcivil'  => 'required|string|size:1|unique:mission_etat_civils,sigle_etatcivil',
            'desi_etatcivil'   => 'required|string|max:15|unique:mission_etat_civils,desi_etatcivil',
            'fk_agent_create'  => 'required|integer',
        ], $messages);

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
            $data['sigle_etatcivil'] = strtoupper($data['sigle_etatcivil']); // majuscule
            $data['desi_etatcivil']  = ucfirst(strtolower($data['desi_etatcivil'])); // première lettre majuscule
            $data['etat_etatcivil']  = 1;

            // Insertion en base
            $etatcivil = MissionEtatCivil::create($data);

            return response()->json([
                'message' => "Enregistrement effectué avec succès.",
                'data'    => $etatcivil,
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
    // Affichage des états civils avec pagination
    public function afficherEtatCivil(Request $request)
    {
        // Nombre d'éléments par page (par défaut 10)
        $perPage = $request->input('per_page', 10);

        // Pagination des états civils
        $etatCivils = MissionEtatCivil::paginate($perPage);

        return response()->json([
            "content" => $etatCivils->items(),  // Les éléments de la page actuelle
            "pagination" => [
                "current_page" => $etatCivils->currentPage(),
                "last_page" => $etatCivils->lastPage(),
                "per_page" => $etatCivils->perPage(),
                "total" => $etatCivils->total(),
            ],
            "code" => 200
        ], 200);
    }

    // Recherche d'un état civil par ID
    public function rechercherEtatCivilParId($id)
    {
        try {
            $etatCivil = MissionEtatCivil::find($id);

            if (!$etatCivil) {
                return response()->json([
                    'message' => "État civil introuvable pour l'ID : $id.",
                    'code'    => 404,
                ], 404);
            }

            return response()->json([
                'message' => "État civil trouvé.",
                'data'    => $etatCivil,
                'code'    => 200,
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'message' => "Erreur lors de la recherche de l'état civil.",
                'error'   => $e->getMessage(),
                'code'    => 500,
            ], 500);
        }
    }

    // Modification d'un état civil par ID
    public function modifierEtatCivil(Request $request, $id)
    {
        try {
            $etatCivil = MissionEtatCivil::find($id);

            if (!$etatCivil) {
                return response()->json([
                    'message' => "État civil introuvable pour l'ID : $id.",
                    'code'    => 404,
                ], 404);
            }

            // Validation des champs modifiables
            $validator = Validator::make($request->all(), [
                'sigle_etatcivil' => "sometimes|string|size:1|unique:mission_etat_civils,sigle_etatcivil,$id",
                'desi_etatcivil'  => "sometimes|string|max:15|unique:mission_etat_civils,desi_etatcivil,$id",
                'etat_etatcivil'  => "sometimes|integer",
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'message' => "Données invalides.",
                    'errors'  => $validator->errors(),
                    'code'    => 422,
                ], 422);
            }

            // Mise à jour
            $etatCivil->update($validator->validated());

            return response()->json([
                'message' => "État civil mis à jour avec succès.",
                'data'    => $etatCivil,
                'code'    => 200,
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'message' => "Erreur lors de la modification.",
                'error'   => $e->getMessage(),
                'code'    => 500,
            ], 500);
        }
    }

    // Suppression d'un état civil par ID
    public function supprimerEtatCivil($id)
    {
        try {
            $etatCivil = MissionEtatCivil::find($id);

            if (!$etatCivil) {
                return response()->json([
                    'message' => "État civil introuvable pour l'ID : $id.",
                    'code'    => 404,
                ], 404);
            }

            $etatCivil->delete();

            return response()->json([
                'message' => "État civil supprimé avec succès.",
                'code'    => 200,
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'message' => "Erreur lors de la suppression.",
                'error'   => $e->getMessage(),
                'code'    => 500,
            ], 500);
        }
    }
    // Mettre à jour l'état actif et la visibilité d'un état civil
public function updateEtatCivil(Request $request, $id)
{
    $data = $request->only(['etat', 'visible']);

    // Vérification des valeurs
    foreach (['etat', 'visible'] as $field) {
        if (!isset($data[$field]) || !in_array($data[$field], [0, 1])) {
            return response()->json([
                'message' => "Le champ '$field' est invalide. Utilisez 0 ou 1.",
                'code' => 400,
            ], 400);
        }
    }

    try {
        $etatCivil = MissionEtatCivil::find($id);

        if (!$etatCivil) {
            return response()->json([
                'message' => "État civil introuvable pour l'ID : $id.",
                'code' => 404,
            ], 404);
        }

        // Mise à jour en une seule ligne
        $etatCivil->update([
            'actif'   => $data['etat'],
            'visible' => $data['visible'],
        ]);

        return response()->json([
            'message' => "État civil mis à jour avec succès.",
            'etat' => $etatCivil->actif ? 'activé' : 'désactivé',
            'visible' => $etatCivil->visible ? 'visible' : 'invisible',
            'code' => 200,
        ], 200);

    } catch (\Throwable $e) {
        return response()->json([
            'message' => "Erreur lors de la mise à jour de l'état civil.",
            'error' => $e->getMessage(),
            'code' => 500,
        ], 500);
    }
}
}
