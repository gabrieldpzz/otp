<h1>Bienvenido {{ auth()->user()->name }}</h1>
<p>Estás autenticado.</p>

<form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit">Cerrar sesión</button>
</form>

<hr>

<form method="POST" action="{{ route('otp.send') }}">
    @csrf
    <button type="submit">Verificar OTP por correo</button>
</form>
