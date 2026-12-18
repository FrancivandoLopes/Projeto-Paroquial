@props(['title', 'subtitle' => null, 'eyebrow' => null])
<section class="relative overflow-hidden bg-marian text-white">
    <div class="hero-cross absolute inset-0 opacity-[0.07]" aria-hidden="true"></div>
    <div class="relative mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        @if ($eyebrow)
            <p class="text-sm font-semibold uppercase tracking-widest text-gold">{{ $eyebrow }}</p>
        @endif
        <h1 class="mt-1 font-serif text-3xl font-semibold sm:text-4xl">{{ $title }}</h1>
        @if ($subtitle)
            <p class="mt-3 max-w-3xl text-lg text-marian-100">{{ $subtitle }}</p>
        @endif
        {{ $slot }}
    </div>
    <div class="h-1 bg-gold"></div>
</section>
