@extends('layouts.public')

@section('title', $community->name)
@section('meta_description', $community->short_description ?: 'Comunidade '.$community->name.' — '.setting('parish_name'))
@if ($community->has_image)
    @section('og_image', $community->image_src)
@endif

@section('content')
    <x-page-header :title="$community->name" eyebrow="Comunidade" :subtitle="$community->short_description" />

    <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="grid gap-10 lg:grid-cols-3">

            {{-- Coluna principal --}}
            <div class="space-y-12 lg:col-span-2">
                @if ($community->has_image)
                    <img src="{{ $community->image_src }}" alt="Foto da comunidade {{ $community->name }}" class="w-full rounded-2xl object-cover shadow-sm ring-1 ring-slate-200">
                @endif

                <section>
                    <h2 class="mb-4 font-serif text-2xl font-semibold text-marian">Apresentação</h2>
                    @if (filled($community->description))
                        <div class="rich">{{ rich($community->description) }}</div>
                    @else
                        <p class="text-slate-500">Em breve teremos mais informações sobre esta comunidade.</p>
                    @endif
                </section>

                @if (filled($community->history))
                    <section>
                        <h2 class="mb-4 font-serif text-2xl font-semibold text-marian">Nossa história</h2>
                        <div class="rich">{{ rich($community->history) }}</div>
                    </section>
                @endif

                <section>
                    <x-section-heading title="Notícias e comunicados" :href="route('posts.index', ['comunidade' => $community->id])" />
                    @if ($posts->isEmpty())
                        <p class="text-slate-500">Nenhuma notícia publicada por enquanto.</p>
                    @else
                        <div class="grid gap-6 sm:grid-cols-2">
                            @foreach ($posts as $post)
                                <x-post-card :post="$post" />
                            @endforeach
                        </div>
                    @endif
                </section>

                @if ($galleries->isNotEmpty())
                    <section>
                        <x-section-heading title="Fotografias" :href="route('galleries.index', ['comunidade' => $community->id])" />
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

            {{-- Coluna lateral --}}
            <aside class="space-y-6">
                <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <h2 class="font-serif text-xl font-semibold text-marian">Celebrações e horários</h2>
                    @if ($schedules->isEmpty())
                        <p class="mt-3 text-slate-500">Horários ainda não informados.</p>
                    @else
                        @foreach (config('portal.schedule_types') as $type => $label)
                            @if ($schedules->has($type))
                                <h3 class="mt-4 text-sm font-bold uppercase tracking-wide text-gold-800">{{ $label }}</h3>
                                <ul class="mt-1 divide-y divide-slate-100">
                                    @foreach ($schedules[$type] as $s)
                                        <li class="py-2">
                                            <p class="font-semibold text-slate-800">{{ $s->dayLabel() }} · {{ $s->timeLabel() }}</p>
                                            <p class="text-sm text-slate-600">{{ $s->title }}@if ($s->location) · {{ $s->location }}@endif</p>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        @endforeach
                    @endif
                </div>

                <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <h2 class="font-serif text-xl font-semibold text-marian">Próximos eventos</h2>
                    @if ($events->isEmpty())
                        <p class="mt-3 text-slate-500">Nenhum evento programado.</p>
                    @else
                        <ul class="mt-3 space-y-3">
                            @foreach ($events as $event)
                                <li>
                                    <a href="{{ route('events.show', $event->slug) }}" class="font-semibold text-marian hover:underline">{{ $event->title }}</a>
                                    <p class="text-sm text-slate-600">{{ $event->starts_at->translatedFormat('d/m, l') }} · {{ format_time($event->starts_at) }}</p>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>

                @if ($groups->isNotEmpty() || $pastorals->isNotEmpty())
                    <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                        <h2 class="font-serif text-xl font-semibold text-marian">Grupos, pastorais e movimentos</h2>
                        <ul class="mt-3 space-y-1.5">
                            @foreach ($groups->concat($pastorals) as $ministry)
                                <li><a href="{{ $ministry->publicUrl() }}" class="text-marian underline decoration-gold decoration-2 underline-offset-4 hover:text-marian-600">{{ $ministry->name }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if ($community->address || $community->phone || $community->email)
                    <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                        <h2 class="font-serif text-xl font-semibold text-marian">Contato</h2>
                        <dl class="mt-3 space-y-2 text-slate-700">
                            @if ($community->address) <div><dt class="text-sm font-semibold text-gold-800">Endereço</dt><dd>{{ $community->address }}</dd></div> @endif
                            @if ($community->phone) <div><dt class="text-sm font-semibold text-gold-800">Telefone</dt><dd>{{ $community->phone }}</dd></div> @endif
                            @if ($community->email) <div><dt class="text-sm font-semibold text-gold-800">E-mail</dt><dd><a class="underline" href="mailto:{{ $community->email }}">{{ $community->email }}</a></dd></div> @endif
                        </dl>
                    </div>
                @endif
            </aside>
        </div>
    </div>
@endsection
