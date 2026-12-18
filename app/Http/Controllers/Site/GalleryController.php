<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Community;
use App\Models\Event;
use App\Models\Gallery;
use App\Models\Ministry;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GalleryController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'comunidade' => ['nullable', 'integer'],
            'grupo' => ['nullable', 'integer'],
            'evento' => ['nullable', 'integer'],
            'mes' => ['nullable', 'regex:/^\d{4}-(0[1-9]|1[0-2])$/'],
        ]);

        $galleries = Gallery::published()->with(['images', 'community'])->withCount('images')
            ->whereHas('images')
            ->when($filters['comunidade'] ?? null, fn ($q, $id) => $q->where('community_id', $id))
            ->when($filters['grupo'] ?? null, fn ($q, $id) => $q->where('ministry_id', $id))
            ->when($filters['evento'] ?? null, fn ($q, $id) => $q->where('event_id', $id))
            ->when($filters['mes'] ?? null, function ($q, $mes) {
                $month = Carbon::createFromFormat('!Y-m', $mes);

                $q->whereRaw(
                    'COALESCE(galleries.taken_on, DATE(galleries.created_at)) BETWEEN ? AND ?',
                    [$month->copy()->startOfMonth()->toDateString(), $month->copy()->endOfMonth()->toDateString()]
                );
            })
            ->orderByRaw('COALESCE(taken_on, DATE(created_at)) DESC')
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        return view('site.galleries.index', [
            'galleries' => $galleries,
            'filters' => $filters,
            'communities' => Community::active()->ordered()->get(['id', 'name']),
            'ministries' => Ministry::active()->ordered()->get(['id', 'name']),
            'events' => Event::visible()->whereHas('galleries')->orderByDesc('starts_at')->get(['id', 'title']),
        ]);
    }

    public function show(string $slug): View
    {
        $gallery = Gallery::published()->with(['images', 'community', 'event', 'ministry'])
            ->where('slug', $slug)->firstOrFail();

        return view('site.galleries.show', ['gallery' => $gallery]);
    }
}
