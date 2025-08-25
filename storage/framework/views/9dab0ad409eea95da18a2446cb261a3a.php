<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Registro</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
</head>
<body style="font-family: Arial, sans-serif; max-width: 520px; margin: 40px auto;">
<h1 style="margin-bottom: 16px;">Crear cuenta</h1>

<?php if($errors->any()): ?>
    <div style="background:#fff5f5;border:1px solid #f56565;padding:10px;margin-bottom:12px;">
        <ul style="margin:0;padding-left:18px;">
            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li><?php echo e($e); ?></li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
    </div>
<?php endif; ?>

<form method="POST" action="<?php echo e(route('register')); ?>" style="display:grid;gap:10px;">
    <?php echo csrf_field(); ?>

    <label>
        Nombre<br>
        <input type="text" name="name" value="<?php echo e(old('name')); ?>" required autofocus style="width:100%;padding:8px;">
    </label>

    <label>
        Email<br>
        <input type="email" name="email" value="<?php echo e(old('email')); ?>" required style="width:100%;padding:8px;">
    </label>

    <label>
        Contraseña<br>
        <input type="password" name="password" required autocomplete="new-password" style="width:100%;padding:8px;">
    </label>

    <label>
        Confirmar contraseña<br>
        <input type="password" name="password_confirmation" required style="width:100%;padding:8px;">
    </label>

    <button type="submit" style="padding:10px 12px; cursor:pointer;">Crear cuenta</button>
</form>

<p style="margin-top:12px;">
    ¿Ya tienes cuenta?
    <a href="<?php echo e(route('login')); ?>">Inicia sesión</a>
</p>
</body>
</html>
<?php /**PATH C:\Users\diego\Desktop\laravel-otp\resources\views/auth/register.blade.php ENDPATH**/ ?>