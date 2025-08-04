<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class Orden
 *
 * @property $id
 * @property $nro_orden          // Atributo: Número de orden (identificador único)
 * @property $direccion          // Atributo: Dirección del cliente
 * @property $fecha              // Atributo: Fecha en que se debe realizar la tarea
 * @property $cliente_id         // FK: Cliente que requiere la tarea
 * @property $tarea_id           // FK: Tarea específica a realizar
 * @property $estado_id          // FK: Estado actual de la orden
 * @property $equipo_trabajo_id  // FK: Equipo de trabajo asignado a la orden
 * @property $created_at
 * @property $updated_at
 *
 * @property Cliente $cliente
 * @property EquipoTrabajo $equipoTrabajo
 * @property Estado $estado
 * @property Tarea $tarea
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Orden extends Model
{
    use HasFactory; // <-- Añadido: Permite usar factories para este modelo
    
    protected $perPage = 20;

    /**
     * Los atributos que son asignables masivamente.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nro_orden',
        'direccion',
        'fecha',
        'cliente_id',
        'tarea_id',
        'estado_id',
        'equipo_trabajo_id' // Asegúrate de que este campo esté aquí para asignar el equipo de trabajo
    ];

    /**
     * Casting de atributos a tipos nativos de PHP.
     * Esto asegura que 'fecha' se maneje como un objeto Carbon.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'fecha' => 'date', // Convierte el campo 'fecha' a un objeto de tipo fecha
    ];

    /**
     * Relación: Una orden pertenece a un cliente.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class, 'cliente_id', 'id');
    }
    
    /**
     * Relación: Una orden está asignada a un equipo de trabajo.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function equipoTrabajo(): BelongsTo
    {
        return $this->belongsTo(EquipoTrabajo::class, 'equipo_trabajo_id', 'id');
    }
    
    /**
     * Relación: Una orden tiene un estado.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function estado(): BelongsTo
    {
        return $this->belongsTo(Estado::class, 'estado_id', 'id');
    }
    
    /**
     * Relación: Una orden tiene una tarea específica a realizar.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function tarea(): BelongsTo
    {
        return $this->belongsTo(Tarea::class, 'tarea_id', 'id');
    }

    /**
     * NOTA sobre "Equipos":
     * La lista de "Equipos" (material/hardware) asociados a una orden
     * se obtiene a través del 'equipo_trabajo' al que está asignada la orden.
     *
     * Para acceder a los equipos (material) de una orden, harías:
     * $orden = Orden::find(1);
     * $equiposMaterial = $orden->equipoTrabajo->equipos; // Esto asume que EquipoTrabajo tiene una relación hasMany(Equipo)
     *
     * No se necesita una relación directa 'hasMany(Equipo)' en el modelo Orden,
     * ya que la relación es indirecta a través del EquipoTrabajo.
     */
}