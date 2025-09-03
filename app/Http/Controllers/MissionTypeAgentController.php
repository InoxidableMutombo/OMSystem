<?php

namespace App\Http\Controllers;

use App\Models\MissionTypeAgent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class MissionTypeAgentController extends Controller
{
    /**
     * Règles de validation
     */
    private function rules($id = null, $isUpdate = false)
    {
        return [
            'sigle_type_agents'  => ($isUpdate ? 'sometimes' : 'required') . "|string|max:10|unique:type_agents,sigle_type_agents," . ($id ?? 'NULL') . ",id",
            'desi_type_agents'   => ($isUpdate ? 'sometimes' : 'required') . "|string|max:50|unique:type_agents,desi_type_agents," . ($id ?? 'NULL') . ",id",
            'fk_agent_create'    => $isUpdate ? 'sometimes|integer' : 'required|integer',
            'etat_type_agents'   => $isUpdate ? 'sometimes|integer' : '',
        ];
    }

    /**
     * Messages de validation
     */
    private function messages()
    {
        return [
            'sigle_type_agents.required' => 'Le sigle type agent est obligatoire.',
            'sigle_type_agents.string'   => 'Le sigle type agent doit être une chaîne de caractères.',
            'sigle_type_agents.max'      => 'Le sigle type agent ne peut pas dépasser 10 caractères.',
            'sigle_type_agents.unique'   => 'Le sigle type agent est déjà utilisé.',

            'desi_type_agents.required'  => 'La désignation type agent est obligatoire.',
            'desi_type_agents.string'    => 'La désignation type agent doit être une chaîne de caractères.',
            'desi_type_agents.max'       => 'La désignation type agent ne peut pas dépasser 50 caractères.',
            'desi_type_agents.unique'    => 'La désignation type agent est déjà utilisée.',

            'fk_agent_create.required'   => 'L’agent créateur est obligatoire.',
            'fk_agent_create.integer'    => 'L’agent créateur doit être un identifiant numérique.',
        ];
    }

    /**
     * Réponse JSON unifiée
     */
    private function response($message, $data = null, $code = 200, $errors = null)
    {
        return response()->json([
            'message' => $message,
            'data'    => $data,
            'errors'  => $errors,
            'code'    => $code,
        ], $code);
    }

    /**
     * Création d’un type agent
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), $this->rules(), $this->messages());

        if ($validator->fails()) {
            return $this->response("Données invalides.", null, 422, $validator->errors());
        }

        try {
            $data = $validator->validated();
            $data['sigle_type_agents'] = strtoupper($data['sigle_type_agents']);
            $data['desi_type_agents']  = ucfirst(strtolower($data['desi_type_agents']));
            $data['etat_type_agents']  = 1;

            $agent = MissionTypeAgent::create($data);

            return $this->response("Type agent enregistré avec succès.", $agent, 201);
        } catch (\Throwable $e) {
            return $this->response("Échec de l’enregistrement.", null, 500, $e->getMessage());
        }
    }

    /**
     * Liste avec pagination
     */
    public function index(Request $request)
    {
        $perPage = $request->input('per_page', 10);
        $agents = MissionTypeAgent::paginate($perPage);

        return $this->response("Liste des types d’agents.", [
            "content"    => $agents->items(),
            "pagination" => [
                "current_page" => $agents->currentPage(),
                "last_page"    => $agents->lastPage(),
                "per_page"     => $agents->perPage(),
                "total"        => $agents->total(),
            ],
        ]);
    }

    /**
     * Recherche par ID
     */
    public function show($id)
    {
        try {
            $agent = MissionTypeAgent::find($id);

            if (!$agent) {
                return $this->response("Type agent introuvable pour l'ID : $id.", null, 404);
            }

            return $this->response("Type agent trouvé.", $agent);
        } catch (\Throwable $e) {
            return $this->response("Erreur lors de la recherche.", null, 500, $e->getMessage());
        }
    }

    /**
     * Modification
     */
    public function update(Request $request, $id)
    {
        try {
            $agent = MissionTypeAgent::find($id);

            if (!$agent) {
                return $this->response("Type agent introuvable pour l'ID : $id.", null, 404);
            }

            $validator = Validator::make($request->all(), $this->rules($id, true), $this->messages());

            if ($validator->fails()) {
                return $this->response("Données invalides.", null, 422, $validator->errors());
            }

            $agent->update($validator->validated());

            return $this->response("Type agent mis à jour avec succès.", $agent);
        } catch (\Throwable $e) {
            return $this->response("Erreur lors de la modification.", null, 500, $e->getMessage());
        }
    }

    /**
     * Suppression
     */
    public function destroy($id)
    {
        try {
            $agent = MissionTypeAgent::find($id);

            if (!$agent) {
                return $this->response("Type agent introuvable pour l'ID : $id.", null, 404);
            }

            // Vérifier si ce type agent est lié à d’autres enregistrements (exemple hypothétique)
            $hasDependencies = DB::table('agents')->where('fk_type_agent', $id)->exists();

            if ($hasDependencies) {
                $agent->etat_type_agents = 0;
                $agent->save();

                return $this->response("Type agent désactivé (car lié à des agents existants).");
            }

            $agent->delete();

            return $this->response("Type agent supprimé avec succès.");
        } catch (\Throwable $e) {
            return $this->response("Erreur lors de la suppression.", null, 500, $e->getMessage());
        }
    }

    /**
     * Mise à jour état/visible
     */
    public function updateEtat(Request $request, $id)
    {
        $data = $request->only(['etat_type_agents']);

        if (!isset($data['etat_type_agents']) || !in_array($data['etat_type_agents'], [0, 1])) {
            return $this->response("Le champ 'etat_type_agents' est invalide. Utilisez 0 ou 1.", null, 400);
        }

        try {
            $agent = MissionTypeAgent::find($id);

            if (!$agent) {
                return $this->response("Type agent introuvable pour l'ID : $id.", null, 404);
            }

            $agent->update([
                'etat_type_agents' => $data['etat_type_agents'],
            ]);

            return $this->response("Type agent mis à jour avec succès.", [
                'etat_type_agents' => $agent->etat_type_agents ? 'activé' : 'désactivé',
            ]);
        } catch (\Throwable $e) {
            return $this->response("Erreur lors de la mise à jour.", null, 500, $e->getMessage());
        }
    }
}

