<?php ($hideSidebar = true); ?>
<?php $__env->startSection('content'); ?>
<div class="container mt-5">
    <h2 class="text-center mb-5">Akreditasi Program Studi</h2>
    <?php if($items->isEmpty()): ?>
        <div class="text-center text-muted py-5"><p>Data akreditasi belum tersedia.</p></div>
    <?php else: ?>
    <div class="row justify-content-center">
        <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h5 class="card-title mb-3"><?php echo e($item->nama_lembaga); ?></h5>
                    <p class="mb-2">
                        <strong>Nilai/Peringkat:</strong>
                        <span class="badge bg-success fs-6"><?php echo e($item->nilai); ?></span>
                    </p>
                    <p class="mb-2"><strong>Tahun:</strong> <?php echo e($item->tahun); ?></p>
                    <?php if($item->berlaku_sampai): ?>
                    <p class="mb-3"><strong>Berlaku Sampai:</strong> <?php echo e($item->berlaku_sampai->format('d F Y')); ?></p>
                    <?php endif; ?>
                    <?php if($item->sertifikat): ?>
                    <a href="<?php echo e(Storage::url($item->sertifikat)); ?>" target="_blank" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-file-earmark-text"></i> Lihat Sertifikat
                    </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.landing.index', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Alfiah\Downloads\PBL5-Prodi-updated (1)\PBL5-Prodi-updated\resources\views/akreditasi.blade.php ENDPATH**/ ?>