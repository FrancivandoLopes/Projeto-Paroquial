<?php

namespace App\Http\Controllers\Concerns;

use App\Models\Community;
use App\Models\Ministry;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * Lógica compartilhada por notícias e eventos: público-alvo (paroquial/comunitário),
 * comunidades permitidas, status de publicação (rascunho/publicado/agendado) e slug.
 */
trait HandlesPublication
{
    /** Comunidades que o usuário pode escolher nos formulários e filtros. */
    protected function communityOptions(User $user): Collection
    {
        return Community::active()->ordered()
            ->when(! $user->isGeneralAdmin(), fn ($q) => $q->whereIn('id', $user->communityIds()))
            ->get(['id', 'name']);
    }

    protected function ministryOptions(): Collection
    {
        return Ministry::active()->ordered()->get(['id', 'name', 'type']);
    }

    /** Regras de validação do bloco "público-alvo + publicação + imagem". */
    protected function publicationRules(Request $request): array
    {
        $user = $request->user();
        $isGeneral = $user->isGeneralAdmin();
        $needsCommunity = ! $isGeneral || $request->input('scope') === 'comunitaria';
        $allowedIds = $isGeneral ? Community::pluck('id')->all() : $user->communityIds();

        return [
            'scope' => $isGeneral
                ? ['required', Rule::in(array_keys(config('portal.scopes')))]
                : ['nullable'],
            'communities' => $needsCommunity ? ['required', 'array', 'min:1'] : ['nullable', 'array'],
            'communities.*' => ['integer', Rule::in($allowedIds)],
            'ministry_id' => ['nullable', 'integer', 'exists:ministries,id'],
            'status' => ['required', Rule::in(array_keys(config('portal.statuses')))],
            'publish_at' => $request->input('status') === 'agendado'
                ? ['required', 'date', 'after:now']
                : ['nullable', 'date'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ];
    }

    /**
     * Escopo e comunidades finais. O administrador de comunidade SEMPRE cria
     * conteúdo comunitário, restrito às comunidades dele (já validado nas regras).
     *
     * @return array{0: string, 1: array<int, int>}
     */
    protected function audience(array $data, User $user): array
    {
        $scope = $user->isGeneralAdmin() ? $data['scope'] : 'comunitaria';
        $ids = array_map('intval', $data['communities'] ?? []);

        return [$scope, $ids];
    }

    /** status + publish_at a gravar, conforme a escolha do usuário. */
    protected function publicationAttributes(array $data, ?Model $existing): array
    {
        $status = $data['status'];

        $publishAt = match ($status) {
            'agendado' => Carbon::parse($data['publish_at']),
            // Publicação já no ar mantém a data original; caso contrário, vai ao ar agora.
            'publicado' => ($existing && $existing->status !== 'rascunho' && $existing->publish_at?->isPast())
                ? $existing->publish_at
                : now(),
            default => $existing?->publish_at
                ?? (filled($data['publish_at'] ?? null) ? Carbon::parse($data['publish_at']) : null),
        };

        return ['status' => $status, 'publish_at' => $publishAt];
    }

    /** Slug único a partir do título (acrescenta -2, -3... se já existir). */
    protected function uniqueSlug(string $modelClass, string $title, ?int $ignoreId = null): string
    {
        $base = Str::limit(Str::slug($title), 80, '') ?: 'item';
        $slug = $base;
        $i = 2;

        while ($modelClass::query()
            ->where('slug', $slug)
            ->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))
            ->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }
}
