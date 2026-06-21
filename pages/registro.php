<?php
header('X-UA-Compatible: IE=edge');
if (session_status() === PHP_SESSION_NONE) session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear cuenta — MiSaludPlus+</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
    * {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
    }

    body {
        font-family: 'Inter', sans-serif;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }

    .container {
        background: white;
        border-radius: 12px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        padding: 40px;
        width: 100%;
        max-width: 400px;
    }

    h1 {
        font-size: 1.8rem;
        color: #333;
        margin-bottom: 10px;
        text-align: center;
    }

    .subtitle {
        text-align: center;
        color: #666;
        margin-bottom: 30px;
        font-size: 0.95rem;
    }

    .form-group {
        margin-bottom: 20px;
    }

    label {
        display: block;
        margin-bottom: 8px;
        color: #333;
        font-weight: 500;
        font-size: 0.95rem;
    }

    input[type="text"],
    input[type="email"],
    input[type="password"] {
        width: 100%;
        padding: 12px;
        border: 1px solid #ddd;
        border-radius: 8px;
        font-size: 1rem;
        font-family: inherit;
        transition: border-color 0.3s;
    }

    input[type="text"]:focus,
    input[type="email"]:focus,
    input[type="password"]:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }

    .error-msg {
        color: #e74c3c;
        font-size: 0.85rem;
        margin-top: 5px;
        display: none;
    }

    .success-msg {
        background: #d4edda;
        color: #155724;
        padding: 12px;
        border-radius: 8px;
        margin-bottom: 20px;
        display: none;
    }

    button {
        width: 100%;
        padding: 12px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        border-radius: 8px;
        font-size: 1rem;
        font-weight: 600;
        cursor: pointer;
        transition: transform 0.2s, box-shadow 0.2s;
    }

    button:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
    }

    button:disabled {
        opacity: 0.6;
        cursor: not-allowed;
        transform: none;
    }

    .divider {
        text-align: center;
        margin: 20px 0;
        color: #999;
        font-size: 0.85rem;
    }

    .links {
        text-align: center;
        margin-top: 20px;
    }

    .links a {
        color: #667eea;
        text-decoration: none;
        font-size: 0.9rem;
    }

    .links a:hover {
        text-decoration: underline;
    }

    .spinner {
        display: inline-block;
        width: 14px;
        height: 14px;
        border: 2px solid rgba(255, 255, 255, 0.3);
        border-top-color: white;
        border-radius: 50%;
        animation: spin 0.8s linear infinite;
        margin-right: 8px;
        vertical-align: middle;
    }

    @keyframes spin {
        to { transform: rotate(360deg); }
    }
    </style>
</head>
<body>

<div class="container">
    <h1>MiSaludPlus+</h1>
    <p class="subtitle">Crea tu cuenta</p>

    <div class="success-msg" id="successMsg"></div>

    <form id="registerForm">
        <div class="form-group">
            <label for="nombre">Nombre completo</label>
            <input type="text" id="nombre" name="nombre" required>
            <div class="error-msg" id="nombreError"></div>
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" required>
            <div class="error-msg" id="emailError"></div>
        </div>

        <div class="form-group">
            <label for="password">Contraseña</label>
            <input type="password" id="password" name="password" required>
            <div class="error-msg" id="passwordError"></div>
        </div>

        <div class="form-group">
            <label for="confirm">Confirmar contraseña</label>
            <input type="password" id="confirm" name="confirm" required>
            <div class="error-msg" id="confirmError"></div>
        </div>

        <button type="submit" id="submitBtn">Crear cuenta</button>
    </form>

    <div class="divider">o</div>

    <div class="links">
        <a href="/MiSaludPlus/pages/login.php">¿Ya tienes cuenta? Inicia sesión</a>
    </div>
</div>

<script>
(async () => {
    const tk = localStorage.getItem('token');
    if (!tk) return;
    try {
        const res  = await fetch('/MiSaludPlus/api/dashboard/resumen.php', {
            headers: { 'Authorization': 'Bearer ' + tk }
        });
        const data = await res.json();
        if (data.nombre && !data.error) {
            window.location.href = '/MiSaludPlus/pages/dashboard.php';
        } else {
            localStorage.removeItem('token');
            localStorage.removeItem('usuario');
        }
    } catch(e) {
        localStorage.removeItem('token');
        localStorage.removeItem('usuario');
    }
})();

const form = document.getElementById('registerForm');
const submitBtn = document.getElementById('submitBtn');

form.addEventListener('submit', async (e) => {
    e.preventDefault();

    const nombre = document.getElementById('nombre').value.trim();
    const email = document.getElementById('email').value.trim();
    const password = document.getElementById('password').value;
    const confirm = document.getElementById('confirm').value;

    clearErrors();

    if (!nombre || nombre.length < 3) {
        showError('nombreError', 'El nombre debe tener al menos 3 caracteres');
        return;
    }

    if (!email) {
        showError('emailError', 'Email es requerido');
        return;
    }

    if (!password || password.length < 6) {
        showError('passwordError', 'La contraseña debe tener al menos 6 caracteres');
        return;
    }

    if (password !== confirm) {
        showError('confirmError', 'Las contraseñas no coinciden');
        return;
    }

    submitBtn.disabled = true;
    submitBtn.innerHTML = '<span class="spinner"></span>Procesando...';

    try {
        const response = await fetch('/MiSaludPlus/api/auth/registro.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ nombre, email, password })
        });

        const data = await response.json();

        if (data.error) {
            showError('emailError', data.error);
            submitBtn.disabled = false;
            submitBtn.innerHTML = 'Crear cuenta';
            return;
        }

        localStorage.setItem('token', data.token);
        localStorage.setItem('usuario', JSON.stringify(data.usuario));

        const successMsg = document.getElementById('successMsg');
        successMsg.textContent = `¡Bienvenido ${data.usuario.nombre}!`;
        successMsg.style.display = 'block';

        setTimeout(() => {
            window.location.href = '/MiSaludPlus/pages/dashboard.php';
        }, 1000);

    } catch (error) {
        showError('emailError', 'Error de conexión. Intenta de nuevo.');
        submitBtn.disabled = false;
        submitBtn.innerHTML = 'Crear cuenta';
    }
});

function showError(elementId, message) {
    const errorEl = document.getElementById(elementId);
    errorEl.textContent = message;
    errorEl.style.display = 'block';
}

function clearErrors() {
    document.getElementById('nombreError').style.display = 'none';
    document.getElementById('emailError').style.display = 'none';
    document.getElementById('passwordError').style.display = 'none';
    document.getElementById('confirmError').style.display = 'none';
}

[document.getElementById('nombre'), document.getElementById('email'), document.getElementById('password'), document.getElementById('confirm')].forEach(el => {
    el.addEventListener('focus', () => {
        clearErrors();
    });
});
</script>

</body>
</html>
