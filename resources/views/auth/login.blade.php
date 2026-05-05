<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Sysnom001</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f3f4f6; color: #111827; margin: 0; display: flex; align-items: center; justify-content: center; min-height: 100vh; }
        .card { width: 100%; max-width: 420px; background: #ffffff; border-radius: 1rem; box-shadow: 0 20px 50px rgba(15, 23, 42, 0.12); padding: 2rem; }
        h1 { margin: 0 0 1rem; font-size: 1.75rem; }
        label { display: block; margin-bottom: 0.5rem; font-weight: 600; }
        input { width: 100%; padding: 0.85rem 1rem; border: 1px solid #d1d5db; border-radius: 0.75rem; font-size: 1rem; margin-bottom: 1rem; }
        button { width: 100%; padding: 0.95rem 1rem; border: none; border-radius: 0.75rem; background: #dc2626; color: white; font-size: 1rem; font-weight: 700; cursor: pointer; }
        .alert { margin-bottom: 1.25rem; padding: 1rem; border-radius: 0.75rem; background: #fee2e2; color: #991b1b; }
        .footer { margin-top: 1.5rem; color: #6b7280; font-size: 0.95rem; text-align: center; }
        .link { color: #dc2626; text-decoration: none; }
    </style>
</head>
<body>
    <div class="card">
        <h1>Acceso Sysnom001</h1>

        @if ($errors->any())
            <div class="alert">
                <strong>Error:</strong>
                <ul style="margin: 0.5rem 0 0 1rem; padding: 0; list-style: disc;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('login.post') }}">
            @csrf
            <label for="email">Correo electrónico</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>

            <label for="password">Contraseña</label>
            <input id="password" type="password" name="password" required autocomplete="current-password">

            <button type="submit">Ingresar</button>
        </form>

        <div class="footer">
            Usa: <strong>admin@sysnom001.local</strong> / <strong>password</strong>
        </div>
    </div>
</body>
</html>
