@extends('layouts.public')

@section('title', 'Notícias e avisos')
@section('meta_description', 'Comunicados, avisos, campanhas e notícias da '.setting('parish_name').' e das comunidades.')

@section('content')
    <x-page-header title="Notícias e avisos" eyebrow="Comunicação" subtitle="Comunicados paroquiais, avisos das comunidades, campanhas e convocações." />

    <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <form method="GET" action="{{ route('posts.index') }}" class="mb-8 grid gap-3 rounded-2xl bg-white p-4 shadow-sm ring-1 ring-slate-200 sm:grid-cols-2 lg:grid-cols-4">
            <div>
                <label for="q" class="mb-1 block text-sm font-semibold text-marian">Buscar</label>
                <input id="q" name="q" type="search" value="{{ $filters['q'] ?? '' }}" placeholder="Digite uma palavra" class="w-full rounded-lg border-slate-300 px-3 py-2.5 ring-1 ring-slate-300 focus:ring-2 focus:ring-gold">
            </div>
            <div>
                <label for="comunidade" class="mb-1 block text-sm font-semibold text-marian">Comunidade</label>
                <select id="comunidade" name="comunidade" class="w-full rounded-lg border-slate-300 px-3 py-2.5 ring-1 ring-slate-300 focus:ring-2 focus:ring-gold">
                    <option value="">Todas</option>
                    @foreach ($communities as $c)
                        <option value="{{ $c->id }}" @selected(($filters['comunidade'] ?? '') == $c->id)>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="categoria" class="mb-1 block text-sm font-semibold text-marian">Tipo</label>
                <select id="categoria" name="categoria" class="w-full rounded-lg border-slate-300 px-3 py-2.5 ring-1 ring-slate-300 focus:ring-2 focus:ring-gold">
                    <option value="">Todos</option>
                    @foreach (config('portal.post_categories') as $key => $label)
                        <option value="{{ $key }}" @selected(($filters['categoria'] ?? '') === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end gap-2">
                <button class="rounded-xl bg-marian px-5 py-2.5 font-bold text-white hover:bg-marian-700">Filtrar</button>
                <a href="{{ route('posts.index') }}" class="rounded-xl px-4 py-2.5 font-semibold text-marian underline">Limpar</a>
            </div>
        </form>

        @if ($posts->isEmpty())
            <p class="rounded-2xl bg-white p-10 text-center text-slate-500 ring-1 ring-slate-200">Nenhuma notícia encontrada.</p>
        @else
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($posts as $post)
                    <x-post-card :post="$post" />
                @endforeach
            </div>
            <div class="mt-10">{{ $posts->links() }}</div>
        @endif
    </div>
@endsection
