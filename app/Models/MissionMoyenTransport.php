<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class MissionMoyenTransport extends Model
{
    use HasFactory;

    protected $fillable = [
        'desi_moyen_transport',
        'etat_moyen_transport',
        'fk_ville_destination',
        'fk_agent_create',
    ];

    public function fromDateTime($value)
    {
        return Carbon::parse(parent::fromDateTime($value))->format('Y-d-m H:i:s.z');
    }
}
