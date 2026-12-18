<?php
    $isGroup = $type === 'grupo';
    $listRoute = $isGroup ? route('groups.index') : route('pastorals.index');
    $listLabel = $isGroup ? 'Grupos' : 'Pastorais e Movimentos';
?>

<?php $__env->startSection('title', $ministry->name); ?>
<?php $__env->startSection('meta_description', $ministry->short_description ?: $ministry->name.' — '.setting('parish_name')); ?>
<?php if($ministry->has_image): ?>
    <?php $__env->startSection('og_image', $ministry->image_src); ?>
<?php endif; ?>

<?php $__env->startSection('content'); ?>
    <?php if (isset($component)) { $__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-header','data' => ['title' => $ministry->name,'eyebrow' => $listLabel,'subtitle' => $ministry->short_description]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($ministry->name),'eyebrow' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($listLabel),'subtitle' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($ministry->short_description)]); ?>
        <a href="<?php echo e($listRoute); ?>" class="mt-4 inline-block text-sm font-semibold text-gold underline underline-offset-4 hover:text-gold-200">← Voltar para <?php echo e($listLabel); ?></a>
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
        <div class="grid gap-10 lg:grid-cols-3">
            <div class="space-y-10 lg:col-span-2">
                <?php if($ministry->has_image): ?>
                    <img src="<?php echo e($ministry->image_src); ?>" alt="<?php echo e($ministry->name); ?>" class="w-full rounded-2xl object-cover shadow-sm ring-1 ring-slate-200">
                <?php endif; ?>

                <?php if(filled($ministry->description)): ?>
                    <section>
                        <h2 class="mb-4 font-serif text-2xl font-semibold text-marian">Quem somos</h2>
                        <div class="rich"><?php echo e(rich($ministry->description)); ?></div>
                    </section>
                <?php endif; ?>

                <?php if(filled($ministry->purpose)): ?>
                    <section>
                        <h2 class="mb-4 font-serif text-2xl font-semibold text-marian"><?php echo e($isGroup ? 'Finalidade' : 'Objetivo e missão'); ?></h2>
                        <div class="rich"><?php echo e(rich($ministry->purpose)); ?></div>
                    </section>
                <?php endif; ?>

                <?php if(filled($ministry->how_to_join)): ?>
                    <section class="rounded-2xl border-l-4 border-gold bg-white p-6 shadow-sm ring-1 ring-slate-200">
                        <h2 class="mb-3 font-serif text-2xl font-semibold text-marian">Quer participar?</h2>
                        <div class="rich"><?php echo e(rich($ministry->how_to_join)); ?></div>
                    </section>
                <?php endif; ?>

                <?php if(blank($ministry->description) && blank($ministry->purpose)): ?>
                    <p class="text-slate-500">Em breve teremos mais informações sobre este grupo.</p>
                <?php endif; ?>

                <?php if($schedules->isNotEmpty()): ?>
                    <section>
                        <h2 class="mb-4 font-serif text-2xl font-semibold text-marian">Reuniões e encontros</h2>
                        <?php if (isset($component)) { $__componentOriginal6a57d0e18d7c1354af1475a30d19aaf1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal6a57d0e18d7c1354af1475a30d19aaf1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.schedule-table','data' => ['schedules' => $schedules,'showCommunity' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('schedule-table'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['schedules' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($schedules),'show-community' => true]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal6a57d0e18d7c1354af1475a30d19aaf1)): ?>
<?php $attributes = $__attributesOriginal6a57d0e18d7c1354af1475a30d19aaf1; ?>
<?php unset($__attributesOriginal6a57d0e18d7c1354af1475a30d19aaf1); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal6a57d0e18d7c1354af1475a30d19aaf1)): ?>
<?php $component = $__componentOriginal6a57d0e18d7c1354af1475a30d19aaf1; ?>
<?php unset($__componentOriginal6a57d0e18d7c1354af1475a30d19aaf1); ?>
<?php endif; ?>
                    </section>
                <?php endif; ?>

                <?php if($posts->isNotEmpty()): ?>
                    <section>
                        <h2 class="mb-4 font-serif text-2xl font-semibold text-marian">Notícias</h2>
                        <div class="grid gap-6 sm:grid-cols-2">
                            <?php $__currentLoopData = $posts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php if (isset($component)) { $__componentOriginal14b498b52c33a1421ff8895e4557790f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal14b498b52c33a1421ff8895e4557790f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.post-card','data' => ['post' => $post]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('post-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['post' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($post)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal14b498b52c33a1421ff8895e4557790f)): ?>
<?php $attributes = $__attributesOriginal14b498b52c33a1421ff8895e4557790f; ?>
<?php unset($__attributesOriginal14b498b52c33a1421ff8895e4557790f); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal14b498b52c33a1421ff8895e4557790f)): ?>
<?php $component = $__componentOriginal14b498b52c33a1421ff8895e4557790f; ?>
<?php unset($__componentOriginal14b498b52c33a1421ff8895e4557790f); ?>
<?php endif; ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </section>
                <?php endif; ?>

                <?php if($galleries->isNotEmpty()): ?>
                    <section>
                        <h2 class="mb-4 font-serif text-2xl font-semibold text-marian">Fotografias das atividades</h2>
                        <div class="grid gap-4 sm:grid-cols-2">
                            <?php $__currentLoopData = $galleries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $gallery): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <a href="<?php echo e(route('galleries.show', $gallery->slug)); ?>" class="group overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-200">
                                    <div class="aspect-video overflow-hidden">
                                        <img src="<?php echo e($gallery->coverSrc()); ?>" alt="" loading="lazy" decoding="async" class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
                                    </div>
                                    <p class="p-4 font-serif font-semibold text-marian"><?php echo e($gallery->title); ?></p>
                                </a>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </section>
                <?php endif; ?>
            </div>

            <aside class="space-y-6">
                <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <h2 class="font-serif text-xl font-semibold text-marian">Onde atua</h2>
                    <?php if($ministry->communities->isEmpty()): ?>
                        <p class="mt-3 text-slate-500">Informação em atualização.</p>
                    <?php else: ?>
                        <ul class="mt-3 space-y-1.5">
                            <?php $__currentLoopData = $ministry->communities->sortBy('sort_order'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $community): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li><a href="<?php echo e(route('communities.show', $community->slug)); ?>" class="text-marian underline decoration-gold decoration-2 underline-offset-4"><?php echo e($community->name); ?></a></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    <?php endif; ?>
                </div>

                <?php if($ministry->show_contact && ($ministry->contact_name || $ministry->contact_phone || $ministry->contact_email)): ?>
                    <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                        <h2 class="font-serif text-xl font-semibold text-marian">Contato</h2>
                        <dl class="mt-3 space-y-2 text-slate-700">
                            <?php if($ministry->contact_name): ?> <div><dt class="text-sm font-semibold text-gold-800">Responsável</dt><dd><?php echo e($ministry->contact_name); ?></dd></div> <?php endif; ?>
                            <?php if($ministry->contact_phone): ?> <div><dt class="text-sm font-semibold text-gold-800">Telefone</dt><dd><?php echo e($ministry->contact_phone); ?></dd></div> <?php endif; ?>
                            <?php if($ministry->contact_email): ?> <div><dt class="text-sm font-semibold text-gold-800">E-mail</dt><dd><a class="underline" href="mailto:<?php echo e($ministry->contact_email); ?>"><?php echo e($ministry->contact_email); ?></a></dd></div> <?php endif; ?>
                        </dl>
                    </div>
                <?php endif; ?>

                <?php if($events->isNotEmpty()): ?>
                    <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                        <h2 class="font-serif text-xl font-semibold text-marian">Próximos eventos</h2>
                        <ul class="mt-3 space-y-3">
                            <?php $__currentLoopData = $events; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $event): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li>
                                    <a href="<?php echo e(route('events.show', $event->slug)); ?>" class="font-semibold text-marian hover:underline"><?php echo e($event->title); ?></a>
                                    <p class="text-sm text-slate-600"><?php echo e($event->starts_at->translatedFormat('d/m, l')); ?> · <?php echo e(format_time($event->starts_at)); ?></p>
                                </li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    </div>
                <?php endif; ?>
            </aside>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\franc\Downloads\portal-paroquial\resources\views/site/ministries/show.blade.php ENDPATH**/ ?>