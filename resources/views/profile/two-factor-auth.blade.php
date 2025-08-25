<h1>Two Factor Authentication</h1>

@if (auth()->user()->two_factor_secret)
    <p>Ya tienes 2FA habilitado.</p>
    <form method="POST" action="/user/two-factor-authentication">
        @csrf
        @method('DELETE')
        <button type="submit">Desactivar 2FA</button>
    </form>
@else
    <form method="POST" action="/user/two-factor-authentication">
        @csrf
        <button type="submit">Activar 2FA</button>
    </form>
@endif
