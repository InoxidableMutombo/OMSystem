<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class MissionTauxFretMission extends Model
{
    use HasFactory;

    protected $fillable = [
        'montant_taux_jour',
        'montant_taux_jour_pro',
        'etat_taux_fret_mission',
        'fk_agent_create',
        'fk_devise',
        'fk_grade',
    ];

    public function fromDateTime($value)
    {
        return Carbon::parse(parent::fromDateTime($value))->format('Y-d-m H:i:s.z');
    }
}
