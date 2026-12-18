@extends('layouts.public')

@section('title', 'Horários e reuniões')
@section('meta_description', 'Horários de missas, reuniões de grupos, encontros de pastorais, catequese e crisma.')

@section('content')
    <x-page-header title="Horários e reuniões" eyebrow="Consulta" subtitle="Missas e celebrações, reuniões dos grupos, encontros das pastorais, catequese, crisma e atividades especiais." />

    <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <form method="GET" action="{{ route('schedules.index') }}" class="mb-10 grid gap-3 rounded-2xl bg-white p-4 shadow-sm ring-1 ring-slate-200 sm:grid-cols-3">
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
                <label for="tipo" class="mb-1 block text-sm font-semibold text-marian">Tipo</label>
                <select id="tipo" name="tipo" class="w-full rounded-lg px-3 py-2.5 ring-1 ring-slate-300 focus:ring-2 focus:ring-gold">
                    <option value="">Todos</option>
                    @foreach (config('portal.schedule_types') as $key => $label)
                        <option value="{{ $key }}" @selected(($filters['tipo'] ?? '') === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end gap-2">
                <button class="rounded-xl bg-marian px-5 py-2.5 font-bold text-white hover:bg-marian-700">Filtrar</button>
                <a href="{{ route('schedules.index') }}" class="rounded-xl px-4 py-2.5 font-semibold text-marian underline">Limpar</a>
            </div>
        </form>

        @php($any = false)
        @foreach (config('portal.schedule_types') as $type => $label)
            @if ($groups->has($type))
                @php($any = true)
                <section class="mb-10">
                    <h2 class="mb-4 border-b-2 border-gold/60 pb-2 font-serif text-2xl font-semibold text-marian">{{ $label }}</h2>
                    <x-schedule-table :schedules="$groups[$type]" :show-community="true" />
                </section>
            @endif
        @endforeach

        @unless ($any)
            <p class="rounded-2xl bg-white p-10 text-center text-slate-500 ring-1 ring-slate-200">Nenhum horário cadastrado para esta consulta.</p>
        @endunless
    </div>
@endsection
