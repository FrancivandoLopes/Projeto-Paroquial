@extends('layouts.admin')
@section('title', $post->exists ? 'Editar notícia' : 'Nova notícia')

@section('content')
    <x-admin.header :title="$post->exists ? 'Editar notícia' : 'Nova notícia'">
        <x-admin.button :href="route('admin.posts.index')" variant="light">← Voltar</x-admin.button>
    </x-admin.header>

    <form method="POST" enctype="multipart/form-data" class="space-y-6"
          action="{{ $post->exists ? route('admin.posts.update', $post) : route('admin.posts.store') }}">
        @csrf
        @if ($post->exists) @method('PUT') @endif

        <fieldset class="space-y-5 rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <legend class="px-2 font-serif text-lg font-semibold text-marian">Conteúdo</legend>
            <x-admin.input name="title" label="Título" :value="$post->title" required maxlength="160" />
            <x-admin.select name="category" label="Categoria" :options="config('portal.post_categories')" :value="$post->category ?? 'comunicado'" required />
            <x-admin.input name="excerpt" label="Resumo (opcional)" :value="$post->excerpt" maxlength="300" help="Frase curta que aparece nos cartões. Se ficar em branco, usamos o início do texto." />
            <x-admin.textarea name="body" label="Texto" :value="$post->body" rows="12" required
                help="Dica: use **negrito**, *itálico*, linhas começando com - para listas e ## para subtítulos." />
            @if (auth()->user()->isGeneralAdmin())
                <x-admin.check name="is_featured" label="Destacar na página inicial" :checked="$post->is_featured" />
            @endif
        </fieldset>

        @include('admin.partials.audience', ['item' => $post])

        <div class="flex gap-3">
            <x-admin.button class="px-6 py-3">Salvar</x-admin.button>
            <x-admin.button :href="route('admin.posts.index')" variant="light" class="px-6 py-3">Cancelar</x-admin.button>
        </div>
    </form>
@endsection
