<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('periodos', function (Blueprint $table) {
            // 1. ELIMINAR el unique simple de nombre
            $table->dropUnique(['nombre']);
            
            // 2. AGREGAR unique compuesto: gestion_id + nombre
            $table->unique(['gestion_id', 'nombre']);
        });
    }

    public function down()
    {
        Schema::table('periodos', function (Blueprint $table) {
            $table->dropUnique(['gestion_id', 'nombre']);
            $table->unique(['nombre']);
        });
    }
};

