<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class MissionTypeAgent extends Model
{
    use HasFactory;

    protected $fillable = [
        'sigle_type_agents',
        'desi_type_agents',
        'etat_type_agents',
        'fk_agent_create',
        'fk_quartier',
    ];

    public function fromDateTime($value)
    {
        return Carbon::parse(parent::fromDateTime($value))->format('Y-d-m H:i:s.z');
    }
}
