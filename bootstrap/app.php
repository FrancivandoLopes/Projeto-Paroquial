<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'admin' => \App\Http\Middleware\EnsureAdmin::class,
            'admin.geral' => \App\Http\Middleware\EnsureGeneralAdmin::class,
        ]);

        // Visitantes não autenticados que tentam abrir o painel vão para o login.
        $middleware->redirectGuestsTo(fn () => route('admin.login'));
        // Quem já está logado e abre a tela de login vai direto ao painel.
        $middleware->redirectUsersTo(fn () => route('admin.dashboard'));
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })
    ->create();
