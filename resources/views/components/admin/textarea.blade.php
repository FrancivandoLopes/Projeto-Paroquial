@props(['name', 'label', 'value' => null, 'rows' => 5, 'help' => null, 'required' => false])
<x-admin.field :name="$name" :label="$label" :help="$help" :required="$required" {{ $attributes->only('class') }}>
    <textarea id="{{ $name }}" name="{{ $name }}" rows="{{ $rows }}" @required($required)
              {{ $attributes->except('class')->merge(['class' => 'w-full rounded-lg border border-slate-300 bg-white px-3 py-2 shadow-sm focus:border-marian focus:ring-2 focus:ring-gold']) }}>{{ old($name, $value) }}</textarea>
</x-admin.field>
