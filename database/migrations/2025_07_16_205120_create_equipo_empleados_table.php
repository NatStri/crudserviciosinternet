<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('equipo_empleados', function (Blueprint $table) {
    $table->foreignId('equipo_trabajo_id')->constrained('equipo_trabajos')->onDelete('cascade');
    $table->foreignId('empleado_id')->constrained('empleados')->onDelete('cascade');
    $table->primary(['equipo_trabajo_id', 'empleado_id']);
    $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('equipo_empleados');
    }
};
