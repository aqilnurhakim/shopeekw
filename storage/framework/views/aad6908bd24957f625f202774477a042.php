<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login MallKita</title>
    <link rel="stylesheet" href="<?php echo e(asset('css/marketplace.css')); ?>">
</head>
<body>
    <div class="auth-shell">
        <div class="auth-card">
            <a class="auth-brand" href="<?php echo e(route('store.home')); ?>">
                <span class="auth-logo">MK</span>
                <span>MallKita</span>
            </a>
            <h1>Login Akun</h1>
            <p class="muted">Masuk sebagai admin atau pembeli.</p>
            <?php echo $__env->make('layouts.partials.flash', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <form method="POST" action="<?php echo e(route('login.store')); ?>">
                <?php echo csrf_field(); ?>
                <div class="form-group">
                    <label class="label">Email</label>
                    <input class="form-control" type="email" name="email" value="<?php echo e(old('email')); ?>" required autofocus>
                </div>
                <div class="form-group">
                    <label class="label">Password</label>
                    <input class="form-control" type="password" name="password" required>
                </div>
                <label style="display:flex;gap:8px;align-items:center;margin-bottom:16px">
                    <input type="checkbox" name="remember" value="1"> Ingat saya
                </label>
                <button class="btn btn-primary" style="width:100%" type="submit">Login</button>
            </form>
            <div class="card" style="margin-top:18px;background:#fff7ed;box-shadow:none">
                <strong>Akun demo</strong><br>
                Admin: admin@example.com / password<br>
                Pembeli: buyer@example.com / password
            </div>
            <p class="muted" style="text-align:center">Belum punya akun? <a style="color:#f04418;font-weight:900" href="<?php echo e(route('register')); ?>">Daftar pembeli</a></p>
        </div>
    </div>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\mallkita-laravel12-marketplace\resources\views/auth/login.blade.php ENDPATH**/ ?>