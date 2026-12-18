<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['ministry']));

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

foreach (array_filter((['ministry']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<a href="<?php echo e($ministry->publicUrl()); ?>" class="group flex flex-col overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-200 transition hover:shadow-md">
    <div class="aspect-video overflow-hidden bg-marian-50">
        <img src="<?php echo e($ministry->image_src); ?>" alt="" loading="lazy" decoding="async" class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
    </div>
    <div class="flex flex-1 flex-col p-5">
        <h3 class="font-serif text-xl font-semibold leading-snug text-marian"><?php echo e($ministry->name); ?></h3>
        <?php if($ministry->short_description): ?>
            <p class="mt-2 line-clamp-3 text-slate-600"><?php echo e($ministry->short_description); ?></p>
        <?php endif; ?>
        <?php if($ministry->relationLoaded('communities') && $ministry->communities->isNotEmpty()): ?>
            <p class="mt-auto pt-4 text-sm text-slate-500">Atua em: <?php echo e($ministry->communities->sortBy('sort_order')->pluck('name')->join(', ')); ?></p>
        <?php endif; ?>
    </div>
</a>
<?php /**PATH C:\Users\franc\Downloads\portal-paroquial\resources\views/components/ministry-card.blade.php ENDPATH**/ ?>