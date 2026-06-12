
<?php $__env->startSection('content'); ?>
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4>Ubah Berita</h4>
                </div>
                <div class="card-body">
                    <form action="<?php echo e(route('admin.berita.update', $berita->id)); ?>" method="POST" enctype="multipart/form-data">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('put'); ?>
                        <div class="mb-3">
                            <label for="image" class="form-label">Gambar</label>
                            <input type="file" class="form-control" id="image" name="image">
                            <?php if($berita->image): ?>
                                <div class="mt-2">
                                    <label class="form-label">Path Gambar Saat Ini:</label>
                                    <input type="text" class="form-control" value="<?php echo e(Storage::url($berita->image)); ?>" readonly>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="mb-3">
                            <label for="title" class="form-label">Judul</label>
                            <input type="text" class="form-control" id="title" name="title" value="<?php echo e($berita->title); ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Deskripsi</label>
                            <div id="editor"></div>
                            <input type="hidden" name="description" id="description">
                            <input type="hidden" id="existing-description" value="<?php echo e(old('description', $berita->description)); ?>">
                        </div>
                        <div class="mb-3">
                            <label for="date">Tanggal</label>
                            <input type="date" class="form-control" id="date" name="date" value="<?php echo e(old('date', $berita->date)); ?>">
                        </div>
                        <a href="<?php echo e(url()->previous()); ?>" class="btn btn-secondary">Batal</a>
                        <button type="button" class="btn btn-primary" id="btn-ubah">Ubah</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
<?php $__env->startPush('js'); ?>
<script>
    const quill = new Quill('#editor', {
        modules: {
            toolbar: [
                [{ header: [1, 2, false] }],
                ['bold', 'italic', 'underline'],
                [{ list: 'ordered' }],
            ],
        },
        placeholder: 'Masukkan Deskripsi',
        theme: 'snow',
    });
    const existingContent = document.getElementById('existing-description').value;
    if (existingContent) {
        quill.clipboard.dangerouslyPasteHTML(existingContent);
    }
    document.getElementById('btn-ubah').addEventListener('click', function () {
        document.getElementById('description').value = quill.root.innerHTML;
        this.closest('form').submit();
    });
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Alfiah\Downloads\PBL5-Prodi-updated (1)\PBL5-Prodi-updated\resources\views/admin/berita/edit.blade.php ENDPATH**/ ?>