<h1>Verificación OTP</h1>

@if(session('status'))
    <p style="color: green">{{ session('status') }}</p>
@endif

<form method="POST" action="{{ route('otp.verify') }}">
    @csrf
    <input type="text" name="code" placeholder="Código de 6 dígitos">
    @error('code') <p style="color: red">{{ $message }}</p> @enderror
    <button type="submit">Verificar</button>
</form>
