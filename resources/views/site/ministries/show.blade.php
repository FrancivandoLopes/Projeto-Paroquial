@extends('layouts.public')

@php
    $isGroup = $type === 'grupo';
    $listRoute = $isGroup ? route('groups.index') : route('pastorals.index');
    $listLabel = $isGroup ? 'Grupos' : 'Pastorais e Movimentos';
@endphp

@section('title', $ministry->name)
@section('meta_description', $ministry->short_description ?: $ministry->name.' — '.setting('parish_name'))
@if ($ministry->has_image)
    @section('og_image', $ministry->image_src)
@endif

@section('content')
    <x-page-header :title="$ministry->name" :eyebrow="$listLabel" :subtitle="$ministry->short_description">
        <a href="{{ $listRoute }}" class="mt-4 inline-block text-sm font-semibold text-gold underline underline-offset-4 hover:text-gold-200">← Voltar para {{ $listLabel }}</a>
    </x-page-header>

    <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="grid gap-10 lg:grid-cols-3">
            <div class="space-y-10 lg:col-span-2">
                @if ($ministry->has_image)
                    <img src="{{ $ministry->image_src }}" alt="{{ $ministry->name }}" class="w-full rounded-2xl object-cover shadow-sm ring-1 ring-slate-200">
                @endif

                @if (filled($ministry->description))
                    <section>
                        <h2 class="mb-4 font-serif text-2xl font-semibold text-marian">Quem somos</h2>
                        <div class="rich">{{ rich($ministry->description) }}</div>
                    </section>
                @endif

                @if (filled($ministry->purpose))
                    <section>
                        <h2 class="mb-4 font-serif text-2xl font-semibold text-marian">{{ $isGroup ? 'Finalidade' : 'Objetivo e missão' }}</h2>
                        <div class="rich">{{ rich($ministry->purpose) }}</div>
                    </section>
                @endif

                @if (filled($ministry->how_to_join))
                    <section class="rounded-2xl border-l-4 border-gold bg-white p-6 shadow-sm ring-1 ring-slate-200">
                        <h2 class="mb-3 font-serif text-2xl font-semibold text-marian">Quer participar?</h2>
                        <div class="rich">{{ rich($ministry->how_to_join) }}</div>
                    </section>
                @endif

                @if (blank($ministry->description) && blank($ministry->purpose))
                    <p class="text-slate-500">Em breve teremos mais informações sobre este grupo.</p>
                @endif

                @if ($schedules->isNotEmpty())
                    <section>
                        <h2 class="mb-4 font-serif text-2xl font-semibold text-marian">Reuniões e encontros</h2>
                        <x-schedule-table :schedules="$schedules" :show-community="true" />
                    </section>
                @endif

                @if ($posts->isNotEmpty())
                    <section>
                        <h2 class="mb-4 font-serif text-2xl font-semibold text-marian">Notícias</h2>
                        <div class="grid gap-6 sm:grid-cols-2">
                            @foreach ($posts as $post)
                                <x-post-card :post="$post" />
                            @endforeach
                        </div>
                    </section>
                @endif

                @if ($galleries->isNotEmpty())
                    <section>
                        <h2 class="mb-4 font-serif text-2xl font-semibold text-marian">Fotografias das atividades</h2>
                        <div class="grid gap-4 sm:grid-cols-2">
                            @foreach ($galleries as $gallery)
                                <a href="{{ route('galleries.show', $gallery->slug) }}" class="group overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-200">
                                    <div class="aspect-video overflow-hidden">
                                        <img src="{{ $gallery->coverSrc() }}" alt="" loading="lazy" decoding="async" class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
                                    </div>
                                    <p class="p-4 font-serif font-semibold text-marian">{{ $gallery->title }}</p>
                                </a>
                            @endforeach
                        </div>
                    </section>
                @endif
            </div>

            <aside class="space-y-6">
                <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <h2 class="font-serif text-xl font-semibold text-marian">Onde atua</h2>
                    @if ($ministry->communities->isEmpty())
                        <p class="mt-3 text-slate-500">Informação em atualização.</p>
                    @else
                        <ul class="mt-3 space-y-1.5">
                            @foreach ($ministry->communities->sortBy('sort_order') as $community)
                                <li><a href="{{ route('communities.show', $community->slug) }}" class="text-marian underline decoration-gold decoration-2 underline-offset-4">{{ $community->name }}</a></li>
                            @endforeach
                        </ul>
                    @endif
                </div>

                @if ($ministry->show_contact && ($ministry->contact_name || $ministry->contact_phone || $ministry->contact_email))
                    <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                        <h2 class="font-serif text-xl font-semibold text-marian">Contato</h2>
                        <dl class="mt-3 space-y-2 text-slate-700">
                            @if ($ministry->contact_name) <div><dt class="text-sm font-semibold text-gold-800">Responsável</dt><dd>{{ $ministry->contact_name }}</dd></div> @endif
                            @if ($ministry->contact_phone) <div><dt class="text-sm font-semibold text-gold-800">Telefone</dt><dd>{{ $ministry->contact_phone }}</dd></div> @endif
                            @if ($ministry->contact_email) <div><dt class="text-sm font-semibold text-gold-800">E-mail</dt><dd><a class="underline" href="mailto:{{ $ministry->contact_email }}">{{ $ministry->contact_email }}</a></dd></div> @endif
                        </dl>
                    </div>
                @endif

                @if ($events->isNotEmpty())
                    <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                        <h2 class="font-serif text-xl font-semibold text-marian">Próximos eventos</h2>
                        <ul class="mt-3 space-y-3">
                            @foreach ($events as $event)
                                <li>
                                    <a href="{{ route('events.show', $event->slug) }}" class="font-semibold text-marian hover:underline">{{ $event->title }}</a>
                                    <p class="text-sm text-slate-600">{{ $event->starts_at->translatedFormat('d/m, l') }} · {{ format_time($event->starts_at) }}</p>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </aside>
        </div>
    </div>
@endsection
