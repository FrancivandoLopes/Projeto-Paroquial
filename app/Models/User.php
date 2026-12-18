<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    public const ROLE_GENERAL = 'admin_geral';
    public const ROLE_COMMUNITY = 'admin_comunidade';

    protected $fillable = ['name', 'email', 'password', 'role', 'active'];

    protected $hidden = ['password', 'remember_token'];

    /** @var array<int, int>|null cache por requisição */
    protected ?array $communityIdsCache = null;

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'active' => 'boolean',
        ];
    }

    public function communities(): BelongsToMany
    {
        return $this->belongsToMany(Community::class);
    }

    public function isGeneralAdmin(): bool
    {
        return $this->role === self::ROLE_GENERAL;
    }

    public function isCommunityAdmin(): bool
    {
        return $this->role === self::ROLE_COMMUNITY;
    }

    public function roleLabel(): string
    {
        return $this->isGeneralAdmin() ? 'Administrador geral' : 'Administrador de comunidade';
    }

    /** IDs das comunidades que este usuário administra. */
    public function communityIds(): array
    {
        return $this->communityIdsCache ??= $this->communities()->pluck('communities.id')->all();
    }

    public function managesCommunity(?int $communityId): bool
    {
        if ($this->isGeneralAdmin()) {
            return true;
        }

        return $communityId !== null && in_array($communityId, $this->communityIds(), true);
    }

    /** True se TODAS as comunidades informadas pertencem ao usuário (e há pelo menos uma). */
    public function managesAllOf(array $communityIds): bool
    {
        if ($this->isGeneralAdmin()) {
            return true;
        }

        $communityIds = array_map('intval', $communityIds);

        return $communityIds !== [] && array_diff($communityIds, $this->communityIds()) === [];
    }

    /** True se o usuário administra pelo menos uma das comunidades informadas. */
    public function managesAnyOf(array $communityIds): bool
    {
        if ($this->isGeneralAdmin()) {
            return true;
        }

        return array_intersect(array_map('intval', $communityIds), $this->communityIds()) !== [];
    }
}
