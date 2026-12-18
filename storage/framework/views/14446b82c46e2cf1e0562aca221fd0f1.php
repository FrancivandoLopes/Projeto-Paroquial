<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['action', 'confirm' => 'Tem certeza que deseja excluir? Esta ação não pode ser desfeita.']));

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

foreach (array_filter((['action', 'confirm' => 'Tem certeza que deseja excluir? Esta ação não pode ser desfeita.']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<form method="POST" action="<?php echo e($action); ?>" data-confirm="<?php echo e($confirm); ?>" class="inline"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
    <button class="text-sm font-semibold text-red-600 underline decoration-red-300 underline-offset-4 hover:text-red-800">Excluir</button>
</form>
<?php /**PATH C:\Users\franc\Downloads\portal-paroquial\resources\views/components/admin/delete.blade.php ENDPATH**/ ?>