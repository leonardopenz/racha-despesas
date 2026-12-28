<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\EntrarRequest;
use App\Http\Resources\UsuarioResource;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class SessaoController extends Controller
{
    public function entrar(EntrarRequest $request): UsuarioResource
    {
        // Sem sessão, a chamada não veio de um domínio da SPA.
        abort_unless($request->hasSession(), 400, 'Origem não autorizada.');

        // Mesma mensagem para e-mail inexistente e senha errada.
        if (! Auth::guard('web')->attempt($request->safe()->only(['email', 'password']))) {
            throw ValidationException::withMessages(['email' => __('auth.failed')]);
        }

        $request->session()->regenerate();

        return new UsuarioResource(Auth::guard('web')->user());
    }

    public function sair(Request $request): Response
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->noContent();
    }
}
