@extends('layouts.admin')
@section('title', 'Usuários e permissões')

@section('content')
    <x-admin.header title="Usuários e permissões" subtitle="Administradores gerais e administradores de comunidade.">
        <x-admin.button :href="route('admin.users.create')">+ Novo usuário</x-admin.button>
    </x-admin.header>

    <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm">
        <table class="min-w-full text-left text-sm">
            <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                <tr><th class="px-4 py-3">Nome</th><th class="px-4 py-3">Nível</th><th class="px-4 py-3">Comunidades</th><th class="px-4 py-3">Situação</th><th class="px-4 py-3 text-right">Ações</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($users as $u)
                    <tr class="align-top">
                        <td class="px-4 py-3"><p class="font-semibold">{{ $u->name }}</p><p class="text-xs text-slate-500">{{ $u->email }}</p></td>
                        <td class="px-4 py-3"><x-admin.badge :tone="$u->isGeneralAdmin() ? 'gold' : 'blue'">{{ $u->roleLabel() }}</x-admin.badge></td>
                        <td class="px-4 py-3 text-slate-600">{{ $u->isGeneralAdmin() ? 'Todas' : ($u->communities->pluck('name')->join(', ') ?: '—') }}</td>
                        <td class="px-4 py-3"><x-admin.badge :tone="$u->active ? 'green' : 'red'">{{ $u->active ? 'Ativo' : 'Desativado' }}</x-admin.badge></td>
                        <td class="whitespace-nowrap px-4 py-3 text-right">
                            <a href="{{ route('admin.users.edit', $u) }}" class="mr-3 font-semibold text-marian underline decoration-gold underline-offset-4">Editar</a>
                            @unless ($u->is(auth()->user()))<x-admin.delete :action="route('admin.users.destroy', $u)" />@endunless
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
