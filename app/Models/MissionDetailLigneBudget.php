<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class MissionDetailLigneBudget extends Model
{
    use HasFactory;

    protected $fillable = [
        'designation_detail_ligne_budget',
        'montant_detail_ligne_budget',
        'etat_detail_ligne_budget',
        'fk_agent_create',
        'fk_budgets',
        'fk_ligne_budget',
        'fk_devise',
        'fk_taux_echange',
    ];

    public function fromDateTime($value)
    {
        return Carbon::parse(parent::fromDateTime($value))->format('Y-d-m H:i:s.z');
    }
}
