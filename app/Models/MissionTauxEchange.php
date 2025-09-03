<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class MissionTauxEchange extends Model
{
    use HasFactory;

    protected $fillable = [
        'taux_jour',
        'etat_taux_echange',
        'fk_agent_create',
        'fk_devise_locale',
        'fk_devise_etrangere',
    ];

    public function fromDateTime($value)
    {
        return Carbon::parse(parent::fromDateTime($value))->format('Y-d-m H:i:s.z');
    }
}
