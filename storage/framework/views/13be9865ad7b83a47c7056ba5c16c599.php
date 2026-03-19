<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $__env->yieldContent('title', 'Portafolio'); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            400: '#60a5fa',
                            500: '#3b82f6',
                            600: '#2563eb',
                        },
                    },
                },
            },
        };
    </script>
</head>
<body class="bg-black text-slate-100 min-h-screen flex flex-col">
<header class="border-b border-slate-800/80 bg-black/80 backdrop-blur sticky top-0 z-20">
    <nav class="max-w-5xl mx-auto flex items-center justify-between py-3 px-4">
        <a href="<?php echo e(route('home')); ?>" class="font-semibold tracking-tight text-lg text-brand-400"><?php echo e(config('app.name', 'Mi Portafolio')); ?></a>
        <ul class="flex gap-4 text-sm">
            <li><a href="<?php echo e(route('home')); ?>" class="hover:text-brand-400 transition">Inicio</a></li>
            <li><a href="<?php echo e(route('projects')); ?>" class="hover:text-brand-400 transition">Proyectos</a></li>
            <li><a href="<?php echo e(route('skills')); ?>" class="hover:text-brand-400 transition">Habilidades</a></li>
            <li><a href="<?php echo e(route('contact')); ?>" class="hover:text-brand-400 transition">Contacto</a></li>
        </ul>
    </nav>
</header>
<main class="flex-1 max-w-5xl mx-auto w-full px-4 py-8">
    <?php echo $__env->yieldContent('content'); ?>
</main>
<footer class="border-t border-slate-800/80 text-xs text-slate-400 py-4 mt-8">
    <div class="max-w-5xl mx-auto px-4 flex items-center justify-between">
        <span>&copy; <?php echo e(date('Y')); ?> Mi Portafolio</span>
        <span>Desarrollado con Laravel</span>
    </div>
</footer>
</body>
</html>
<?php /**PATH C:\Users\Andrik\Videos\po\portafolio\resources\views/layouts/app.blade.php ENDPATH**/ ?>