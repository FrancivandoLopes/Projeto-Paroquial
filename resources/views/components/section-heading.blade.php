@props(['title', 'href' => null, 'label' => 'Ver todos'])
<div class="mb-6 flex items-end justify-between gap-4 border-b-2 border-gold/60 pb-3">
    <h2 class="font-serif text-2xl font-semibold text-marian sm:text-3xl">{{ $title }}</h2>
    @if ($href)
        <a href="{{ $href }}" class="shrink-0 text-sm font-semibold text-marian underline decoration-gold decoration-2 underline-offset-4 hover:text-marian-600">{{ $label }} →</a>
    @endif
</div>
