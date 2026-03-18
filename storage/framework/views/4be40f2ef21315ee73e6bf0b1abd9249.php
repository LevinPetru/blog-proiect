

<?php $__env->startSection('content'); ?>
    <?php if(session('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?php echo e(session('success')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="d-flex justify-content-between mb-3">
        <h1>Toate Articolele</h1>
        <a href="<?php echo e(route('articole.create')); ?>" class="btn btn-success">Articol Nou</a>
    </div>

    <?php if($articole->count()): ?>
        <table class="table table-striped">
            <thead class="table-dark">
                <tr>
                    <th>Titlu</th>
                    <th>Data Crearii</th>
                    <th>Actiuni</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $articole; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $articol): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td><a href="<?php echo e(route('articole.show', $articol)); ?>" class="text-decoration-none"><?php echo e($articol->titlu); ?></a></td>
                    <td><?php echo e($articol->created_at->format('d.m.Y H:i')); ?></td>
                    <td>
                        <a href="<?php echo e(route('articole.show', $articol)); ?>" class="btn btn-sm btn-info">Vizualizeaza</a>
                        <a href="<?php echo e(route('articole.edit', $articol)); ?>" class="btn btn-sm btn-warning">Editeaza</a>
                        <form action="<?php echo e(route('articole.destroy', $articol)); ?>" method="POST" style="display:inline">
                            <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Esti sigur?')">Sterge</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="alert alert-info">
            Nu sunt articole. <a href="<?php echo e(route('articole.create')); ?>" class="alert-link">Creeaza prima articol</a>
        </div>
    <?php endif; ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\IP Gimnaziul\blog-proiect\resources\views/articole/index.blade.php ENDPATH**/ ?>