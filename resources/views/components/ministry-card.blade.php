@props(['ministry'])
<a href="{{ $ministry->publicUrl() }}" class="group flex flex-col overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-200 transition hover:shadow-md">
    <div class="aspect-video overflow-hidden bg-marian-50">
        <img src="{{ $ministry->image_src }}" alt="" loading="lazy" decoding="async" class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
    </div>
    <div class="flex flex-1 flex-col p-5">
        <h3 class="font-serif text-xl font-semibold leading-snug text-marian">{{ $ministry->name }}</h3>
        @if ($ministry->short_description)
            <p class="mt-2 line-clamp-3 text-slate-600">{{ $ministry->short_description }}</p>
        @endif
        @if ($ministry->relationLoaded('communities') && $ministry->communities->isNotEmpty())
            <p class="mt-auto pt-4 text-sm text-slate-500">Atua em: {{ $ministry->communities->sortBy('sort_order')->pluck('name')->join(', ') }}</p>
        @endif
    </div>
</a>
