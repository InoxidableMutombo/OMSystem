<?php

namespace App\Http\Controllers;

use App\Models\MissionFonction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class MissionFonctionController extends Controller
{
    /**
     * Validation générique
     */
    private function validateRequest(Request $request, $id = null, $isUpdate = false)
    {
        $rules = [
            'sigle_fonction'  => ($isUpdate ? 'sometimes' : 'required') . "|string|max:15|unique:fonctions,sigle_fonction," . ($id ?? 'NULL'),
            'desi_fonction'   => ($isUpdate ? 'sometimes' : 'required') . "|string|max:100|unique:fonctions,desi_fonction," . ($id ?? 'NULL'),
            'fk_agent_create' => $isUpdate ? 'sometimes|integer' : 'required|integer',
            'etat_fonction'   => $isUpdate ? 'sometimes|in:0,1' : 'nullable|in:0,1',
        ];

        $messages = [
            'sigle_fonction.required' => 'Le sigle fonction est obligatoire.',
            'sigle_fonction.max'      => 'Le sigle fonction ne peut pas dépasser 15 caractères.',
            'sigle_fonction.unique'   => 'Le sigle fonction est déjà utilisé.',

            'desi_fonction.required'  => 'La désignation fonction est obligatoire.',
            'desi_fonction.max'       => 'La désignation fonction ne peut pas dépasser 100 caractères.',
            'desi_fonction.unique'    => 'La désignation fonction est déjà utilisée.',

            'fk_agent_create.required' => 'L’agent créateur est obligatoire.',
            'fk_agent_create.integer'  => 'L’agent créateur doit être un identifiant numérique.',

            'etat_fonction.in'        => "L’état fonction doit être 0 (désactivée) ou 1 (activée).",
        ];

        return Validator::make($request->all(), $rules, $messages);
    }

    /**
     * Réponse JSON unifiée
     */
    private function response(string $message, $data = null, int $code = 200, $errors = null)
    {
        return response()->json([
            'message' => $message,
            'data'    => $data,
            'errors'  => $errors,
            'status'  => $code
        ], $code);
    }

    /**
     * Liste avec pagination
     */
    public function index(Request $request)
    {
        $fonctions = MissionFonction::paginate($request->get('per_page', 10));

        return $this->response("Liste des fonctions.", [
            "items"      => $fonctions->items(),
            "pagination" => [
                "current_page" => $fonctions->currentPage(),
                "last_page"    => $fonctions->lastPage(),
                "per_page"     => $fonctions->perPage(),
                "total"        => $fonctions->total(),
            ],
        ]);
    }

    /**
     * Création d’une fonction
     */
    public function store(Request $request)
    {
        $validator = $this->validateRequest($request);

        if ($validator->fails()) {
            return $this->response("Données invalides.", null, 422, $validator->errors());
        }

        $fonction = MissionFonction::create(array_merge(
            $validator->validated(),
            ['etat_fonction' => $request->etat_fonction ?? 1]
        ));

        return $this->response("Fonction enregistrée avec succès.", $fonction, 201);
    }

    /**
     * Affichage d’une fonction par ID
     */
    public function show($id)
    {
        $fonction = MissionFonction::find($id);
        if (!$fonction) {
            return $this->response("Fonction non trouvée.", null, 404);
        }

        return $this->response("Fonction trouvée.", $fonction);
    }

    /**
     * Mise à jour
     */
    public function update(Request $request, $id)
    {
        $fonction = MissionFonction::find($id);

        if (!$fonction) {
            return $this->response("Fonction non trouvée.", null, 404);
        }

        $validator = $this->validateRequest($request, $id, true);

        if ($validator->fails()) {
            return $this->response("Données invalides.", null, 422, $validator->errors());
        }

        $fonction->update($validator->validated());

        return $this->response("Fonction mise à jour avec succès.", $fonction);
    }

    /**
     * Suppression
     */
    public function destroy($id)
    {
        $fonction = MissionFonction::find($id);

        if (!$fonction) {
            return $this->response("Fonction non trouvée.", null, 404);
        }

        $fonction->delete();

        return $this->response("Fonction supprimée avec succès.");
    }

    /**
     * Mise à jour de l’état
     */
    public function updateEtatMissionFonction(Request $request, $id)
    {
        $fonction = MissionFonction::find($id);

        if (!$fonction) {
            return $this->response("Fonction non trouvée.", null, 404);
        }

        $request->validate([
            'etat_fonction' => 'required|in:0,1'
        ], [
            'etat_fonction.required' => "Le champ 'etat_fonction' est obligatoire.",
            'etat_fonction.in'       => "Le champ 'etat_fonction' doit être 0 ou 1.",
        ]);

        $fonction->update(['etat_fonction' => $request->etat_fonction]);

        return $this->response("État mis à jour avec succès.", [
            'etat_fonction' => $fonction->etat_fonction ? 'activée' : 'désactivée',
        ]);
    }
}
