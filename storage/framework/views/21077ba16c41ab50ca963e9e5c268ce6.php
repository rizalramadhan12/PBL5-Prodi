<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Prodi</title>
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
        .logo { text-align: center; margin-bottom: 1.5rem; }
        .logo h1 { font-size: 1.4rem; font-weight: 700; color: #1a3a5c; }
        .logo p  { font-size: 0.8rem; color: #6b7280; margin-top: 0.25rem; }
        .form-label { font-weight: 600; font-size: 0.875rem; color: #374151; margin-bottom: 0.4rem; display: block; }
        .form-control {
            width: 100%; padding: 0.65rem 1rem;
            border: 1.5px solid #d1d5db; border-radius: 8px;
            font-size: 0.9rem; background: #f9fafb; outline: none;
            margin-bottom: 1rem; transition: border-color 0.2s;
        }
        .form-control:focus { border-color: #2e6da4; background: #fff; }
        .form-control.is-invalid { border-color: #ef4444; }
        .invalid-feedback { font-size: 0.8rem; color: #ef4444; margin-top: -0.75rem; margin-bottom: 0.75rem; }
        .remember { display: flex; align-items: center; gap: 0.5rem; margin-bottom: 1.25rem; font-size: 0.875rem; color: #374151; }
        .btn {
            width: 100%; padding: 0.75rem;
            background: linear-gradient(135deg, #1a3a5c, #2e6da4);
            color: #fff; border: none; border-radius: 8px;
            font-size: 1rem; font-weight: 600; cursor: pointer;
            transition: opacity 0.2s;
        }
        .btn:hover { opacity: 0.9; }
        .alert-success { padding: 0.85rem 1rem; border-radius: 8px; font-size: 0.875rem; margin-bottom: 1rem; background: #ecfdf5; border: 1px solid #6ee7b7; color: #065f46; }
        .alert-danger  { padding: 0.85rem 1rem; border-radius: 8px; font-size: 0.875rem; margin-bottom: 1rem; background: #fef2f2; border: 1px solid #fca5a5; color: #991b1b; }
        .forgot { display: block; text-align: center; margin-top: 1rem; font-size: 0.875rem; color: #2e6da4; text-decoration: none; }
        .forgot:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="card">

            <div class="logo">
                <h1>Halaman Login</h1>
                <p>Teknologi Hasil Perkebunan</p>
            </div>

            <?php if(session('success')): ?>
                <div class="alert-success"><?php echo e(session('success')); ?></div>
            <?php endif; ?>
            <?php if(session('error')): ?>
                <div class="alert-danger"><?php echo e(session('error')); ?></div>
            <?php endif; ?>

            <form method="POST" action="<?php echo e(route('login.post')); ?>">
                <?php echo csrf_field(); ?>

                <label class="form-label">Alamat Email</label>
                <input
                    type="email"
                    name="email"
                    class="form-control <?php echo e($errors->has('email') ? 'is-invalid' : ''); ?>"
                    placeholder="Masukkan Email"
                    value="<?php echo e(old('email')); ?>"
                    required autofocus
                >
                <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <div class="invalid-feedback"><?php echo e($message); ?></div>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

                <label class="form-label">Password</label>
                <input
                    type="password"
                    name="password"
                    class="form-control <?php echo e($errors->has('password') ? 'is-invalid' : ''); ?>"
                    placeholder="Masukkan Password"
                    required
                >
                <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <div class="invalid-feedback"><?php echo e($message); ?></div>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

                <label class="remember">
                    <input type="checkbox" name="remember"> Ingat saya
                </label>

                <button type="submit" class="btn">Masuk</button>
            </form>

            <a href="<?php echo e(route('password.request')); ?>" class="forgot">Lupa password?</a>

        </div>
    </div>
</body>
</html><?php /**PATH C:\Users\Alfiah\Downloads\PBL5-Prodi-updated (1)\PBL5-Prodi-updated\resources\views/auth/login.blade.php ENDPATH**/ ?>