<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;

class MissionService extends Model
{
    use HasFactory;

    protected $fillable = [
        'desi_service',
        'etat_service',
        'fk_agent_create',
        'fk_direction',
    ];

    public function fromDateTime($value)
    {
        return Carbon::parse(parent::fromDateTime($value))->format('Y-d-m H:i:s.z');
    }
}
