<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('artistas', 'ruta_imagen')) {
            Schema::table('artistas', function (Blueprint $table) {
                // Agregamos la columna SIN especificar 'after', para evitar errores si la columna previa no existe.
                // Se agregará al final de la tabla, lo cual es seguro.
                $table->string('ruta_imagen')->nullable(); 
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('artistas', 'ruta_imagen')) {
            Schema::table('artistas', function (Blueprint $table) {
                $table->dropColumn('ruta_imagen');
            });
        }
    }
};