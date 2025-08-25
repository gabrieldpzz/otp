<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Configurar Google Authenticator (TOTP)</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
</head>
<body style="font-family: Arial, sans-serif; max-width: 680px; margin: 40px auto;">
<h1>Configurar Google Authenticator (TOTP)</h1>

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

<p>Escanea este código QR con Google Authenticator y luego ingresa el código de 6 dígitos.</p>

<div style="margin:16px 0;">
    <img src="<?php echo e($qrDataUri); ?>" alt="QR TOTP" />
</div>

<form action="<?php echo e(route('totp.enable')); ?>" method="POST" style="display:grid;gap:10px; max-width: 320px;">
    <?php echo csrf_field(); ?>
    <label>
        Código de 6 dígitos
        <input type="text" name="code" required pattern="\d{6}" inputmode="numeric" style="width:100%;padding:8px;">
    </label>
    <button type="submit" style="padding:10px 12px; cursor:pointer;">Activar TOTP</button>
</form>

<hr style="margin:20px 0;">

<a href="<?php echo e(route('home')); ?>">Volver a Home</a>
</body>
</html>
<?php /**PATH C:\Users\diego\Desktop\laravel-otp\resources\views/totp/setup.blade.php ENDPATH**/ ?>