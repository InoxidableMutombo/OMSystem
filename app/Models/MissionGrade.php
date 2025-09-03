<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class MissionGrade extends Model
{
    use HasFactory;

    protected $fillable = [
        'code_grade',
        'sigle_grade',
        'desi_grade',
        'etat_grade',
        'fk_agent_create',
    ];

    public function fromDateTime($value)
    {
        return Carbon::parse(parent::fromDateTime($value))->format('Y-d-m H:i:s.z');
    }
}
