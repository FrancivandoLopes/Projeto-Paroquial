@extends('layouts.admin')
@section('title', $gallery->exists ? 'Editar álbum' : 'Novo álbum')

@php $isGeneral = auth()->user()->isGeneralAdmin(); @endphp

@section('content')
    <x-admin.header :title="$gallery->exists ? 'Editar álbum' : 'Novo álbum'">
        <x-admin.button :href="route('admin.galleries.index')" variant="light">← Voltar</x-admin.button>
    </x-admin.header>

    <form method="POST" enctype="multipart/form-data" class="space-y-6"
          action="{{ $gallery->exists ? route('admin.galleries.update', $gallery) : route('admin.galleries.store') }}">
        @csrf
        @if ($gallery->exists) @method('PUT') @endif

        <div class="space-y-5 rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <x-admin.input name="title" label="Título do álbum" :value="$gallery->title" required maxlength="160" />
            <x-admin.textarea name="description" label="Descrição (opcional)" :value="$gallery->description" rows="3" />
            <div class="grid gap-5 sm:grid-cols-2">
                <x-admin.input name="taken_on" type="date" label="Data das fotos" :value="$gallery->taken_on?->format('Y-m-d')" />
                <x-admin.select name="community_id" label="Comunidade" :options="$communities->pluck('name', 'id')->all()" :value="$gallery->community_id"
                    :placeholder="$isGeneral ? '— Toda a paróquia —' : null" :required="! $isGeneral" />
                <x-admin.select name="event_id" label="Evento relacionado (opcional)" :options="$events->mapWithKeys(fn ($e) => [$e->id => $e->title.' ('.$e->starts_at->format('d/m/Y').')'])->all()" :value="$gallery->event_id" placeholder="— Nenhum —" />
                <x-admin.select name="ministry_id" label="Grupo ou pastoral (opcional)" :options="$ministries->pluck('name', 'id')->all()" :value="$gallery->ministry_id" placeholder="— Nenhum —" />
            </div>
            <x-admin.field name="images" :label="$gallery->exists ? 'Adicionar mais fotos' : 'Fotos'" help="Até 30 fotos por envio, JPG, PNG ou WebP, até 8 MB cada.">
                <input type="file" id="images" name="images[]" multiple accept="image/jpeg,image/png,image/webp"
                       class="block w-full text-sm file:mr-4 file:rounded-lg file:border-0 file:bg-marian file:px-4 file:py-2 file:font-semibold file:text-white hover:file:bg-marian-700">
            </x-admin.field>
            @error('images.*')<p class="text-sm font-medium text-red-600">{{ $message }}</p>@enderror
            <x-admin.check name="is_published" label="Álbum visível no site" :checked="$gallery->exists ? $gallery->is_published : true" />
        </div>

        <div class="flex gap-3">
            <x-admin.button class="px-6 py-3">Salvar</x-admin.button>
            <x-admin.button :href="route('admin.galleries.index')" variant="light" class="px-6 py-3">Cancelar</x-admin.button>
        </div>
    </form>

    @if ($gallery->exists && $gallery->images->isNotEmpty())
        <section class="mt-10">
            <h2 class="font-serif text-xl font-semibold text-marian">Fotos do álbum ({{ $gallery->images->count() }})</h2>
            <div class="mt-4 grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4">
                @foreach ($gallery->images as $image)
                    <figure class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
                        <img src="{{ $image->src }}" alt="" class="h-32 w-full object-cover" loading="lazy">
                        <figcaption class="p-2 text-right">
                            <x-admin.delete :action="route('admin.galleries.images.destroy', [$gallery, $image])" confirm="Remover esta foto?" />
                        </figcaption>
                    </figure>
                @endforeach
            </div>
        </section>
    @endif
@endsection
