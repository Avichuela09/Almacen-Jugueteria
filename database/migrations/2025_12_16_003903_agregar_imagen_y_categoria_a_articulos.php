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
        Schema::table('articulos', function (Blueprint $table) {
        // Agregamos la columna para la ruta de la foto (puede ser nula por si no tienes foto aun)
        $table->string('imagen')->nullable()->after('stock');
        
        // Agregamos la relación con categorías
        // "constrained" significa que verifica que la categoría exista
        $table->foreignId('categoria_id')->nullable()->after('id')->constrained('categorias')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
