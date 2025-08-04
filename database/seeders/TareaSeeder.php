<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Tarea;
use Illuminate\Support\Facades\DB; 

class TareaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        Tarea::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        Tarea::create(['nombre' => 'Conexión', 'descripcion' => 'Instalación inicial de servicio.']);
        Tarea::create(['nombre' => 'Desconexión', 'descripcion' => 'Suspensión o baja de servicio.']);
        Tarea::create(['nombre' => 'Servicio domiciliario', 'descripcion' => 'Mantenimiento o reparación en el domicilio del cliente.']);
        Tarea::create(['nombre' => 'Reconexión', 'descripcion' => 'Restablecimiento de un servicio previamente desconectado.']);
    }
}
