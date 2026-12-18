@extends('layouts.admin')
@section('title', $event->exists ? 'Editar evento' : 'Novo evento')

@section('content')
    <x-admin.header :title="$event->exists ? 'Editar evento' : 'Novo evento'">
        <x-admin.button :href="route('admin.events.index')" variant="light">← Voltar</x-admin.button>
    </x-admin.header>

    <form method="POST" enctype="multipart/form-data" class="space-y-6"
          action="{{ $event->exists ? route('admin.events.update', $event) : route('admin.events.store') }}">
        @csrf
        @if ($event->exists) @method('PUT') @endif

        <fieldset class="space-y-5 rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <legend class="px-2 font-serif text-lg font-semibold text-marian">Dados do evento</legend>
            <x-admin.input name="title" label="Nome do evento" :value="$event->title" required maxlength="160" />
            <x-admin.select name="category" label="Categoria" :options="config('portal.event_categories')" :value="$event->category ?? 'celebracao'" required />
            <div class="grid gap-5 sm:grid-cols-2">
                <x-admin.input name="starts_at" type="datetime-local" label="Início" :value="$event->starts_at?->format('Y-m-d\TH:i')" required />
                <x-admin.input name="ends_at" type="datetime-local" label="Término (opcional)" :value="$event->ends_at?->format('Y-m-d\TH:i')" />
            </div>
            <x-admin.input name="location" label="Local" :value="$event->location" maxlength="200" />
            <x-admin.textarea name="description" label="Descrição" :value="$event->description" rows="8" help="Aceita **negrito**, *itálico* e listas com -." />
        </fieldset>

        @include('admin.partials.audience', ['item' => $event])

        <div class="flex gap-3">
            <x-admin.button class="px-6 py-3">Salvar</x-admin.button>
            <x-admin.button :href="route('admin.events.index')" variant="light" class="px-6 py-3">Cancelar</x-admin.button>
        </div>
    </form>
@endsection
