<h1>Verificación 2FA</h1>

<form method="POST" action="/two-factor-challenge">
    @csrf
    <input type="text" name="code" placeholder="Código de autenticador">
    <button type="submit">Verificar</button>
</form>
