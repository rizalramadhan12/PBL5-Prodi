<header id="header" class="header sticky-top">
    <div class="branding">
      <div class="container position-relative d-flex align-items-center justify-content-between">
        <a href="/" class="logo d-flex align-items-center">
          <img src="<?php echo e(asset('assets/img/alim.jpg')); ?>" alt="Logo THP">
          <h1 class="sitename">THP<br><small style="font-size:0.45em;font-family:'Plus Jakarta Sans',sans-serif;font-weight:500;color:#5a6e60;letter-spacing:0.5px;">Politani Samarinda</small></h1>
        </a>

        <nav id="navmenu" class="navmenu">
          <ul>
            <li class="dropdown">
              <a href="#"><span>Profil</span> <i class="bi bi-chevron-down toggle-dropdown"></i></a>
              <ul>
                <li><a href="<?php echo e(route('visi-misi')); ?>">Visi &amp; Misi</a></li>
                <li><a href="<?php echo e(route('struktur-organisasi')); ?>">Struktur Organisasi</a></li>
                <li><a href="<?php echo e(route('dosen')); ?>">Dosen</a></li>
                <li><a href="<?php echo e(route('plp-admin')); ?>">PLP &amp; Admin</a></li>
                <li><a href="<?php echo e(route('akreditasi')); ?>">Akreditasi</a></li>
                <li class="dropdown">
                  <a href="#"><span>Fasilitas</span> <i class="bi bi-chevron-down toggle-dropdown"></i></a>
                  <ul>
                    <li><a href="<?php echo e(route('lab-kimia')); ?>">Lab Kimia</a></li>
                  </ul>
                </li>
              </ul>
            </li>

            <li class="dropdown">
              <a href="#"><span>Akademik</span> <i class="bi bi-chevron-down toggle-dropdown"></i></a>
              <ul>
                <li><a href="<?php echo e(route('kalender-akademik')); ?>">Kalender Akademik</a></li>
                <li><a href="<?php echo e(route('kurikulum')); ?>">Kurikulum</a></li>
                <li><a href="<?php echo e(route('informasi-beasiswa')); ?>">Informasi Beasiswa</a></li>
              </ul>
            </li>

            <li class="dropdown">
              <a href="#"><span>Prestasi</span> <i class="bi bi-chevron-down toggle-dropdown"></i></a>
              <ul>
                <li><a href="<?php echo e(route('prestasi-mahasiswa')); ?>">Prestasi Mahasiswa</a></li>
              </ul>
            </li>

            <li><a href="<?php echo e(route('berita-lainnya')); ?>">Berita</a></li>

            
            <?php if(auth()->guard()->check()): ?>
              <li>
                <a href="<?php echo e(route('admin.index')); ?>"
                   style="background:linear-gradient(135deg,#1a6b3a,#0d4a26);color:#fff !important;padding:8px 18px;border-radius:25px;font-weight:600;font-size:0.85rem;letter-spacing:0.3px;display:inline-flex;align-items:center;gap:6px;transition:all 0.3s ease;box-shadow:0 2px 10px rgba(26,107,58,0.3);">
                  <i class="bi bi-speedometer2"></i> Dashboard
                </a>
              </li>
            <?php else: ?>
              <li>
                <a href="<?php echo e(route('login')); ?>"
                   style="background:linear-gradient(135deg,#1a6b3a,#0d4a26);color:#fff !important;padding:8px 18px;border-radius:25px;font-weight:600;font-size:0.85rem;letter-spacing:0.3px;display:inline-flex;align-items:center;gap:6px;transition:all 0.3s ease;box-shadow:0 2px 10px rgba(26,107,58,0.3);">
                  <i class="bi bi-shield-lock"></i> Login Admin
                </a>
              </li>
            <?php endif; ?>
          </ul>
          <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
        </nav>
      </div>
    </div>
  </header><?php /**PATH C:\Users\Alfiah\Downloads\PBL5-Prodi-updated (1)\PBL5-Prodi-updated\resources\views/layouts/landing/header.blade.php ENDPATH**/ ?>