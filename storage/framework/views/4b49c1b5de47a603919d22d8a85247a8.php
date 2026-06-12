<a class="sidebar-toggle js-sidebar-toggle">
    <i class="hamburger align-self-center"></i>
</a>

<div class="navbar-collapse collapse">
    <ul class="navbar-nav navbar-align">
        <li class="nav-item dropdown">
            <a class="nav-icon dropdown-toggle d-inline-block d-sm-none" href="#" data-bs-toggle="dropdown">
                <i class="align-middle" data-feather="settings"></i>
            </a>

            <a class="nav-link dropdown-toggle d-none d-sm-inline-block" href="#" data-bs-toggle="dropdown">
                <span class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center me-1"
                    style="width:32px;height:32px;font-size:0.85rem;font-weight:700;">
                    <?php echo e(strtoupper(substr(Auth::user()->name, 0, 1))); ?>

                </span>
                <span class="text-dark"><?php echo e(Auth::user()->name); ?></span>
            </a>

            <div class="dropdown-menu dropdown-menu-end">
                <div class="dropdown-header text-muted small px-3 py-2">
                    <?php echo e(Auth::user()->email); ?>

                </div>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item" href="<?php echo e(url('/')); ?>" target="_blank">
                    <i class="align-middle me-1" data-feather="home"></i> Lihat Website
                </a>
                <div class="dropdown-divider"></div>
                <form method="POST" action="<?php echo e(route('logout')); ?>">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="dropdown-item text-danger">
                        <i class="align-middle me-1" data-feather="log-out"></i> Logout
                    </button>
                </form>
            </div>
        </li>
    </ul>
</div>
<?php /**PATH C:\Users\Alfiah\Downloads\PBL5-Prodi-updated (1)\PBL5-Prodi-updated\resources\views/layouts/dashboard/navbar.blade.php ENDPATH**/ ?>