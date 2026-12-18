@extends('layouts.admin')
@section('title', $user->exists ? 'Editar usuário' : 'Novo usuário')

@php
    $isSelf = $user->exists && $user->is(auth()->user());
    $selected = collect(old('communities', $user->exists ? $user->communities->modelKeys() : []))->map(fn ($v) => (int) $v)->all();
@endphp

@section('content')
    <x-admin.header :title="$user->exists ? 'Editar '.$user->name : 'Novo usuário'">
        <x-admin.button :href="route('admin.users.index')" variant="light">← Voltar</x-admin.button>
    </x-admin.header>

    <form method="POST" class="space-y-6" action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}">
        @csrf
        @if ($user->exists) @method('PUT') @endif

        <div class="space-y-5 rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <x-admin.input name="name" label="Nome" :value="$user->name" required />
            <x-admin.input name="email" type="email" label="E-mail (usado para entrar)" :value="$user->email" required />
            <x-admin.input name="password" type="password" :label="$user->exists ? 'Nova senha (deixe em branco para manter)' : 'Senha'" :required="! $user->exists" autocomplete="new-password" help="Mínimo de 8 caracteres." />

            @if ($isSelf)
                <p class="rounded-lg bg-marian-50 px-3 py-2 text-sm text-marian-800">Você não pode alterar o próprio nível de acesso nem se desativar.</p>
            @else
                <x-admin.select name="role" label="Nível de acesso" :options="[App\Models\User::ROLE_GENERAL => 'Nível 1 — Administrador geral da paróquia', App\Models\User::ROLE_COMMUNITY => 'Nível 2 — Administrador de comunidade']" :value="$user->role" required />
                <div id="communities-box">
                    <p class="text-sm font-semibold text-slate-700">Comunidades que este usuário administra</p>
                    <div class="mt-2 grid gap-2 sm:grid-cols-2">
                        @foreach ($communities as $community)
                            <label class="flex items-center gap-2 rounded-lg border border-slate-200 px-3 py-2 hover:bg-slate-50">
                                <input type="checkbox" name="communities[]" value="{{ $community->id }}" @checked(in_array($community->id, $selected, true)) class="h-4 w-4 rounded border-slate-300 text-marian focus:ring-gold">
                                {{ $community->name }}
                            </label>
                        @endforeach
                    </div>
                    @error('communities')<p class="mt-1 text-sm font-medium text-red-600">{{ $message }}</p>@enderror
                </div>
                <x-admin.check name="active" label="Usuário ativo (pode entrar no painel)" :checked="$user->exists ? $user->active : true" />
            @endif
        </div>

        <div class="flex gap-3">
            <x-admin.button class="px-6 py-3">Salvar</x-admin.button>
            <x-admin.button :href="route('admin.users.index')" variant="light" class="px-6 py-3">Cancelar</x-admin.button>
        </div>
    </form>
@endsection

@push('scripts')
<script>
    (function () {
        const role = document.getElementById('role');
        const box = document.getElementById('communities-box');
        if (!role) return;
        function sync() { box.style.display = role.value === 'admin_comunidade' ? '' : 'none'; }
        role.addEventListener('change', sync); sync();
    })();
</script>
@endpush
