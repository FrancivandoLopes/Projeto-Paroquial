<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['tone' => 'slate']));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter((['tone' => 'slate']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<?php
    $tones = [
        'green' => 'bg-green-100 text-green-800',
        'amber' => 'bg-amber-100 text-amber-800',
        'blue' => 'bg-marian-100 text-marian-800',
        'red' => 'bg-red-100 text-red-800',
        'slate' => 'bg-slate-200 text-slate-700',
        'gold' => 'bg-gold-100 text-gold-800',
    ];
?>
<span <?php echo e($attributes->merge(['class' => 'inline-block whitespace-nowrap rounded-full px-2.5 py-0.5 text-xs font-semibold '.($tones[$tone] ?? $tones['slate'])])); ?>><?php echo e($slot); ?></span>
<?php /**PATH C:\Users\franc\Downloads\portal-paroquial\resources\views/components/admin/badge.blade.php ENDPATH**/ ?>