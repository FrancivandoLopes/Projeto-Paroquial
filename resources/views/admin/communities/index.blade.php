@extends('layouts.admin')
@section('title', 'Comunidades')

@section('content')
    <x-admin.header title="Comunidades" subtitle="Unidades vinculadas à paróquia.">
        <x-admin.button :href="route('admin.communities.create')">+ Nova comunidade</x-admin.button>
    </x-admin.header>

    <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm">
        <table class="min-w-full text-left text-sm">
            <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                <tr><th class="px-4 py-3">Ordem</th><th class="px-4 py-3">Comunidade</th><th class="px-4 py-3">Administradores</th><th class="px-4 py-3">Situação</th><th class="px-4 py-3 text-right">Ações</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($communities as $community)
                    <tr>
                        <td class="px-4 py-3">{{ $community->sort_order }}</td>
                        <td class="px-4 py-3"><span class="font-semibold">{{ $community->name }}</span> @if ($community->is_matriz)<x-admin.badge tone="gold">Matriz</x-admin.badge>@endif</td>
                        <td class="px-4 py-3">{{ $community->admins_count }}</td>
                        <td class="px-4 py-3"><x-admin.badge :tone="$community->active ? 'green' : 'slate'">{{ $community->active ? 'Ativa' : 'Inativa' }}</x-admin.badge></td>
                        <td class="whitespace-nowrap px-4 py-3 text-right">
                            <a href="{{ route('communities.show', $community) }}" target="_blank" class="mr-3 text-slate-600 underline underline-offset-4">Ver no site</a>
                            <a href="{{ route('admin.communities.edit', $community) }}" class="mr-3 font-semibold text-marian underline decoration-gold underline-offset-4">Editar</a>
                            <x-admin.delete :action="route('admin.communities.destroy', $community)" confirm="Excluir esta comunidade? Horários e álbuns vinculados também podem ser afetados." />
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
