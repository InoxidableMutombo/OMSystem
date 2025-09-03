<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class MissionQuartier extends Model
{
    use HasFactory;

    protected $fillable = [
        'desi_quartier',
        'etat_quartier',
        'fk_agent_create',
        'fk_commune',
    ];

    public function fromDateTime($value)
    {
        return Carbon::parse(parent::fromDateTime($value))->format('Y-d-m H:i:s.z');
    }
}
