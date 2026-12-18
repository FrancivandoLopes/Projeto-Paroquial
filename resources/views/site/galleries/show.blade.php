@extends('layouts.public')

@section('title', $gallery->title)
@section('meta_description', $gallery->description ?: 'Álbum de fotos: '.$gallery->title)
@section('og_image', $gallery->coverSrc())

@section('content')
    <x-page-header :title="$gallery->title" eyebrow="Galeria" :subtitle="$gallery->description">
        <p class="mt-3 text-marian-100">
            {{ $gallery->dateLabel() }}
            @if ($gallery->community) · {{ $gallery->community->name }} @endif
            @if ($gallery->ministry) · {{ $gallery->ministry->name }} @endif
        </p>
        <a href="{{ route('galleries.index') }}" class="mt-3 inline-block text-sm font-semibold text-gold underline underline-offset-4 hover:text-gold-200">← Voltar para a galeria</a>
    </x-page-header>

    <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        @if ($gallery->event)
            <p class="mb-6 text-slate-700">Evento: <a href="{{ route('events.show', $gallery->event->slug) }}" class="font-semibold text-marian underline decoration-gold decoration-2 underline-offset-4">{{ $gallery->event->title }}</a></p>
        @endif

        <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4">
            @foreach ($gallery->images as $image)
                <a href="{{ $image->src }}" data-lightbox data-alt="{{ $image->caption ?: $gallery->title }}" class="group block aspect-square overflow-hidden rounded-xl bg-marian-50 ring-1 ring-slate-200">
                    <img src="{{ $image->src }}" alt="{{ $image->caption ?: 'Foto de '.$gallery->title }}" loading="lazy" decoding="async" class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
                </a>
            @endforeach
        </div>
        <p class="mt-6 text-sm text-slate-500">Álbum publicado por {{ $gallery->author_name }}</p>
    </div>
@endsection
