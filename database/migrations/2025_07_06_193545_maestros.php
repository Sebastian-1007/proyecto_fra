<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('maestros', function (Blueprint $table) {
            $table->id();
            $table->string('nombre_completo');
            $table->string('clave_empleado')->unique();
            $table->integer('edad');
            $table->string('carrera_adscrito');
            $table->date('fecha_contratacion');
            $table->date('fecha_actual');
            $table->json('semestres_seleccionados')->nullable();
            $table->integer('total_meses')->default(0);
            $table->string('antiguedad_formateada')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('maestros');
    }
};