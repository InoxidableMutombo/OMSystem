<?php

namespace App\Http\Controllers;

use App\Models\MissionProvince;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class MissionProvinceController extends Controller
{
    /**
     * Règles de validation
     */
    private function rules($id = null, $isUpdate = false)
    {
        return [
            'code_province'   => ($isUpdate ? 'sometimes' : 'required') . "|string|max:5|unique:mission_provinces,code_province," . ($id ?? 'NULL') . ",id",
            'sigle_province'  => ($isUpdate ? 'sometimes' : 'required') . "|string|max:10|unique:mission_provinces,sigle_province," . ($id ?? 'NULL') . ",id",
            'desi_province'   => ($isUpdate ? 'sometimes' : 'required') . "|string|max:50|unique:mission_provinces,desi_province," . ($id ?? 'NULL') . ",id",
            'fk_agent_create' => $isUpdate ? 'sometimes|integer' : 'required|integer',
            'etat_province'   => $isUpdate ? 'sometimes|integer' : '',
        ];
    }

    /**
     * Messages de validation
     */
    private function messages()
    {
        return [
            'code_province.required' => 'Le code province est obligatoire.',
            'code_province.string'   => 'Le code province doit être une chaîne de caractères.',
            'code_province.max'      => 'Le code province ne peut pas dépasser 10 caractères.',
            'code_province.unique'   => 'Le code province est déjà utilisé.',

            'sigle_province.required' => 'Le sigle province est obligatoire.',
            'sigle_province.string'   => 'Le sigle province doit être une chaîne de caractères.',
            'sigle_province.max'    => 'Le sigle province doit contenir exactement 10 caractères.',
            'sigle_province.unique'   => 'Le sigle province est déjà utilisé.',

            'desi_province.required'  => 'La désignation province est obligatoire.',
            'desi_province.string'    => 'La désignation province doit être une chaîne de caractères.',
            'desi_province.max'       => 'La désignation province ne peut pas dépasser 50 caractères.',
            'desi_province.unique'    => 'La désignation province est déjà utilisée.',

            'fk_agent_create.required' => 'L’agent créateur est obligatoire.',
            'fk_agent_create.integer'  => 'L’agent créateur doit être un identifiant numérique.',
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
     * Création d’une province
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), $this->rules(), $this->messages());

        if ($validator->fails()) {
            return $this->response("Données invalides.", null, 422, $validator->errors());
        }

        try {
            $data = $validator->validated();
            $data['code_province']  = strtoupper($data['code_province']);
            $data['sigle_province'] = strtoupper($data['sigle_province']);
            $data['desi_province']  = ucfirst(strtolower($data['desi_province']));
            $data['etat_province']  = 1;

            $province = MissionProvince::create($data);

            return $this->response("Province enregistrée avec succès.", $province, 201);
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
        $provinces = MissionProvince::paginate($perPage);

        return $this->response("Liste des provinces.", [
            "content"    => $provinces->items(),
            "pagination" => [
                "current_page" => $provinces->currentPage(),
                "last_page"    => $provinces->lastPage(),
                "per_page"     => $provinces->perPage(),
                "total"        => $provinces->total(),
            ],
        ]);
    }

    /**
     * Recherche par ID
     */
    public function show($id)
    {
        try {
            $province = MissionProvince::find($id);

            if (!$province) {
                return $this->response("Province introuvable pour l'ID : $id.", null, 404);
            }

            return $this->response("Province trouvée.", $province);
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
            $province = MissionProvince::find($id);

            if (!$province) {
                return $this->response("Province introuvable pour l'ID : $id.", null, 404);
            }

            $validator = Validator::make($request->all(), $this->rules($id, true), $this->messages());

            if ($validator->fails()) {
                return $this->response("Données invalides.", null, 422, $validator->errors());
            }

            $province->update($validator->validated());

            return $this->response("Province mise à jour avec succès.", $province);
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
            $province = MissionProvince::find($id);

            if (!$province) {
                return $this->response("Province introuvable pour l'ID : $id.", null, 404);
            }

            // Vérifier si des villes de cette province sont liées à une mission ou une grille
            $hasDependencies = DB::table('mission_villes as v')
                ->where('v.fk_province', $id)
                ->where(function ($query) {
                    $query->whereExists(function ($q) {
                        $q->selectRaw(1)
                            ->from('mission_ordre_missions as om')
                            ->whereColumn('om.fk_ville_destination', 'v.id');
                    })
                        ->orWhereExists(function ($q) {
                            $q->selectRaw(1)
                                ->from('mission_grille_tarifaire_transports as gt')
                                ->whereColumn('gt.fk_ville_destination', 'v.id');
                        });
                })
                ->exists();

            if ($hasDependencies) {
                // Désactivation
                $province->active = 0;
                $province->save();

                return $this->response("Province désactivée (car liée à des villes utilisées).");
            }

            // Sinon suppression
            $province->delete();

            return $this->response("Province supprimée avec succès.");
        } catch (\Throwable $e) {
            return $this->response("Erreur lors de la suppression.", null, 500, $e->getMessage());
        }
    }

    /**
     * Mise à jour état/visible
     */
    public function updateEtatProvince(Request $request, $id)
    {
        $data = $request->only(['etat_province']);

        foreach (['etat_province'] as $field) {
            if (!isset($data[$field]) || !in_array($data[$field], [0, 1])) {
                return $this->response("Le champ '$field' est invalide. Utilisez 0 ou 1.", null, 400);
            }
        }

        try {
            $province = MissionProvince::find($id);

            if (!$province) {
                return $this->response("Province introuvable pour l'ID : $id.", null, 404);
            }

            $province->update([
                'etat_province'   => $data['etat_province'],
            ]);

            return $this->response("Province mise à jour avec succès.", [
                'etat_province'    => $province->etat_province ? 'activée' : 'désactivée',
            ]);
        } catch (\Throwable $e) {
            return $this->response("Erreur lors de la mise à jour.", null, 500, $e->getMessage());
        }
    }
}
