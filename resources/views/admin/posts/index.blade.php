@extends('layouts.admin')
@section('title', 'Notícias e avisos')

@section('content')
    <x-admin.header title="Notícias e avisos" subtitle="Comunicados, avisos, campanhas e convocações.">
        <x-admin.button :href="route('admin.posts.create')">+ Nova notícia</x-admin.button>
    </x-admin.header>

    @include('admin.partials.filters', ['categories' => config('portal.post_categories'), 'route' => 'admin.posts.index'])

    <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm">
        <table class="min-w-full text-left text-sm">
            <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                <tr><th class="px-4 py-3">Título</th><th class="px-4 py-3">Categoria</th><th class="px-4 py-3">Comunidades</th><th class="px-4 py-3">Autor</th><th class="px-4 py-3">Situação</th><th class="px-4 py-3 text-right">Ações</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($posts as $post)
                    <tr class="align-top">
                        <td class="px-4 py-3">
                            <p class="font-semibold">{{ $post->title }}</p>
                            <p class="text-xs text-slate-500">
                                Criada em {{ $post->created_at->format('d/m/Y') }}
                                @if ($post->publish_at) · Publicação: {{ $post->publish_at->format('d/m/Y H:i') }} @endif
                            </p>
                        </td>
                        <td class="px-4 py-3">{{ $post->categoryLabel() }}</td>
                        <td class="px-4 py-3"><x-admin.badge :tone="$post->scope === 'paroquial' ? 'gold' : 'blue'">{{ $post->scopeLabel() }}</x-admin.badge><p class="mt-1 text-xs text-slate-500">{{ $post->communitiesLabel() }}</p></td>
                        <td class="px-4 py-3">{{ $post->author_name }}</td>
                        <td class="px-4 py-3"><x-admin.status-badge :item="$post" /></td>
                        <td class="whitespace-nowrap px-4 py-3 text-right">
                            @can('update', $post)
                                <a href="{{ route('admin.posts.edit', $post) }}" class="mr-3 font-semibold text-marian underline decoration-gold underline-offset-4">Editar</a>
                            @endcan
                            @can('delete', $post)
                                <x-admin.delete :action="route('admin.posts.destroy', $post)" />
                            @else
                                <span class="text-xs text-slate-400">Somente leitura</span>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-10 text-center text-slate-500">Nenhuma notícia encontrada.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $posts->links() }}</div>
@endsection
