<?php

namespace App\Http\Controllers;

use App\Models\MissionTypeVol;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class MissionTypeVolController extends Controller
{
    /**
     * Validation générique
     */
    private function validateRequest(Request $request, $id = null, $isUpdate = false)
    {
        $rules = [
            'desi_type_vol'   => ($isUpdate ? 'sometimes' : 'required') . "|string|max:100|unique:mission_type_vols,desi_type_vol," . ($id ?? 'NULL'),
            'fk_agent_create' => $isUpdate ? 'sometimes|integer' : 'required|integer',
            'etat_type_vol'   => $isUpdate ? 'sometimes|in:0,1' : 'nullable|in:0,1',
        ];

        $messages = [
            'desi_type_vol.required' => 'La désignation du type de vol est obligatoire.',
            'desi_type_vol.max'      => 'La désignation ne peut pas dépasser 100 caractères.',
            'desi_type_vol.unique'   => 'Ce type de vol existe déjà.',

            'fk_agent_create.required' => 'L’agent créateur est obligatoire.',
            'fk_agent_create.integer'  => 'L’agent créateur doit être un identifiant numérique.',

            'etat_type_vol.in'        => "L’état doit être 0 (désactivé) ou 1 (activé).",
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
        $typesVol = MissionTypeVol::paginate($request->get('per_page', 10));

        return $this->response("Liste des types de vol.", [
            "items"      => $typesVol->items(),
            "pagination" => [
                "current_page" => $typesVol->currentPage(),
                "last_page"    => $typesVol->lastPage(),
                "per_page"     => $typesVol->perPage(),
                "total"        => $typesVol->total(),
            ],
        ]);
    }

    /**
     * Création
     */
    public function store(Request $request)
    {
        $validator = $this->validateRequest($request);

        if ($validator->fails()) {
            return $this->response("Données invalides.", null, 422, $validator->errors());
        }

        $typeVol = MissionTypeVol::create(array_merge(
            $validator->validated(),
            ['etat_type_vol' => $request->etat_type_vol ?? 1]
        ));

        return $this->response("Type de vol enregistré avec succès.", $typeVol, 201);
    }

    /**
     * Affichage par ID
     */
    public function show($id)
    {
        $typeVol = MissionTypeVol::find($id);
        if (!$typeVol) {
            return $this->response("Type de vol non trouvé.", null, 404);
        }

        return $this->response("Type de vol trouvé.", $typeVol);
    }

    /**
     * Mise à jour
     */
    public function update(Request $request, $id)
    {
        $typeVol = MissionTypeVol::find($id);

        if (!$typeVol) {
            return $this->response("Type de vol non trouvé.", null, 404);
        }

        $validator = $this->validateRequest($request, $id, true);

        if ($validator->fails()) {
            return $this->response("Données invalides.", null, 422, $validator->errors());
        }

        $typeVol->update($validator->validated());

        return $this->response("Type de vol mis à jour avec succès.", $typeVol);
    }

    /**
     * Suppression
     */
    public function destroy($id)
    {
        $typeVol = MissionTypeVol::find($id);

        if (!$typeVol) {
            return $this->response("Type de vol non trouvé.", null, 404);
        }

        $typeVol->delete();

        return $this->response("Type de vol supprimé avec succès.");
    }

    /**
     * Mise à jour de l’état
     */
    public function updateEtatMissionTypeVol(Request $request, $id)
    {
        $typeVol = MissionTypeVol::find($id);

        if (!$typeVol) {
            return $this->response("Type de vol non trouvé.", null, 404);
        }

        $request->validate([
            'etat_type_vol' => 'required|in:0,1'
        ], [
            'etat_type_vol.required' => "Le champ 'etat_type_vol' est obligatoire.",
            'etat_type_vol.in'       => "Le champ 'etat_type_vol' doit être 0 ou 1.",
        ]);

        $typeVol->update(['etat_type_vol' => $request->etat_type_vol]);

        return $this->response("État mis à jour avec succès.", [
            'etat_type_vol' => $typeVol->etat_type_vol ? 'activé' : 'désactivé',
        ]);
    }
}
