@extends('layouts.public')

@php
    $isGroup = $type === 'grupo';
    $heading = $isGroup ? 'Grupos' : 'Pastorais e Movimentos';
@endphp

@section('title', $heading)
@section('meta_description', ($isGroup ? 'Grupos' : 'Pastorais e movimentos').' que atuam nas comunidades da '.setting('parish_name').'.')

@section('content')
    <x-page-header :title="$heading" eyebrow="Vida paroquial"
        :subtitle="$isGroup ? 'Conheça os grupos que servem e animam as nossas comunidades.' : 'Conheça as pastorais e os movimentos e descubra como participar.'" />

    <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        @if ($ministries->isEmpty())
            <p class="rounded-2xl bg-white p-8 text-center text-slate-500 ring-1 ring-slate-200">Nenhum cadastro disponível no momento.</p>
        @else
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($ministries as $ministry)
                    <x-ministry-card :ministry="$ministry" />
                @endforeach
            </div>
        @endif
    </div>
@endsection
