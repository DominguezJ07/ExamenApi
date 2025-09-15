<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('graduates', function (Blueprint $table) {
            $table->id();
            $table->String('Nombre');
            $table->String('FechaNacimiento');
            $table->String('Telefono');
            $table->String('direccion');
            $table->String('correo');
            $table->String('NombreLK');
            $table->String('NombreFB');
            $table->String('LinkFB');
            $table->String('twitter');
            $table->String('fechaFinPregrado');
            $table->LongText('ModalidadGrado');
            $table->foreignId('cities_id')->constrained('cities')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('graduates');
    }
};
