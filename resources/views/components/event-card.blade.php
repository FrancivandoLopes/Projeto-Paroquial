@props(['event'])
<article class="flex gap-4 rounded-2xl bg-white p-4 shadow-sm ring-1 ring-slate-200">
    <div class="flex h-16 w-16 shrink-0 flex-col items-center justify-center rounded-xl bg-marian text-white" aria-hidden="true">
        <span class="text-2xl font-bold leading-none">{{ $event->starts_at->format('d') }}</span>
        <span class="mt-1 text-xs font-semibold uppercase tracking-wider text-gold-300">{{ $event->starts_at->translatedFormat('M') }}</span>
    </div>
    <div class="min-w-0">
        <h3 class="font-serif text-lg font-semibold leading-snug text-marian">
            <a href="{{ route('events.show', $event->slug) }}" class="hover:underline">{{ $event->title }}</a>
        </h3>
        <p class="text-sm text-slate-700">
            {{ $event->starts_at->translatedFormat('l') }} · {{ format_time($event->starts_at) }}@if ($event->location) · {{ $event->location }}@endif
        </p>
        <p class="text-sm text-slate-500">{{ $event->communitiesLabel() }}</p>
    </div>
</article>
