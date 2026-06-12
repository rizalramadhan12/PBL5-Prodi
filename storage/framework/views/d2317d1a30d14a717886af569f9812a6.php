<?php $__env->startSection('content'); ?>

<div class="mb-3">
    <h2 class="mb-1">Selamat datang, <?php echo e(Auth::user()->name); ?>!</h2>
    <p class="text-muted">Kelola seluruh konten website Program Studi THP dari dasbor ini.</p>
</div>


<div class="row">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded p-3 bg-primary bg-opacity-10 text-primary" style="font-size:1.5rem;">📰</div>
                <div>
                    <div class="text-muted small">Total Berita</div>
                    <div class="fs-4 fw-bold"><?php echo e(\App\Models\Berita::count()); ?></div>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0 pt-0">
                <a href="<?php echo e(route('admin.berita.index')); ?>" class="btn btn-sm btn-primary w-100">Kelola Berita</a>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded p-3 bg-warning bg-opacity-10 text-warning" style="font-size:1.5rem;">👨‍🏫</div>
                <div>
                    <div class="text-muted small">Dosen</div>
                    <div class="fs-4 fw-bold"><?php echo e(\App\Models\Dosen::count()); ?></div>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0 pt-0">
                <a href="<?php echo e(route('admin.dosen.index')); ?>" class="btn btn-sm btn-warning w-100">Kelola Dosen</a>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded p-3 bg-info bg-opacity-10 text-info" style="font-size:1.5rem;">👷</div>
                <div>
                    <div class="text-muted small">PLP &amp; Admin</div>
                    <div class="fs-4 fw-bold"><?php echo e(\App\Models\PlpAdmin::count()); ?></div>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0 pt-0">
                <a href="<?php echo e(route('admin.plp-admin.index')); ?>" class="btn btn-sm btn-info w-100">Kelola PLP &amp; Admin</a>
            </div>
        </div>
    </div>
</div>


<div class="row mt-2">
    <div class="col-12">
        <div class="card shadow-sm border-0">
            <div class="card-header">
                <h5 class="mb-0">Akses Cepat</h5>
            </div>
            <div class="card-body">
                <h6 class="text-muted mb-2 small text-uppercase">Konten Dinamis</h6>
                <div class="d-flex flex-wrap gap-2 mb-3">
                    <a href="<?php echo e(route('admin.berita.create')); ?>" class="btn btn-outline-primary btn-sm">+ Tambah Berita</a>
                </div>
                <h6 class="text-muted mb-2 small text-uppercase">Data SDM</h6>
                <div class="d-flex flex-wrap gap-2 mb-3">
                    <a href="<?php echo e(route('admin.dosen.create')); ?>" class="btn btn-outline-warning btn-sm">+ Tambah Dosen</a>
                    <a href="<?php echo e(route('admin.plp-admin.create')); ?>" class="btn btn-outline-info btn-sm">+ Tambah PLP / Admin</a>
                </div>
                <h6 class="text-muted mb-2 small text-uppercase">Konten Statis</h6>
                <div class="d-flex flex-wrap gap-2">
                    <a href="<?php echo e(route('admin.konten.visi-misi')); ?>" class="btn btn-outline-secondary btn-sm">✏️ Edit Visi &amp; Misi</a>
                    <a href="<?php echo e(route('admin.konten.kontak')); ?>" class="btn btn-outline-secondary btn-sm">✏️ Edit Info Kontak</a>
                    <a href="<?php echo e(url('/')); ?>" target="_blank" class="btn btn-outline-dark btn-sm">↗ Lihat Website</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Alfiah\Downloads\PBL5-Prodi-updated (1)\PBL5-Prodi-updated\resources\views/admin/index.blade.php ENDPATH**/ ?>