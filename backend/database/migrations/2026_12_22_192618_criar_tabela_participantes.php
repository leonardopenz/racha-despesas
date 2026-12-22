<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('participantes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('evento_id')->constrained('eventos')->cascadeOnDelete();
            $table->foreignId('grupo_pagamento_id')->constrained('grupos_pagamento')->cascadeOnDelete();
            $table->foreignId('usuario_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('nome');
            $table->string('chave_pix')->nullable();
            $table->string('hash_token_convite')->nullable()->unique();
            $table->timestamps();

            $table->index(['evento_id', 'grupo_pagamento_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('participantes');
    }
};
