@props(['name', 'label', 'type' => 'text', 'value' => null, 'help' => null, 'required' => false])
<x-admin.field :name="$name" :label="$label" :help="$help" :required="$required" {{ $attributes->only('class') }}>
    <input type="{{ $type }}" id="{{ $name }}" name="{{ $name }}"
           value="{{ $type === 'password' ? '' : old($name, $value) }}"
           @required($required)
           {{ $attributes->except('class')->merge(['class' => 'w-full rounded-lg border border-slate-300 bg-white px-3 py-2 shadow-sm focus:border-marian focus:ring-2 focus:ring-gold']) }}>
</x-admin.field>
