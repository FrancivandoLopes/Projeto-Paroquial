<?php

namespace App\Policies;

use App\Models\Gallery;
use App\Models\User;

/**
 * Galerias: o administrador de comunidade só gerencia álbuns da própria comunidade.
 */
class GalleryPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->active;
    }

    public function create(User $user): bool
    {
        return $user->active;
    }

    public function update(User $user, Gallery $gallery): bool
    {
        return $user->active && $user->managesCommunity($gallery->community_id);
    }

    public function delete(User $user, Gallery $gallery): bool
    {
        return $this->update($user, $gallery);
    }
}
