<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\HandlesPublication;
use App\Http\Controllers\Concerns\StoresImages;
use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PostController extends Controller
{
    use HandlesPublication, StoresImages;

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Post::class);

        $filters = $request->validate([
            'community' => ['nullable', 'integer'],
            'category' => ['nullable', 'string', 'max:30'],
            'scope' => ['nullable', 'string', 'max:15'],
            'status' => ['nullable', 'string', 'max:15'],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date'],
            'q' => ['nullable', 'string', 'max:100'],
        ]);

        $posts = Post::query()
            ->with('communities')
            ->visibleToAdmin($request->user())
            ->adminFilter($filters)
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.posts.index', [
            'posts' => $posts,
            'filters' => $filters,
            'communities' => $this->communityOptions($request->user()),
        ]);
    }

    public function create(Request $request): View
    {
        $this->authorize('create', Post::class);

        return view('admin.posts.form', [
            'post' => new Post(['status' => 'publicado', 'scope' => 'comunitaria']),
            'communities' => $this->communityOptions($request->user()),
            'ministries' => $this->ministryOptions(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Post::class);
        $user = $request->user();

        $data = $request->validate($this->rules($request));
        [$scope, $communityIds] = $this->audience($data, $user);

        $post = Post::create([
            'user_id' => $user->id,
            'author_name' => $user->name,
            'ministry_id' => $data['ministry_id'] ?? null,
            'title' => $data['title'],
            'slug' => $this->uniqueSlug(Post::class, $data['title']),
            'excerpt' => $data['excerpt'] ?? null,
            'body' => $data['body'],
            'image' => $this->storeImage($request, 'image', 'posts'),
            'category' => $data['category'],
            'scope' => $scope,
            'is_featured' => $user->isGeneralAdmin() && $request->boolean('is_featured'),
            ...$this->publicationAttributes($data, null),
        ]);

        $post->communities()->sync($communityIds);

        return redirect()->route('admin.posts.index')->with('status', 'Notícia salva com sucesso.');
    }

    public function edit(Request $request, Post $post): View
    {
        $this->authorize('update', $post);

        return view('admin.posts.form', [
            'post' => $post->load('communities'),
            'communities' => $this->communityOptions($request->user()),
            'ministries' => $this->ministryOptions(),
        ]);
    }

    public function update(Request $request, Post $post): RedirectResponse
    {
        $this->authorize('update', $post);
        $user = $request->user();

        $data = $request->validate($this->rules($request));
        [$scope, $communityIds] = $this->audience($data, $user);

        $post->update([
            'ministry_id' => $data['ministry_id'] ?? null,
            'title' => $data['title'],
            'excerpt' => $data['excerpt'] ?? null,
            'body' => $data['body'],
            'image' => $this->storeImage($request, 'image', 'posts', $post->image),
            'category' => $data['category'],
            'scope' => $scope,
            'is_featured' => $user->isGeneralAdmin() ? $request->boolean('is_featured') : $post->is_featured,
            ...$this->publicationAttributes($data, $post),
        ]);

        $post->communities()->sync($communityIds);

        return redirect()->route('admin.posts.index')->with('status', 'Notícia atualizada.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        $this->authorize('delete', $post);

        $this->deleteImage($post->image);
        $post->delete();

        return redirect()->route('admin.posts.index')->with('status', 'Notícia excluída.');
    }

    private function rules(Request $request): array
    {
        return [
            ...$this->publicationRules($request),
            'title' => ['required', 'string', 'max:160'],
            'excerpt' => ['nullable', 'string', 'max:300'],
            'body' => ['required', 'string', 'max:20000'],
            'category' => ['required', Rule::in(array_keys(config('portal.post_categories')))],
            'is_featured' => ['nullable', 'boolean'],
        ];
    }
}
