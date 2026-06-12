<?php $__env->startSection('content'); ?>
<section id="berita-detail" class="detail-section services section m-0 pt-4">
    <div class="container p-0 mt-0">
        <div class="img-content mb-3">
            <img src="<?php echo e(Storage::url($berita->image)); ?>" alt="">
        </div>
        <h3 class="fw-bold">
            <?php echo e($berita->title); ?>

        </h3>
        <p class="m-0 p-0 mb-4"><?php echo e($berita->formatted_date_dfy); ?></p>
        <p class="lh-sm m-0 p-0"><?php echo $berita->description; ?></p>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.landing.index', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Alfiah\Downloads\PBL5-Prodi-updated (1)\PBL5-Prodi-updated\resources\views/berita_detail.blade.php ENDPATH**/ ?>