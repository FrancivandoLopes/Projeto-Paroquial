<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Community;
use App\Models\Event;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EventController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'visao' => ['nullable', 'in:calendario,lista'],
            'mes' => ['nullable', 'regex:/^\d{4}-(0[1-9]|1[0-2])$/'],
            'comunidade' => ['nullable', 'integer'],
            'categoria' => ['nullable', 'string', 'max:30'],
        ]);

        $mode = $filters['visao'] ?? 'calendario';

        $base = Event::visible()->with('communities')
            ->when($filters['comunidade'] ?? null, fn ($q, $id) => $q->forCommunity((int) $id))
            ->when($filters['categoria'] ?? null, fn ($q, $c) => $q->where('category', $c));

        $data = [
            'mode' => $mode,
            'filters' => $filters,
            'communities' => Community::active()->ordered()->get(['id', 'name']),
        ];

        if ($mode === 'lista') {
            $data['events'] = (clone $base)->upcoming()->orderBy('starts_at')->paginate(10)->withQueryString();

            return view('site.events.index', $data);
        }

        $month = isset($filters['mes'])
            ? Carbon::createFromFormat('!Y-m', $filters['mes'])
            : now()->startOfMonth();

        $gridStart = $month->copy()->startOfMonth()->startOfWeek(Carbon::SUNDAY);
        $gridEnd = $month->copy()->endOfMonth()->endOfWeek(Carbon::SATURDAY);

        $events = (clone $base)
            ->whereBetween('starts_at', [$gridStart, $gridEnd])
            ->orderBy('starts_at')
            ->get();

        $byDay = $events->groupBy(fn (Event $e) => $e->starts_at->format('Y-m-d'));

        $days = [];
        for ($day = $gridStart->copy(); $day->lte($gridEnd); $day->addDay()) {
            $days[] = [
                'date' => $day->copy(),
                'inMonth' => $day->month === $month->month,
                'events' => $byDay->get($day->format('Y-m-d'), collect()),
            ];
        }

        $data += [
            'month' => $month,
            'weeks' => array_chunk($days, 7),
            'prevMonth' => $month->copy()->subMonth()->format('Y-m'),
            'nextMonth' => $month->copy()->addMonth()->format('Y-m'),
            'monthEvents' => $events->filter(fn (Event $e) => $e->starts_at->month === $month->month),
        ];

        return view('site.events.index', $data);
    }

    public function show(string $slug): View
    {
        $event = Event::visible()->with(['communities', 'ministry'])->where('slug', $slug)->firstOrFail();

        return view('site.events.show', [
            'event' => $event,
            'galleries' => $event->galleries()->published()->with('images')->get(),
        ]);
    }
}
