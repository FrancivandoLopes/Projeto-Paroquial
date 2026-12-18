@extends('layouts.admin')
@section('title', 'Grupos e pastorais')

@section('content')
    <x-admin.header title="Grupos, pastorais e movimentos" subtitle="Cadastro e informações de cada grupo e pastoral.">
        @can('create', App\Models\Ministry::class)
            <x-admin.button :href="route('admin.ministries.create')">+ Novo cadastro</x-admin.button>
        @endcan
    </x-admin.header>

    <nav class="mb-5 flex flex-wrap gap-2 text-sm font-semibold" aria-label="Filtrar por tipo">
        @foreach ([null => 'Todos', 'grupo' => 'Grupos', 'pastoral' => 'Pastorais e movimentos'] as $k => $v)
            <a href="{{ route('admin.ministries.index', $k ? ['type' => $k] : []) }}" @class(['rounded-full border px-4 py-1.5', 'border-marian bg-marian text-white' => $type === $k || ($k === null && ! $type), 'border-slate-300 bg-white text-slate-700 hover:bg-slate-50' => ! ($type === $k || ($k === null && ! $type))])>{{ $v }}</a>
        @endforeach
    </nav>

    <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm">
        <table class="min-w-full text-left text-sm">
            <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                <tr><th class="px-4 py-3">Nome</th><th class="px-4 py-3">Tipo</th><th class="px-4 py-3">Comunidades de atuação</th><th class="px-4 py-3">Situação</th><th class="px-4 py-3 text-right">Ações</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($ministries as $ministry)
                    <tr class="align-top">
                        <td class="px-4 py-3 font-semibold">{{ $ministry->name }}</td>
                        <td class="px-4 py-3">{{ $ministry->typeLabel() }}</td>
                        <td class="px-4 py-3 text-slate-600">{{ $ministry->communities->sortBy('sort_order')->pluck('name')->join(', ') ?: '—' }}</td>
                        <td class="px-4 py-3"><x-admin.badge :tone="$ministry->active ? 'green' : 'slate'">{{ $ministry->active ? 'Ativo' : 'Inativo' }}</x-admin.badge></td>
                        <td class="whitespace-nowrap px-4 py-3 text-right">
                            @can('update', $ministry)<a href="{{ route('admin.ministries.edit', $ministry) }}" class="mr-3 font-semibold text-marian underline decoration-gold underline-offset-4">Editar</a>@endcan
                            @can('delete', $ministry)<x-admin.delete :action="route('admin.ministries.destroy', $ministry)" />@endcan
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-10 text-center text-slate-500">Nada cadastrado.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
