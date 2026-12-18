<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Ministry;
use App\Models\Post;
use Illuminate\View\View;

/**
 * Atende duas seções do portal: Grupos (type=grupo) e Pastorais e Movimentos (type=pastoral).
 * O tipo vem dos defaults da rota.
 */
class MinistryController extends Controller
{
    public function index(string $type): View
    {
        $this->guardType($type);

        return view('site.ministries.index', [
            'type' => $type,
            'ministries' => Ministry::active()->ofType($type)->with('communities')->ordered()->get(),
        ]);
    }

    public function show(string $slug, string $type): View
    {
        $this->guardType($type);

        $ministry = Ministry::active()->ofType($type)->where('slug', $slug)->with('communities')->firstOrFail();

        return view('site.ministries.show', [
            'type' => $type,
            'ministry' => $ministry,
            'schedules' => $ministry->schedules()->active()->with('community')->ordered()->get(),
            'posts' => Post::visible()->where('ministry_id', $ministry->id)->with('communities')
                ->orderByDesc('publish_at')->take(6)->get(),
            'events' => Event::visible()->where('ministry_id', $ministry->id)->with('communities')
                ->upcoming()->orderBy('starts_at')->take(6)->get(),
            'galleries' => $ministry->galleries()->published()->with('images')->latest('id')->take(4)->get(),
        ]);
    }

    private function guardType(string $type): void
    {
        abort_unless(in_array($type, [Ministry::TYPE_GROUP, Ministry::TYPE_PASTORAL], true), 404);
    }
}
