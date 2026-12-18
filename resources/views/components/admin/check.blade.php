@props(['name', 'label', 'checked' => false, 'help' => null, 'value' => '1'])
<label class="flex items-start gap-3">
    <input type="hidden" name="{{ $name }}" value="0">
    <input type="checkbox" name="{{ $name }}" value="{{ $value }}" @checked(old($name, $checked) == $value || old($name, $checked) === true)
           class="mt-1 h-5 w-5 rounded border-slate-300 text-marian focus:ring-gold">
    <span><span class="font-semibold text-slate-700">{{ $label }}</span>@if ($help)<span class="block text-xs text-slate-500">{{ $help }}</span>@endif</span>
</label>
