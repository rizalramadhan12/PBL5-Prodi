
<?php $__env->startSection('content'); ?>

<?php if(session('success')): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <?php echo e(session('success')); ?><button class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<h5 class="mb-4">Kelola Tujuan & Sasaran Strategi Prodi</h5>

<div class="row g-4">

  
  <div class="col-12">
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="mb-0">Tujuan Prodi</h6>
        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahTujuan">
          <i class="bi bi-plus-lg me-1"></i>Tambah
        </button>
      </div>
      <div class="card-body p-0">
        <table class="table table-hover mb-0">
          <thead class="table-light">
            <tr><th>#</th><th>Isi</th><th style="width:100px;">Aksi</th></tr>
          </thead>
          <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $tujuans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
              <td><?php echo e($i+1); ?></td>
              <td><?php echo e($item->isi); ?></td>
              <td>
                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal"
                  data-bs-target="#modalEditTujuan<?php echo e($item->id); ?>"><i class="bi bi-pencil"></i></button>
                <form action="<?php echo e(route('admin.tujuan-prodi.tujuan.destroy', $item)); ?>" method="POST" class="d-inline"
                  onsubmit="return confirm('Hapus?')">
                  <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                  <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                </form>
              </td>
            </tr>
            <div class="modal fade" id="modalEditTujuan<?php echo e($item->id); ?>" tabindex="-1">
              <div class="modal-dialog"><div class="modal-content">
                <div class="modal-header"><h6 class="modal-title">Edit Tujuan</h6>
                  <button class="btn-close" data-bs-dismiss="modal"></button></div>
                <form action="<?php echo e(route('admin.tujuan-prodi.tujuan.update', $item)); ?>" method="POST">
                  <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                  <div class="modal-body">
                    <textarea name="isi" class="form-control" rows="3" required><?php echo e($item->isi); ?></textarea>
                  </div>
                  <div class="modal-footer">
                    <button class="btn btn-primary btn-sm">Simpan</button>
                    <button class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                  </div>
                </form>
              </div></div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="3" class="text-center text-muted py-3">Belum ada data.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  
  <div class="col-12">
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="mb-0">Sasaran & Strategi Prodi</h6>
        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahSasaranStrategi">
          <i class="bi bi-plus-lg me-1"></i>Tambah
        </button>
      </div>
      <div class="card-body p-0">
        <table class="table table-hover mb-0">
          <thead class="table-light">
            <tr><th>#</th><th>Isi</th><th style="width:100px;">Aksi</th></tr>
          </thead>
          <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $sasaranStrategis; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
              <td><?php echo e($i+1); ?></td>
              <td><?php echo e($item->isi); ?></td>
              <td>
                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal"
                  data-bs-target="#modalEditSS<?php echo e($item->id); ?>"><i class="bi bi-pencil"></i></button>
                <form action="<?php echo e(route('admin.tujuan-prodi.sasaran-strategi.destroy', $item)); ?>" method="POST" class="d-inline"
                  onsubmit="return confirm('Hapus?')">
                  <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                  <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                </form>
              </td>
            </tr>
            <div class="modal fade" id="modalEditSS<?php echo e($item->id); ?>" tabindex="-1">
              <div class="modal-dialog"><div class="modal-content">
                <div class="modal-header"><h6 class="modal-title">Edit Sasaran & Strategi</h6>
                  <button class="btn-close" data-bs-dismiss="modal"></button></div>
                <form action="<?php echo e(route('admin.tujuan-prodi.sasaran-strategi.update', $item)); ?>" method="POST">
                  <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                  <div class="modal-body">
                    <textarea name="isi" class="form-control" rows="3" required><?php echo e($item->isi); ?></textarea>
                  </div>
                  <div class="modal-footer">
                    <button class="btn btn-primary btn-sm">Simpan</button>
                    <button class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                  </div>
                </form>
              </div></div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="3" class="text-center text-muted py-3">Belum ada data.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

</div>


<div class="modal fade" id="modalTambahTujuan" tabindex="-1">
  <div class="modal-dialog"><div class="modal-content">
    <div class="modal-header"><h6 class="modal-title">Tambah Tujuan</h6>
      <button class="btn-close" data-bs-dismiss="modal"></button></div>
    <form action="<?php echo e(route('admin.tujuan-prodi.tujuan.store')); ?>" method="POST">
      <?php echo csrf_field(); ?>
      <div class="modal-body">
        <textarea name="isi" class="form-control" rows="3" placeholder="Isi tujuan..." required></textarea>
      </div>
      <div class="modal-footer">
        <button class="btn btn-primary btn-sm">Simpan</button>
        <button class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
      </div>
    </form>
  </div></div>
</div>


<div class="modal fade" id="modalTambahSasaranStrategi" tabindex="-1">
  <div class="modal-dialog"><div class="modal-content">
    <div class="modal-header"><h6 class="modal-title">Tambah Sasaran & Strategi</h6>
      <button class="btn-close" data-bs-dismiss="modal"></button></div>
    <form action="<?php echo e(route('admin.tujuan-prodi.sasaran-strategi.store')); ?>" method="POST">
      <?php echo csrf_field(); ?>
      <div class="modal-body">
        <textarea name="isi" class="form-control" rows="3" placeholder="Isi sasaran & strategi..." required></textarea>
      </div>
      <div class="modal-footer">
        <button class="btn btn-primary btn-sm">Simpan</button>
        <button class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
      </div>
    </form>
  </div></div>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Alfiah\Downloads\PBL5-Prodi-updated (1)\PBL5-Prodi-updated\resources\views/admin/tujuan_prodi/index.blade.php ENDPATH**/ ?>