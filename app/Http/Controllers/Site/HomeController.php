<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Community;
use App\Models\Event;
use App\Models\GalleryImage;
use App\Models\Ministry;
use App\Models\Post;
use App\Models\Schedule;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $featuredPosts = Post::visible()->with('communities')
            ->orderByDesc('is_featured')->orderByDesc('publish_at')
            ->take(4)->get();

        $notices = Post::visible()->with('communities')
            ->whereIn('category', ['urgente', 'comunicado', 'aviso', 'convocacao'])
            ->whereNotIn('id', $featuredPosts->modelKeys())
            ->orderByDesc('publish_at')
            ->take(4)->get();

        return view('site.home', [
            'featuredPosts' => $featuredPosts,
            'notices' => $notices,
            'events' => Event::visible()->with('communities')->upcoming()->orderBy('starts_at')->take(4)->get(),
            'communities' => Community::active()->ordered()->get(),
            'pastorals' => Ministry::active()->ofType(Ministry::TYPE_PASTORAL)->ordered()->take(5)->get(),
            'celebrations' => $this->nextCelebrations(),
            'photos' => GalleryImage::with('gallery')
                ->whereHas('gallery', fn ($q) => $q->published())
                ->latest('id')->take(8)->get(),
        ]);
    }

    /** Próximas missas/celebrações, já calculadas a partir de agora. */
    private function nextCelebrations(): Collection
    {
        return Schedule::active()->where('type', 'missa')->with('community')->get()
            ->map(fn (Schedule $s) => ['schedule' => $s, 'next' => $s->nextOccurrence()])
            ->filter(fn (array $item) => $item['next'] !== null)
            ->sortBy(fn (array $item) => $item['next']->getTimestamp())
            ->take(6)
            ->values();
    }
}
