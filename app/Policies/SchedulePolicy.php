<?php

namespace App\Policies;

use App\Models\Schedule;
use App\Models\User;

/**
 * Horários: o administrador de comunidade só mexe nos horários da própria comunidade.
 * Horários paroquiais (sem comunidade) são do administrador geral.
 */
class SchedulePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->active;
    }

    public function create(User $user): bool
    {
        return $user->active;
    }

    public function update(User $user, Schedule $schedule): bool
    {
        return $user->active && $user->managesCommunity($schedule->community_id);
    }

    public function delete(User $user, Schedule $schedule): bool
    {
        return $this->update($user, $schedule);
    }
}
