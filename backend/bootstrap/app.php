<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // SPA autenticada por cookie de sessão: docs/tecnica/decisoes/0003.
        $middleware->statefulApi();

        // A API não tem página de login: sem sessão, responde 401 em vez de redirecionar.
        $middleware->redirectGuestsTo(fn (Request $request) => $request->is('api/*') ? null : '/');
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        // Mensagens em português e sem nome de classe nem id na resposta.
        $exceptions->render(fn (AccessDeniedHttpException $erro, Request $request) => $request->is('api/*')
            ? response()->json(['message' => 'Você não tem acesso a este recurso.'], 403)
            : null);
        $exceptions->render(fn (NotFoundHttpException $erro, Request $request) => $request->is('api/*')
            ? response()->json(['message' => 'Não encontrado.'], 404)
            : null);
    })->create();
