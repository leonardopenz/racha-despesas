<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Participante extends Model
{
    use HasFactory;

    protected $table = 'participantes';

    protected $fillable = [
        'evento_id',
        'grupo_pagamento_id',
        'usuario_id',
        'nome',
        'chave_pix',
        'hash_token_convite',
    ];

    // O hash do token de convite nunca deve sair numa resposta da API.
    protected $hidden = [
        'hash_token_convite',
    ];

    public function evento(): BelongsTo
    {
        return $this->belongsTo(Evento::class, 'evento_id');
    }

    public function grupoPagamento(): BelongsTo
    {
        return $this->belongsTo(GrupoPagamento::class, 'grupo_pagamento_id');
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    public function despesasPagas(): HasMany
    {
        return $this->hasMany(Despesa::class, 'pagador_participante_id');
    }

    public function despesasCriadas(): HasMany
    {
        return $this->hasMany(Despesa::class, 'criado_por_participante_id');
    }

    public function despesasDivididas(): BelongsToMany
    {
        return $this->belongsToMany(
            Despesa::class,
            'despesa_participantes',
            'participante_id',
            'despesa_id'
        )->withPivot('parte_centavos')->withTimestamps();
    }
}
