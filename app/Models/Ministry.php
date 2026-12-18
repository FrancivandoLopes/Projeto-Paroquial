<?php

namespace App\Models;

use App\Models\Concerns\HasImage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Grupo (type = grupo) ou Pastoral/Movimento (type = pastoral).
 */
class Ministry extends Model
{
    use HasImage;

    public const TYPE_GROUP = 'grupo';
    public const TYPE_PASTORAL = 'pastoral';

    protected $fillable = [
        'type', 'name', 'slug', 'short_description', 'description', 'purpose', 'how_to_join',
        'image', 'contact_name', 'contact_phone', 'contact_email', 'show_contact',
        'sort_order', 'active',
    ];

    protected function casts(): array
    {
        return [
            'show_contact' => 'boolean',
            'active' => 'boolean',
        ];
    }

    public function communities(): BelongsToMany
    {
        return $this->belongsToMany(Community::class);
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class);
    }

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }

    public function events(): HasMany
    {
        return $this->hasMany(Event::class);
    }

    public function galleries(): HasMany
    {
        return $this->hasMany(Gallery::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('active', true);
    }

    public function scopeOfType(Builder $query, string $type): Builder
    {
        return $query->where('type', $type);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }

    public function isGroup(): bool
    {
        return $this->type === self::TYPE_GROUP;
    }

    public function typeLabel(): string
    {
        return $this->isGroup() ? 'Grupo' : 'Pastoral / Movimento';
    }

    public function publicUrl(): string
    {
        return route($this->isGroup() ? 'groups.show' : 'pastorals.show', $this->slug);
    }
}
