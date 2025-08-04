<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Cliente
 *
 * @property $id
 * @property $dni
 * @property $apellido
 * @property $nombre
 * @property $fecha_nac
 * @property $created_at
 * @property $updated_at
 *
 * @property Orden[] $ordens
 * @property Ordene[] $ordenes
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Cliente extends Model
{
    
    protected $perPage = 20;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = ['dni', 'apellido', 'nombre', 'fecha_nac'];


    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function ordens()
    {
        return $this->hasMany(\App\Models\Orden::class, 'id', 'cliente_id');
    }
    
    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function ordenes()
    {
        return $this->hasMany(\App\Models\Ordene::class, 'id', 'cliente_id');
    }
    
}
