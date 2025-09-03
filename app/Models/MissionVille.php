<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class MissionVille extends Model
{
    use HasFactory;

    protected $fillable = [
        'sigle_ville',
        'desi_ville',
        'etat_ville',
        'fk_agent_create',
        'fk_province',
    ];

    public function fromDateTime($value)
    {
        return Carbon::parse(parent::fromDateTime($value))->format('Y-d-m H:i:s.z');
    }
}
