

<?php $__env->startSection('title', 'Proyectos'); ?>

<?php $__env->startSection('content'); ?>
<h1 class="text-2xl font-semibold mb-6">Proyectos</h1>
<p class="text-sm text-slate-300 mb-6 max-w-2xl">
    Aquí se muestran los proyectos más relevantes en los que has trabajado. Puedes editar esta lista en la base de datos o en el seeder para adaptarla a tu experiencia real.
</p>

<div class="space-y-4">
    <?php $__empty_1 = true; $__currentLoopData = $projects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $project): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <article class="border border-slate-800 rounded-lg p-4 bg-slate-900/40">
            <h2 class="font-semibold text-lg mb-1"><?php echo e($project->title); ?></h2>
            <p class="text-xs text-slate-400 mb-1"><?php echo e($project->role); ?></p>
            <p class="text-sm text-slate-300 mb-2"><?php echo e($project->short_description); ?></p>

            <?php if($project->tech_stack): ?>
                <p class="text-xs text-slate-400 mb-2">Tecnologías: <?php echo e($project->tech_stack); ?></p>
            <?php endif; ?>

            <div class="flex flex-wrap gap-3 text-xs mt-2">
                <?php if($project->github_url): ?>
                    <a href="<?php echo e($project->github_url); ?>" target="_blank" class="text-brand-400 hover:underline">Código fuente</a>
                <?php endif; ?>
                <?php if($project->live_url): ?>
                    <a href="<?php echo e($project->live_url); ?>" target="_blank" class="text-brand-400 hover:underline">Ver en producción</a>
                <?php endif; ?>
            </div>
        </article>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <p class="text-sm text-slate-300">Aún no hay proyectos cargados.</p>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Andrik\Videos\po\portafolio\resources\views/portfolio/projects.blade.php ENDPATH**/ ?>