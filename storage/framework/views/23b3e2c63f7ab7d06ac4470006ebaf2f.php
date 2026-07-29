

<?php $__env->startSection('titulo', $titulo); ?>

<?php $__env->startSection('conteudo'); ?>
<h2 class="mb-4 text-secondary"><?php echo e($titulo); ?></h2>
<div class="row row-cols-1 row-cols-md-3 g-4">
    <div class="col">
        <div class="card h-100 shadow-sm">
            <div class="card-body">
                <h5 class="card-title">Rotas Web</h5>
                <p class="card-text">Entenda como o Laravel direciona URLs para controladores simples.</p>
            </div>
        </div>
    </div>
    <div class="col">
        <div class="card h-100 shadow-sm">
            <div class="card-body">
                <h5 class="card-title">Templates Blade</h5>
                <p class="card-text">Herança de layouts com extends, yield e section.</p>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.main', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\sesi2a\xampp\htdocs\SPRINT 9\LARAVEL\Painel_admin\resources\views/paginas/home.blade.php ENDPATH**/ ?>