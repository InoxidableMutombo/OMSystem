<?php

namespace App\Http\Controllers;

use App\Models\MissionNiveauEtude;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class MissionNiveauEtudeController extends Controller
{
    private array $fields = [
        'sigle_niveau_etude' => ['max' => 10],
        'desi_niveau_etude'  => ['max' => 50],
        'etat_niveau_etude'  => ['values' => [0, 1]],
        'fk_agent_create'    => ['type' => 'integer'],
    ];

    private function rules($id = null, $isUpdate = false): array
    {
        $rules = [];
        foreach (['sigle_niveau_etude', 'desi_niveau_etude'] as $field) {
            $rules[$field] = ($isUpdate ? 'sometimes' : 'required') . "|string|max:{$this->fields[$field]['max']}|unique:niveau_etudes,$field," . ($id ?? 'NULL') . ",id";
        }
        $rules['fk_agent_create']   = $isUpdate ? 'sometimes|integer' : 'required|integer';
        if (!$isUpdate) $rules['etat_niveau_etude'] = 'integer';
        return $rules;
    }

    private function messages(): array
    {
        return [
            'sigle_niveau_etude.required' => 'Le sigle est obligatoire.',
            'sigle_niveau_etude.string'   => 'Le sigle doit être une chaîne.',
            'sigle_niveau_etude.max'      => 'Le sigle ne peut dépasser 10 caractères.',
            'sigle_niveau_etude.unique'   => 'Le sigle est déjà utilisé.',

            'desi_niveau_etude.required' => 'La désignation est obligatoire.',
            'desi_niveau_etude.string'   => 'La désignation doit être une chaîne.',
            'desi_niveau_etude.max'      => 'La désignation ne peut dépasser 50 caractères.',
            'desi_niveau_etude.unique'   => 'La désignation est déjà utilisée.',

            'fk_agent_create.required' => 'L’agent créateur est obligatoire.',
            'fk_agent_create.integer'  => 'L’agent créateur doit être un identifiant numérique.',
        ];
    }

    private function response($message, $data = null, $code = 200, $errors = null)
    {
        return response()->json(compact('message', 'data', 'errors', 'code'), $code);
    }

    private function prepareData(array $data): array
    {
        return [
            'sigle_niveau_etude' => strtoupper($data['sigle_niveau_etude']),
            'desi_niveau_etude'  => ucfirst(strtolower($data['desi_niveau_etude'])),
            'fk_agent_create'    => $data['fk_agent_create'],
            'etat_niveau_etude'  => $data['etat_niveau_etude'] ?? 1,
        ];
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), $this->rules(), $this->messages());
        if ($validator->fails()) return $this->response("Données invalides.", null, 422, $validator->errors());

        try {
            $niveau = MissionNiveauEtude::create($this->prepareData($validator->validated()));
            return $this->response("Niveau d'étude créé avec succès.", $niveau, 201);
        } catch (\Throwable $e) {
            return $this->response("Échec de l’enregistrement.", null, 500, $e->getMessage());
        }
    }

    public function index(Request $request)
    {
        $perPage = $request->input('per_page', 10);
        $niveaux = MissionNiveauEtude::paginate($perPage);
        return $this->response("Liste des niveaux d'étude.", [
            'content' => $niveaux->items(),
            'pagination' => [
                'current_page' => $niveaux->currentPage(),
                'last_page'    => $niveaux->lastPage(),
                'per_page'     => $niveaux->perPage(),
                'total'        => $niveaux->total(),
            ],
        ]);
    }

    public function show($id)
    {
        $niveau = MissionNiveauEtude::find($id);
        return $niveau 
            ? $this->response("Niveau d'étude trouvé.", $niveau)
            : $this->response("Niveau d'étude introuvable pour l'ID : $id.", null, 404);
    }

    public function update(Request $request, $id)
    {
        $niveau = MissionNiveauEtude::find($id);
        if (!$niveau) return $this->response("Niveau introuvable pour l'ID : $id.", null, 404);

        $validator = Validator::make($request->all(), $this->rules($id, true), $this->messages());
        if ($validator->fails()) return $this->response("Données invalides.", null, 422, $validator->errors());

        try {
            $niveau->update($this->prepareData($validator->validated()));
            return $this->response("Niveau d'étude mis à jour avec succès.", $niveau);
        } catch (\Throwable $e) {
            return $this->response("Erreur lors de la mise à jour.", null, 500, $e->getMessage());
        }
    }

    public function destroy($id)
    {
        $niveau = MissionNiveauEtude::find($id);
        if (!$niveau) return $this->response("Niveau introuvable pour l'ID : $id.", null, 404);

        try {
            $niveau->delete();
            return $this->response("Niveau d'étude supprimé avec succès.");
        } catch (\Throwable $e) {
            return $this->response("Erreur lors de la suppression.", null, 500, $e->getMessage());
        }
    }

    public function updateEtat(Request $request, $id)
    {
        $etat = $request->input('etat_niveau_etude');
        if (!in_array($etat, [0, 1])) return $this->response("Le champ 'etat_niveau_etude' est invalide. Utilisez 0 ou 1.", null, 400);

        $niveau = MissionNiveauEtude::find($id);
        if (!$niveau) return $this->response("Niveau introuvable pour l'ID : $id.", null, 404);

        try {
            $niveau->update(['etat_niveau_etude' => $etat]);
            return $this->response("Niveau d'étude mis à jour.", ['etat_niveau_etude' => $etat ? 'activé' : 'désactivé']);
        } catch (\Throwable $e) {
            return $this->response("Erreur lors de la mise à jour.", null, 500, $e->getMessage());
        }
    }
}
