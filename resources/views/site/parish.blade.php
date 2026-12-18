@extends('layouts.public')

@section('title', 'A Paróquia')
@section('meta_description', 'Conheça a '.setting('parish_name').': história, missão e comunidades.')

@section('content')
    <x-page-header title="A Paróquia" eyebrow="Quem somos" :subtitle="setting('parish_name')" />

    <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="grid gap-10 lg:grid-cols-3">
            <div class="space-y-10 lg:col-span-2">
                @php($blocks = [['Apresentação', setting('about_text')], ['Nossa história', setting('history_text')], ['Missão e valores', setting('mission_text')]])

                @foreach ($blocks as [$heading, $text])
                    @if (filled($text))
                        <section>
                            <h2 class="mb-4 font-serif text-2xl font-semibold text-marian">{{ $heading }}</h2>
                            <div class="rich">{{ rich($text) }}</div>
                        </section>
                    @endif
                @endforeach

                @if (blank(setting('about_text')) && blank(setting('history_text')) && blank(setting('mission_text')))
                    <p class="rounded-2xl bg-white p-8 text-slate-600 ring-1 ring-slate-200">
                        Em breve você encontrará aqui a apresentação, a história e a missão da nossa paróquia.
                    </p>
                @endif
            </div>

            <aside class="space-y-6">
                <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <h2 class="font-serif text-xl font-semibold text-marian">Secretaria paroquial</h2>
                    <dl class="mt-4 space-y-3 text-slate-700">
                        @if (setting('priest_name')) <div><dt class="text-sm font-semibold text-gold-800">Pároco</dt><dd>{{ setting('priest_name') }}</dd></div> @endif
                        @if (setting('address')) <div><dt class="text-sm font-semibold text-gold-800">Endereço</dt><dd>{{ setting('address') }}</dd></div> @endif
                        @if (setting('phone')) <div><dt class="text-sm font-semibold text-gold-800">Telefone</dt><dd>{{ setting('phone') }}</dd></div> @endif
                        @if (setting('email')) <div><dt class="text-sm font-semibold text-gold-800">E-mail</dt><dd><a class="underline" href="mailto:{{ setting('email') }}">{{ setting('email') }}</a></dd></div> @endif
                        @if (setting('office_hours')) <div><dt class="text-sm font-semibold text-gold-800">Atendimento</dt><dd>{{ setting('office_hours') }}</dd></div> @endif
                    </dl>
                    <a href="{{ route('contact') }}" class="mt-5 inline-block rounded-xl bg-gold px-5 py-2.5 font-bold text-marian-900 hover:bg-gold-400">Fale conosco</a>
                </div>
            </aside>
        </div>

        <section class="mt-16">
            <x-section-heading title="Comunidades da paróquia" :href="route('communities.index')" />
            <div class="grid grid-cols-2 gap-4 md:grid-cols-3 lg:grid-cols-6">
                @foreach ($communities as $community)
                    <x-community-card :community="$community" />
                @endforeach
            </div>
        </section>
    </div>
@endsection
