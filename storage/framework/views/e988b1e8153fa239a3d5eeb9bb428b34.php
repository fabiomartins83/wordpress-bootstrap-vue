<div class="card border-secondary my-3">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><?php echo e($saudacao); ?>! Painel Server-Side (Laravel Blade)</span>
        <span class="badge bg-success">Acorn Online</span>
    </div>

    <div class="card-body">
        <div class="alert alert-success mb-3">
            <p class="mb-1"><strong><?php echo e($mensagem); ?></strong></p>

            <?php if($mostrarSite): ?>
                <small>Site: <?php echo e($nomeSite); ?></small>
            <?php endif; ?>
        </div>

        <div class="row g-2">
            <?php $__currentLoopData = $metricas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rotulo => $valor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="col-6 col-md-3">
                    <div class="p-2 border rounded bg-light text-center">
                        <small class="text-muted d-block"><?php echo e($rotulo); ?></small>
                        <strong><?php echo e($valor); ?></strong>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</div><?php /**PATH C:\xampp\htdocs\fabio\modelo-wordpress-laravel\resources\views/teste.blade.php ENDPATH**/ ?>