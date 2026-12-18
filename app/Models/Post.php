<?php

namespace App\Models;

use App\Models\Concerns\HasImage;
use App\Models\Concerns\Publishable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Post extends Model
{
    use HasImage, Publishable;

    public string $periodColumn = 'publish_at';

    protected $fillable = [
        'user_id', 'author_name', 'ministry_id', 'title', 'slug', 'excerpt', 'body', 'image',
        'category', 'scope', 'status', 'is_featured', 'publish_at',
    ];

    protected function casts(): array
    {
        return [
            'publish_at' => 'datetime',
            'is_featured' => 'boolean',
        ];
    }

    public function categoryLabel(): string
    {
        return config('portal.post_categories')[$this->category] ?? ucfirst($this->category);
    }

    public function isUrgent(): bool
    {
        return $this->category === 'urgente';
    }

    /** Resumo para cartões: usa o campo "resumo" ou recorta o início do texto. */
    public function summary(int $limit = 160): string
    {
        if (filled($this->excerpt)) {
            return $this->excerpt;
        }

        return Str::limit(trim(strip_tags(rich($this->body)->toHtml())), $limit);
    }
}
