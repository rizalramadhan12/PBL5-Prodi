<?php ($hideSidebar = true); ?>
<?php $__env->startSection('content'); ?>
<div class="container mt-5">
    <h2 class="text-center mb-5">Struktur Organisasi</h2>
    <?php if($items->isEmpty()): ?>
        <div class="text-center text-muted py-5"><p>Data struktur organisasi belum tersedia.</p></div>
    <?php else: ?>
    <div class="row justify-content-center">
        <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="col-md-3 col-sm-6 mb-4">
            <div class="card text-center h-100 shadow-sm">
                <?php if($item->image): ?>
                    <img src="<?php echo e(Storage::url($item->image)); ?>" class="card-img-top" alt="<?php echo e($item->nama); ?>" style="height:200px;object-fit:cover;">
                <?php else: ?>
                    <div style="height:200px;background:#e9ecef;display:flex;align-items:center;justify-content:center;">
                        <i class="bi bi-person-fill" style="font-size:3.5rem;color:#adb5bd;"></i>
                    </div>
                <?php endif; ?>
                <div class="card-body">
                    <h6 class="card-title mb-1"><?php echo e($item->nama); ?></h6>
                    <p class="text-muted small mb-0"><?php echo e($item->jabatan); ?></p>
                </div>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.landing.index', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Alfiah\Downloads\PBL5-Prodi-updated (1)\PBL5-Prodi-updated\resources\views/struktur_organisasi.blade.php ENDPATH**/ ?>