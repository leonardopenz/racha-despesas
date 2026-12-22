<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('despesas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('evento_id')->constrained('eventos')->cascadeOnDelete();
            $table->foreignId('pagador_participante_id')->constrained('participantes')->restrictOnDelete();
            $table->foreignId('criado_por_participante_id')->nullable()->constrained('participantes')->nullOnDelete();
            $table->string('descricao');
            $table->unsignedBigInteger('valor_centavos');
            $table->string('categoria')->nullable();
            $table->string('caminho_comprovante')->nullable();
            $table->timestamps();

            $table->index(['evento_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('despesas');
    }
};
