<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Equipo extends Model
{
   use HasFactory;

    protected $fillable = [
        'codigo',
        'nombre',
        'equipo_trabajo_id',
    ];


    public function equipoDeTrabajo(): BelongsTo
    {
        return $this->belongsTo(EquipoTrabajo::class);
    }
}
