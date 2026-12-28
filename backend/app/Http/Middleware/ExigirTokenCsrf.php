<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;

/**
 * Exige o token CSRF mesmo em chamada da própria origem, que o Laravel
 * aceitaria só pelo cabeçalho Sec-Fetch-Site: docs/tecnica/decisoes/0003.
 */
class ExigirTokenCsrf extends PreventRequestForgery
{
    protected function hasValidOrigin($request)
    {
        return false;
    }
}
