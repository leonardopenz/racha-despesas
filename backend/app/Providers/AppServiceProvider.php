<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Limites de tentativas: docs/negocio/visao-geral.md.
        RateLimiter::for('entrar', function (Request $request) {
            $email = $request->input('email');

            return $this->cincoPorMinuto(Str::lower(is_string($email) ? $email : '').'|'.$request->ip());
        });

        RateLimiter::for('registro', fn (Request $request) => $this->cincoPorMinuto((string) $request->ip()));
    }

    private function cincoPorMinuto(string $chave): Limit
    {
        return Limit::perMinute(5)->by($chave)->response(
            fn (Request $request, array $cabecalhos) => new JsonResponse(
                ['message' => __('auth.throttle', ['seconds' => $cabecalhos['Retry-After']])],
                429,
                $cabecalhos,
            ),
        );
    }
}
