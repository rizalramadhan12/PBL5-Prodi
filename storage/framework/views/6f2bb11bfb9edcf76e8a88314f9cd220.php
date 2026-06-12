<?php ($hideSidebar = true); ?>
<?php $__env->startSection('content'); ?>
<div class="container mt-5">
    <h2 class="text-center mb-5">Kurikulum Program Studi</h2>
    <?php if($items->isEmpty()): ?>
        <div class="text-center text-muted py-5"><p>Data kurikulum belum tersedia.</p></div>
    <?php else: ?>
        <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $semester => $mks): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-dark text-white">
           <h5 class="mb-0 text-white">Semester <?php echo e($semester); ?></h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered align-middle text-center mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Kode MK</th>
                                <th class="text-start">Nama Mata Kuliah</th>
                                <th>SKS</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $mks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $mk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td><?php echo e($i + 1); ?></td>
                                <td><code><?php echo e($mk->kode_mk); ?></code></td>
                                <td class="text-start"><?php echo e($mk->nama_mk); ?></td>
                                <td><span class="badge bg-info text-dark"><?php echo e($mk->sks); ?> SKS</span></td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.landing.index', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Alfiah\Downloads\PBL5-Prodi-updated (1)\PBL5-Prodi-updated\resources\views/kurikulum.blade.php ENDPATH**/ ?>