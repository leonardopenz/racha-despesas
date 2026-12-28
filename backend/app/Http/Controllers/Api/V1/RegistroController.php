<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegistroRequest;
use App\Http\Resources\UsuarioResource;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class RegistroController extends Controller
{
    public function __invoke(RegistroRequest $request): UsuarioResource
    {
        // Sem sessão, a chamada não veio de um domínio da SPA.
        abort_unless($request->hasSession(), 400, 'Origem não autorizada.');

        $usuario = User::create($request->safe()->only(['name', 'email', 'password']));

        Auth::guard('web')->login($usuario);
        $request->session()->regenerate();

        return new UsuarioResource($usuario);
    }
}
