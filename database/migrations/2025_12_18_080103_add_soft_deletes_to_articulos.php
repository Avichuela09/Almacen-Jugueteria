<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// El nombre de la clase debe coincidir con el nombre del archivo (CamelCase)
class AddSoftDeletesToArticulos extends Migration
{
    public function up()
    {
        Schema::table('articulos', function (Blueprint $table) {
            $table->softDeletes();
        });
    }

    public function down()
    {
        Schema::table('articulos', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
    }
}