<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class MissionLigneBudgetaire extends Model
{
    use HasFactory;

    protected $fillable = [
        'designation_ligne_budget',
        'montant_ligne_budget',
        'etat_ligne_budget',
        'fk_agent_create',
        'fk_budgets',
        'fk_devise',
    ];

    public function fromDateTime($value)
    {
        return Carbon::parse(parent::fromDateTime($value))->format('Y-d-m H:i:s.z');
    }
}
