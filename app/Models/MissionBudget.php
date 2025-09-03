<?php

namespace App\Models;

use Carbon\Carbon as CarbonCarbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class MissionBudget extends Model
{
    use HasFactory;

    protected $fillable = [
        'reference_budget',
        'date_vote_budget',
        'date_debut_budget',
        'date_fin_budget',
        'excercice_budget',
        'montant_budget',
        'montant_sortie',
        'montant_solde_budget',
        'etat_budget',
        'fk_agent_create',
        'fk_devise',
    ];

    public function fromDateTime($value)
    {
        return Carbon::parse(parent::fromDateTime($value))->format('Y-d-m H:i:s.z');
    }
}
