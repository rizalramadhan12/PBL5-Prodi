<?php ($hideSidebar = true); ?>
<?php $__env->startSection('content'); ?>
<div class="container mt-5">
    <h2 class="text-center mb-5">Fasilitas</h2>
    <?php if($items->isEmpty()): ?>
        <div class="text-center text-muted py-5"><p>Data fasilitas belum tersedia.</p></div>
    <?php else: ?>
    <div class="row">
        <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="col-md-4 col-sm-6 mb-4">
            <div class="card h-100 shadow-sm">
                <?php if($item->image): ?>
                    <img src="<?php echo e(Storage::url($item->image)); ?>" class="card-img-top" alt="<?php echo e($item->nama); ?>"
                        style="height:260px; object-fit:cover; object-position:center top;">
                <?php else: ?>
                    <div style="height:260px;background:#e9ecef;display:flex;align-items:center;justify-content:center;">
                        <i class="bi bi-building" style="font-size:4rem;color:#adb5bd;"></i>
                    </div>
                <?php endif; ?>
                <div class="card-body">
                    <h6 class="card-title fw-semibold"><?php echo e($item->nama); ?></h6>
                    <?php if($item->deskripsi): ?>
                        <p class="card-text text-muted small"><?php echo e($item->deskripsi); ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.landing.index', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Alfiah\Downloads\PBL5-Prodi-updated (1)\PBL5-Prodi-updated\resources\views/fasilitas_lab_kimia.blade.php ENDPATH**/ ?>