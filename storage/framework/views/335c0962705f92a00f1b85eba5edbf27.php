<?php $__env->startSection('content'); ?>

<div style="background:linear-gradient(135deg,#0d4a26,#1a6b3a);padding:80px 0 60px;text-align:center;">
  <h1 style="font-family:'Playfair Display',serif;color:#c8a84b;font-size:2.8rem;font-weight:800;margin:0;">Visi &amp; Misi</h1>
  <p style="color:rgba(255,255,255,0.75);margin-top:12px;font-size:1rem;">Program Studi Teknologi Hasil Perkebunan</p>
</div>

<section class="section" style="background:#f8f5ef;padding:80px 0;">
  <div class="container">
    <div class="row gy-4 justify-content-center">

      <div class="col-lg-6" data-aos="fade-right">
        <div style="background:#ffffff;border-radius:16px;padding:40px;box-shadow:0 8px 32px rgba(26,107,58,0.12);border-top:4px solid #1a6b3a;height:100%;">
          <div style="display:flex;align-items:center;gap:14px;margin-bottom:24px;">
            <div style="width:52px;height:52px;background:#eaf4ee;border-radius:12px;display:flex;align-items:center;justify-content:center;">
              <i class="bi bi-eye-fill" style="font-size:1.5rem;color:#1a6b3a;"></i>
            </div>
            <h2 style="font-family:'Playfair Display',serif;color:#0d4a26;font-size:1.9rem;font-weight:800;margin:0;">VISI</h2>
          </div>
          <p style="text-align:justify;color:#3a4a3e;font-size:1rem;line-height:1.8;margin:0;">
            <?php echo e($visi); ?>

          </p>
        </div>
      </div>

      <div class="col-lg-6" data-aos="fade-left">
        <div style="background:#ffffff;border-radius:16px;padding:40px;box-shadow:0 8px 32px rgba(26,107,58,0.12);border-top:4px solid #c8a84b;height:100%;">
          <div style="display:flex;align-items:center;gap:14px;margin-bottom:24px;">
            <div style="width:52px;height:52px;background:#faf6eb;border-radius:12px;display:flex;align-items:center;justify-content:center;">
              <i class="bi bi-bullseye" style="font-size:1.5rem;color:#c8a84b;"></i>
            </div>
            <h2 style="font-family:'Playfair Display',serif;color:#0d4a26;font-size:1.9rem;font-weight:800;margin:0;">MISI</h2>
          </div>
          <p style="text-align:justify;color:#3a4a3e;font-size:1rem;line-height:1.8;margin:0;">
            <?php echo e($misi); ?>

          </p>
        </div>
      </div>

    </div>
  </div>
</section>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.landing.index', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Alfiah\Downloads\PBL5-Prodi-updated (1)\PBL5-Prodi-updated\resources\views/visi_misi.blade.php ENDPATH**/ ?>