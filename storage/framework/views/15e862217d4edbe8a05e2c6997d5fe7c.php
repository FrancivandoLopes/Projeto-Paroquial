<?php $__env->startSection('title', 'Galeria de fotos'); ?>
<?php $__env->startSection('meta_description', 'Fotografias das comunidades, eventos, grupos e pastorais da '.setting('parish_name').'.'); ?>

<?php $__env->startSection('content'); ?>
    <?php if (isset($component)) { $__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-header','data' => ['title' => 'Galeria de fotos','eyebrow' => 'Momentos','subtitle' => 'Veja os registros das nossas celebrações, encontros e ações.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Galeria de fotos','eyebrow' => 'Momentos','subtitle' => 'Veja os registros das nossas celebrações, encontros e ações.']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e)): ?>
<?php $attributes = $__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e; ?>
<?php unset($__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e)): ?>
<?php $component = $__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e; ?>
<?php unset($__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e); ?>
<?php endif; ?>

    <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <form method="GET" action="<?php echo e(route('galleries.index')); ?>" class="mb-10 grid gap-3 rounded-2xl bg-white p-4 shadow-sm ring-1 ring-slate-200 sm:grid-cols-2 lg:grid-cols-5">
            <div>
                <label for="comunidade" class="mb-1 block text-sm font-semibold text-marian">Comunidade</label>
                <select id="comunidade" name="comunidade" class="w-full rounded-lg px-3 py-2.5 ring-1 ring-slate-300 focus:ring-2 focus:ring-gold">
                    <option value="">Todas</option>
                    <?php $__currentLoopData = $communities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($c->id); ?>" <?php if(($filters['comunidade'] ?? '') == $c->id): echo 'selected'; endif; ?>><?php echo e($c->name); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div>
                <label for="evento" class="mb-1 block text-sm font-semibold text-marian">Evento</label>
                <select id="evento" name="evento" class="w-full rounded-lg px-3 py-2.5 ring-1 ring-slate-300 focus:ring-2 focus:ring-gold">
                    <option value="">Todos</option>
                    <?php $__currentLoopData = $events; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($e->id); ?>" <?php if(($filters['evento'] ?? '') == $e->id): echo 'selected'; endif; ?>><?php echo e($e->title); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div>
                <label for="grupo" class="mb-1 block text-sm font-semibold text-marian">Grupo ou pastoral</label>
                <select id="grupo" name="grupo" class="w-full rounded-lg px-3 py-2.5 ring-1 ring-slate-300 focus:ring-2 focus:ring-gold">
                    <option value="">Todos</option>
                    <?php $__currentLoopData = $ministries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($m->id); ?>" <?php if(($filters['grupo'] ?? '') == $m->id): echo 'selected'; endif; ?>><?php echo e($m->name); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div>
                <label for="mes" class="mb-1 block text-sm font-semibold text-marian">Mês</label>
                <input id="mes" name="mes" type="month" value="<?php echo e($filters['mes'] ?? ''); ?>" class="w-full rounded-lg px-3 py-2.5 ring-1 ring-slate-300 focus:ring-2 focus:ring-gold">
            </div>
            <div class="flex items-end gap-2">
                <button class="rounded-xl bg-marian px-5 py-2.5 font-bold text-white hover:bg-marian-700">Filtrar</button>
                <a href="<?php echo e(route('galleries.index')); ?>" class="rounded-xl px-4 py-2.5 font-semibold text-marian underline">Limpar</a>
            </div>
        </form>

        <?php if($galleries->isEmpty()): ?>
            <p class="rounded-2xl bg-white p-10 text-center text-slate-500 ring-1 ring-slate-200">Nenhum álbum encontrado.</p>
        <?php else: ?>
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                <?php $__currentLoopData = $galleries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $gallery): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a href="<?php echo e(route('galleries.show', $gallery->slug)); ?>" class="group overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-200 transition hover:shadow-md">
                        <div class="aspect-video overflow-hidden bg-marian-50">
                            <img src="<?php echo e($gallery->coverSrc()); ?>" alt="" loading="lazy" decoding="async" class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
                        </div>
                        <div class="p-5">
                            <h2 class="font-serif text-lg font-semibold text-marian"><?php echo e($gallery->title); ?></h2>
                            <p class="mt-1 text-sm text-slate-600"><?php echo e($gallery->dateLabel()); ?> · <?php echo e($gallery->images_count); ?> <?php echo e($gallery->images_count === 1 ? 'foto' : 'fotos'); ?></p>
                            <?php if($gallery->community): ?> <p class="text-sm text-slate-500"><?php echo e($gallery->community->name); ?></p> <?php endif; ?>
                        </div>
                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <div class="mt-10"><?php echo e($galleries->links()); ?></div>
        <?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\franc\Downloads\portal-paroquial\resources\views/site/galleries/index.blade.php ENDPATH**/ ?>