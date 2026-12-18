@props(['tone' => 'slate'])
@php
    $tones = [
        'green' => 'bg-green-100 text-green-800',
        'amber' => 'bg-amber-100 text-amber-800',
        'blue' => 'bg-marian-100 text-marian-800',
        'red' => 'bg-red-100 text-red-800',
        'slate' => 'bg-slate-200 text-slate-700',
        'gold' => 'bg-gold-100 text-gold-800',
    ];
@endphp
<span {{ $attributes->merge(['class' => 'inline-block whitespace-nowrap rounded-full px-2.5 py-0.5 text-xs font-semibold '.($tones[$tone] ?? $tones['slate'])]) }}>{{ $slot }}</span>
