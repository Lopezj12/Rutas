<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tramo extends Model
{
    protected $fillable = [
        'ruta_id',
        'orden',
        'inicio',
        'fin',
        'distancia',
        'duracion',
        'cordenada_inicio_lat',
        'cordenada_inicio_lng',
        'cordenada_fin_lat',
        'cordenada_fin_lng',
    ];

    public function ruta()
    {
        return $this->belongsTo(Ruta::class);
    }
}
