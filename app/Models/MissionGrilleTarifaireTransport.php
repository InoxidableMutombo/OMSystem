<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class MissionGrilleTarifaireTransport extends Model
{
    use HasFactory;

    protected $fillable = [
        'montant_billet',
        'montant_gopass',
        'montant_axe_secondaire',
        'etat_billet',
        'fk_moyen_transport',
        'fk_type_billet',
        'fk_ville_destination',
        'fk_type_vols',
        'fk_devise',
    ];

    protected $casts = [
        'montant_billet' => 'float',
        'montant_gopass' => 'float',
        'montant_axe_secondaire' => 'float',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected function serializeDate(\DateTimeInterface $date): string
    {
        return Carbon::instance($date)->format('Y-m-d H:i:s.u');
    }
}
