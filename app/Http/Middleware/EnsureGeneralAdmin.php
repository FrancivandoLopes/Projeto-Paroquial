<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Áreas exclusivas do Administrador Geral (comunidades, usuários, configurações, mensagens).
 */
class EnsureGeneralAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        abort_unless($request->user()?->isGeneralAdmin(), 403, 'Esta área é restrita ao administrador geral da paróquia.');

        return $next($request);
    }
}
