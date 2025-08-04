<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class EquipoTrabajo extends Model
{
    use HasFactory;

    protected $table = 'equipo_trabajos';

    protected $fillable = [
        'nombre',
        'descripcion',
    ];

    public function empleados(): BelongsToMany
    {
        return $this->belongsToMany(Empleado::class, 'equipo_empleados', 'equipo_trabajo_id', 'empleado_id');
    }

    public function equipos(): HasMany
    {
        return $this->hasMany(Equipo::class);
    }

    public function ordenes(): HasMany
    {
        return $this->hasMany(Orden::class);
    }
}
