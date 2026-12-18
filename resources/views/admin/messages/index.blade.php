@extends('layouts.admin')
@section('title', 'Mensagens recebidas')

@section('content')
    <x-admin.header title="Mensagens recebidas" subtitle="Mensagens enviadas pelo formulário de contato do site." />

    <div class="space-y-4">
        @forelse ($messages as $message)
            <article @class(['rounded-xl border bg-white p-5 shadow-sm', 'border-gold' => ! $message->read_at, 'border-slate-200' => $message->read_at])>
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <h2 class="font-semibold">{{ $message->subject ?: 'Sem assunto' }} @unless ($message->read_at)<x-admin.badge tone="gold">Nova</x-admin.badge>@endunless</h2>
                        <p class="text-sm text-slate-600">
                            {{ $message->name }} · <a class="underline" href="mailto:{{ $message->email }}">{{ $message->email }}</a>
                            @if ($message->phone) · {{ $message->phone }} @endif
                        </p>
                        <p class="text-xs text-slate-500">{{ $message->created_at->format('d/m/Y H:i') }} @if ($message->community) · Para: {{ $message->community->name }} @endif</p>
                    </div>
                    <div class="flex items-center gap-3">
                        @unless ($message->read_at)
                            <form method="POST" action="{{ route('admin.messages.update', $message) }}">@csrf @method('PUT')<x-admin.button variant="light">Marcar como lida</x-admin.button></form>
                        @endunless
                        <x-admin.delete :action="route('admin.messages.destroy', $message)" />
                    </div>
                </div>
                <p class="mt-3 whitespace-pre-line text-slate-700">{{ $message->message }}</p>
            </article>
        @empty
            <p class="rounded-xl border border-dashed border-slate-300 bg-white p-10 text-center text-slate-500">Nenhuma mensagem recebida.</p>
        @endforelse
    </div>
    <div class="mt-4">{{ $messages->links() }}</div>
@endsection
