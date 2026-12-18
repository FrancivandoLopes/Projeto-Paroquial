@extends('layouts.public')

@section('title', 'Comunidades')
@section('meta_description', 'Conheça as comunidades da '.setting('parish_name').'.')

@section('content')
    <x-page-header title="Comunidades" eyebrow="Nossa paróquia" subtitle="Cada comunidade tem sua história, seus horários e sua vida de fé. Escolha uma para conhecer." />

    <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($communities as $community)
                <a href="{{ route('communities.show', $community->slug) }}" class="group flex flex-col overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-200 transition hover:shadow-md">
                    <div class="aspect-video overflow-hidden bg-marian-50">
                        <img src="{{ $community->image_src }}" alt="" loading="lazy" decoding="async" class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
                    </div>
                    <div class="flex flex-1 flex-col p-5">
                        <h2 class="font-serif text-xl font-semibold text-marian">{{ $community->name }}</h2>
                        @if ($community->is_matriz)
                            <span class="mt-1 w-fit rounded-full bg-gold-100 px-2 py-0.5 text-xs font-bold uppercase tracking-wide text-gold-800">Matriz</span>
                        @endif
                        @if ($community->short_description)
                            <p class="mt-2 text-slate-600">{{ $community->short_description }}</p>
                        @endif
                        <span class="mt-auto pt-4 text-sm font-semibold text-marian underline decoration-gold decoration-2 underline-offset-4">Conhecer a comunidade →</span>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
@endsection
