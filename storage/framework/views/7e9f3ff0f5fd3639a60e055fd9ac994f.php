<?php ($hideSidebar = true); ?>
<?php $__env->startSection('content'); ?>
<div class="container mt-5">
    <h2 class="text-center mb-5">PLP &amp; Admin</h2>

    <h4 class="mb-4">PLP (Pranata Laboratorium Pendidikan)</h4>
    <div class="row mb-5">
        <?php $__empty_1 = true; $__currentLoopData = $plps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="col-md-3 col-sm-6 mb-4">
            <div class="card text-center h-100 shadow-sm">
                <?php if($item->image): ?>
                    <div style="height:200px;background:#f8f9fa;display:flex;align-items:center;justify-content:center;overflow:hidden;">
                        <img src="<?php echo e(Storage::url($item->image)); ?>" alt="<?php echo e($item->nama); ?>" style="max-height:200px;max-width:100%;object-fit:contain;">
                    </div>
                <?php else: ?>
                    <div style="height:200px;background:#e9ecef;display:flex;align-items:center;justify-content:center;">
                        <i class="bi bi-person-fill" style="font-size:3.5rem;color:#adb5bd;"></i>
                    </div>
                <?php endif; ?>
                <div class="card-body">
                    <h6 class="card-title mb-1"><?php echo e($item->nama); ?></h6>
                    <?php if($item->nip): ?>
                        <p class="text-muted small mb-0">NIP: <?php echo e($item->nip); ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="col-12 text-muted"><p>Data PLP belum tersedia.</p></div>
        <?php endif; ?>
    </div>

    <h4 class="mb-4">Admin</h4>
    <div class="row">
        <?php $__empty_1 = true; $__currentLoopData = $admins; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="col-md-3 col-sm-6 mb-4">
            <div class="card text-center h-100 shadow-sm">
                <?php if($item->image): ?>
                    <div style="height:200px;background:#f8f9fa;display:flex;align-items:center;justify-content:center;overflow:hidden;">
                        <img src="<?php echo e(Storage::url($item->image)); ?>" alt="<?php echo e($item->nama); ?>" style="max-height:200px;max-width:100%;object-fit:contain;">
                    </div>
                <?php else: ?>
                    <div style="height:200px;background:#e9ecef;display:flex;align-items:center;justify-content:center;">
                        <i class="bi bi-person-fill" style="font-size:3.5rem;color:#adb5bd;"></i>
                    </div>
                <?php endif; ?>
                <div class="card-body">
                    <h6 class="card-title mb-1"><?php echo e($item->nama); ?></h6>
                    <?php if($item->nip): ?>
                        <p class="text-muted small mb-0">NIP: <?php echo e($item->nip); ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="col-12 text-muted"><p>Data Admin belum tersedia.</p></div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.landing.index', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Alfiah\Downloads\PBL5-Prodi-updated (1)\PBL5-Prodi-updated\resources\views/plp_admin.blade.php ENDPATH**/ ?>