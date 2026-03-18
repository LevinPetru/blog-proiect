

<?php $__env->startSection('content'); ?>
    <h2>Editeaza Articol</h2>
    <form action="<?php echo e(route('articole.update', $articol->id)); ?>" method="POST">
        <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
        <div class="mb-3">
            <label>Titlu</label>
            <input type="text" name="titlu" class="form-control" value="<?php echo e($articol->titlu); ?>" required>
        </div>
        <div class="mb-3">
            <label>Continut</label>
            <textarea name="continut" class="form-control" rows="5" required><?php echo e($articol->continut); ?></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Actualizeaza</button>
        <a href="<?php echo e(route('articole.index')); ?>" class="btn btn-secondary">Anuleaza</a>
    </form>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\IP Gimnaziul\blog-proiect\resources\views/articole/edit.blade.php ENDPATH**/ ?>