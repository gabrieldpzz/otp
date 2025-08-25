<h1>Bienvenido <?php echo e(auth()->user()->name); ?></h1>
<p>Estás autenticado.</p>

<form method="POST" action="<?php echo e(route('logout')); ?>">
    <?php echo csrf_field(); ?>
    <button type="submit">Cerrar sesión</button>
</form>

<hr>

<form method="POST" action="<?php echo e(route('otp.send')); ?>">
    <?php echo csrf_field(); ?>
    <button type="submit">Verificar OTP por correo</button>
</form>
<?php /**PATH C:\Users\diego\Desktop\laravel-otp\resources\views/home.blade.php ENDPATH**/ ?>