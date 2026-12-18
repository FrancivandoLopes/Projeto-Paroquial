@php
    $parishName = setting('parish_name');
    $pageTitle = trim($__env->yieldContent('title'));
    $pageDescription = trim($__env->yieldContent('meta_description')) ?: setting('parish_tagline');
    $ogImage = trim($__env->yieldContent('og_image')) ?: (setting('hero_image') ? asset('storage/'.setting('hero_image')) : asset('images/icon-pnsa.png'));

    $nav = [
        ['Início', 'home', 'home'],
        ['A Paróquia', 'parish', 'parish'],
        ['Comunidades', 'communities.index', 'communities.*'],
        ['Grupos', 'groups.index', 'groups.*'],
        ['Pastorais e Movimentos', 'pastorals.index', 'pastorals.*'],
        ['Notícias', 'posts.index', 'posts.*'],
        ['Agenda', 'events.index', 'events.*'],
        ['Galeria', 'galleries.index', 'galleries.*'],
        ['Contato', 'contact', 'contact'],
    ];

    $jsonLd = [
        '@context' => 'https://schema.org',
        '@type' => 'Church',
        'name' => $parishName,
        'url' => url('/'),
        'logo' => asset('images/icon-pnsa.png'),
        'address' => setting('address'),
        'telephone' => setting('phone'),
        'email' => setting('email'),
    ];
@endphp
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $pageTitle ? $pageTitle.' · '.$parishName : $parishName }}</title>
    <meta name="description" content="{{ $pageDescription }}">
    <meta name="theme-color" content="#062173">
    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/icon-pnsa.png') }}">

    <meta property="og:type" content="website">
    <meta property="og:locale" content="pt_BR">
    <meta property="og:site_name" content="{{ $parishName }}">
    <meta property="og:title" content="{{ $pageTitle ?: $parishName }}">
    <meta property="og:description" content="{{ $pageDescription }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ $ogImage }}">
    <meta name="twitter:card" content="summary_large_image">

    <script type="application/ld+json">{!! json_encode(array_filter($jsonLd), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>

    @include('layouts.partials.assets')
    @stack('head')
</head>
<body class="bg-cream font-sans text-slate-800 antialiased">
    <a href="#conteudo" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:rounded-lg focus:bg-gold focus:px-4 focus:py-2 focus:font-semibold focus:text-marian-900">Ir para o conteúdo</a>

    {{-- Comunicado urgente --}}
    @if ($urgentPost)
        <div class="bg-red-700 text-white" role="alert">
            <div class="mx-auto flex max-w-7xl flex-wrap items-center gap-x-3 gap-y-1 px-4 py-2 text-sm sm:px-6 lg:px-8">
                <span class="font-bold uppercase tracking-wide">Comunicado urgente</span>
                <a href="{{ route('posts.show', $urgentPost->slug) }}" class="underline underline-offset-2 hover:text-gold-200">{{ $urgentPost->title }}</a>
            </div>
        </div>
    @endif

    {{-- Barra superior --}}
    <div class="bg-marian-950 text-sm text-marian-100">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-2 sm:px-6 lg:px-8">
            <a href="{{ route('schedules.index') }}" class="font-semibold text-gold hover:text-gold-200">Horários de missas e reuniões</a>
            <a href="{{ route('admin.login') }}" class="rounded-full border border-gold/60 px-3 py-1 font-semibold text-gold transition hover:bg-gold hover:text-marian-900">Área administrativa</a>
        </div>
    </div>

    {{-- Cabeçalho --}}
    <header class="sticky top-0 z-40 border-b border-slate-200 bg-white/95 backdrop-blur">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-3 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" class="flex items-center gap-3" aria-label="{{ $parishName }} — página inicial">
                <img src="{{ asset('images/icon-pnsa.png') }}" alt="" class="h-12 w-12">
                <span class="font-serif text-lg font-semibold leading-tight text-marian sm:text-xl">{{ $parishName }}</span>
            </a>

            <nav class="hidden xl:block" aria-label="Menu principal">
                <ul class="flex items-center gap-1">
                    @foreach ($nav as [$label, $route, $pattern])
                        <li>
                            <a href="{{ route($route) }}"
                               @if (request()->routeIs($pattern)) aria-current="page" @endif
                               class="rounded-lg px-3 py-2 text-[15px] font-semibold transition {{ request()->routeIs($pattern) ? 'bg-marian text-white' : 'text-marian hover:bg-gold-100' }}">{{ $label }}</a>
                        </li>
                    @endforeach
                </ul>
            </nav>

            <button id="menu-toggle" type="button" class="rounded-lg border border-marian/30 p-2 text-marian xl:hidden" aria-controls="mobile-menu" aria-expanded="false" aria-label="Abrir menu">
                <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/></svg>
            </button>
        </div>

        <nav id="mobile-menu" class="hidden border-t border-slate-200 bg-white xl:hidden" aria-label="Menu principal (celular)">
            <ul class="mx-auto max-w-7xl px-4 py-2 sm:px-6">
                @foreach ($nav as [$label, $route, $pattern])
                    <li>
                        <a href="{{ route($route) }}" class="block rounded-lg px-3 py-3 text-lg font-semibold {{ request()->routeIs($pattern) ? 'bg-marian text-white' : 'text-marian hover:bg-gold-100' }}">{{ $label }}</a>
                    </li>
                @endforeach
                <li><a href="{{ route('schedules.index') }}" class="block rounded-lg px-3 py-3 text-lg font-semibold text-marian hover:bg-gold-100">Horários</a></li>
            </ul>
        </nav>
    </header>

    <main id="conteudo">
        @yield('content')
    </main>

    {{-- Rodapé --}}
    <footer class="mt-16 bg-marian-900 text-marian-100">
        <div class="h-1 bg-gold"></div>
        <div class="mx-auto grid max-w-7xl gap-10 px-4 py-12 sm:px-6 md:grid-cols-3 lg:px-8">
            <div>
                <div class="flex items-center gap-3">
                    <img src="{{ asset('images/icon-pnsa.png') }}" alt="" class="h-12 w-12">
                    <p class="font-serif text-lg font-semibold text-white">{{ $parishName }}</p>
                </div>
                <address class="mt-4 space-y-1 text-sm not-italic">
                    @if (setting('address')) <p>{{ setting('address') }}</p> @endif
                    @if (setting('phone')) <p>Telefone: {{ setting('phone') }}</p> @endif
                    @if (setting('email')) <p><a class="underline hover:text-gold-200" href="mailto:{{ setting('email') }}">{{ setting('email') }}</a></p> @endif
                    @if (setting('whatsapp')) <p><a class="underline hover:text-gold-200" href="https://wa.me/55{{ preg_replace('/\D/', '', setting('whatsapp')) }}" rel="noopener" target="_blank">WhatsApp</a></p> @endif
                </address>
                <p class="mt-4 flex gap-4 text-sm font-semibold">
                    @foreach (['facebook' => 'Facebook', 'instagram' => 'Instagram', 'youtube' => 'YouTube'] as $key => $label)
                        @if (setting($key)) <a class="text-gold hover:text-gold-200" href="{{ setting($key) }}" rel="noopener" target="_blank">{{ $label }}</a> @endif
                    @endforeach
                </p>
            </div>

            <div>
                <h2 class="font-serif text-lg font-semibold text-gold">Nossas comunidades</h2>
                <ul class="mt-3 space-y-2 text-sm">
                    @foreach ($navCommunities as $c)
                        <li><a class="hover:text-gold-200" href="{{ route('communities.show', $c->slug) }}">{{ $c->name }}</a></li>
                    @endforeach
                </ul>
            </div>

            <div>
                <h2 class="font-serif text-lg font-semibold text-gold">Acesso rápido</h2>
                <ul class="mt-3 space-y-2 text-sm">
                    <li><a class="hover:text-gold-200" href="{{ route('schedules.index') }}">Horários de missas e reuniões</a></li>
                    <li><a class="hover:text-gold-200" href="{{ route('events.index') }}">Agenda paroquial</a></li>
                    <li><a class="hover:text-gold-200" href="{{ route('posts.index') }}">Notícias e avisos</a></li>
                    <li><a class="hover:text-gold-200" href="{{ route('galleries.index') }}">Galeria de fotos</a></li>
                    <li><a class="hover:text-gold-200" href="{{ route('contact') }}">Fale conosco</a></li>
                </ul>
                @if (setting('office_hours'))
                    <p class="mt-4 text-sm"><span class="font-semibold text-gold">Secretaria:</span> {{ setting('office_hours') }}</p>
                @endif
            </div>
        </div>
        <div class="border-t border-white/10 py-4 text-center text-xs text-marian-200">
            © {{ date('Y') }} {{ $parishName }} ·
            <a href="{{ route('admin.login') }}" class="underline hover:text-gold-200">Área administrativa</a>
        </div>
    </footer>

    <script src="{{ asset('js/portal.js') }}" defer></script>
</body>
</html>
