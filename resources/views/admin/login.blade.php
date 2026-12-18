<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Entrar · Administração</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/icon-pnsa.png') }}">
    @include('layouts.partials.assets')
</head>
<body class="flex min-h-screen items-center justify-center bg-marian px-4 py-10 font-sans text-slate-800">
    <div class="hero-cross pointer-events-none fixed inset-0 opacity-[0.06]" aria-hidden="true"></div>
    <main class="relative w-full max-w-md">
        <div class="mb-6 text-center text-white">
            <img src="{{ asset('images/icon-pnsa.jpg') }}" alt="" class="mx-auto h-16 w-16">
            <h1 class="mt-3 font-serif text-2xl font-semibold">Área administrativa</h1>
            <p class="text-marian-100">{{ setting('parish_name') }}</p>
        </div>

        <form method="POST" action="{{ route('admin.login.submit') }}" class="space-y-5 rounded-2xl border-t-4 border-gold bg-white p-7 shadow-xl">
            @csrf
            <x-admin.input name="email" type="email" label="E-mail" required autofocus autocomplete="username" />
            <x-admin.input name="password" type="password" label="Senha" required autocomplete="current-password" />
            <label class="flex items-center gap-2 text-sm text-slate-600">
                <input type="checkbox" name="remember" value="1" class="rounded border-slate-300 text-marian focus:ring-gold"> Manter conectado neste aparelho
            </label>
            <x-admin.button class="w-full py-3 text-base">Entrar</x-admin.button>
        </form>

        <p class="mt-5 text-center text-sm text-marian-100"><a href="{{ route('home') }}" class="underline decoration-gold underline-offset-4 hover:text-white">← Voltar ao site</a></p>
    </main>
</body>
</html>
