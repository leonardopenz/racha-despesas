<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Despesa extends Model
{
    use HasFactory;

    protected $table = 'despesas';

    protected $fillable = [
        'evento_id',
        'pagador_participante_id',
        'criado_por_participante_id',
        'descricao',
        'valor_centavos',
        'categoria',
        'caminho_comprovante',
    ];

    protected function casts(): array
    {
        return [
            'valor_centavos' => 'integer',
        ];
    }

    public function evento(): BelongsTo
    {
        return $this->belongsTo(Evento::class, 'evento_id');
    }

    public function pagador(): BelongsTo
    {
        return $this->belongsTo(Participante::class, 'pagador_participante_id');
    }

    public function criadoPor(): BelongsTo
    {
        return $this->belongsTo(Participante::class, 'criado_por_participante_id');
    }

    public function participantes(): BelongsToMany
    {
        return $this->belongsToMany(
            Participante::class,
            'despesa_participantes',
            'despesa_id',
            'participante_id'
        )->withPivot('parte_centavos')->withTimestamps();
    }
}
