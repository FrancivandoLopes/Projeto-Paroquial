@extends('layouts.admin')
@section('title', 'Galeria de fotos')

@section('content')
    <x-admin.header title="Galeria de fotos" subtitle="Álbuns organizados por comunidade, evento, grupo ou pastoral e data.">
        <x-admin.button :href="route('admin.galleries.create')">+ Novo álbum</x-admin.button>
    </x-admin.header>

    <form method="GET" class="mb-5 flex flex-wrap items-end gap-3 rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
        <label class="text-xs font-semibold text-slate-600">Comunidade
            <select name="community" class="mt-1 block rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm"><option value="">Todas</option>
                @foreach ($communities as $c)<option value="{{ $c->id }}" @selected(($filters['community'] ?? null) == $c->id)>{{ $c->name }}</option>@endforeach
            </select></label>
        <x-admin.button>Filtrar</x-admin.button>
        <x-admin.button :href="route('admin.galleries.index')" variant="light">Limpar</x-admin.button>
    </form>

    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($galleries as $gallery)
            <article class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                <img src="{{ $gallery->images->first() ? $gallery->images->first()->src : asset('images/placeholder.svg') }}" alt="" class="h-40 w-full object-cover" loading="lazy">
                <div class="p-4">
                    <h2 class="font-semibold">{{ $gallery->title }}</h2>
                    <p class="text-sm text-slate-500">{{ $gallery->community?->name ?? 'Toda a paróquia' }} · {{ $gallery->images_count }} foto(s)</p>
                    <div class="mt-2 flex items-center gap-2">
                        <x-admin.badge :tone="$gallery->is_published ? 'green' : 'slate'">{{ $gallery->is_published ? 'Publicado' : 'Oculto' }}</x-admin.badge>
                    </div>
                    <div class="mt-3 flex items-center gap-4">
                        @can('update', $gallery)<a href="{{ route('admin.galleries.edit', $gallery) }}" class="font-semibold text-marian underline decoration-gold underline-offset-4">Editar</a>@endcan
                        @can('delete', $gallery)<x-admin.delete :action="route('admin.galleries.destroy', $gallery)" confirm="Excluir o álbum e todas as suas fotos?" />@endcan
                    </div>
                </div>
            </article>
        @empty
            <p class="col-span-full rounded-xl border border-dashed border-slate-300 bg-white p-10 text-center text-slate-500">Nenhum álbum cadastrado.</p>
        @endforelse
    </div>
    <div class="mt-4">{{ $galleries->links() }}</div>
@endsection
