<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        // SQL directo - FUNCIONA SIEMPRE
        DB::statement("ALTER TABLE formacions CHANGE fecha_nacimiento fecha_graduacion DATE NULL");
    }

    public function down()
    {
        DB::statement("ALTER TABLE formacions CHANGE fecha_graduacion fecha_nacimiento DATE NULL");
    }
};
