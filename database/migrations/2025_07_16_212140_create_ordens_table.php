<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ordens', function (Blueprint $table) {
    $table->id();
    $table->string('nro_orden')->unique();
    $table->string('direccion');
    $table->date('fecha');

    $table->foreignId('cliente_id')->constrained('clientes')->onDelete('cascade');
    $table->foreignId('tarea_id')->constrained('tareas')->onDelete('cascade');
    $table->foreignId('estado_id')->constrained('estados')->onDelete('restrict');
    $table->foreignId('equipo_trabajo_id')->constrained('equipo_trabajos')->onDelete('restrict');

    $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ordens');
    }
};
