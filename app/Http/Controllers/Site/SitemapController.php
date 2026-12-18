<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Community;
use App\Models\Event;
use App\Models\Gallery;
use App\Models\Ministry;
use App\Models\Post;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $urls = collect([
            route('home'), route('parish'), route('communities.index'), route('groups.index'),
            route('pastorals.index'), route('posts.index'), route('events.index'),
            route('schedules.index'), route('galleries.index'), route('contact'),
        ])->map(fn ($url) => ['loc' => $url, 'lastmod' => null]);

        $urls = $urls
            ->concat(Community::active()->get()->map(fn ($m) => ['loc' => route('communities.show', $m->slug), 'lastmod' => $m->updated_at]))
            ->concat(Ministry::active()->get()->map(fn ($m) => ['loc' => $m->publicUrl(), 'lastmod' => $m->updated_at]))
            ->concat(Post::visible()->get(['slug', 'updated_at'])->map(fn ($m) => ['loc' => route('posts.show', $m->slug), 'lastmod' => $m->updated_at]))
            ->concat(Event::visible()->get(['slug', 'updated_at'])->map(fn ($m) => ['loc' => route('events.show', $m->slug), 'lastmod' => $m->updated_at]))
            ->concat(Gallery::published()->get(['slug', 'updated_at'])->map(fn ($m) => ['loc' => route('galleries.show', $m->slug), 'lastmod' => $m->updated_at]));

        return response()
            ->view('site.sitemap', ['urls' => $urls])
            ->header('Content-Type', 'application/xml');
    }
}
