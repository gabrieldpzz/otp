<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
</head>
<body style="font-family: Arial, sans-serif; max-width: 520px; margin: 40px auto;">
<h1 style="margin-bottom: 16px;">Iniciar sesión</h1>

<?php if(session('status')): ?>
    <div style="background:#e6fffa;border:1px solid #38b2ac;padding:10px;margin-bottom:12px;">
        <?php echo e(session('status')); ?>

    </div>
<?php endif; ?>

<?php if($errors->any()): ?>
    <div style="background:#fff5f5;border:1px solid #f56565;padding:10px;margin-bottom:12px;">
        <ul style="margin:0;padding-left:18px;">
            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li><?php echo e($e); ?></li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
    </div>
<?php endif; ?>

<form method="POST" action="<?php echo e(route('login')); ?>" style="display:grid;gap:10px;">
    <?php echo csrf_field(); ?>
    <label>
        Email<br>
        <input type="email" name="email" required autofocus style="width:100%;padding:8px;">
    </label>

    <label>
        Contraseña<br>
        <input type="password" name="password" required autocomplete="current-password" style="width:100%;padding:8px;">
    </label>

    <label style="display:flex;align-items:center;gap:6px;">
        <input type="checkbox" name="remember">
        Recordarme
    </label>

    <button type="submit" style="padding:10px 12px; cursor:pointer;">Ingresar</button>
</form>

<p style="margin-top:12px;">
    ¿No tienes cuenta?
    <a href="<?php echo e(route('register')); ?>">Regístrate</a>
</p>

<?php if(auth()->guard()->check()): ?>
    <form method="POST" action="<?php echo e(route('logout')); ?>" style="margin-top:12px;">
        <?php echo csrf_field(); ?>
        <button type="submit" style="padding:8px 10px; cursor:pointer;">Cerrar sesión</button>
    </form>
<?php endif; ?>
</body>
</html>

<?php /**PATH C:\Users\diego\Desktop\laravel-otp\resources\views/auth/login.blade.php ENDPATH**/ ?>