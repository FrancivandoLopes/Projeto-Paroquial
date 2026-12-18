<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Community;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'comunidade' => ['nullable', 'integer'],
            'categoria' => ['nullable', 'string', 'max:30'],
            'q' => ['nullable', 'string', 'max:100'],
        ]);

        $posts = Post::visible()->with('communities')
            ->when($filters['comunidade'] ?? null, fn ($q, $id) => $q->forCommunity((int) $id))
            ->when($filters['categoria'] ?? null, fn ($q, $c) => $q->where('category', $c))
            ->when($filters['q'] ?? null, fn ($q, $term) => $q->where(
                fn ($w) => $w->where('title', 'like', "%{$term}%")->orWhere('excerpt', 'like', "%{$term}%")
            ))
            ->orderByDesc('publish_at')
            ->paginate(9)
            ->withQueryString();

        return view('site.posts.index', [
            'posts' => $posts,
            'filters' => $filters,
            'communities' => Community::active()->ordered()->get(['id', 'name']),
        ]);
    }

    public function show(string $slug): View
    {
        $post = Post::visible()->with(['communities', 'ministry'])->where('slug', $slug)->firstOrFail();

        return view('site.posts.show', [
            'post' => $post,
            'related' => Post::visible()->with('communities')->whereKeyNot($post->id)
                ->orderByDesc('publish_at')->take(3)->get(),
        ]);
    }
}
