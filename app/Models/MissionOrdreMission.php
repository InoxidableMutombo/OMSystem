<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class MissionOrdreMission extends Model
{
    use HasFactory;

    protected $fillable = [
        'reference_ordre_mission',
        'obget_ordre_mission',
        'date_ordre_mission',
        'date_depart',
        'date_retour',
        'duree_mission',
        'etat_ordre_mission',
        'fk_ville_destination',
        'fk_agent_create',
    ];

    public function fromDateTime($value)
    {
        return Carbon::parse(parent::fromDateTime($value))->format('Y-d-m H:i:s.z');
    }
}
