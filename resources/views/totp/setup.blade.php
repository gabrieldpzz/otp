<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Configurar Google Authenticator (TOTP)</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
</head>
<body style="font-family: Arial, sans-serif; max-width: 680px; margin: 40px auto;">
<h1>Configurar Google Authenticator (TOTP)</h1>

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

<p>Escanea este código QR con Google Authenticator y luego ingresa el código de 6 dígitos.</p>

<div style="margin:16px 0;">
    <img src="{{ $qrDataUri }}" alt="QR TOTP" />
</div>

<form action="{{ route('totp.enable') }}" method="POST" style="display:grid;gap:10px; max-width: 320px;">
    @csrf
    <label>
        Código de 6 dígitos
        <input type="text" name="code" required pattern="\d{6}" inputmode="numeric" style="width:100%;padding:8px;">
    </label>
    <button type="submit" style="padding:10px 12px; cursor:pointer;">Activar TOTP</button>
</form>

<hr style="margin:20px 0;">

<a href="{{ route('home') }}">Volver a Home</a>
</body>
</html>
