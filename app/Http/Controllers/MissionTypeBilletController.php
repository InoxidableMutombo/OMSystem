<?php

namespace App\Http\Controllers;

use App\Models\MissionTypeBillet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class MissionTypeBilletController extends Controller
{
    private function validateRequest(Request $request, $id = null, $isUpdate = false)
    {
        $rules = [
            'desi_type_billet'   => ($isUpdate ? 'sometimes' : 'required') . "|string|max:100|unique:mission_type_billets,desi_type_billet," . ($id ?? 'NULL'),
            'fk_agent_create'    => $isUpdate ? 'sometimes|integer' : 'required|integer',
            'etat_type_billet'   => $isUpdate ? 'sometimes|in:0,1' : 'nullable|in:0,1',
        ];

        $messages = [
            'desi_type_billet.required' => 'La désignation du type de billet est obligatoire.',
            'desi_type_billet.max'      => 'La désignation ne peut pas dépasser 100 caractères.',
            'desi_type_billet.unique'   => 'Ce type de billet existe déjà.',

            'fk_agent_create.required'  => 'L’agent créateur est obligatoire.',
            'fk_agent_create.integer'   => 'L’agent créateur doit être un identifiant numérique.',

            'etat_type_billet.in'       => "L’état doit être 0 (désactivé) ou 1 (activé).",
        ];

        return Validator::make($request->all(), $rules, $messages);
    }

    private function response(string $message, $data = null, int $code = 200, $errors = null)
    {
        return response()->json([
            'message' => $message,
            'data'    => $data,
            'errors'  => $errors,
            'status'  => $code
        ], $code);
    }

    public function index(Request $request)
    {
        $typesBillet = MissionTypeBillet::paginate($request->get('per_page', 10));

        return $this->response("Liste des types de billet.", [
            "items"      => $typesBillet->items(),
            "pagination" => [
                "current_page" => $typesBillet->currentPage(),
                "last_page"    => $typesBillet->lastPage(),
                "per_page"     => $typesBillet->perPage(),
                "total"        => $typesBillet->total(),
            ],
        ]);
    }

    public function store(Request $request)
    {
        $validator = $this->validateRequest($request);

        if ($validator->fails()) {
            return $this->response("Données invalides.", null, 422, $validator->errors());
        }

        $typeBillet = MissionTypeBillet::create(array_merge(
            $validator->validated(),
            ['etat_type_billet' => $request->etat_type_billet ?? 1]
        ));

        return $this->response("Type de billet enregistré avec succès.", $typeBillet, 201);
    }

    public function show($id)
    {
        $typeBillet = MissionTypeBillet::find($id);
        if (!$typeBillet) {
            return $this->response("Type de billet non trouvé.", null, 404);
        }

        return $this->response("Type de billet trouvé.", $typeBillet);
    }

    public function update(Request $request, $id)
    {
        $typeBillet = MissionTypeBillet::find($id);

        if (!$typeBillet) {
            return $this->response("Type de billet non trouvé.", null, 404);
        }

        $validator = $this->validateRequest($request, $id, true);

        if ($validator->fails()) {
            return $this->response("Données invalides.", null, 422, $validator->errors());
        }

        $typeBillet->update($validator->validated());

        return $this->response("Type de billet mis à jour avec succès.", $typeBillet);
    }

    public function destroy($id)
    {
        $typeBillet = MissionTypeBillet::find($id);

        if (!$typeBillet) {
            return $this->response("Type de billet non trouvé.", null, 404);
        }

        $typeBillet->delete();

        return $this->response("Type de billet supprimé avec succès.");
    }

    public function updateEtatMissionTypeBillet(Request $request, $id)
    {
        $typeBillet = MissionTypeBillet::find($id);

        if (!$typeBillet) {
            return $this->response("Type de billet non trouvé.", null, 404);
        }

        $request->validate([
            'etat_type_billet' => 'required|in:0,1'
        ], [
            'etat_type_billet.required' => "Le champ 'etat_type_billet' est obligatoire.",
            'etat_type_billet.in'       => "Le champ 'etat_type_billet' doit être 0 ou 1.",
        ]);

        $typeBillet->update(['etat_type_billet' => $request->etat_type_billet]);

        return $this->response("État mis à jour avec succès.", [
            'etat_type_billet' => $typeBillet->etat_type_billet ? 'activé' : 'désactivé',
        ]);
    }
}
