<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\HandlesPublication;
use App\Http\Controllers\Concerns\StoresImages;
use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class EventController extends Controller
{
    use HandlesPublication, StoresImages;

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Event::class);

        $filters = $request->validate([
            'community' => ['nullable', 'integer'],
            'category' => ['nullable', 'string', 'max:30'],
            'scope' => ['nullable', 'string', 'max:15'],
            'status' => ['nullable', 'string', 'max:15'],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date'],
            'q' => ['nullable', 'string', 'max:100'],
        ]);

        $events = Event::query()
            ->with('communities')
            ->visibleToAdmin($request->user())
            ->adminFilter($filters)
            ->orderByDesc('starts_at')
            ->paginate(15)
            ->withQueryString();

        return view('admin.events.index', [
            'events' => $events,
            'filters' => $filters,
            'communities' => $this->communityOptions($request->user()),
        ]);
    }

    public function create(Request $request): View
    {
        $this->authorize('create', Event::class);

        return view('admin.events.form', [
            'event' => new Event(['status' => 'publicado', 'scope' => 'comunitaria']),
            'communities' => $this->communityOptions($request->user()),
            'ministries' => $this->ministryOptions(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Event::class);
        $user = $request->user();

        $data = $request->validate($this->rules($request));
        [$scope, $communityIds] = $this->audience($data, $user);

        $event = Event::create([
            'user_id' => $user->id,
            'author_name' => $user->name,
            'ministry_id' => $data['ministry_id'] ?? null,
            'title' => $data['title'],
            'slug' => $this->uniqueSlug(Event::class, $data['title']),
            'description' => $data['description'] ?? null,
            'starts_at' => $data['starts_at'],
            'ends_at' => $data['ends_at'] ?? null,
            'location' => $data['location'] ?? null,
            'image' => $this->storeImage($request, 'image', 'events'),
            'category' => $data['category'],
            'scope' => $scope,
            ...$this->publicationAttributes($data, null),
        ]);

        $event->communities()->sync($communityIds);

        return redirect()->route('admin.events.index')->with('status', 'Evento salvo com sucesso.');
    }

    public function edit(Request $request, Event $event): View
    {
        $this->authorize('update', $event);

        return view('admin.events.form', [
            'event' => $event->load('communities'),
            'communities' => $this->communityOptions($request->user()),
            'ministries' => $this->ministryOptions(),
        ]);
    }

    public function update(Request $request, Event $event): RedirectResponse
    {
        $this->authorize('update', $event);
        $user = $request->user();

        $data = $request->validate($this->rules($request));
        [$scope, $communityIds] = $this->audience($data, $user);

        $event->update([
            'ministry_id' => $data['ministry_id'] ?? null,
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'starts_at' => $data['starts_at'],
            'ends_at' => $data['ends_at'] ?? null,
            'location' => $data['location'] ?? null,
            'image' => $this->storeImage($request, 'image', 'events', $event->image),
            'category' => $data['category'],
            'scope' => $scope,
            ...$this->publicationAttributes($data, $event),
        ]);

        $event->communities()->sync($communityIds);

        return redirect()->route('admin.events.index')->with('status', 'Evento atualizado.');
    }

    public function destroy(Event $event): RedirectResponse
    {
        $this->authorize('delete', $event);

        $this->deleteImage($event->image);
        $event->delete();

        return redirect()->route('admin.events.index')->with('status', 'Evento excluído.');
    }

    private function rules(Request $request): array
    {
        return [
            ...$this->publicationRules($request),
            'title' => ['required', 'string', 'max:160'],
            'description' => ['nullable', 'string', 'max:10000'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'location' => ['nullable', 'string', 'max:200'],
            'category' => ['required', Rule::in(array_keys(config('portal.event_categories')))],
        ];
    }
}
