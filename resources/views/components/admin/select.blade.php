@props(['name', 'label', 'options' => [], 'value' => null, 'placeholder' => null, 'help' => null, 'required' => false])
<x-admin.field :name="$name" :label="$label" :help="$help" :required="$required" {{ $attributes->only('class') }}>
    <select id="{{ $name }}" name="{{ $name }}" @required($required)
            {{ $attributes->except('class')->merge(['class' => 'w-full rounded-lg border border-slate-300 bg-white px-3 py-2 shadow-sm focus:border-marian focus:ring-2 focus:ring-gold']) }}>
        @if ($placeholder !== null)<option value="">{{ $placeholder }}</option>@endif
        @foreach ($options as $key => $text)
            <option value="{{ $key }}" @selected((string) old($name, $value) === (string) $key)>{{ $text }}</option>
        @endforeach
    </select>
</x-admin.field>
