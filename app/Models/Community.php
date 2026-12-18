<?php

namespace App\Models;

use App\Models\Concerns\HasImage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Community extends Model
{
    use HasImage;

    protected $fillable = [
        'name', 'slug', 'short_description', 'description', 'history', 'image',
        'address', 'phone', 'email', 'sort_order', 'is_matriz', 'active',
    ];

    protected function casts(): array
    {
        return [
            'is_matriz' => 'boolean',
            'active' => 'boolean',
        ];
    }

    public function admins(): BelongsToMany
    {
        return $this->belongsToMany(User::class);
    }

    public function ministries(): BelongsToMany
    {
        return $this->belongsToMany(Ministry::class);
    }

    public function posts(): BelongsToMany
    {
        return $this->belongsToMany(Post::class);
    }

    public function events(): BelongsToMany
    {
        return $this->belongsToMany(Event::class);
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class);
    }

    public function galleries(): HasMany
    {
        return $this->hasMany(Gallery::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('active', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }
}
