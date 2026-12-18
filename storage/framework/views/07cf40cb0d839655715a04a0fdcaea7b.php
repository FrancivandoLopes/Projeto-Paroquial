<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $__env->yieldContent('code'); ?> · <?php echo $__env->yieldContent('title'); ?></title>
    <style>
        body { margin: 0; min-height: 100vh; display: flex; align-items: center; justify-content: center; background: #fbf8f1; font-family: system-ui, sans-serif; color: #334155; text-align: center; padding: 1.5rem; }
        .card { max-width: 32rem; }
        .code { font-size: 4.5rem; font-weight: 700; color: #062173; line-height: 1; }
        .bar { height: 4px; width: 5rem; background: #D9AF0D; margin: 1rem auto; }
        h1 { color: #062173; font-size: 1.6rem; margin: 0 0 .5rem; }
        a { display: inline-block; margin-top: 1.25rem; background: #D9AF0D; color: #041656; font-weight: 700; padding: .75rem 1.5rem; border-radius: .75rem; text-decoration: none; }
    </style>
</head>
<body>
    <div class="card">
        <div class="code"><?php echo $__env->yieldContent('code'); ?></div>
        <div class="bar"></div>
        <h1><?php echo $__env->yieldContent('title'); ?></h1>
        <p><?php echo $__env->yieldContent('message'); ?></p>
        <a href="<?php echo e(url('/')); ?>">Voltar ao início</a>
    </div>
</body>
</html>
<?php /**PATH C:\Users\franc\Downloads\portal-paroquial\resources\views/errors/layout.blade.php ENDPATH**/ ?>