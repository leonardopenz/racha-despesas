<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GrupoPagamento extends Model
{
    use HasFactory;

    protected $table = 'grupos_pagamento';

    protected $fillable = [
        'evento_id',
        'tipo',
        'nome',
        'chave_pix',
    ];

    public function evento(): BelongsTo
    {
        return $this->belongsTo(Evento::class, 'evento_id');
    }

    public function participantes(): HasMany
    {
        return $this->hasMany(Participante::class, 'grupo_pagamento_id');
    }
}
