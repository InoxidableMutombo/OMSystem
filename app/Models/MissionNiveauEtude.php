<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class MissionNiveauEtude extends Model
{
    use HasFactory;

    protected $fillable = [
        'sigle_niveau_etude',
        'desi_niveau_etude',
        'etat_niveau_etude',
        'fk_agent_create',
    ];

    public function fromDateTime($value)
    {
        return Carbon::parse(parent::fromDateTime($value))->format('Y-d-m H:i:s.z');
    }
}
