<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Community;
use App\Models\Ministry;
use App\Models\Schedule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ScheduleController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Schedule::class);
        $user = $request->user();

        $filters = $request->validate([
            'community' => ['nullable', 'integer'],
            'type' => ['nullable', 'string', 'max:30'],
        ]);

        $schedules = Schedule::query()
            ->with(['community', 'ministry'])
            // Administrador de comunidade vê os da sua comunidade + os paroquiais (somente leitura).
            ->when(! $user->isGeneralAdmin(), fn ($q) => $q->where(
                fn ($w) => $w->whereIn('community_id', $user->communityIds())->orWhereNull('community_id')
            ))
            ->when($filters['community'] ?? null, fn ($q, $id) => $q->where('community_id', $id))
            ->when($filters['type'] ?? null, fn ($q, $type) => $q->where('type', $type))
            ->orderBy('type')
            ->ordered()
            ->paginate(25)
            ->withQueryString();

        return view('admin.schedules.index', [
            'schedules' => $schedules,
            'filters' => $filters,
            'communities' => $this->communityOptions($user),
        ]);
    }

    public function create(Request $request): View
    {
        $this->authorize('create', Schedule::class);

        return view('admin.schedules.form', [
            'schedule' => new Schedule(['type' => 'missa', 'weekday' => 0, 'active' => true]),
            'communities' => $this->communityOptions($request->user()),
            'ministries' => Ministry::active()->ordered()->get(['id', 'name']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Schedule::class);

        Schedule::create($this->validated($request));

        return redirect()->route('admin.schedules.index')->with('status', 'Horário cadastrado.');
    }

    public function edit(Request $request, Schedule $schedule): View
    {
        $this->authorize('update', $schedule);

        return view('admin.schedules.form', [
            'schedule' => $schedule,
            'communities' => $this->communityOptions($request->user()),
            'ministries' => Ministry::active()->ordered()->get(['id', 'name']),
        ]);
    }

    public function update(Request $request, Schedule $schedule): RedirectResponse
    {
        $this->authorize('update', $schedule);

        $schedule->update($this->validated($request));

        return redirect()->route('admin.schedules.index')->with('status', 'Horário atualizado.');
    }

    public function destroy(Schedule $schedule): RedirectResponse
    {
        $this->authorize('delete', $schedule);

        $schedule->delete();

        return redirect()->route('admin.schedules.index')->with('status', 'Horário excluído.');
    }

    private function communityOptions($user)
    {
        return Community::active()->ordered()
            ->when(! $user->isGeneralAdmin(), fn ($q) => $q->whereIn('id', $user->communityIds()))
            ->get(['id', 'name']);
    }

    private function validated(Request $request): array
    {
        $user = $request->user();

        $data = $request->validate([
            'type' => ['required', Rule::in(array_keys(config('portal.schedule_types')))],
            'title' => ['required', 'string', 'max:160'],
            // Administrador de comunidade é obrigado a escolher uma comunidade dele.
            'community_id' => $user->isGeneralAdmin()
                ? ['nullable', 'integer', 'exists:communities,id']
                : ['required', 'integer', Rule::in($user->communityIds())],
            'ministry_id' => ['nullable', 'integer', 'exists:ministries,id'],
            'recurrence' => ['required', Rule::in(['weekly', 'date'])],
            'weekday' => ['required_if:recurrence,weekly', 'nullable', 'integer', 'between:0,6'],
            'special_date' => ['required_if:recurrence,date', 'nullable', 'date'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['nullable', 'date_format:H:i', 'after:start_time'],
            'location' => ['nullable', 'string', 'max:200'],
            'notes' => ['nullable', 'string', 'max:255'],
            'active' => ['nullable', 'boolean'],
        ]);

        $weekly = $data['recurrence'] === 'weekly';

        return [
            'type' => $data['type'],
            'title' => $data['title'],
            'community_id' => $data['community_id'] ?? null,
            'ministry_id' => $data['ministry_id'] ?? null,
            'weekday' => $weekly ? $data['weekday'] : null,
            'special_date' => $weekly ? null : $data['special_date'],
            'start_time' => $data['start_time'],
            'end_time' => $data['end_time'] ?? null,
            'location' => $data['location'] ?? null,
            'notes' => $data['notes'] ?? null,
            'active' => $request->boolean('active'),
        ];
    }
}
