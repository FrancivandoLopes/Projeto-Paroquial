@props(['post'])
<article class="group flex flex-col overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-200 transition hover:shadow-md">
    <a href="{{ route('posts.show', $post->slug) }}" class="block aspect-video overflow-hidden bg-marian-50" tabindex="-1" aria-hidden="true">
        <img src="{{ $post->image_src }}" alt="" loading="lazy" decoding="async" class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
    </a>
    <div class="flex flex-1 flex-col p-5">
        <div class="mb-2 flex flex-wrap items-center gap-2 text-xs">
            <span class="rounded-full px-2.5 py-1 font-bold uppercase tracking-wide {{ $post->isUrgent() ? 'bg-red-100 text-red-800' : 'bg-gold-100 text-gold-800' }}">{{ $post->categoryLabel() }}</span>
            <time datetime="{{ $post->publish_at->toDateString() }}" class="text-slate-500">{{ $post->publish_at->translatedFormat('d \d\e F \d\e Y') }}</time>
        </div>
        <h3 class="font-serif text-xl font-semibold leading-snug text-marian">
            <a href="{{ route('posts.show', $post->slug) }}" class="hover:underline">{{ $post->title }}</a>
        </h3>
        <p class="mt-2 line-clamp-3 text-slate-600">{{ $post->summary() }}</p>
        <p class="mt-auto pt-4 text-sm text-slate-500">{{ $post->communitiesLabel() }}</p>
    </div>
</article>
