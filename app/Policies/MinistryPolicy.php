<?php

namespace App\Policies;

use App\Models\Ministry;
use App\Models\User;

/**
 * Grupos, pastorais e movimentos.
 * - Criar/excluir: só administrador geral.
 * - Atualizar informações: administrador geral ou administrador de uma comunidade onde o grupo atua.
 */
class MinistryPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->active;
    }

    public function create(User $user): bool
    {
        return $user->active && $user->isGeneralAdmin();
    }

    public function update(User $user, Ministry $ministry): bool
    {
        return $user->active && $user->managesAnyOf($ministry->communities->modelKeys());
    }

    public function delete(User $user, Ministry $ministry): bool
    {
        return $user->active && $user->isGeneralAdmin();
    }
}
