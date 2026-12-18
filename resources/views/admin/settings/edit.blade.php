@extends('layouts.admin')
@section('title', 'Configurações do portal')

@section('content')
    <x-admin.header title="Configurações do portal" subtitle="Textos, contatos e imagem do banner da página inicial." />

    <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="space-y-5 rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
        @csrf @method('PUT')
        @foreach ($fields as $key => $field)
            @php $value = $values[$key] ?? null; @endphp
            @switch($field['type'])
                @case('textarea')
                    <x-admin.textarea :name="$key" :label="$field['label']" :value="$value" rows="5" :help="$field['help'] ?? null" />
                    @break
                @case('image')
                    <x-admin.image :name="$key" :label="$field['label']" :current="$value" :help="$field['help'] ?? null" />
                    @break
                @default
                    <x-admin.input :name="$key" :type="$field['type'] === 'text' ? 'text' : $field['type']" :label="$field['label']" :value="$value" :help="$field['help'] ?? null" />
            @endswitch
        @endforeach
        <x-admin.button class="px-6 py-3">Salvar configurações</x-admin.button>
    </form>
@endsection
