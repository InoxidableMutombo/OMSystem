<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class MissionBureau extends Model
{
    use HasFactory;

    protected $fillable = [
        'sigle_bureau',
        'desi_bureau',
        'etat_bureau',
        'fk_agent_create',
        'fk_service',
    ];

    public function fromDateTime($value)
    {
        return Carbon::parse(parent::fromDateTime($value))->format('Y-d-m H:i:s.z');
    }
}
