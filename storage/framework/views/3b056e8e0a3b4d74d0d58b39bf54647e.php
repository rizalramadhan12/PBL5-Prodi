<?php $__env->startSection('content'); ?>
<section id="berita-lainnya" class="berita-section services section m-0 pt-4">
    <div class="container section-title pb-5" data-aos="fade-up">
        <h2 class="m-0">Berita</h2>
    </div>
    <div class="container p-0 mt-0">
        <div class="row g-4 m-0 p-0">
            <?php if($beritas->isNotEmpty()): ?>
            <?php $__currentLoopData = $beritas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $berita): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="col-lg-6 col-md-12 mx-auto" data-aos="fade-up" data-aos-delay="100">
                    <a href="<?php echo e(route('berita-detail', $berita->id)); ?>" class="position-relative text-decoration-none text-black">  
                        <div class="service-item position-relative d-flex flex-row text-decoration-none gap-3">
                            <div class="row m-0 p-0">
                                <div class="col-12 col-md-3 mb-3 mb-md-0 m-0 p-0">
                                    <div class="img-container">
                                        <img src="<?php echo e(Storage::url($berita->image)); ?>" alt="">
                                    </div>
                                </div>
                                <div class="col-12 col-sm-9 text-start m-0 p-0 ps-0 ps-md-3">
                                    <h5 class="title fw-bold lh-sm mb-2 m-0 p-0"><?php echo e($berita->title); ?></h5>
                                    <p class="date lh-sm mb-3 m-0 p-0"><?php echo e($berita->formatted_date_dfy); ?></p>
                                    <p class="description m-0 p-0"><?php echo e(\Illuminate\Support\Str::limit(strip_tags($berita->description), 200)); ?></p>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php else: ?>
                <div class="col-lg-4 col-md-6 mx-auto" data-aos="fade-up" data-aos-delay="100">
                    <div class="service-item position-relative text-decoration-none">
                        <p class="text-center">Belum ada Berita yang tersedia.</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.landing.index', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Alfiah\Downloads\PBL5-Prodi-updated (1)\PBL5-Prodi-updated\resources\views/berita_lainnya.blade.php ENDPATH**/ ?>