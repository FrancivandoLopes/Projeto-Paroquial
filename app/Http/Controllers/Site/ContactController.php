<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Community;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function show(): View
    {
        return view('site.contact', [
            'communities' => Community::active()->ordered()->get(['id', 'name']),
        ]);
    }

    public function send(Request $request): RedirectResponse
    {
        // Campo-armadilha ("website"): invisível para pessoas; robôs costumam preenchê-lo.
        if ($request->filled('website')) {
            return redirect()->route('contact')->with('status', 'Mensagem enviada. Obrigado pelo contato!');
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160'],
            'phone' => ['nullable', 'string', 'max:40'],
            'subject' => ['nullable', 'string', 'max:160'],
            'message' => ['required', 'string', 'max:5000'],
            'community_id' => ['nullable', 'integer', 'exists:communities,id'],
        ]);

        ContactMessage::create($data);

        return redirect()->route('contact')->with('status', 'Mensagem enviada. Obrigado pelo contato! Responderemos em breve.');
    }
}
