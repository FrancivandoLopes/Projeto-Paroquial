<?php
    $user = auth()->user();
    $menu = [
        ['Painel', 'admin.dashboard', 'admin.dashboard', 'M3 12l9-9 9 9M5 10v10h5v-6h4v6h5V10'],
        ['Notícias e avisos', 'admin.posts.index', 'admin.posts.*', 'M4 5h16v14H4zM8 9h8M8 13h8'],
        ['Eventos', 'admin.events.index', 'admin.events.*', 'M5 4h14v16H5zM5 9h14M9 2v4M15 2v4'],
        ['Horários e reuniões', 'admin.schedules.index', 'admin.schedules.*', 'M12 6v6l4 2M3 12a9 9 0 1018 0 9 9 0 00-18 0'],
        ['Galeria de fotos', 'admin.galleries.index', 'admin.galleries.*', 'M4 5h16v14H4zM4 16l5-5 4 4 3-3 4 4'],
        ['Grupos e pastorais', 'admin.ministries.index', 'admin.ministries.*', 'M8 11a3 3 0 100-6 3 3 0 000 6zM2 20c0-3 3-5 6-5s6 2 6 5M16 11a3 3 0 100-6M18 15c2 .5 4 2 4 5'],
    ];
    $menuGeneral = [
        ['Comunidades', 'admin.communities.index', 'admin.communities.*', 'M3 21V9l9-6 9 6v12M9 21v-6h6v6'],
        ['Usuários e permissões', 'admin.users.index', 'admin.users.*', 'M12 12a4 4 0 100-8 4 4 0 000 8zM4 21c0-4 4-6 8-6s8 2 8 6'],
        ['Mensagens recebidas', 'admin.messages.index', 'admin.messages.*', 'M3 6h18v12H3zM3 6l9 7 9-7'],
        ['Configurações do portal', 'admin.settings.edit', 'admin.settings.*', 'M12 15a3 3 0 100-6 3 3 0 000 6zM19 12l2-1-2-4-2 1-2-1-1-2h-4l-1 2-2 1-2-1-2 4 2 1v2l-2 1 2 4 2-1 2 1 1 2h4l1-2 2-1 2 1 2-4-2-1z'],
    ];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title><?php echo $__env->yieldContent('title', 'Painel'); ?> · Administração</title>
    <link rel="icon" type="image/svg+xml" href="<?php echo e(asset('images/icon-pnsa.png')); ?>">
    <?php echo $__env->make('layouts.partials.assets', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
</head>
<body class="bg-slate-100 font-sans text-slate-800 antialiased">
<div class="min-h-screen lg:flex">

    
    <aside id="admin-menu" class="hidden bg-marian-900 text-marian-100 lg:flex lg:w-64 lg:shrink-0 lg:flex-col">
        <a href="<?php echo e(route('admin.dashboard')); ?>" class="flex items-center gap-3 px-5 py-5">
            <img src="<?php echo e(asset('images/icon-pnsa.png')); ?>" alt="" class="h-10 w-10">
            <span class="font-serif text-lg font-semibold leading-tight text-white">Painel<br><span class="text-sm font-normal text-gold">da Paróquia</span></span>
        </a>
        <nav class="flex-1 space-y-1 px-3 pb-4" aria-label="Menu do painel">
            <?php $__currentLoopData = $menu; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$label, $route, $pattern, $icon]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e(route($route)); ?>" class="<?php echo \Illuminate\Support\Arr::toCssClasses(['flex items-center gap-3 rounded-lg px-3 py-2.5 text-[0.95rem] transition', 'bg-gold text-marian-900 font-semibold' => request()->routeIs($pattern), 'hover:bg-marian-800' => ! request()->routeIs($pattern)]); ?>">
                    <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="<?php echo e($icon); ?>"/></svg>
                    <?php echo e($label); ?>

                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            <?php if($user->isGeneralAdmin()): ?>
                <p class="px-3 pb-1 pt-5 text-xs font-semibold uppercase tracking-widest text-gold/80">Administração geral</p>
                <?php $__currentLoopData = $menuGeneral; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$label, $route, $pattern, $icon]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a href="<?php echo e(route($route)); ?>" class="<?php echo \Illuminate\Support\Arr::toCssClasses(['flex items-center gap-3 rounded-lg px-3 py-2.5 text-[0.95rem] transition', 'bg-gold text-marian-900 font-semibold' => request()->routeIs($pattern), 'hover:bg-marian-800' => ! request()->routeIs($pattern)]); ?>">
                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="<?php echo e($icon); ?>"/></svg>
                        <?php echo e($label); ?>

                        <?php if($route === 'admin.messages.index' && $unreadMessages > 0): ?>
                            <span class="ml-auto rounded-full bg-red-600 px-2 py-0.5 text-xs font-bold text-white"><?php echo e($unreadMessages); ?></span>
                        <?php endif; ?>
                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php endif; ?>
        </nav>
        <div class="border-t border-marian-800 px-5 py-4 text-sm">
            <p class="font-semibold text-white"><?php echo e($user->name); ?></p>
            <p class="text-marian-200"><?php echo e($user->roleLabel()); ?></p>
            <div class="mt-3 flex items-center gap-4">
                <a href="<?php echo e(route('home')); ?>" target="_blank" class="underline decoration-gold underline-offset-4 hover:text-white">Ver o site</a>
                <form method="POST" action="<?php echo e(route('admin.logout')); ?>"><?php echo csrf_field(); ?>
                    <button class="underline decoration-gold underline-offset-4 hover:text-white">Sair</button>
                </form>
            </div>
        </div>
    </aside>

    <div class="min-w-0 flex-1">
        
        <header class="flex items-center justify-between bg-marian px-4 py-3 text-white lg:hidden">
            <span class="font-serif text-lg font-semibold">Painel da Paróquia</span>
            <button type="button" id="admin-menu-btn" class="rounded-lg border border-gold/60 px-3 py-1.5 text-sm font-semibold text-gold" aria-controls="admin-menu" aria-expanded="false">Menu</button>
        </header>

        <main class="mx-auto max-w-6xl px-4 py-8 sm:px-6 lg:px-8">
            <?php if(session('status')): ?>
                <div class="mb-6 rounded-lg border border-green-300 bg-green-50 px-4 py-3 text-green-900" role="status"><?php echo e(session('status')); ?></div>
            <?php endif; ?>
            <?php if($errors->any()): ?>
                <div class="mb-6 rounded-lg border border-red-300 bg-red-50 px-4 py-3 text-red-900" role="alert">
                    <p class="font-semibold">Confira os campos abaixo:</p>
                    <ul class="mt-1 list-disc pl-5 text-sm">
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($error); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
            <?php endif; ?>

            <?php echo $__env->yieldContent('content'); ?>
        </main>
    </div>
</div>

<script>
    document.getElementById('admin-menu-btn')?.addEventListener('click', function () {
        const menu = document.getElementById('admin-menu');
        const open = menu.classList.toggle('hidden') === false;
        this.setAttribute('aria-expanded', open);
    });
    document.querySelectorAll('form[data-confirm]').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            if (!confirm(form.dataset.confirm)) e.preventDefault();
        });
    });
</script>
<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\Users\franc\Downloads\portal-paroquial\resources\views/layouts/admin.blade.php ENDPATH**/ ?>