<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('contratos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre'); // Nombre del contrato
            $table->json('campos_detectados')->nullable(); // Campos variables encontrados por IA
            $table->longText('contenido_generado')->nullable(); // Contrato generado final
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contratos');
    }
};

