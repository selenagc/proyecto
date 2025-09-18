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
            Schema::create('tarea_etiqueta', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('tarea_id');
                $table->unsignedBigInteger('etiqueta_id');

                $table->foreign('tarea_id')->references('id')->on('tareas')->cascadeOnDelete();
                $table->foreign('etiqueta_id')->references('id')->on('etiquetas')->cascadeOnDelete();



           //$table->timestamp('created_at')->useCurrent(); // Solo created_at (como en tu SQL)
            // Si prefieres created_at y updated_at usa $table->timestamps();

            //$table->unique(['tarea_id', 'etiqueta_id']); // Evita duplicados
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tarea_etiqueta');
    }
};
