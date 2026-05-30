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
        Schema::create('tramos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ruta_id')->constrained('rutas')->onDelete('cascade');
            $table->integer('orden');
            $table->string('inicio');
            $table->string('fin');
            $table->float('distancia');
            $table->integer('duracion');
            $table->float('cordenada_inicio_lat');
            $table->float('cordenada_inicio_lng');
            $table->float('cordenada_fin_lat');
            $table->float('cordenada_fin_lng');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tramos');
    }
};
