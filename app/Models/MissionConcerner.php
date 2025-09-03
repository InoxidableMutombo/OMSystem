<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class MissionConcerner extends Model
{
    use HasFactory;

    protected $fillable = [
        'date_concerner',
        'fk_agent_mission',
        'fk_ordre_mission',
        'fk_tarif_transport',
        'fk_budget',
        'fk_fret_mission',
    ];

    public function fromDateTime($value)
    {
        return Carbon::parse(parent::fromDateTime($value))->format('Y-d-m H:i:s.z');
    }
}
