@props(['name', 'label', 'help' => null, 'required' => false])
<div {{ $attributes }}>
    <label for="{{ $name }}" class="block text-sm font-semibold text-slate-700">{{ $label }}@if ($required)<span class="text-red-600" aria-hidden="true"> *</span>@endif</label>
    <div class="mt-1">{{ $slot }}</div>
    @if ($help)<p class="mt-1 text-xs text-slate-500">{{ $help }}</p>@endif
    @error($name)<p class="mt-1 text-sm font-medium text-red-600">{{ $message }}</p>@enderror
</div>
