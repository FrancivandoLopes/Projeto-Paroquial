@extends('layouts.public')

@section('title', 'Galeria de fotos')
@section('meta_description', 'Fotografias das comunidades, eventos, grupos e pastorais da '.setting('parish_name').'.')

@section('content')
    <x-page-header title="Galeria de fotos" eyebrow="Momentos" subtitle="Veja os registros das nossas celebrações, encontros e ações." />

    <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <form method="GET" action="{{ route('galleries.index') }}" class="mb-10 grid gap-3 rounded-2xl bg-white p-4 shadow-sm ring-1 ring-slate-200 sm:grid-cols-2 lg:grid-cols-5">
            <div>
                <label for="comunidade" class="mb-1 block text-sm font-semibold text-marian">Comunidade</label>
                <select id="comunidade" name="comunidade" class="w-full rounded-lg px-3 py-2.5 ring-1 ring-slate-300 focus:ring-2 focus:ring-gold">
                    <option value="">Todas</option>
                    @foreach ($communities as $c)
                        <option value="{{ $c->id }}" @selected(($filters['comunidade'] ?? '') == $c->id)>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="evento" class="mb-1 block text-sm font-semibold text-marian">Evento</label>
                <select id="evento" name="evento" class="w-full rounded-lg px-3 py-2.5 ring-1 ring-slate-300 focus:ring-2 focus:ring-gold">
                    <option value="">Todos</option>
                    @foreach ($events as $e)
                        <option value="{{ $e->id }}" @selected(($filters['evento'] ?? '') == $e->id)>{{ $e->title }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="grupo" class="mb-1 block text-sm font-semibold text-marian">Grupo ou pastoral</label>
                <select id="grupo" name="grupo" class="w-full rounded-lg px-3 py-2.5 ring-1 ring-slate-300 focus:ring-2 focus:ring-gold">
                    <option value="">Todos</option>
                    @foreach ($ministries as $m)
                        <option value="{{ $m->id }}" @selected(($filters['grupo'] ?? '') == $m->id)>{{ $m->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="mes" class="mb-1 block text-sm font-semibold text-marian">Mês</label>
                <input id="mes" name="mes" type="month" value="{{ $filters['mes'] ?? '' }}" class="w-full rounded-lg px-3 py-2.5 ring-1 ring-slate-300 focus:ring-2 focus:ring-gold">
            </div>
            <div class="flex items-end gap-2">
                <button class="rounded-xl bg-marian px-5 py-2.5 font-bold text-white hover:bg-marian-700">Filtrar</button>
                <a href="{{ route('galleries.index') }}" class="rounded-xl px-4 py-2.5 font-semibold text-marian underline">Limpar</a>
            </div>
        </form>

        @if ($galleries->isEmpty())
            <p class="rounded-2xl bg-white p-10 text-center text-slate-500 ring-1 ring-slate-200">Nenhum álbum encontrado.</p>
        @else
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($galleries as $gallery)
                    <a href="{{ route('galleries.show', $gallery->slug) }}" class="group overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-200 transition hover:shadow-md">
                        <div class="aspect-video overflow-hidden bg-marian-50">
                            <img src="{{ $gallery->coverSrc() }}" alt="" loading="lazy" decoding="async" class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
                        </div>
                        <div class="p-5">
                            <h2 class="font-serif text-lg font-semibold text-marian">{{ $gallery->title }}</h2>
                            <p class="mt-1 text-sm text-slate-600">{{ $gallery->dateLabel() }} · {{ $gallery->images_count }} {{ $gallery->images_count === 1 ? 'foto' : 'fotos' }}</p>
                            @if ($gallery->community) <p class="text-sm text-slate-500">{{ $gallery->community->name }}</p> @endif
                        </div>
                    </a>
                @endforeach
            </div>
            <div class="mt-10">{{ $galleries->links() }}</div>
        @endif
    </div>
@endsection
