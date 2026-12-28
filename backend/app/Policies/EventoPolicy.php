<?php

namespace App\Policies;

use App\Models\Evento;
use App\Models\User;

/**
 * Só o organizador dono acessa o evento (docs/negocio/visao-geral.md).
 * Evento sem dono, como o do seeder, não é de ninguém.
 */
class EventoPolicy
{
    public function view(User $usuario, Evento $evento): bool
    {
        return $this->ehDono($usuario, $evento);
    }

    public function update(User $usuario, Evento $evento): bool
    {
        return $this->ehDono($usuario, $evento);
    }

    public function delete(User $usuario, Evento $evento): bool
    {
        return $this->ehDono($usuario, $evento);
    }

    private function ehDono(User $usuario, Evento $evento): bool
    {
        return $evento->usuario_id === $usuario->id;
    }
}
