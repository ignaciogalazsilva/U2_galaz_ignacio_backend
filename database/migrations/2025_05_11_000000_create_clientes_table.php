<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migración: tabla `clientes`
 *
 * Crea la tabla de clientes para el sistema Fintech Solutions S.A.
 * Cumple con los requisitos del Sprint 1 (EVA Sumativa Nº 2):
 *  - Campos: id, rut, nombre, apellido, email, telefono
 *  - Restricciones UNIQUE en rut y email
 *  - Timestamps automáticos (created_at, updated_at)
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clientes', function (Blueprint $table) {
            $table->id();
            $table->string('rut', 12)->unique();
            $table->string('nombre', 80);
            $table->string('apellido', 80);
            $table->string('email', 150)->unique();
            $table->string('telefono', 20)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clientes');
    }
};
