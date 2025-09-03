<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class MissionCommune extends Model
{
    use HasFactory;

    protected $fillable = [
        'desi_commune',
        'etat_commune',
        'fk_agent_create',
        'fk_ville',
    ];

    public function fromDateTime($value)
    {
        return Carbon::parse(parent::fromDateTime($value))->format('Y-d-m H:i:s.z');
    }
}
