<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Community;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ScheduleController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'comunidade' => ['nullable', 'integer'],
            'tipo' => ['nullable', 'string', 'max:30'],
        ]);

        $schedules = Schedule::active()->with(['community', 'ministry'])
            ->when($filters['comunidade'] ?? null, fn ($q, $id) => $q->where(
                fn ($w) => $w->where('community_id', $id)->orWhereNull('community_id')
            ))
            ->when($filters['tipo'] ?? null, fn ($q, $type) => $q->where('type', $type))
            ->ordered()
            ->get();

        // Atividades de data única que já passaram não aparecem.
        $schedules = $schedules->reject(
            fn (Schedule $s) => $s->special_date && $s->special_date->isBefore(today())
        );

        return view('site.schedules.index', [
            'groups' => $schedules->groupBy('type'),
            'filters' => $filters,
            'communities' => Community::active()->ordered()->get(['id', 'name']),
        ]);
    }
}
