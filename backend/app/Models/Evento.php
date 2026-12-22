<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Evento extends Model
{
    use HasFactory;

    protected $table = 'eventos';

    protected $fillable = [
        'usuario_id',
        'titulo',
        'descricao',
        'data_evento',
        'status',
        'fechado_em',
    ];

    protected function casts(): array
    {
        return [
            'data_evento' => 'date',
            'fechado_em' => 'datetime',
        ];
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    public function gruposPagamento(): HasMany
    {
        return $this->hasMany(GrupoPagamento::class, 'evento_id');
    }

    public function participantes(): HasMany
    {
        return $this->hasMany(Participante::class, 'evento_id');
    }

    public function despesas(): HasMany
    {
        return $this->hasMany(Despesa::class, 'evento_id');
    }
}
