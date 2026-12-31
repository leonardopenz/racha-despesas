<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\CriarEventoRequest;
use App\Http\Requests\EditarEventoRequest;
use App\Http\Resources\EventoResource;
use App\Models\Evento;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

/**
 * O acesso ao evento é decidido pela EventoPolicy, aplicada nas rotas.
 */
class EventoController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        return EventoResource::collection(
            Evento::query()
                ->where('usuario_id', $request->user()->id)
                ->orderByDesc('data_evento')
                ->orderByDesc('id')
                ->paginate(15),
        );
    }

    public function store(CriarEventoRequest $request): EventoResource
    {
        $evento = Evento::create([...$request->validated(), 'usuario_id' => $request->user()->id]);

        // Relê para trazer o status, que é preenchido pelo banco.
        return new EventoResource($evento->refresh());
    }

    public function show(Evento $evento): EventoResource
    {
        return new EventoResource($evento->load([
            'gruposPagamento' => fn ($grupos) => $grupos->orderBy('id'),
            'gruposPagamento.participantes' => fn ($participantes) => $participantes->orderBy('id'),
        ]));
    }

    public function update(EditarEventoRequest $request, Evento $evento): EventoResource
    {
        $evento->update($request->validated());

        return new EventoResource($evento);
    }

    public function destroy(Evento $evento): Response
    {
        // Participantes e grupos saem junto, pela cascata do banco.
        $evento->delete();

        return response()->noContent();
    }
}
