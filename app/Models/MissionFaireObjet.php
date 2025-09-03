<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class MissionFaireObjet extends Model
{
    use HasFactory;

    protected $fillable = [
        'date_faire_objet',
        'fk_detail_ligne_budgets',
        'fk_ordre_mission',
    ];

    public function fromDateTime($value)
    {
        return Carbon::parse(parent::fromDateTime($value))->format('Y-d-m H:i:s.z');
    }
}
