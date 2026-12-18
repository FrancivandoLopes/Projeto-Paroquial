@extends('layouts.admin')
@section('title', 'Painel')

@section('content')
    <x-admin.header :title="'Paz e bem, '.str(auth()->user()->name)->before(' ').'!'" :subtitle="auth()->user()->isGeneralAdmin() ? 'Visão geral de toda a paróquia.' : 'Gerencie as informações da sua comunidade.'">
        <x-admin.button :href="route('admin.posts.create')">+ Nova notícia</x-admin.button>
        <x-admin.button :href="route('admin.events.create')" variant="gold">+ Novo evento</x-admin.button>
    </x-admin.header>

    @if ($myCommunities->isNotEmpty())
        <p class="mb-6 rounded-lg bg-marian-50 px-4 py-3 text-marian-800">
            Você administra: <strong>{{ $myCommunities->pluck('name')->join(', ') }}</strong>
        </p>
    @endif

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ([
            ['Notícias publicadas', $stats['published'], 'admin.posts.index', 'text-marian'],
            ['Rascunhos', $stats['drafts'], 'admin.posts.index', 'text-slate-600'],
            ['Publicações agendadas', $stats['scheduled'], 'admin.posts.index', 'text-amber-700'],
            ['Próximos eventos', $stats['events'], 'admin.events.index', 'text-gold-700'],
        ] as [$label, $count, $route, $color])
            <a href="{{ route($route) }}" class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm transition hover:shadow-md">
                <p class="text-sm font-semibold text-slate-500">{{ $label }}</p>
                <p class="mt-1 font-serif text-4xl font-semibold {{ $color }}">{{ $count }}</p>
            </a>
        @endforeach
    </div>

    @if ($stats['messages'] !== null && $stats['messages'] > 0)
        <a href="{{ route('admin.messages.index') }}" class="mt-4 block rounded-lg border border-gold bg-gold-50 px-4 py-3 font-semibold text-gold-900">
            ✉ Você tem {{ $stats['messages'] }} mensagem(ns) nova(s) do formulário de contato.
        </a>
    @endif

    <div class="mt-8 grid gap-6 lg:grid-cols-2">
        <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <h2 class="font-serif text-xl font-semibold text-marian">Últimas notícias</h2>
            <ul class="mt-3 divide-y divide-slate-100">
                @forelse ($recentPosts as $post)
                    <li class="flex items-center justify-between gap-3 py-3">
                        <div class="min-w-0">
                            <p class="truncate font-semibold">{{ $post->title }}</p>
                            <p class="truncate text-sm text-slate-500">{{ $post->communitiesLabel() }}</p>
                        </div>
                        <x-admin.status-badge :item="$post" />
                    </li>
                @empty
                    <li class="py-4 text-slate-500">Nenhuma notícia ainda.</li>
                @endforelse
            </ul>
        </section>

        <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <h2 class="font-serif text-xl font-semibold text-marian">Próximos eventos</h2>
            <ul class="mt-3 divide-y divide-slate-100">
                @forelse ($upcomingEvents as $event)
                    <li class="flex items-center justify-between gap-3 py-3">
                        <div class="min-w-0">
                            <p class="truncate font-semibold">{{ $event->title }}</p>
                            <p class="truncate text-sm text-slate-500">{{ $event->starts_at->translatedFormat('d/m/Y') }} às {{ format_time($event->starts_at) }} · {{ $event->communitiesLabel() }}</p>
                        </div>
                        <x-admin.status-badge :item="$event" />
                    </li>
                @empty
                    <li class="py-4 text-slate-500">Nenhum evento programado.</li>
                @endforelse
            </ul>
        </section>
    </div>
@endsection
