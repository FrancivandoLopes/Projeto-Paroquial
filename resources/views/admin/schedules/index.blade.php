@extends('layouts.admin')
@section('title', 'Horários e reuniões')

@section('content')
    <x-admin.header title="Horários e reuniões" subtitle="Missas, reuniões de grupos, encontros de pastorais, catequese e crisma.">
        <x-admin.button :href="route('admin.schedules.create')">+ Novo horário</x-admin.button>
    </x-admin.header>

    <form method="GET" class="mb-5 grid gap-3 rounded-xl border border-slate-200 bg-white p-4 shadow-sm sm:grid-cols-3">
        @php $cls = 'mt-1 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm'; @endphp
        <label class="text-xs font-semibold text-slate-600">Comunidade
            <select name="community" class="{{ $cls }}"><option value="">Todas</option>
                @foreach ($communities as $c)<option value="{{ $c->id }}" @selected(($filters['community'] ?? null) == $c->id)>{{ $c->name }}</option>@endforeach
            </select></label>
        <label class="text-xs font-semibold text-slate-600">Tipo
            <select name="type" class="{{ $cls }}"><option value="">Todos</option>
                @foreach (config('portal.schedule_types') as $k => $v)<option value="{{ $k }}" @selected(($filters['type'] ?? null) === $k)>{{ $v }}</option>@endforeach
            </select></label>
        <div class="flex items-end gap-2"><x-admin.button>Filtrar</x-admin.button><x-admin.button :href="route('admin.schedules.index')" variant="light">Limpar</x-admin.button></div>
    </form>

    <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm">
        <table class="min-w-full text-left text-sm">
            <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                <tr><th class="px-4 py-3">Atividade</th><th class="px-4 py-3">Tipo</th><th class="px-4 py-3">Quando</th><th class="px-4 py-3">Comunidade</th><th class="px-4 py-3">Situação</th><th class="px-4 py-3 text-right">Ações</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($schedules as $schedule)
                    <tr class="align-top">
                        <td class="px-4 py-3"><p class="font-semibold">{{ $schedule->title }}</p><p class="text-xs text-slate-500">{{ $schedule->ministry?->name }} {{ $schedule->location ? '· '.$schedule->location : '' }}</p></td>
                        <td class="px-4 py-3">{{ $schedule->typeLabel() }}</td>
                        <td class="whitespace-nowrap px-4 py-3">{{ $schedule->dayLabel() }}<br><span class="text-slate-500">{{ $schedule->timeLabel() }}</span></td>
                        <td class="px-4 py-3">{{ $schedule->community?->name ?? 'Toda a paróquia' }}</td>
                        <td class="px-4 py-3"><x-admin.badge :tone="$schedule->active ? 'green' : 'slate'">{{ $schedule->active ? 'Ativo' : 'Inativo' }}</x-admin.badge></td>
                        <td class="whitespace-nowrap px-4 py-3 text-right">
                            @can('update', $schedule)
                                <a href="{{ route('admin.schedules.edit', $schedule) }}" class="mr-3 font-semibold text-marian underline decoration-gold underline-offset-4">Editar</a>
                            @endcan
                            @can('delete', $schedule)
                                <x-admin.delete :action="route('admin.schedules.destroy', $schedule)" />
                            @else
                                <span class="text-xs text-slate-400">Somente leitura</span>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-10 text-center text-slate-500">Nenhum horário cadastrado.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $schedules->links() }}</div>
@endsection
