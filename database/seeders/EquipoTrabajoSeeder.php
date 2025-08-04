<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\EquipoTrabajo;
use Illuminate\Support\Facades\DB;

class EquipoTrabajoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        EquipoTrabajo::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        EquipoTrabajo::create([
            'nombre' => 'Equipo Alpha',
            'descripcion' => 'Especializado en instalaciones de fibra.',
        ]);

        EquipoTrabajo::create([
            'nombre' => 'Equipo Beta',
            'descripcion' => 'Encargado de mantenimiento y reparaciones.',
        ]);

        EquipoTrabajo::create([
            'nombre' => 'Equipo Gamma',
            'descripcion' => 'Soporte técnico y reconexiones.',
        ]);
    }
}
