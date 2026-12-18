<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\HandlesPublication;
use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Gallery;
use App\Models\GalleryImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class GalleryController extends Controller
{
    use HandlesPublication;

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Gallery::class);
        $user = $request->user();

        $filters = $request->validate(['community' => ['nullable', 'integer']]);

        $galleries = Gallery::query()
            ->with(['community', 'images'])
            ->withCount('images')
            ->when(! $user->isGeneralAdmin(), fn ($q) => $q->whereIn('community_id', $user->communityIds()))
            ->when($filters['community'] ?? null, fn ($q, $id) => $q->where('community_id', $id))
            ->latest('id')
            ->paginate(12)
            ->withQueryString();

        return view('admin.galleries.index', [
            'galleries' => $galleries,
            'filters' => $filters,
            'communities' => $this->communityOptions($user),
        ]);
    }

    public function create(Request $request): View
    {
        $this->authorize('create', Gallery::class);

        return view('admin.galleries.form', $this->formData($request, new Gallery(['is_published' => true])));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Gallery::class);
        $user = $request->user();

        $data = $request->validate($this->rules($request));

        $gallery = Gallery::create([
            'user_id' => $user->id,
            'author_name' => $user->name,
            'title' => $data['title'],
            'slug' => $this->uniqueSlug(Gallery::class, $data['title']),
            'description' => $data['description'] ?? null,
            'taken_on' => $data['taken_on'] ?? null,
            'community_id' => $data['community_id'] ?? null,
            'event_id' => $data['event_id'] ?? null,
            'ministry_id' => $data['ministry_id'] ?? null,
            'is_published' => $request->boolean('is_published'),
        ]);

        $this->saveImages($request, $gallery);

        return redirect()->route('admin.galleries.edit', $gallery)->with('status', 'Álbum criado. Você pode adicionar mais fotos abaixo.');
    }

    public function edit(Request $request, Gallery $gallery): View
    {
        $this->authorize('update', $gallery);

        return view('admin.galleries.form', $this->formData($request, $gallery->load('images')));
    }

    public function update(Request $request, Gallery $gallery): RedirectResponse
    {
        $this->authorize('update', $gallery);

        $data = $request->validate($this->rules($request));

        $gallery->update([
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'taken_on' => $data['taken_on'] ?? null,
            'community_id' => $data['community_id'] ?? null,
            'event_id' => $data['event_id'] ?? null,
            'ministry_id' => $data['ministry_id'] ?? null,
            'is_published' => $request->boolean('is_published'),
        ]);

        $this->saveImages($request, $gallery);

        return redirect()->route('admin.galleries.edit', $gallery)->with('status', 'Álbum atualizado.');
    }

    public function destroy(Gallery $gallery): RedirectResponse
    {
        $this->authorize('delete', $gallery);

        $paths = $gallery->images()->pluck('path')->all();
        Storage::disk('public')->delete($paths);
        $gallery->delete();

        return redirect()->route('admin.galleries.index')->with('status', 'Álbum excluído.');
    }

    /** Envia mais fotos para um álbum existente. */
    public function storeImages(Request $request, Gallery $gallery): RedirectResponse
    {
        $this->authorize('update', $gallery);

        $request->validate($this->imageRules());

        $this->saveImages($request, $gallery);

        return back()->with('status', 'Fotos adicionadas.');
    }

    public function destroyImage(Gallery $gallery, GalleryImage $image): RedirectResponse
    {
        $this->authorize('update', $gallery);
        abort_unless($image->gallery_id === $gallery->id, 404);

        Storage::disk('public')->delete($image->path);
        $image->delete();

        return back()->with('status', 'Foto removida.');
    }

    private function formData(Request $request, Gallery $gallery): array
    {
        $user = $request->user();

        return [
            'gallery' => $gallery,
            'communities' => $this->communityOptions($user),
            'ministries' => $this->ministryOptions(),
            'events' => Event::visibleToAdmin($user)->orderByDesc('starts_at')->limit(100)->get(['id', 'title', 'starts_at']),
        ];
    }

    private function rules(Request $request): array
    {
        $user = $request->user();

        return [
            'title' => ['required', 'string', 'max:160'],
            'description' => ['nullable', 'string', 'max:2000'],
            'taken_on' => ['nullable', 'date'],
            'community_id' => $user->isGeneralAdmin()
                ? ['nullable', 'integer', 'exists:communities,id']
                : ['required', 'integer', Rule::in($user->communityIds())],
            'event_id' => ['nullable', 'integer', 'exists:events,id'],
            'ministry_id' => ['nullable', 'integer', 'exists:ministries,id'],
            'is_published' => ['nullable', 'boolean'],
            ...$this->imageRules(),
        ];
    }

    private function imageRules(): array
    {
        return [
            'images' => ['nullable', 'array', 'max:30'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:8192'],
        ];
    }

    private function saveImages(Request $request, Gallery $gallery): void
    {
        // Consulta direta (a relação tem orderBy, que quebra agregações no MySQL estrito).
        $next = (int) GalleryImage::where('gallery_id', $gallery->id)->max('sort_order');

        foreach ($request->file('images', []) as $file) {
            $gallery->images()->create([
                'path' => $file->store('galleries', 'public'),
                'sort_order' => ++$next,
            ]);
        }
    }
}
