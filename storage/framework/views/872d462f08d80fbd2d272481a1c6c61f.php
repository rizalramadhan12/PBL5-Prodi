<?php $__env->startSection('content'); ?>

<?php if(session('success')): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?php echo e(session('success')); ?>

        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h3 class="mb-0">Data PLP &amp; Admin</h3>
                <a href="<?php echo e(route('admin.plp-admin.create')); ?>" class="btn btn-primary">
                    <i data-feather="plus" style="width:16px;height:16px;"></i> Tambah
                </a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped align-middle">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Foto</th>
                                <th>Nama</th>
                                <th>NIP</th>
                                <th>Kategori</th>
                                <th>Urutan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td><?php echo e($loop->iteration); ?></td>
                                <td>
                                    <?php if($item->image): ?>
                                        <img src="<?php echo e(Storage::url($item->image)); ?>" alt="<?php echo e($item->nama); ?>" width="50" height="50" style="object-fit:cover;border-radius:6px;">
                                    <?php else: ?>
                                        <div style="width:50px;height:50px;background:#e9ecef;border-radius:6px;display:flex;align-items:center;justify-content:center;">
                                            <i data-feather="user" style="width:20px;height:20px;color:#adb5bd;"></i>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td class="fw-semibold"><?php echo e($item->nama); ?></td>
                                <td><?php echo e($item->nip ?? '-'); ?></td>
                                <td>
                                    <span class="badge <?php echo e($item->kategori === 'plp' ? 'bg-success' : 'bg-info'); ?>">
                                        <?php echo e(strtoupper($item->kategori)); ?>

                                    </span>
                                </td>
                                <td><?php echo e($item->urutan); ?></td>
                                <td>
                                    <a href="<?php echo e(route('admin.plp-admin.edit', $item->id)); ?>" class="btn btn-sm btn-warning me-1">Ubah</a>
                                    <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#del-<?php echo e($item->id); ?>">Hapus</button>

                                    <div class="modal fade" id="del-<?php echo e($item->id); ?>" tabindex="-1">
                                        <div class="modal-dialog modal-sm">
                                            <div class="modal-content">
                                                <div class="modal-header"><h5 class="modal-title">Hapus Data</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
                                                <div class="modal-body">Hapus data <strong><?php echo e($item->nama); ?></strong>?</div>
                                                <div class="modal-footer">
                                                    <button class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                                                    <form action="<?php echo e(route('admin.plp-admin.delete', $item->id)); ?>" method="POST" class="d-inline">
                                                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                                        <button class="btn btn-danger btn-sm">Hapus</button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr><td colspan="7" class="text-center text-muted py-4">Belum ada data.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Alfiah\Downloads\PBL5-Prodi-updated (1)\PBL5-Prodi-updated\resources\views/admin/plp_admin/index.blade.php ENDPATH**/ ?>