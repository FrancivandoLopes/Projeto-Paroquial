<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Community;
use App\Models\Event;
use App\Models\Ministry;
use App\Models\Post;
use Illuminate\View\View;

class CommunityController extends Controller
{
    public function index(): View
    {
        return view('site.communities.index', [
            'communities' => Community::active()->ordered()->get(),
        ]);
    }

    public function show(Community $community): View
    {
        abort_unless($community->active, 404);

        $ministries = $community->ministries()->active()->ordered()->get();

        return view('site.communities.show', [
            'community' => $community,
            'groups' => $ministries->where('type', Ministry::TYPE_GROUP),
            'pastorals' => $ministries->where('type', Ministry::TYPE_PASTORAL),
            'posts' => Post::visible()->forCommunity($community->id)->with('communities')
                ->orderByDesc('publish_at')->take(6)->get(),
            'events' => Event::visible()->forCommunity($community->id)->with('communities')
                ->upcoming()->orderBy('starts_at')->take(6)->get(),
            'schedules' => $community->schedules()->active()->with('ministry')->ordered()->get()->groupBy('type'),
            'galleries' => $community->galleries()->published()->with('images')->latest('id')->take(4)->get(),
        ]);
    }
}
