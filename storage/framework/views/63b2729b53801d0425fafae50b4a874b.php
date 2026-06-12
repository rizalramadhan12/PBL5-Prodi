<!DOCTYPE html>
<html lang="en" lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">

<head>
    <?php echo $__env->make('layouts.dashboard.head', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
</head>

<body>
    <div class="wrapper">
        <nav id="sidebar" class="sidebar js-sidebar">
            <div class="sidebar-content js-simplebar">
                <a class="sidebar-brand" href="<?php echo e(route('admin.index')); ?>">
                    
                </a>

                <ul class="sidebar-nav">
                   <?php echo $__env->make('layouts.dashboard.sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                </ul>
            </div>
        </nav>

        <div class="main">
            <nav class="navbar navbar-expand navbar-light navbar-bg">
                <?php echo $__env->make('layouts.dashboard.navbar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            </nav>

            <main class="content">
                <div class="container-fluid p-0">
                    <?php echo $__env->yieldContent('content'); ?>
                </div>
            </main>

            <footer class="footer">
               <?php echo $__env->make('layouts.dashboard.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            </footer>
        </div>
    </div>

    <?php echo $__env->make('layouts.dashboard.script', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

</body>

</html>
<?php /**PATH C:\Users\Alfiah\Downloads\PBL5-Prodi-updated (1)\PBL5-Prodi-updated\resources\views/layouts/dashboard.blade.php ENDPATH**/ ?>