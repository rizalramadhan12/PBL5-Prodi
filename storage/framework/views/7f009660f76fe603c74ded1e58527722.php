<?php ($hideSidebar = true); ?>
<?php $__env->startSection('content'); ?>
<div class="container mt-5">
    <h2 class="text-center mb-5">Dosen</h2>
    <div class="row">
        <?php $__empty_1 = true; $__currentLoopData = $dosens; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dosen): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="col-md-3 col-sm-6 mb-4">
            <div class="card text-center h-100 shadow-sm">
                <?php if($dosen->image): ?>
                    <div style="background:#f8f9fa;height:280px;display:flex;align-items:center;justify-content:center;overflow:hidden;">
                        <img src="<?php echo e(Storage::url($dosen->image)); ?>" alt="<?php echo e($dosen->nama); ?>" style="max-height:280px;max-width:100%;object-fit:contain;">
                    </div>
                <?php else: ?>
                    <div style="height:280px;background:#e9ecef;display:flex;align-items:center;justify-content:center;">
                        <i class="bi bi-person-fill" style="font-size:4rem;color:#adb5bd;"></i>
                    </div>
                <?php endif; ?>
                <div class="card-body">
                    <h6 class="card-title mb-1"><?php echo e($dosen->nama); ?></h6>
                    <?php if($dosen->nip): ?>
                        <span class="badge bg-success-subtle text-success small">NIP: <?php echo e($dosen->nip); ?></span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="col-12 text-center text-muted py-5">
            <p>Data dosen belum tersedia.</p>
        </div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.landing.index', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Alfiah\Downloads\PBL5-Prodi-updated (1)\PBL5-Prodi-updated\resources\views/dosen.blade.php ENDPATH**/ ?>