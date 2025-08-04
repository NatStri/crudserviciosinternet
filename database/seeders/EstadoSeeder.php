<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Estado;
use Illuminate\Support\Facades\DB;

class EstadoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        Estado::truncate();

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        Estado::create(['nombre' => 'Creado']);
        Estado::create(['nombre' => 'En proceso']);
        Estado::create(['nombre' => 'Finalizado']);
        Estado::create(['nombre' => 'No realizado']);
    }
}