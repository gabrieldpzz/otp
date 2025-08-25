<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Verificación OTP</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
</head>
<body style="font-family: Arial, sans-serif; max-width: 520px; margin: 40px auto;">
<h1>Verificación OTP</h1>

@if (session('status'))
    <div style="background:#e6fffa;border:1px solid #38b2ac;padding:10px;margin-bottom:12px;">
        {{ session('status') }}
    </div>
@endif

@if ($errors->any())
    <div style="background:#fff5f5;border:1px solid #f56565;padding:10px;margin-bottom:12px;">
        <ul style="margin:0;padding-left:18px;">
            @foreach ($errors->all() as $e)
                <li>{{ $e }}</li>
            @endforeach
        </ul>
    </div>
@endif

<p style="margin:8px 0;color:#444;">
    Se envió un código a <strong>{{ auth()->user()->email }}</strong>. Revisa tu correo (y spam).
</p>

<form method="POST" action="{{ route('otp.verify') }}" style="display:grid;gap:10px; margin-top:12px;">
    @csrf
    <label>
        Código (6 dígitos)
        <input type="text" name="code" value="{{ old('code') }}" required pattern="\d{6}" inputmode="numeric" style="width:100%;padding:8px;">
    </label>
    <button type="submit" style="padding:10px 12px; cursor:pointer;">Verificar</button>
</form>

<form method="POST" action="{{ route('otp.resend') }}" style="margin-top:12px;">
    @csrf
    <button type="submit" style="padding:8px 10px; cursor:pointer;">Reenviar código</button>
    <small style="display:block;color:#6b7280;margin-top:6px;">Límite: 1 por minuto (máx 3 cada 10 min).</small>
</form>

<hr style="margin:20px 0;">

<form id="logout-form" method="POST" action="{{ route('logout') }}" style="display:none;">
    @csrf
</form>
<a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" style="color:#d00;">
    Cerrar sesión
</a>
</body>
</html>
