@props(['name' => 'image', 'label' => 'Imagem', 'current' => null, 'help' => 'JPG, PNG ou WebP, até 4 MB.'])
<x-admin.field :name="$name" :label="$label" :help="$help" {{ $attributes->only('class') }}>
    @if ($current)
        <div class="mb-2 flex items-center gap-4">
            <img src="{{ asset('storage/'.$current) }}" alt="" class="h-24 w-36 rounded-lg border object-cover">
            <label class="flex items-center gap-2 text-sm text-slate-600">
                <input type="checkbox" name="remove_{{ $name }}" value="1" class="rounded border-slate-300"> Remover imagem atual
            </label>
        </div>
    @endif
    <input type="file" id="{{ $name }}" name="{{ $name }}" accept="image/jpeg,image/png,image/webp"
           class="block w-full text-sm file:mr-4 file:rounded-lg file:border-0 file:bg-marian file:px-4 file:py-2 file:font-semibold file:text-white hover:file:bg-marian-700">
</x-admin.field>
