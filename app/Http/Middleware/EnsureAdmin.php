<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Garante que o usuário logado é um administrador ativo.
 * Usuários desativados perdem o acesso imediatamente, mesmo com sessão aberta.
 */
class EnsureAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        $valid = $user
            && $user->active
            && in_array($user->role, [User::ROLE_GENERAL, User::ROLE_COMMUNITY], true);

        if (! $valid) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('admin.login')
                ->withErrors(['email' => 'Seu acesso ao painel está desativado.']);
        }

        return $next($request);
    }
}
