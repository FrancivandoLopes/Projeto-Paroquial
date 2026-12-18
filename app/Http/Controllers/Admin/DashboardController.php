<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\Event;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $stats = [
            'published' => Post::visibleToAdmin($user)->visible()->count(),
            'drafts' => Post::visibleToAdmin($user)->where('status', 'rascunho')->count(),
            'scheduled' => Post::visibleToAdmin($user)->where('status', 'agendado')->where('publish_at', '>', now())->count(),
            'events' => Event::visibleToAdmin($user)->where('status', '!=', 'rascunho')->upcoming()->count(),
            'messages' => $user->isGeneralAdmin() ? ContactMessage::whereNull('read_at')->count() : null,
        ];

        return view('admin.dashboard', [
            'stats' => $stats,
            'recentPosts' => Post::visibleToAdmin($user)->with('communities')->latest('id')->take(5)->get(),
            'upcomingEvents' => Event::visibleToAdmin($user)->with('communities')->upcoming()->orderBy('starts_at')->take(5)->get(),
            'myCommunities' => $user->isGeneralAdmin() ? collect() : $user->communities()->orderBy('sort_order')->get(),
        ]);
    }
}
