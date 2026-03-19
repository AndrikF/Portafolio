

<?php $__env->startSection('title', 'Habilidades'); ?>

<?php $__env->startSection('content'); ?>
<h1 class="text-2xl font-semibold mb-6">Habilidades</h1>
<p class="text-sm text-slate-300 mb-6 max-w-2xl">
    Combinación de habilidades técnicas y blandas que me permiten desarrollar soluciones completas y trabajar de forma
    efectiva con equipos multidisciplinarios.
</p>

<div class="grid md:grid-cols-2 gap-6">
    <section>
        <h2 class="text-lg font-semibold mb-3 text-brand-400">Habilidades técnicas</h2>
        <ul class="space-y-2 text-sm text-slate-200 list-disc list-inside">
            <li>Desarrollo de software con Python, JavaScript, PHP y TypeScript.</li>
            <li>Diseño y desarrollo web con HTML5, CSS3, Angular y Node.js.</li>
            <li>Desarrollo móvil con Flutter e Ionic.</li>
            <li>Gestión y administración de bases de datos con MySQL y SQL Server.</li>
            <li>Creación de aplicaciones de escritorio multiplataforma con Electron.</li>
            <li>Implementación y despliegue de soluciones en la nube con AWS.</li>
            <li>Gestión de versiones con Git y GitHub.</li>
        </ul>
    </section>

    <section>
        <h2 class="text-lg font-semibold mb-3 text-brand-400">Habilidades blandas</h2>
        <ul class="space-y-2 text-sm text-slate-200 list-disc list-inside">
            <li>Adaptabilidad ante nuevas tecnologías.</li>
            <li>Capacidad de aprendizaje continuo.</li>
            <li>Pensamiento analítico y resolución de problemas.</li>
            <li>Trabajo en equipo y colaboración.</li>
            <li>Responsabilidad y organización.</li>
        </ul>
    </section>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Andrik\Videos\po\portafolio\resources\views/portfolio/skills.blade.php ENDPATH**/ ?>