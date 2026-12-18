@props(['title', 'subtitle' => null])
<div class="mb-6 flex flex-wrap items-start justify-between gap-4">
    <div>
        <h1 class="font-serif text-3xl font-semibold text-marian">{{ $title }}</h1>
        @if ($subtitle)<p class="mt-1 text-slate-600">{{ $subtitle }}</p>@endif
    </div>
    <div class="flex flex-wrap items-center gap-2">{{ $slot }}</div>
</div>
