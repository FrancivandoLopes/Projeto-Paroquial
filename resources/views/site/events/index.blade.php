@extends('layouts.public')

@section('title', 'Agenda paroquial')
@section('meta_description', 'Agenda de eventos da '.setting('parish_name').' e das comunidades.')

@php
    $keep = array_filter([
        'comunidade' => $filters['comunidade'] ?? null,
        'categoria' => $filters['categoria'] ?? null,
    ]);
    $tab = fn (bool $active) => 'rounded-lg px-4 py-2 font-semibold '.($active ? 'bg-marian text-white' : 'bg-white text-marian ring-1 ring-slate-300 hover:bg-gold-100');
@endphp

@section('content')
    <x-page-header title="Agenda paroquial" eyebrow="Eventos" subtitle="Celebrações, festas, formações, encontros e ações das nossas comunidades." />

    <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">

        {{-- Filtros e alternância de visualização --}}
        <div class="mb-8 flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
            <div class="flex gap-2" role="group" aria-label="Forma de visualização">
                <a href="{{ route('events.index', $keep + ['visao' => 'calendario']) }}" class="{{ $tab($mode === 'calendario') }}" @if ($mode === 'calendario') aria-current="true" @endif>Calendário</a>
                <a href="{{ route('events.index', $keep + ['visao' => 'lista']) }}" class="{{ $tab($mode === 'lista') }}" @if ($mode === 'lista') aria-current="true" @endif>Lista</a>
            </div>

            <form method="GET" action="{{ route('events.index') }}" class="flex flex-col gap-3 sm:flex-row sm:items-end">
                <input type="hidden" name="visao" value="{{ $mode }}">
                @if ($mode === 'calendario' && isset($month)) <input type="hidden" name="mes" value="{{ $month->format('Y-m') }}"> @endif
                <div>
                    <label for="comunidade" class="mb-1 block text-sm font-semibold text-marian">Comunidade</label>
                    <select id="comunidade" name="comunidade" class="w-full rounded-lg px-3 py-2.5 ring-1 ring-slate-300 focus:ring-2 focus:ring-gold">
                        <option value="">Todas</option>
                        @foreach ($communities as $c)
                            <option value="{{ $c->id }}" @selected(($filters['comunidade'] ?? '') == $c->id)>{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="categoria" class="mb-1 block text-sm font-semibold text-marian">Categoria</label>
                    <select id="categoria" name="categoria" class="w-full rounded-lg px-3 py-2.5 ring-1 ring-slate-300 focus:ring-2 focus:ring-gold">
                        <option value="">Todas</option>
                        @foreach (config('portal.event_categories') as $key => $label)
                            <option value="{{ $key }}" @selected(($filters['categoria'] ?? '') === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <button class="rounded-xl bg-marian px-5 py-2.5 font-bold text-white hover:bg-marian-700">Filtrar</button>
            </form>
        </div>

        @if ($mode === 'lista')
            @if ($events->isEmpty())
                <p class="rounded-2xl bg-white p-10 text-center text-slate-500 ring-1 ring-slate-200">Nenhum evento programado.</p>
            @else
                <div class="space-y-6">
                    @foreach ($events as $event)
                        <article class="grid overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-200 sm:grid-cols-[14rem_1fr]">
                            <a href="{{ route('events.show', $event->slug) }}" class="block aspect-video sm:aspect-auto" tabindex="-1" aria-hidden="true">
                                <img src="{{ $event->image_src }}" alt="" loading="lazy" decoding="async" class="h-full w-full object-cover">
                            </a>
                            <div class="p-5">
                                <p class="text-xs font-bold uppercase tracking-wide text-gold-800">{{ $event->categoryLabel() }}</p>
                                <h2 class="mt-1 font-serif text-xl font-semibold text-marian"><a class="hover:underline" href="{{ route('events.show', $event->slug) }}">{{ $event->title }}</a></h2>
                                <p class="mt-1 font-semibold text-slate-800">{{ $event->whenLabel() }}</p>
                                <p class="text-slate-600">@if ($event->location) {{ $event->location }} · @endif{{ $event->communitiesLabel() }}</p>
                                @if ($event->description) <p class="mt-2 line-clamp-2 text-slate-600">{{ \Illuminate\Support\Str::limit(strip_tags(rich($event->description)->toHtml()), 150) }}</p> @endif
                            </div>
                        </article>
                    @endforeach
                </div>
                <div class="mt-10">{{ $events->links() }}</div>
            @endif
        @else
            {{-- Calendário mensal --}}
            <div class="mb-4 flex items-center justify-between">
                <a href="{{ route('events.index', $keep + ['visao' => 'calendario', 'mes' => $prevMonth]) }}" class="rounded-lg bg-white px-4 py-2 font-semibold text-marian ring-1 ring-slate-300 hover:bg-gold-100" aria-label="Mês anterior">← Anterior</a>
                <h2 class="font-serif text-2xl font-semibold capitalize text-marian">{{ $month->translatedFormat('F \d\e Y') }}</h2>
                <a href="{{ route('events.index', $keep + ['visao' => 'calendario', 'mes' => $nextMonth]) }}" class="rounded-lg bg-white px-4 py-2 font-semibold text-marian ring-1 ring-slate-300 hover:bg-gold-100" aria-label="Próximo mês">Próximo →</a>
            </div>

            {{-- Grade (telas médias e grandes) --}}
            <div class="hidden overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-200 md:block">
                <div class="grid grid-cols-7 bg-marian text-center text-sm font-semibold text-white">
                    @foreach (['Dom', 'Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sáb'] as $d)
                        <div class="py-2">{{ $d }}</div>
                    @endforeach
                </div>
                @foreach ($weeks as $week)
                    <div class="grid grid-cols-7 border-t border-slate-200">
                        @foreach ($week as $cell)
                            <div class="min-h-28 border-l border-slate-100 p-1.5 first:border-l-0 {{ $cell['inMonth'] ? '' : 'bg-slate-50 text-slate-400' }}">
                                <p class="mb-1 text-right text-sm font-semibold {{ $cell['date']->isToday() ? 'text-marian' : '' }}">
                                    <span class="{{ $cell['date']->isToday() ? 'inline-block rounded-full bg-gold px-2 text-marian-900' : '' }}">{{ $cell['date']->day }}</span>
                                </p>
                                @foreach ($cell['events'] as $event)
                                    <a href="{{ route('events.show', $event->slug) }}" class="mb-1 block truncate rounded bg-marian-50 px-1.5 py-1 text-xs font-semibold text-marian hover:bg-gold-100" title="{{ $event->title }}">
                                        {{ format_time($event->starts_at) }} {{ $event->title }}
                                    </a>
                                @endforeach
                            </div>
                        @endforeach
                    </div>
                @endforeach
            </div>

            {{-- Lista do mês (celular, e referência em qualquer tela) --}}
            <div class="mt-8">
                <h3 class="mb-4 font-serif text-xl font-semibold text-marian md:sr-only">Eventos do mês</h3>
                @if ($monthEvents->isEmpty())
                    <p class="rounded-2xl bg-white p-8 text-center text-slate-500 ring-1 ring-slate-200 md:hidden">Nenhum evento neste mês.</p>
                @else
                    <div class="space-y-4 md:hidden">
                        @foreach ($monthEvents as $event)
                            <x-event-card :event="$event" />
                        @endforeach
                    </div>
                @endif
            </div>
        @endif
    </div>
@endsection
