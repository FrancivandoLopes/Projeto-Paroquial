<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Gallery extends Model
{
    protected $fillable = [
        'user_id', 'author_name', 'title', 'slug', 'description', 'taken_on',
        'community_id', 'event_id', 'ministry_id', 'is_published',
    ];

    protected function casts(): array
    {
        return [
            'taken_on' => 'date',
            'is_published' => 'boolean',
        ];
    }

    public function images(): HasMany
    {
        return $this->hasMany(GalleryImage::class)->orderBy('sort_order')->orderBy('id');
    }

    public function community(): BelongsTo
    {
        return $this->belongsTo(Community::class);
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function ministry(): BelongsTo
    {
        return $this->belongsTo(Ministry::class);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    /** Capa do álbum = primeira imagem. */
    public function coverSrc(): string
    {
        $first = $this->relationLoaded('images') ? $this->images->first() : $this->images()->first();

        return $first ? $first->src : asset('images/placeholder.svg');
    }

    /** Data de referência do álbum (data da foto ou data de criação). */
    public function dateLabel(): string
    {
        return ($this->taken_on ?? $this->created_at)->translatedFormat('d \d\e F \d\e Y');
    }
}
