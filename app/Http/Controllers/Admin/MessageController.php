<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * Mensagens recebidas pelo formulário de contato. Somente administrador geral.
 */
class MessageController extends Controller
{
    public function index(): View
    {
        return view('admin.messages.index', [
            'messages' => ContactMessage::with('community')->latest('id')->paginate(15),
        ]);
    }

    /** Marca como lida. */
    public function update(ContactMessage $message): RedirectResponse
    {
        $message->update(['read_at' => now()]);

        return back();
    }

    public function destroy(ContactMessage $message): RedirectResponse
    {
        $message->delete();

        return back()->with('status', 'Mensagem excluída.');
    }
}
