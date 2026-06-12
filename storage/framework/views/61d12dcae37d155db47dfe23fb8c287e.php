<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password - Prodi</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            min-height: 100vh;
            display: flex; align-items: center; justify-content: center;
            background: linear-gradient(135deg, #1a3a5c 0%, #2e6da4 50%, #1a3a5c 100%);
            font-family: 'Inter', 'Segoe UI', sans-serif;
        }
        .wrapper { width: 100%; max-width: 440px; padding: 1.5rem; }
        .card { background: #fff; border-radius: 16px; box-shadow: 0 20px 60px rgba(0,0,0,0.3); padding: 2rem; }
        h2 { font-size: 1.2rem; font-weight: 700; color: #111827; margin-bottom: 0.5rem; }
        p  { font-size: 0.875rem; color: #6b7280; margin-bottom: 1.5rem; line-height: 1.6; }
        .form-label { font-weight: 600; font-size: 0.875rem; color: #374151; margin-bottom: 0.4rem; display: block; }
        .form-control {
            width: 100%; padding: 0.65rem 1rem;
            border: 1.5px solid #d1d5db; border-radius: 8px;
            font-size: 0.9rem; background: #f9fafb; outline: none;
            margin-bottom: 1rem; transition: border-color 0.2s;
        }
        .form-control:focus { border-color: #2e6da4; background: #fff; }
        .btn {
            width: 100%; padding: 0.75rem;
            background: linear-gradient(135deg, #1a3a5c, #2e6da4);
            color: #fff; border: none; border-radius: 8px;
            font-size: 1rem; font-weight: 600; cursor: pointer;
        }
        .btn:hover { opacity: 0.9; }
        .alert-success { padding: 0.85rem 1rem; border-radius: 8px; font-size: 0.875rem; margin-bottom: 1rem; background: #ecfdf5; border: 1px solid #6ee7b7; color: #065f46; }
        .alert-danger  { padding: 0.85rem 1rem; border-radius: 8px; font-size: 0.875rem; margin-bottom: 1rem; background: #fef2f2; border: 1px solid #fca5a5; color: #991b1b; }
        .back { display: block; text-align: center; margin-top: 1rem; font-size: 0.875rem; color: #2e6da4; text-decoration: none; }
        .back:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="card">

            <?php if(session('success')): ?>
                <div class="alert-success"><?php echo e(session('success')); ?></div>
            <?php endif; ?>
            <?php if(session('error')): ?>
                <div class="alert-danger"><?php echo e(session('error')); ?></div>
            <?php endif; ?>

            <?php if(!session('email_verified')): ?>
                
                <h2>Lupa Password</h2>
                <p>Masukkan email akun Anda untuk melanjutkan.</p>

                <form method="POST" action="<?php echo e(route('password.request.submit')); ?>">
                    <?php echo csrf_field(); ?>
                    <label class="form-label">Alamat Email</label>
                    <input type="email" name="email" class="form-control" placeholder="Masukkan Email" required autofocus>
                    <button type="submit" class="btn">Lanjutkan</button>
                </form>

            <?php else: ?>
                
                <h2>Reset Password</h2>
                <p>Masukkan password baru untuk akun <strong><?php echo e(session('email_verified')); ?></strong>.</p>

                <form method="POST" action="<?php echo e(route('password.reset.submit')); ?>">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="email" value="<?php echo e(session('email_verified')); ?>">

                    <label class="form-label">Password Baru</label>
                    <input type="password" name="password" class="form-control" placeholder="Min. 6 karakter" required minlength="6">

                    <label class="form-label">Konfirmasi Password Baru</label>
                    <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password baru" required minlength="6">

                    <button type="submit" class="btn">Simpan Password Baru</button>
                </form>
            <?php endif; ?>

            <a href="<?php echo e(route('login')); ?>" class="back">← Kembali ke Login</a>
        </div>
    </div>
</body>
</html><?php /**PATH C:\Users\Alfiah\Downloads\PBL5-Prodi-updated (1)\PBL5-Prodi-updated\resources\views/auth/forgot-password.blade.php ENDPATH**/ ?>