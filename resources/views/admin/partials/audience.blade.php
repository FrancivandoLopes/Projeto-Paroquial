{{-- Bloco compartilhado por notícias e eventos: público, comunidades, publicação e imagem. --}}
@php
    $isGeneral = auth()->user()->isGeneralAdmin();
    $selectedCommunities = collect(old('communities', $item->exists ? $item->communities->modelKeys() : []))->map(fn ($v) => (int) $v)->all();
    $currentScope = old('scope', $item->scope ?? 'comunitaria');
    $currentStatus = old('status', $item->status ?? 'publicado');
    $publishAt = old('publish_at', $item->status === 'agendado' || ($item->exists && $item->status === 'rascunho' && $item->publish_at) ? $item->publish_at?->format('Y-m-d\TH:i') : null);
@endphp

<fieldset class="space-y-5 rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
    <legend class="px-2 font-serif text-lg font-semibold text-marian">Para quem é esta publicação?</legend>

    @if ($isGeneral)
        <x-admin.select name="scope" label="Tipo de publicação" :options="config('portal.scopes')" :value="$currentScope" required
            help="Publicações paroquiais aparecem em todas as comunidades. As comunitárias aparecem só nas comunidades escolhidas." />
    @else
        <p class="rounded-lg bg-marian-50 px-3 py-2 text-sm text-marian-800">Esta publicação será <strong>comunitária</strong>, visível na página das comunidades marcadas abaixo.</p>
    @endif

    <div id="communities-box">
        <p class="text-sm font-semibold text-slate-700">Comunidades relacionadas @if (! $isGeneral)<span class="text-red-600">*</span>@endif</p>
        <div class="mt-2 grid gap-2 sm:grid-cols-2">
            @foreach ($communities as $community)
                <label class="flex items-center gap-2 rounded-lg border border-slate-200 px-3 py-2 hover:bg-slate-50">
                    <input type="checkbox" name="communities[]" value="{{ $community->id }}" @checked(in_array($community->id, $selectedCommunities, true)) class="h-4 w-4 rounded border-slate-300 text-marian focus:ring-gold">
                    <span>{{ $community->name }}</span>
                </label>
            @endforeach
        </div>
        @error('communities')<p class="mt-1 text-sm font-medium text-red-600">{{ $message }}</p>@enderror
    </div>

    <x-admin.select name="ministry_id" label="Grupo, pastoral ou movimento (opcional)" placeholder="— Nenhum —"
        :options="$ministries->pluck('name', 'id')->all()" :value="$item->ministry_id" />
</fieldset>

<fieldset class="space-y-5 rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
    <legend class="px-2 font-serif text-lg font-semibold text-marian">Publicação</legend>
    <x-admin.select name="status" label="Situação" :options="config('portal.statuses')" :value="$currentStatus" required />
    <x-admin.input name="publish_at" type="datetime-local" label="Data e hora da publicação" :value="$publishAt"
        help="Obrigatório apenas ao agendar. A notícia aparece no site automaticamente nesse horário." />
    <x-admin.image :current="$item->image" label="Imagem de divulgação" />
</fieldset>

@push('scripts')
<script>
    (function () {
        const scope = document.getElementById('scope');
        const box = document.getElementById('communities-box');
        const status = document.getElementById('status');
        const when = document.getElementById("publish_at").parentElement.parentElement;
        function sync() {
            if (scope) box.style.display = scope.value === 'paroquial' ? 'none' : '';
            when.style.display = status.value === 'agendado' ? '' : 'none';
        }
        scope?.addEventListener('change', sync);
        status.addEventListener('change', sync);
        sync();
    })();
</script>
@endpush
