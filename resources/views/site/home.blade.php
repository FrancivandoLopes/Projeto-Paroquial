@extends('layouts.public')

@section('content')
    {{-- Banner principal --}}
    <section class="relative isolate overflow-hidden bg-marian text-white">
        @if (setting('hero_image'))
            <img src="{{ asset('storage/'.setting('hero_image')) }}" alt="" class="absolute inset-0 -z-10 h-full w-full object-cover opacity-40">
        @endif
        <div class="hero-cross absolute inset-0 -z-10 opacity-[0.06]" aria-hidden="true"></div>
        <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-24 lg:px-8">
            <p class="text-sm font-semibold uppercase tracking-[0.25em] text-gold">Paróquia</p>
            <h1 class="mt-3 max-w-3xl font-serif text-4xl font-semibold leading-tight sm:text-5xl">{{ setting('parish_name') }}</h1>
            <p class="mt-6 max-w-2xl text-lg text-marian-100">
                <strong class="block font-serif text-2xl font-semibold text-white">{{ setting('welcome_title') }}</strong>
                {{ setting('welcome_text') }}
            </p>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('schedules.index') }}" class="rounded-xl bg-gold px-6 py-3 font-bold text-marian-900 shadow transition hover:bg-gold-400">Horários das missas</a>
                <a href="{{ route('events.index') }}" class="rounded-xl border-2 border-white/70 px-6 py-3 font-bold text-white transition hover:bg-white hover:text-marian">Agenda de eventos</a>
            </div>
        </div>
        <div class="h-1.5 bg-gold"></div>
    </section>

    <div class="mx-auto max-w-7xl space-y-16 px-4 py-14 sm:px-6 lg:px-8">

        {{-- Acesso rápido às comunidades --}}
        <section aria-labelledby="h-comunidades">
            <x-section-heading title="Nossas comunidades" :href="route('communities.index')" />
            <h2 id="h-comunidades" class="sr-only">Comunidades</h2>
            <div class="grid grid-cols-2 gap-4 md:grid-cols-3 lg:grid-cols-6">
                @foreach ($communities as $community)
                    <x-community-card :community="$community" />
                @endforeach
            </div>
        </section>

        {{-- Avisos e comunicados --}}
        @if ($notices->isNotEmpty())
            <section>
                <x-section-heading title="Avisos e comunicados" :href="route('posts.index')" />
                <ul class="grid gap-4 md:grid-cols-2">
                    @foreach ($notices as $notice)
                        <li class="rounded-2xl border-l-4 {{ $notice->isUrgent() ? 'border-red-600 bg-red-50' : 'border-gold bg-white' }} p-5 shadow-sm ring-1 ring-slate-200">
                            <p class="text-xs font-bold uppercase tracking-wide {{ $notice->isUrgent() ? 'text-red-700' : 'text-gold-800' }}">{{ $notice->categoryLabel() }} · {{ $notice->publish_at->translatedFormat('d/m/Y') }}</p>
                            <h3 class="mt-1 font-serif text-lg font-semibold text-marian"><a class="hover:underline" href="{{ route('posts.show', $notice->slug) }}">{{ $notice->title }}</a></h3>
                            <p class="mt-1 line-clamp-2 text-slate-600">{{ $notice->summary(140) }}</p>
                        </li>
                    @endforeach
                </ul>
            </section>
        @endif

        {{-- Destaques --}}
        <section>
            <x-section-heading title="Notícias em destaque" :href="route('posts.index')" label="Todas as notícias" />
            @if ($featuredPosts->isEmpty())
                <p class="rounded-2xl bg-white p-8 text-center text-slate-500 ring-1 ring-slate-200">Ainda não há notícias publicadas.</p>
            @else
                <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($featuredPosts as $post)
                        <x-post-card :post="$post" />
                    @endforeach
                </div>
            @endif
        </section>

        {{-- Eventos e celebrações --}}
        <div class="grid gap-10 lg:grid-cols-2">
            <section>
                <x-section-heading title="Próximos eventos" :href="route('events.index')" label="Ver agenda" />
                @if ($events->isEmpty())
                    <p class="rounded-2xl bg-white p-8 text-center text-slate-500 ring-1 ring-slate-200">Nenhum evento programado no momento.</p>
                @else
                    <div class="space-y-4">
                        @foreach ($events as $event)
                            <x-event-card :event="$event" />
                        @endforeach
                    </div>
                @endif
            </section>

            <section>
                <x-section-heading title="Próximas celebrações" :href="route('schedules.index')" label="Todos os horários" />
                @if ($celebrations->isEmpty())
                    <p class="rounded-2xl bg-white p-8 text-center text-slate-500 ring-1 ring-slate-200">Os horários das celebrações serão divulgados em breve.</p>
                @else
                    <ul class="divide-y divide-slate-100 overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-200">
                        @foreach ($celebrations as $item)
                            @php($next = $item['next'])
                            <li class="flex items-center gap-4 p-4">
                                <div class="w-28 shrink-0 text-marian">
                                    <p class="font-serif text-lg font-semibold leading-tight">
                                        {{ $next->isToday() ? 'Hoje' : ($next->isTomorrow() ? 'Amanhã' : ucfirst($next->translatedFormat('l'))) }}
                                    </p>
                                    <p class="text-sm font-bold text-gold-700">{{ format_time($next) }}</p>
                                </div>
                                <div class="min-w-0">
                                    <p class="font-semibold text-slate-800">{{ $item['schedule']->title }}</p>
                                    <p class="text-sm text-slate-500">{{ $item['schedule']->community?->name ?? 'Toda a paróquia' }}@if ($item['schedule']->location) · {{ $item['schedule']->location }}@endif</p>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>
        </div>

        {{-- Pastorais e movimentos --}}
        @if ($pastorals->isNotEmpty())
            <section>
                <x-section-heading title="Pastorais e movimentos" :href="route('pastorals.index')" />
                <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-5">
                    @foreach ($pastorals as $ministry)
                        <a href="{{ $ministry->publicUrl() }}" class="group rounded-2xl bg-white p-5 text-center shadow-sm ring-1 ring-slate-200 transition hover:-translate-y-0.5 hover:shadow-md">
                            <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-marian font-serif text-2xl font-semibold text-gold">{{ mb_substr($ministry->name, 0, 1) }}</span>
                            <span class="mt-3 block font-serif text-lg font-semibold leading-snug text-marian group-hover:underline">{{ $ministry->name }}</span>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif

        {{-- Galeria --}}
        @if ($photos->isNotEmpty())
            <section>
                <x-section-heading title="Fotos recentes" :href="route('galleries.index')" label="Ver galeria" />
                <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
                    @foreach ($photos as $photo)
                        <a href="{{ route('galleries.show', $photo->gallery->slug) }}" class="group block aspect-square overflow-hidden rounded-xl bg-marian-50 ring-1 ring-slate-200">
                            <img src="{{ $photo->src }}" alt="Foto do álbum {{ $photo->gallery->title }}" loading="lazy" decoding="async" class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
                        </a>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
@endsection
