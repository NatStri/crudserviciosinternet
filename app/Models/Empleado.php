<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Empleado extends Model
{
    use HasFactory;

    protected $fillable = [
        'dni',
        'apellido',
        'nombre',
        'fecha_nac',
    ];

    protected $casts = [
        'fecha_nac' => 'date',
    ];

    public function equiposDeTrabajo(): BelongsToMany
    {
        return $this->belongsToMany(EquipoTrabajo::class, 'equipo_empleados', 'empleado_id', 'equipo_trabajo_id');
    }
}
