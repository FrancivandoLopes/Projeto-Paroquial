@extends('layouts.admin')
@section('title', $ministry->exists ? 'Editar '.$ministry->name : 'Novo grupo / pastoral')

@php
    $isGeneral = auth()->user()->isGeneralAdmin();
    $selected = collect(old('communities', $ministry->exists ? $ministry->communities->modelKeys() : []))->map(fn ($v) => (int) $v)->all();
@endphp

@section('content')
    <x-admin.header :title="$ministry->exists ? 'Editar '.$ministry->name : 'Novo grupo, pastoral ou movimento'">
        <x-admin.button :href="route('admin.ministries.index')" variant="light">← Voltar</x-admin.button>
    </x-admin.header>

    <form method="POST" enctype="multipart/form-data" class="space-y-6"
          action="{{ $ministry->exists ? route('admin.ministries.update', $ministry) : route('admin.ministries.store') }}">
        @csrf
        @if ($ministry->exists) @method('PUT') @endif

        @if ($isGeneral)
            <fieldset class="space-y-5 rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <legend class="px-2 font-serif text-lg font-semibold text-marian">Identificação</legend>
                <x-admin.select name="type" label="Tipo" :options="['grupo' => 'Grupo', 'pastoral' => 'Pastoral ou movimento']" :value="$ministry->type" required />
                <x-admin.input name="name" label="Nome" :value="$ministry->name" required maxlength="160" />
                <div>
                    <p class="text-sm font-semibold text-slate-700">Comunidades em que atua</p>
                    <div class="mt-2 grid gap-2 sm:grid-cols-2">
                        @foreach ($communities as $community)
                            <label class="flex items-center gap-2 rounded-lg border border-slate-200 px-3 py-2 hover:bg-slate-50">
                                <input type="checkbox" name="communities[]" value="{{ $community->id }}" @checked(in_array($community->id, $selected, true)) class="h-4 w-4 rounded border-slate-300 text-marian focus:ring-gold">
                                {{ $community->name }}
                            </label>
                        @endforeach
                    </div>
                </div>
                <div class="grid gap-5 sm:grid-cols-2">
                    <x-admin.input name="sort_order" type="number" min="0" max="999" label="Ordem de exibição" :value="$ministry->sort_order ?? 0" />
                    <div class="flex items-end"><x-admin.check name="active" label="Ativo (aparece no site)" :checked="$ministry->exists ? $ministry->active : true" /></div>
                </div>
            </fieldset>
        @else
            <p class="rounded-lg bg-marian-50 px-4 py-3 text-marian-800">Você pode atualizar a apresentação, o contato e as informações de participação. Nome, tipo e comunidades de atuação são definidos pela administração paroquial.</p>
        @endif

        <fieldset class="space-y-5 rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <legend class="px-2 font-serif text-lg font-semibold text-marian">Apresentação</legend>
            <x-admin.input name="short_description" label="Frase curta" :value="$ministry->short_description" maxlength="255" />
            <x-admin.textarea name="description" label="Descrição" :value="$ministry->description" rows="6" />
            <x-admin.textarea name="purpose" label="Objetivo e missão" :value="$ministry->purpose" rows="5" />
            <x-admin.textarea name="how_to_join" label="Como participar" :value="$ministry->how_to_join" rows="3" />
            <x-admin.image :current="$ministry->image" label="Imagem de identificação" />
        </fieldset>

        <fieldset class="space-y-5 rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <legend class="px-2 font-serif text-lg font-semibold text-marian">Contato</legend>
            <div class="grid gap-5 sm:grid-cols-3">
                <x-admin.input name="contact_name" label="Responsável" :value="$ministry->contact_name" />
                <x-admin.input name="contact_phone" label="Telefone / WhatsApp" :value="$ministry->contact_phone" />
                <x-admin.input name="contact_email" type="email" label="E-mail" :value="$ministry->contact_email" />
            </div>
            <x-admin.check name="show_contact" label="Exibir o contato no site" help="Marque somente se o responsável autorizou a divulgação." :checked="$ministry->show_contact" />
        </fieldset>

        <div class="flex gap-3">
            <x-admin.button class="px-6 py-3">Salvar</x-admin.button>
            <x-admin.button :href="route('admin.ministries.index')" variant="light" class="px-6 py-3">Cancelar</x-admin.button>
        </div>
    </form>
@endsection
