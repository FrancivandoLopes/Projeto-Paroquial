<?php

namespace App\Models\Concerns;

use App\Models\Community;
use App\Models\Ministry;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * Comportamento comum de Notícias e Eventos: autoria, vínculo com
 * comunidades (N:N), status (rascunho/publicado/agendado) e escopos de consulta.
 *
 * O model que usa a trait deve declarar a propriedade pública $periodColumn
 * (coluna usada no filtro de período do painel).
 */
trait Publishable
{
    public function communities(): BelongsToMany
    {
        return $this->belongsToMany(Community::class);
    }

    public function ministry(): BelongsTo
    {
        return $this->belongsTo(Ministry::class);
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /** Conteúdo já visível ao público (publicado, ou agendado cuja data já chegou). */
    public function scopeVisible(Builder $query): Builder
    {
        return $query->whereIn('status', ['publicado', 'agendado'])
            ->where('publish_at', '<=', now());
    }

    /** Conteúdo que aparece na página de uma comunidade: o dela + o paroquial. */
    public function scopeForCommunity(Builder $query, int $communityId): Builder
    {
        return $query->where(function (Builder $q) use ($communityId) {
            $q->where('scope', 'paroquial')
                ->orWhereHas('communities', fn ($c) => $c->where('communities.id', $communityId));
        });
    }

    /**
     * O que o usuário enxerga na listagem do painel:
     * administrador geral vê tudo; administrador de comunidade vê o que é das suas
     * comunidades e, somente leitura, o que a paróquia já publicou.
     */
    public function scopeVisibleToAdmin(Builder $query, User $user): Builder
    {
        if ($user->isGeneralAdmin()) {
            return $query;
        }

        return $query->where(function (Builder $q) use ($user) {
            $q->whereHas('communities', fn ($c) => $c->whereIn('communities.id', $user->communityIds()))
                ->orWhere(fn (Builder $p) => $p->where('scope', 'paroquial')->visible());
        });
    }

    /** Filtros do painel: comunidade, categoria, tipo (escopo), status, período e busca. */
    public function scopeAdminFilter(Builder $query, array $filters): Builder
    {
        return $query
            ->when($filters['community'] ?? null, fn ($q, $id) => $q->whereHas('communities', fn ($c) => $c->where('communities.id', $id)))
            ->when($filters['category'] ?? null, fn ($q, $v) => $q->where('category', $v))
            ->when($filters['scope'] ?? null, fn ($q, $v) => $q->where('scope', $v))
            ->when($filters['status'] ?? null, fn ($q, $v) => match ($v) {
                'rascunho' => $q->where('status', 'rascunho'),
                'publicado' => $q->visible(),
                'agendado' => $q->where('status', 'agendado')->where('publish_at', '>', now()),
                default => $q,
            })
            ->when($filters['from'] ?? null, fn ($q, $v) => $q->whereDate($this->periodColumn, '>=', $v))
            ->when($filters['to'] ?? null, fn ($q, $v) => $q->whereDate($this->periodColumn, '<=', $v))
            ->when($filters['q'] ?? null, fn ($q, $v) => $q->where('title', 'like', '%'.$v.'%'));
    }

    public function isLive(): bool
    {
        return in_array($this->status, ['publicado', 'agendado'], true)
            && $this->publish_at !== null
            && $this->publish_at->lte(now());
    }

    /** Status efetivo: rascunho | publicado | agendado (agendado com data futura). */
    public function statusKey(): string
    {
        if ($this->status === 'rascunho') {
            return 'rascunho';
        }

        return $this->isLive() ? 'publicado' : 'agendado';
    }

    public function statusLabel(): string
    {
        return match ($this->statusKey()) {
            'rascunho' => 'Rascunho',
            'publicado' => 'Publicado',
            default => 'Agendado',
        };
    }

    public function scopeLabel(): string
    {
        return $this->scope === 'paroquial' ? 'Paroquial' : 'Comunitária';
    }

    /** Nomes das comunidades relacionadas (ou "Toda a paróquia"). */
    public function communitiesLabel(): string
    {
        if ($this->communities->isEmpty()) {
            return $this->scope === 'paroquial' ? 'Toda a paróquia' : '—';
        }

        return $this->communities->sortBy('sort_order')->pluck('name')->join(', ');
    }
}
