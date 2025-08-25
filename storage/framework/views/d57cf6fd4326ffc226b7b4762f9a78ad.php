<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Código OTP</title>
</head>
<body style="font-family: Arial, sans-serif; background:#f6f9fc; padding:24px;">
<table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:600px; margin:auto; background:#ffffff; border-radius:8px;">
    <tr>
        <td style="padding:16px 20px; background:#0d6efd; color:#fff;">
            <strong><?php echo e(config('app.name','Laravel OTP')); ?></strong>
        </td>
    </tr>
    <tr>
        <td style="padding:24px;">
            <p>Hola <?php echo e($user->name ?? $user->email); ?>,</p>
            <p>Tu código de verificación (OTP) es:</p>
            <p style="font-size:28px; font-weight:bold; letter-spacing:4px; margin:16px 0;"><?php echo e($code); ?></p>
            <p>Este código expira en <strong>5 minutos</strong>.</p>
            <p style="color:#6b7280; font-size:12px; margin-top:24px;">Si no solicitaste este código, ignora este correo.</p>
        </td>
    </tr>
</table>
</body>
</html>
<?php /**PATH C:\Users\diego\Desktop\laravel-otp\resources\views/emails/otp/code.blade.php ENDPATH**/ ?>