<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class MissionProvince extends Model
{
    use HasFactory;

    protected $fillable = [
        'code_province',
        'sigle_province',
        'desi_province',
        'etat_province',
        'fk_agent_create',
    ];

    public function fromDateTime($value)
    {
        return Carbon::parse(parent::fromDateTime($value))->format('Y-d-m H:i:s.z');
    }
}
