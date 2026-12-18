{{-- Filtros administrativos: comunidade, categoria, tipo, situação e período. --}}
<form method="GET" action="{{ route($route) }}" class="mb-5 grid gap-3 rounded-xl border border-slate-200 bg-white p-4 shadow-sm sm:grid-cols-2 lg:grid-cols-4">
    @php $cls = 'mt-1 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm'; @endphp
    <label class="text-xs font-semibold text-slate-600">Busca
        <input type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Título..." class="{{ $cls }}"></label>
    <label class="text-xs font-semibold text-slate-600">Comunidade
        <select name="community" class="{{ $cls }}"><option value="">Todas</option>
            @foreach ($communities as $c)<option value="{{ $c->id }}" @selected(($filters['community'] ?? null) == $c->id)>{{ $c->name }}</option>@endforeach
        </select></label>
    <label class="text-xs font-semibold text-slate-600">Categoria
        <select name="category" class="{{ $cls }}"><option value="">Todas</option>
            @foreach ($categories as $k => $v)<option value="{{ $k }}" @selected(($filters['category'] ?? null) === $k)>{{ $v }}</option>@endforeach
        </select></label>
    <label class="text-xs font-semibold text-slate-600">Tipo de publicação
        <select name="scope" class="{{ $cls }}"><option value="">Todos</option>
            @foreach (['paroquial' => 'Paroquial', 'comunitaria' => 'Comunitária'] as $k => $v)<option value="{{ $k }}" @selected(($filters['scope'] ?? null) === $k)>{{ $v }}</option>@endforeach
        </select></label>
    <label class="text-xs font-semibold text-slate-600">Situação
        <select name="status" class="{{ $cls }}"><option value="">Todas</option>
            @foreach (['publicado' => 'Publicado', 'agendado' => 'Agendado', 'rascunho' => 'Rascunho'] as $k => $v)<option value="{{ $k }}" @selected(($filters['status'] ?? null) === $k)>{{ $v }}</option>@endforeach
        </select></label>
    <label class="text-xs font-semibold text-slate-600">De
        <input type="date" name="from" value="{{ $filters['from'] ?? '' }}" class="{{ $cls }}"></label>
    <label class="text-xs font-semibold text-slate-600">Até
        <input type="date" name="to" value="{{ $filters['to'] ?? '' }}" class="{{ $cls }}"></label>
    <div class="flex items-end gap-2">
        <x-admin.button>Filtrar</x-admin.button>
        <x-admin.button :href="route($route)" variant="light">Limpar</x-admin.button>
    </div>
</form>
