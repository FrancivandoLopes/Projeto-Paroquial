<?php

namespace App\Models;

use App\Models\Concerns\HasImage;
use App\Models\Concerns\Publishable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Event extends Model
{
    use HasImage, Publishable;

    public string $periodColumn = 'starts_at';

    protected $fillable = [
        'user_id', 'author_name', 'ministry_id', 'title', 'slug', 'description', 'starts_at',
        'ends_at', 'location', 'image', 'category', 'scope', 'status', 'publish_at',
    ];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'publish_at' => 'datetime',
        ];
    }

    public function galleries(): HasMany
    {
        return $this->hasMany(Gallery::class);
    }

    /** Eventos de hoje em diante (ou ainda em andamento). */
    public function scopeUpcoming(Builder $query): Builder
    {
        return $query->where(function (Builder $q) {
            $q->where('starts_at', '>=', now()->startOfDay())
                ->orWhere('ends_at', '>=', now());
        });
    }

    public function categoryLabel(): string
    {
        return config('portal.event_categories')[$this->category] ?? ucfirst($this->category);
    }

    /** Ex.: "sábado, 14 de novembro de 2026 às 19h30" */
    public function whenLabel(): string
    {
        $label = $this->starts_at->translatedFormat('l, d \d\e F \d\e Y').' às '.format_time($this->starts_at);

        if ($this->ends_at) {
            $label .= $this->ends_at->isSameDay($this->starts_at)
                ? ' até '.format_time($this->ends_at)
                : ' até '.$this->ends_at->translatedFormat('d/m').' às '.format_time($this->ends_at);
        }

        return $label;
    }
}
