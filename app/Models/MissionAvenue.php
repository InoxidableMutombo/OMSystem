<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class MissionAvenue extends Model
{
    use HasFactory;

    protected $fillable = [
        'desi_avenue',
        'etat_avenue',
        'fk_agent_create',
        'fk_quartier',
    ];

    public function fromDateTime($value)
    {
        return Carbon::parse(parent::fromDateTime($value))->format('Y-d-m H:i:s.z');
    }
}
