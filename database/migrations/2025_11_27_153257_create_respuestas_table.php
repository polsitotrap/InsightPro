<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
     public function up()
    {
        Schema::create('respuestas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('encuesta_id')->constrained('encuestas')->onDelete('cascade');
            $table->foreignId('pregunta_id')->constrained('preguntas')->onDelete('cascade');
            $table->foreignId('opcion_id')->nullable()->constrained('opciones')->onDelete('cascade');
            $table->text('texto_libre')->nullable();
            $table->string('session_id'); // Para identificar respuestas del mismo usuario
            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('respuestas');
    }
};
