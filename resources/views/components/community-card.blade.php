@props(['community'])
<a href="{{ route('communities.show', $community->slug) }}" class="group relative block overflow-hidden rounded-2xl bg-marian shadow-sm ring-1 ring-slate-200 transition hover:shadow-lg">
    <div class="aspect-[4/3] overflow-hidden">
        <img src="{{ $community->image_src }}" alt="" loading="lazy" decoding="async" class="h-full w-full object-cover opacity-90 transition duration-300 group-hover:scale-105 group-hover:opacity-100">
    </div>
    <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-marian-950 via-marian-950/80 to-transparent p-4 pt-12">
        <h3 class="font-serif text-lg font-semibold leading-snug text-white">{{ $community->name }}</h3>
        @if ($community->is_matriz)
            <span class="mt-1 inline-block rounded-full bg-gold px-2 py-0.5 text-xs font-bold uppercase tracking-wide text-marian-900">Matriz</span>
        @endif
    </div>
</a>
