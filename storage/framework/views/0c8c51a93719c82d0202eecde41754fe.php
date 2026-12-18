<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['name', 'label', 'checked' => false, 'help' => null, 'value' => '1']));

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

foreach (array_filter((['name', 'label', 'checked' => false, 'help' => null, 'value' => '1']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<label class="flex items-start gap-3">
    <input type="hidden" name="<?php echo e($name); ?>" value="0">
    <input type="checkbox" name="<?php echo e($name); ?>" value="<?php echo e($value); ?>" <?php if(old($name, $checked) == $value || old($name, $checked) === true): echo 'checked'; endif; ?>
           class="mt-1 h-5 w-5 rounded border-slate-300 text-marian focus:ring-gold">
    <span><span class="font-semibold text-slate-700"><?php echo e($label); ?></span><?php if($help): ?><span class="block text-xs text-slate-500"><?php echo e($help); ?></span><?php endif; ?></span>
</label>
<?php /**PATH C:\Users\franc\Downloads\portal-paroquial\resources\views/components/admin/check.blade.php ENDPATH**/ ?>