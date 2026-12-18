@extends('layouts.public')

@section('title', $post->title)
@section('meta_description', $post->summary(155))
@if ($post->has_image)
    @section('og_image', $post->image_src)
@endif

@section('content')
    <article class="mx-auto max-w-4xl px-4 py-12 sm:px-6 lg:px-8">
        <a href="{{ route('posts.index') }}" class="text-sm font-semibold text-marian underline decoration-gold decoration-2 underline-offset-4">← Todas as notícias</a>

        <header class="mt-6">
            <span class="rounded-full px-3 py-1 text-xs font-bold uppercase tracking-wide {{ $post->isUrgent() ? 'bg-red-100 text-red-800' : 'bg-gold-100 text-gold-800' }}">{{ $post->categoryLabel() }}</span>
            <h1 class="mt-3 font-serif text-3xl font-semibold leading-tight text-marian sm:text-4xl">{{ $post->title }}</h1>
            <p class="mt-3 text-slate-600">
                Publicado em <time datetime="{{ $post->publish_at->toDateString() }}">{{ $post->publish_at->translatedFormat('d \d\e F \d\e Y') }}</time>
                · por <strong>{{ $post->author_name }}</strong>
            </p>
            <p class="mt-1 text-slate-600">
                {{ $post->scope === 'paroquial' ? 'Comunicado paroquial' : 'Comunidade' }}:
                @forelse ($post->communities->sortBy('sort_order') as $c)
                    <a href="{{ route('communities.show', $c->slug) }}" class="font-semibold text-marian underline decoration-gold decoration-2 underline-offset-4">{{ $c->name }}</a>@if (! $loop->last), @endif
                @empty
                    <strong>toda a paróquia</strong>
                @endforelse
            </p>
        </header>

        @if ($post->has_image)
            <img src="{{ $post->image_src }}" alt="" class="mt-8 w-full rounded-2xl object-cover shadow-sm ring-1 ring-slate-200">
        @endif

        <div class="rich mt-8 text-lg">{{ rich($post->body) }}</div>

        @if ($post->ministry)
            <p class="mt-8 text-slate-600">Relacionado a: <a href="{{ $post->ministry->publicUrl() }}" class="font-semibold text-marian underline decoration-gold decoration-2 underline-offset-4">{{ $post->ministry->name }}</a></p>
        @endif

        <div class="no-print mt-8 border-t border-slate-200 pt-6">
            <a href="https://wa.me/?text={{ urlencode($post->title.' — '.url()->current()) }}" target="_blank" rel="noopener" class="inline-block rounded-xl bg-gold px-5 py-2.5 font-bold text-marian-900 hover:bg-gold-400">Compartilhar no WhatsApp</a>
        </div>
    </article>

    @if ($related->isNotEmpty())
        <section class="mx-auto max-w-7xl px-4 pb-8 sm:px-6 lg:px-8">
            <x-section-heading title="Outras notícias" :href="route('posts.index')" />
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($related as $item)
                    <x-post-card :post="$item" />
                @endforeach
            </div>
        </section>
    @endif
@endsection
