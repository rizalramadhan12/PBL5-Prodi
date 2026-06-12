<footer id="footer" class="footer position-relative dark-background">

    <div class="container footer-top">
      <div class="row gy-4 justify-content-between">

        <div class="col-lg-4 col-md-6 footer-about">
          <a href="/" class="d-flex align-items-center mb-3">
            <span class="sitename">THP</span>
          </a>
          <p style="color:rgba(255,255,255,0.6);font-size:0.9rem;line-height:1.7;margin-bottom:16px;">
            Program Studi Teknologi Hasil Perkebunan, berdedikasi menghasilkan lulusan profesional dan kompetitif di bidang industri perkebunan.
          </p>
          <div class="footer-contact">
            <p><i class="bi bi-geo-alt me-2" style="color:#c8a84b;"></i><?php echo e(\App\Models\KontenStatis::getValue('alamat', 'Jl. Sam Ratulangi, Kec. Samarinda Seberang')); ?></p>
            <p><i class="bi bi-building me-2" style="color:#c8a84b;"></i>Kota Samarinda, Kalimantan Timur 75242</p>
            <p class="mt-2"><i class="bi bi-telephone me-2" style="color:#c8a84b;"></i><span><?php echo e(\App\Models\KontenStatis::getValue('telepon', '(0541) 260421, 260680')); ?></span></p>
            <p><i class="bi bi-envelope me-2" style="color:#c8a84b;"></i><span><?php echo e(\App\Models\KontenStatis::getValue('email', 'adminthp@politanisamarinda.ac.id')); ?></span></p>
          </div>
        </div>

        <div class="col-lg-2 col-md-3 footer-links">
          <h4>Tautan Cepat</h4>
          <ul>
            <li><i class="bi bi-chevron-right"></i> <a href="/">Beranda</a></li>
            <li><i class="bi bi-chevron-right"></i> <a href="<?php echo e(route('kalender-akademik')); ?>">Akademik</a></li>
            <li><i class="bi bi-chevron-right"></i> <a href="<?php echo e(route('berita-lainnya')); ?>">Berita</a></li>
            <li><i class="bi bi-chevron-right"></i> <a href="<?php echo e(route('akreditasi')); ?>">Akreditasi</a></li>
          </ul>
        </div>

        <div class="col-lg-2 col-md-3 footer-links">
          <h4>Akademik</h4>
          <ul>
            <li><i class="bi bi-chevron-right"></i> <a href="<?php echo e(route('kurikulum')); ?>">Kurikulum</a></li>
            <li><i class="bi bi-chevron-right"></i> <a href="<?php echo e(route('informasi-beasiswa')); ?>">Beasiswa</a></li>
            <li><i class="bi bi-chevron-right"></i> <a href="<?php echo e(route('dosen')); ?>">Dosen</a></li>
          </ul>
        </div>

       <div class="col-lg-3 col-md-12" style="overflow:hidden; word-wrap:break-word;">
  <h4>Sosial Media Kami</h4>
  <p style="color:rgba(255,255,255,0.6);font-size:0.88rem;margin-bottom:16px;white-space:normal;word-wrap:break-word;">Ikuti kami untuk informasi terbaru seputar Program Studi THP.</p>
  <div class="social-links d-flex flex-wrap gap-2">
    <a href="https://www.instagram.com/aboutthp23/" title="Instagram"><i class="bi bi-instagram"></i></a>
    <a href="#" title="YouTube"><i class="bi bi-youtube"></i></a>
  </div>

  <div class="mt-4 p-3" style="background:rgba(200,168,75,0.1);border-radius:10px;border:1px solid rgba(200,168,75,0.25);">
    <p style="color:rgba(255,255,255,0.7);font-size:0.83rem;margin:0;line-height:1.6;word-wrap:break-word;">
      <i class="bi bi-geo-alt-fill me-1" style="color:#c8a84b;"></i>
      <a href="https://maps.app.goo.gl/BgAKxNn8neyMPvwL8" target="_blank" style="color:#c8a84b;text-decoration:none;font-weight:600;">
        Lihat Lokasi di Google Maps →
      </a>
    </p>
  </div>
</div>

    <div class="container copyright text-center mt-4">
      <p>© <span>Copyright</span> <strong class="px-1 sitename" style="font-size:0.9rem !important;">Teknologi Hasil Perkebunan</strong> <span>–</span> <strong class="px-1 sitename" style="font-size:0.9rem !important;">Politeknik Pertanian Negeri Samarinda</strong></p>
      <div class="credits">
        Designed by <a href="https://bootstrapmade.com/">BootstrapMade</a> &mdash; Enhanced for Prodi THP
      </div>
    </div>

  </footer><?php /**PATH C:\Users\Alfiah\Downloads\PBL5-Prodi-updated (1)\PBL5-Prodi-updated\resources\views/layouts/landing/footer.blade.php ENDPATH**/ ?>