
<?php ($hideSidebar = true); ?>
<?php $__env->startSection('content'); ?>
<div class="container mt-5">
    <h2 class="text-center mb-5">Prestasi Mahasiswa</h2>
    <?php if($data->isEmpty()): ?>
        <div class="text-center text-muted py-5"><p>Data prestasi mahasiswa belum tersedia.</p></div>
    <?php else: ?>
        <div class="row g-4">
            <?php $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-md-6 col-lg-4">
                <div class="card shadow-sm h-100">
                    <?php if($item->image): ?>
                        <img src="<?php echo e(Storage::url($item->image)); ?>" class="card-img-top" style="height:200px;object-fit:cover;" alt="<?php echo e($item->judul_prestasi); ?>">
                    <?php else: ?>
                        <div class="bg-secondary text-white d-flex align-items-center justify-content-center" style="height:200px;">
                            <i class="bi bi-trophy fs-1"></i>
                        </div>
                    <?php endif; ?>
                    <div class="card-body">
                        <h5 class="card-title"><?php echo e($item->judul_prestasi); ?></h5>
                        <p class="card-text mb-1"><strong>Mahasiswa:</strong> <?php echo e($item->nama_mahasiswa); ?></p>
                        <p class="card-text mb-1"><strong>Penghargaan:</strong> <?php echo e($item->penghargaan); ?></p>
                        <?php if($item->penyelenggara): ?>
                            <p class="card-text mb-1"><strong>Penyelenggara:</strong> <?php echo e($item->penyelenggara); ?></p>
                        <?php endif; ?>
                        <div class="mt-2 d-flex gap-2 flex-wrap">
                            <span class="badge bg-success"><?php echo e($item->tingkat); ?></span>
                            <span class="badge bg-secondary"><?php echo e($item->tahun); ?></span>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.landing.index', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Alfiah\Downloads\PBL5-Prodi-updated (1)\PBL5-Prodi-updated\resources\views/prestasi-mahasiswa.blade.php ENDPATH**/ ?>