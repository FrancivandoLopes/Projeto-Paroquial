@extends('layouts.public')

@section('title', $event->title)
@section('meta_description', $event->whenLabel().($event->location ? ' · '.$event->location : ''))
@if ($event->has_image)
    @section('og_image', $event->image_src)
@endif

@section('content')
    <article class="mx-auto max-w-4xl px-4 py-12 sm:px-6 lg:px-8">
        <a href="{{ route('events.index') }}" class="text-sm font-semibold text-marian underline decoration-gold decoration-2 underline-offset-4">← Agenda paroquial</a>

        <header class="mt-6">
            <span class="rounded-full bg-gold-100 px-3 py-1 text-xs font-bold uppercase tracking-wide text-gold-800">{{ $event->categoryLabel() }}</span>
            <h1 class="mt-3 font-serif text-3xl font-semibold leading-tight text-marian sm:text-4xl">{{ $event->title }}</h1>
        </header>

        @if ($event->has_image)
            <img src="{{ $event->image_src }}" alt="" class="mt-8 w-full rounded-2xl object-cover shadow-sm ring-1 ring-slate-200">
        @endif

        <dl class="mt-8 grid gap-4 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200 sm:grid-cols-2">
            <div><dt class="text-sm font-semibold text-gold-800">Quando</dt><dd class="text-lg capitalize text-slate-800">{{ $event->whenLabel() }}</dd></div>
            <div><dt class="text-sm font-semibold text-gold-800">Onde</dt><dd class="text-lg text-slate-800">{{ $event->location ?: 'A confirmar' }}</dd></div>
            <div>
                <dt class="text-sm font-semibold text-gold-800">Comunidade responsável</dt>
                <dd class="text-lg text-slate-800">
                    @forelse ($event->communities->sortBy('sort_order') as $c)
                        <a href="{{ route('communities.show', $c->slug) }}" class="underline decoration-gold decoration-2 underline-offset-4">{{ $c->name }}</a>@if (! $loop->last), @endif
                    @empty
                        Toda a paróquia
                    @endforelse
                </dd>
            </div>
            @if ($event->ministry)
                <div><dt class="text-sm font-semibold text-gold-800">Grupo / pastoral</dt><dd class="text-lg"><a href="{{ $event->ministry->publicUrl() }}" class="underline decoration-gold decoration-2 underline-offset-4">{{ $event->ministry->name }}</a></dd></div>
            @endif
        </dl>

        @if (filled($event->description))
            <div class="rich mt-8 text-lg">{{ rich($event->description) }}</div>
        @endif

        <p class="mt-6 text-sm text-slate-500">Publicado por {{ $event->author_name }}</p>

        @foreach ($galleries as $gallery)
            <section class="mt-10">
                <h2 class="mb-4 font-serif text-2xl font-semibold text-marian">Fotos do evento</h2>
                <a href="{{ route('galleries.show', $gallery->slug) }}" class="grid grid-cols-2 gap-3 sm:grid-cols-4">
                    @foreach ($gallery->images->take(4) as $img)
                        <img src="{{ $img->src }}" alt="" loading="lazy" class="aspect-square w-full rounded-xl object-cover ring-1 ring-slate-200">
                    @endforeach
                </a>
            </section>
        @endforeach
    </article>
@endsection
