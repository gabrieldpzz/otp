<h1>Verificación OTP</h1>

<?php if(session('status')): ?>
    <p style="color: green"><?php echo e(session('status')); ?></p>
<?php endif; ?>

<form method="POST" action="<?php echo e(route('otp.verify')); ?>">
    <?php echo csrf_field(); ?>
    <input type="text" name="code" placeholder="Código de 6 dígitos">
    <?php $__errorArgs = ['code'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p style="color: red"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    <button type="submit">Verificar</button>
</form>
<?php /**PATH C:\Users\diego\Desktop\laravel-otp\resources\views/otp/verify.blade.php ENDPATH**/ ?>