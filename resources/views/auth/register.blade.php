<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Registro</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
</head>
<body style="font-family: Arial, sans-serif; max-width: 520px; margin: 40px auto;">
<h1 style="margin-bottom: 16px;">Crear cuenta</h1>

@if ($errors->any())
    <div style="background:#fff5f5;border:1px solid #f56565;padding:10px;margin-bottom:12px;">
        <ul style="margin:0;padding-left:18px;">
            @foreach ($errors->all() as $e)
                <li>{{ $e }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('register') }}" style="display:grid;gap:10px;">
    @csrf

    <label>
        Nombre<br>
        <input type="text" name="name" value="{{ old('name') }}" required autofocus style="width:100%;padding:8px;">
    </label>

    <label>
        Email<br>
        <input type="email" name="email" value="{{ old('email') }}" required style="width:100%;padding:8px;">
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
    <a href="{{ route('login') }}">Inicia sesión</a>
</p>
</body>
</html>
