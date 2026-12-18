<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['title', 'subtitle' => null]));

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

foreach (array_filter((['title', 'subtitle' => null]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<div class="mb-6 flex flex-wrap items-start justify-between gap-4">
    <div>
        <h1 class="font-serif text-3xl font-semibold text-marian"><?php echo e($title); ?></h1>
        <?php if($subtitle): ?><p class="mt-1 text-slate-600"><?php echo e($subtitle); ?></p><?php endif; ?>
    </div>
    <div class="flex flex-wrap items-center gap-2"><?php echo e($slot); ?></div>
</div>
<?php /**PATH C:\Users\franc\Downloads\portal-paroquial\resources\views/components/admin/header.blade.php ENDPATH**/ ?>