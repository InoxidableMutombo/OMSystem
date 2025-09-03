<?php

namespace App\Http\Controllers;

use App\Models\MissionGrade;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class MissionGradeController extends Controller
{
    /**
     * Validation générique
     */
    private function validateRequest(Request $request, $id = null, $isUpdate = false)
    {
        $rules = [
            'code_grade'   => ($isUpdate ? 'sometimes' : 'required') . "|string|max:10|unique:mission_grades,code_grade," . ($id ?? 'NULL') . ",id",
            'sigle_grade'  => ($isUpdate ? 'sometimes' : 'required') . "|string|max:15|unique:mission_grades,sigle_grade," . ($id ?? 'NULL') . ",id",
            'desi_grade'   => ($isUpdate ? 'sometimes' : 'required') . "|string|max:100|unique:mission_grades,desi_grade," . ($id ?? 'NULL') . ",id",
            'fk_agent_create' => $isUpdate ? 'sometimes|integer' : 'required|integer',
            'etat_grade'   => $isUpdate ? 'sometimes|integer' : '',
        ];

        $messages = [
            'code_grade.required' => 'Le code grade est obligatoire.',
            'code_grade.max'      => 'Le code grade ne peut pas dépasser 10 caractères.',
            'code_grade.unique'   => 'Le code grade est déjà utilisé.',

            'sigle_grade.required' => 'Le sigle grade est obligatoire.',
            'sigle_grade.max'      => 'Le sigle grade ne peut pas dépasser 15 caractères.',
            'sigle_grade.unique'   => 'Le sigle grade est déjà utilisé.',

            'desi_grade.required'  => 'La désignation grade est obligatoire.',
            'desi_grade.max'       => 'La désignation grade ne peut pas dépasser 100 caractères.',
            'desi_grade.unique'    => 'La désignation grade est déjà utilisée.',

            'fk_agent_create.required' => 'L’agent créateur est obligatoire.',
            'fk_agent_create.integer'  => 'L’agent créateur doit être un identifiant numérique.',
        ];

        return Validator::make($request->all(), $rules, $messages);
    }

    /**
     * Réponse JSON unifiée
     */
    private function response($message, $data = null, $code = 200, $errors = null)
    {
        return response()->json(compact('message', 'data', 'errors', 'code'), $code);
    }

    /**
     * Liste avec pagination
     */
    public function index(Request $request)
    {
        $grades = MissionGrade::paginate($request->input('per_page', 10));

        return $this->response("Liste des grades.", [
            "content"    => $grades->items(),
            "pagination" => [
                "current_page" => $grades->currentPage(),
                "last_page"    => $grades->lastPage(),
                "per_page"     => $grades->perPage(),
                "total"        => $grades->total(),
            ],
        ]);
    }

    /**
     * Création d’un grade
     */
    public function store(Request $request)
    {
        $validator = $this->validateRequest($request);

        if ($validator->fails()) {
            return $this->response("Données invalides.", null, 422, $validator->errors());
        }

        $grade = MissionGrade::create($validator->validated() + ['etat_grade' => 1]);

        return $this->response("Grade enregistré avec succès.", $grade, 201);
    }

    /**
     * Recherche par ID
     */
    public function show($id)
    {
        $grade = MissionGrade::findOrFail($id);

        return $this->response("Grade trouvé.", $grade);
    }

    /**
     * Modification
     */
    public function update(Request $request, $id)
    {
        $grade = MissionGrade::findOrFail($id);

        $validator = $this->validateRequest($request, $id, true);

        if ($validator->fails()) {
            return $this->response("Données invalides.", null, 422, $validator->errors());
        }

        $grade->update($validator->validated());

        return $this->response("Grade mis à jour avec succès.", $grade);
    }

    /**
     * Suppression
     */
    public function destroy($id)
    {
        $grade = MissionGrade::findOrFail($id);
        $grade->delete();

        return $this->response("Grade supprimé avec succès.");
    }

    /**
     * Mise à jour état
     */
    public function updateEtatGrade(Request $request, $id)
    {
        $request->validate([
            'etat_grade' => 'required|in:0,1'
        ], [
            'etat_grade.required' => "Le champ 'etat_grade' est obligatoire.",
            'etat_grade.in'       => "Le champ 'etat_grade' doit être 0 ou 1.",
        ]);

        $grade = MissionGrade::findOrFail($id);
        $grade->update(['etat_grade' => $request->etat_grade]);

        return $this->response("État du grade mis à jour avec succès.", [
            'etat_grade' => $grade->etat_grade ? 'activé' : 'désactivé',
        ]);
    }
}
