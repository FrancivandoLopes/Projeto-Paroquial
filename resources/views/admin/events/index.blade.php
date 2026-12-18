@extends('layouts.admin')
@section('title', 'Eventos')

@section('content')
    <x-admin.header title="Eventos" subtitle="Agenda paroquial e das comunidades.">
        <x-admin.button :href="route('admin.events.create')">+ Novo evento</x-admin.button>
    </x-admin.header>

    @include('admin.partials.filters', ['categories' => config('portal.event_categories'), 'route' => 'admin.events.index'])

    <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm">
        <table class="min-w-full text-left text-sm">
            <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                <tr><th class="px-4 py-3">Evento</th><th class="px-4 py-3">Data</th><th class="px-4 py-3">Categoria</th><th class="px-4 py-3">Comunidades</th><th class="px-4 py-3">Situação</th><th class="px-4 py-3 text-right">Ações</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($events as $event)
                    <tr class="align-top">
                        <td class="px-4 py-3"><p class="font-semibold">{{ $event->title }}</p><p class="text-xs text-slate-500">{{ $event->location }} · por {{ $event->author_name }}</p></td>
                        <td class="whitespace-nowrap px-4 py-3">{{ $event->starts_at->format('d/m/Y') }}<br><span class="text-slate-500">{{ format_time($event->starts_at) }}</span></td>
                        <td class="px-4 py-3">{{ $event->categoryLabel() }}</td>
                        <td class="px-4 py-3"><x-admin.badge :tone="$event->scope === 'paroquial' ? 'gold' : 'blue'">{{ $event->scopeLabel() }}</x-admin.badge><p class="mt-1 text-xs text-slate-500">{{ $event->communitiesLabel() }}</p></td>
                        <td class="px-4 py-3"><x-admin.status-badge :item="$event" /></td>
                        <td class="whitespace-nowrap px-4 py-3 text-right">
                            @can('update', $event)
                                <a href="{{ route('admin.events.edit', $event) }}" class="mr-3 font-semibold text-marian underline decoration-gold underline-offset-4">Editar</a>
                            @endcan
                            @can('delete', $event)
                                <x-admin.delete :action="route('admin.events.destroy', $event)" />
                            @else
                                <span class="text-xs text-slate-400">Somente leitura</span>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-10 text-center text-slate-500">Nenhum evento encontrado.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $events->links() }}</div>
@endsection
