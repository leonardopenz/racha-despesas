<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('despesa_participantes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('despesa_id')->constrained('despesas')->cascadeOnDelete();
            $table->foreignId('participante_id')->constrained('participantes')->cascadeOnDelete();
            $table->unsignedBigInteger('parte_centavos');
            $table->timestamps();

            $table->unique(['despesa_id', 'participante_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('despesa_participantes');
    }
};
