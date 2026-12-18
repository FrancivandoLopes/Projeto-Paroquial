<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

/**
 * Regras de permissão para conteúdos com escopo paroquial/comunitário (notícias e eventos).
 *
 * - Administrador geral: tudo.
 * - Administrador de comunidade: só edita/exclui conteúdo COMUNITÁRIO cujas comunidades
 *   sejam todas dele. Conteúdo paroquial ou de outras comunidades é somente leitura/invisível.
 */
abstract class ContentPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->active;
    }

    public function create(User $user): bool
    {
        return $user->active;
    }

    public function update(User $user, Model $item): bool
    {
        return $this->manages($user, $item);
    }

    public function delete(User $user, Model $item): bool
    {
        return $this->manages($user, $item);
    }

    protected function manages(User $user, Model $item): bool
    {
        if (! $user->active) {
            return false;
        }

        if ($user->isGeneralAdmin()) {
            return true;
        }

        return $item->scope === 'comunitaria'
            && $user->managesAllOf($item->communities->modelKeys());
    }
}
