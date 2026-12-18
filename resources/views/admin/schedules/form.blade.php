@extends('layouts.admin')
@section('title', $schedule->exists ? 'Editar horário' : 'Novo horário')

@php
    $recurrence = old('recurrence', $schedule->special_date ? 'date' : 'weekly');
    $isGeneral = auth()->user()->isGeneralAdmin();
@endphp

@section('content')
    <x-admin.header :title="$schedule->exists ? 'Editar horário' : 'Novo horário'">
        <x-admin.button :href="route('admin.schedules.index')" variant="light">← Voltar</x-admin.button>
    </x-admin.header>

    <form method="POST" class="space-y-6" action="{{ $schedule->exists ? route('admin.schedules.update', $schedule) : route('admin.schedules.store') }}">
        @csrf
        @if ($schedule->exists) @method('PUT') @endif

        <div class="space-y-5 rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <x-admin.select name="type" label="Tipo de atividade" :options="config('portal.schedule_types')" :value="$schedule->type" required />
            <x-admin.input name="title" label="Título" :value="$schedule->title" required maxlength="160" help="Ex.: Missa dominical, Reunião do ECC, Encontro de catequese." />

            <x-admin.select name="community_id" label="Comunidade" :options="$communities->pluck('name', 'id')->all()" :value="$schedule->community_id"
                :placeholder="$isGeneral ? '— Toda a paróquia —' : null" :required="! $isGeneral" />
            <x-admin.select name="ministry_id" label="Grupo ou pastoral (opcional)" :options="$ministries->pluck('name', 'id')->all()" :value="$schedule->ministry_id" placeholder="— Nenhum —" />

            <x-admin.select name="recurrence" label="Repetição" :options="['weekly' => 'Toda semana', 'date' => 'Data específica (atividade especial)']" :value="$recurrence" required />
            <div id="weekly-box"><x-admin.select name="weekday" label="Dia da semana" :options="config('portal.weekdays')" :value="$schedule->weekday" /></div>
            <div id="date-box"><x-admin.input name="special_date" type="date" label="Data" :value="$schedule->special_date?->format('Y-m-d')" /></div>

            <div class="grid gap-5 sm:grid-cols-2">
                <x-admin.input name="start_time" type="time" label="Horário de início" :value="$schedule->start_time ? substr($schedule->start_time, 0, 5) : null" required />
                <x-admin.input name="end_time" type="time" label="Horário de término (opcional)" :value="$schedule->end_time ? substr($schedule->end_time, 0, 5) : null" />
            </div>
            <x-admin.input name="location" label="Local" :value="$schedule->location" maxlength="200" />
            <x-admin.input name="notes" label="Observações" :value="$schedule->notes" maxlength="255" />
            <x-admin.check name="active" label="Horário ativo (aparece no site)" :checked="$schedule->exists ? $schedule->active : true" />
        </div>

        <div class="flex gap-3">
            <x-admin.button class="px-6 py-3">Salvar</x-admin.button>
            <x-admin.button :href="route('admin.schedules.index')" variant="light" class="px-6 py-3">Cancelar</x-admin.button>
        </div>
    </form>
@endsection

@push('scripts')
<script>
    (function () {
        const rec = document.getElementById('recurrence');
        const weekly = document.getElementById('weekly-box');
        const date = document.getElementById('date-box');
        function sync() { weekly.style.display = rec.value === 'weekly' ? '' : 'none'; date.style.display = rec.value === 'date' ? '' : 'none'; }
        rec.addEventListener('change', sync); sync();
    })();
</script>
@endpush
