<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Tarea extends Model
{
   use HasFactory;

    protected $fillable = [
        'nombre',
        'descripcion',
    ];

    public function ordenes(): HasMany
    {
        return $this->hasMany(Orden::class);
    }
}
