<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tramos', function (Blueprint $table) {
            $table->float('duracion')->change();
        });

        Schema::table('rutas', function (Blueprint $table) {
            $table->float('duracion_total')->change();
        });
    }

    public function down(): void
    {
        Schema::table('tramos', function (Blueprint $table) {
            $table->integer('duracion')->change();
        });

        Schema::table('rutas', function (Blueprint $table) {
            $table->integer('duracion_total')->change();
        });
    }
};