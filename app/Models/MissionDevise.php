<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class MissionDevise extends Model
{
   use HasFactory;

    protected $fillable = [
        'sigle_devise',
        'desi_devise',
        'etat_devise',
        'fk_agent_create',
    ];

    public function fromDateTime($value)
    {
        return Carbon::parse(parent::fromDateTime($value))->format('Y-d-m H:i:s.z');
    }
}
