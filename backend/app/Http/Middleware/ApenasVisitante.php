<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Recusa em JSON quem já está logado. O middleware "guest" do Laravel
 * redirecionaria para uma página HTML.
 */
class ApenasVisitante
{
    public function handle(Request $request, Closure $next): Response
    {
        abort_if(Auth::guard('web')->check(), 403, 'Você já está logado.');

        return $next($request);
    }
}
