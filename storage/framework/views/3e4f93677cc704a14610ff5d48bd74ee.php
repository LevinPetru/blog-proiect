

<?php $__env->startSection('content'); ?>
    <div class="mb-4">
        <a href="<?php echo e(route('articole.index')); ?>" class="btn btn-secondary">Inapoi la lista</a>
    </div>

    <article>
        <h1><?php echo e($articol->titlu ?? 'Articol'); ?></h1>
        <small class="text-muted">
            Creat: <?php echo e(date('d.m.Y H:i', strtotime($articol->created_at))); ?>

        </small>

        <hr>

        <div class="mt-4 mb-4" style="white-space: pre-wrap;">
            <?php echo e($articol->continut); ?>

        </div>

        <hr>

        <div>
            <a href="<?php echo e(route('articole.edit', $articol->id)); ?>" class="btn btn-warning">Editeaza</a>
            <form action="<?php echo e(route('articole.destroy', $articol->id)); ?>" method="POST" style="display:inline">
                <?php echo csrf_field(); ?> 
                <?php echo method_field('DELETE'); ?>
                <button type="submit" class="btn btn-danger" onclick="return confirm('Esti sigur?')">Sterge</button>
            </form>
        </div>
    </article>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\IP Gimnaziul\blog-proiect\resources\views/articole/show.blade.php ENDPATH**/ ?>