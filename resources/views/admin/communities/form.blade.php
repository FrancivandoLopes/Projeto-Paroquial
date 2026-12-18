@extends('layouts.admin')
@section('title', $community->exists ? 'Editar comunidade' : 'Nova comunidade')

@section('content')
    <x-admin.header :title="$community->exists ? 'Editar '.$community->name : 'Nova comunidade'">
        <x-admin.button :href="route('admin.communities.index')" variant="light">← Voltar</x-admin.button>
    </x-admin.header>

    <form method="POST" enctype="multipart/form-data" class="space-y-6"
          action="{{ $community->exists ? route('admin.communities.update', $community) : route('admin.communities.store') }}">
        @csrf
        @if ($community->exists) @method('PUT') @endif

        <div class="space-y-5 rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <x-admin.input name="name" label="Nome da comunidade" :value="$community->name" required maxlength="160" />
            <x-admin.input name="short_description" label="Frase curta" :value="$community->short_description" maxlength="255" />
            <x-admin.textarea name="description" label="Apresentação" :value="$community->description" rows="6" />
            <x-admin.textarea name="history" label="História da comunidade" :value="$community->history" rows="8" help="Aceita **negrito**, *itálico* e listas com -." />
            <x-admin.image :current="$community->image" label="Foto principal" />
            <x-admin.input name="address" label="Endereço" :value="$community->address" />
            <div class="grid gap-5 sm:grid-cols-2">
                <x-admin.input name="phone" label="Telefone" :value="$community->phone" />
                <x-admin.input name="email" type="email" label="E-mail" :value="$community->email" />
                <x-admin.input name="sort_order" type="number" min="0" max="999" label="Ordem de exibição" :value="$community->sort_order" />
            </div>
            <div class="flex flex-wrap gap-8">
                <x-admin.check name="is_matriz" label="É a comunidade da Matriz" :checked="$community->is_matriz" />
                <x-admin.check name="active" label="Ativa (aparece no site)" :checked="$community->exists ? $community->active : true" />
            </div>
        </div>

        <div class="flex gap-3">
            <x-admin.button class="px-6 py-3">Salvar</x-admin.button>
            <x-admin.button :href="route('admin.communities.index')" variant="light" class="px-6 py-3">Cancelar</x-admin.button>
        </div>
    </form>
@endsection
