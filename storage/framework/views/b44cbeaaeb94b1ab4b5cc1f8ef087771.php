<?php ($hideSidebar = true); ?>
<?php $__env->startSection('content'); ?>
<div class="container mt-5">
    <h2 class="text-center mb-5">Informasi Beasiswa</h2>

    <?php if($aktif->isNotEmpty()): ?>
    <h4 class="mb-3 text-success">Beasiswa Aktif / Sedang Dibuka</h4>
    <div class="row mb-5">
        <?php $__currentLoopData = $aktif; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm border-success">
                <div class="card-header bg-success text-white">
                    <h6 class="mb-0"><?php echo e($item->nama_beasiswa); ?></h6>
                </div>
                <div class="card-body">
                    <p class="mb-1"><strong>Penyelenggara:</strong> <?php echo e($item->penyelenggara); ?></p>
                    <?php if($item->batas_pendaftaran): ?>
                    <p class="mb-2"><strong>Batas Daftar:</strong>
                        <span class="text-danger"><?php echo e($item->batas_pendaftaran->format('d F Y')); ?></span>
                    </p>
                    <?php endif; ?>
                    <?php if($item->deskripsi): ?>
                        <p class="card-text small" style="text-align:justify;"><?php echo e($item->deskripsi); ?></p>
                    <?php endif; ?>
                    <?php if($item->persyaratan): ?>
                        <p class="mb-1"><strong>Persyaratan:</strong></p>
                        <ol class="small text-muted ps-3">
                            <?php $__currentLoopData = explode('.', $item->persyaratan); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $syarat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php if(trim($syarat)): ?>
                                <li><?php echo e(trim($syarat)); ?></li>
                                <?php endif; ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ol>
                    <?php endif; ?>
                    <?php if($item->link_pendaftaran): ?>
                        <a href="<?php echo e($item->link_pendaftaran); ?>" target="_blank" class="btn btn-success btn-sm mt-2">
                            Daftar Sekarang
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <?php endif; ?>

    <?php if($nonAktif->isNotEmpty()): ?>
    <h4 class="mb-3 text-black">Beasiswa Lainnya</h4>
    <div class="row">
        <?php $__currentLoopData = $nonAktif; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm">
                <div class="card-header bg-secondary text-white">
                    <h6 class="mb-0 text-white"><?php echo e($item->nama_beasiswa); ?></h6>
                </div>
                <div class="card-body">
                    <p class="mb-1"><strong>Penyelenggara:</strong> <?php echo e($item->penyelenggara); ?></p>
                    <?php if($item->deskripsi): ?>
                        <p class="card-text small" style="text-align:justify;"><?php echo e($item->deskripsi); ?></p>
                    <?php endif; ?>
                    <?php if($item->persyaratan): ?>
                        <ol class="small text-muted ps-3">
                            <?php $__currentLoopData = explode('.', $item->persyaratan); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $syarat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php if(trim($syarat)): ?>
                                <li><?php echo e(trim($syarat)); ?></li>
                                <?php endif; ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ol>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <?php endif; ?>

    <?php if($aktif->isEmpty() && $nonAktif->isEmpty()): ?>
    <div class="text-center text-muted py-5"><p>Data beasiswa belum tersedia.</p></div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.landing.index', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Alfiah\Downloads\PBL5-Prodi-updated (1)\PBL5-Prodi-updated\resources\views/informasi_beasiswa.blade.php ENDPATH**/ ?>