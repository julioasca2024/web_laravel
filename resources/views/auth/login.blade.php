<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login - Admin</title>
    <style>
        body { font-family: system-ui; background: #0f172a; color: white; display: flex; align-items: center; justify-content: center; min-height: 100vh; margin: 0; }
        .box { background: #1e293b; padding: 2rem; border-radius: 16px; width: 100%; max-width: 380px; }
        h2 { margin-top: 0; text-align: center; }
        input { width: 100%; padding: 0.75rem; margin: 0.5rem 0 1rem; border: none; border-radius: 8px; background: #334155; color: white; }
        button { width: 100%; padding: 0.75rem; background: #0d9488; color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; }
        .error { background: #dc2626; padding: 0.5rem; border-radius: 6px; margin-bottom: 1rem; text-align: center; }
        .note { font-size: 0.8rem; color: #94a3b8; text-align: center; margin-top: 1rem; }
    </style>
</head>
<body>
    <div class="box">
        <h2>Acceso Administrativo</h2>
        @if($errors->any())
            <div class="error">{{ $errors->first() }}</div>
        @endif
        <form method="POST" action="{{ url('/login') }}">
            @csrf
            <input type="email" name="email" placeholder="Email" required autofocus>
            <input type="password" name="password" placeholder="Contraseña" required>
            <button type="submit">Ingresar</button>
        </form>
        <p class="note">admin@biomedic.com / admin123</p>
    </div>
</body>
</html>
