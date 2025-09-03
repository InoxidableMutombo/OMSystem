<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class MissionAgent extends Model
{
    use HasFactory;

    protected $fillable = [
        'matricule',
        'noms_agent',
        'date_naissance',
        'date_engagement',
        'telephone_agent',
        'mail_agent',
        'numero',
        'login_agent',
        'mot_passe_agent',
        'etat_agent',
        'fk_agent_create',
        'fk_type_agent',
        'fk_grade',
        'fk_fonction',
        'fk_bureau',
        'fk_province',
        'fk_ville',
        'fk_commune',
        'fk_quartier',
        'fk_avenue',
        'fk_niveau_etude',
        'fk_sexe',
        'fk_etat_civil',
    ];

    protected function serializeDate(\DateTimeInterface $date)
    {
        return Carbon::instance($date)->format('Y-m-d H:i:s.u');
    }
}
