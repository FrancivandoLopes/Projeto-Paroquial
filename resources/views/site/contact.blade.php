@extends('layouts.public')

@section('title', 'Contato')
@section('meta_description', 'Fale com a '.setting('parish_name').': telefone, endereço, horário de atendimento e formulário de contato.')

@section('content')
    <x-page-header title="Contato" eyebrow="Fale conosco" subtitle="Envie sua mensagem ou procure a secretaria paroquial." />

    <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="grid gap-10 lg:grid-cols-3">
            <div class="lg:col-span-2">
                @if (session('status'))
                    <div class="mb-6 rounded-xl border border-green-300 bg-green-50 p-4 font-semibold text-green-800" role="status">{{ session('status') }}</div>
                @endif

                <form method="POST" action="{{ route('contact.send') }}" class="space-y-5 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    @csrf
                    {{-- Campo-armadilha contra robôs --}}
                    <div class="hidden" aria-hidden="true"><label>Não preencha <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="name" class="mb-1 block font-semibold text-marian">Seu nome *</label>
                            <input id="name" name="name" value="{{ old('name') }}" required class="w-full rounded-lg px-3 py-2.5 ring-1 ring-slate-300 focus:ring-2 focus:ring-gold">
                            @error('name') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="email" class="mb-1 block font-semibold text-marian">Seu e-mail *</label>
                            <input id="email" name="email" type="email" value="{{ old('email') }}" required class="w-full rounded-lg px-3 py-2.5 ring-1 ring-slate-300 focus:ring-2 focus:ring-gold">
                            @error('email') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="phone" class="mb-1 block font-semibold text-marian">Telefone / WhatsApp</label>
                            <input id="phone" name="phone" value="{{ old('phone') }}" class="w-full rounded-lg px-3 py-2.5 ring-1 ring-slate-300 focus:ring-2 focus:ring-gold">
                            @error('phone') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="community_id" class="mb-1 block font-semibold text-marian">Comunidade (se for o caso)</label>
                            <select id="community_id" name="community_id" class="w-full rounded-lg px-3 py-2.5 ring-1 ring-slate-300 focus:ring-2 focus:ring-gold">
                                <option value="">Não sei / Paróquia</option>
                                @foreach ($communities as $c)
                                    <option value="{{ $c->id }}" @selected(old('community_id') == $c->id)>{{ $c->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div>
                        <label for="subject" class="mb-1 block font-semibold text-marian">Assunto</label>
                        <input id="subject" name="subject" value="{{ old('subject') }}" class="w-full rounded-lg px-3 py-2.5 ring-1 ring-slate-300 focus:ring-2 focus:ring-gold">
                    </div>
                    <div>
                        <label for="message" class="mb-1 block font-semibold text-marian">Mensagem *</label>
                        <textarea id="message" name="message" rows="6" required class="w-full rounded-lg px-3 py-2.5 ring-1 ring-slate-300 focus:ring-2 focus:ring-gold">{{ old('message') }}</textarea>
                        @error('message') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
                    </div>
                    <button class="rounded-xl bg-gold px-7 py-3 text-lg font-bold text-marian-900 hover:bg-gold-400">Enviar mensagem</button>
                </form>
            </div>

            <aside class="space-y-6">
                <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <h2 class="font-serif text-xl font-semibold text-marian">Secretaria paroquial</h2>
                    <dl class="mt-4 space-y-3 text-slate-700">
                        @if (setting('address')) <div><dt class="text-sm font-semibold text-gold-800">Endereço</dt><dd>{{ setting('address') }}</dd></div> @endif
                        @if (setting('phone')) <div><dt class="text-sm font-semibold text-gold-800">Telefone</dt><dd>{{ setting('phone') }}</dd></div> @endif
                        @if (setting('whatsapp')) <div><dt class="text-sm font-semibold text-gold-800">WhatsApp</dt><dd><a class="underline" target="_blank" rel="noopener" href="https://wa.me/55{{ preg_replace('/\D/', '', setting('whatsapp')) }}">{{ setting('whatsapp') }}</a></dd></div> @endif
                        @if (setting('email')) <div><dt class="text-sm font-semibold text-gold-800">E-mail</dt><dd><a class="underline" href="mailto:{{ setting('email') }}">{{ setting('email') }}</a></dd></div> @endif
                        @if (setting('office_hours')) <div><dt class="text-sm font-semibold text-gold-800">Atendimento</dt><dd>{{ setting('office_hours') }}</dd></div> @endif
                    </dl>
                    @if (! setting('address') && ! setting('phone') && ! setting('email'))
                        <p class="mt-3 text-slate-500">Os dados de contato serão divulgados em breve.</p>
                    @endif
                </div>
            </aside>
        </div>
    </div>
@endsection
