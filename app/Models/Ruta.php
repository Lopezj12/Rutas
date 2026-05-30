<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ruta extends Model
{
    protected $fillable = [
        'origen',
        'destino',
        'cordenada_origen_lat',
        'cordenada_origen_lng',
        'cordenada_destino_lat',
        'cordenada_destino_lng',
        'distancia_total',
        'duracion_total',
    ];

    public function tramos()
    {
        return $this->hasMany(Tramo::class);
    }
}
