<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Community;
use Illuminate\View\View;

class ParishController extends Controller
{
    public function show(): View
    {
        return view('site.parish', [
            'communities' => Community::active()->ordered()->get(),
        ]);
    }
}
