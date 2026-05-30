<?php
// login.php
session_start();

// Si el usuario presiona el botón de entrar
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Aquí guardamos el nombre que escriban en la memoria del navegador (Sesión)
    // En la integración final, Carlos mandará estos datos desde su módulo.
    $_SESSION['nombreusuario'] = $_POST['usuario'];
    $_SESSION['rolusuario'] = 'Operario / Consulta'; 
    
    // Lo enviamos directo a tu portal principal
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso Corporativo - Alpha</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f1f3f4;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .login-card {
            background-color: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 350px;
            text-align: center;
        }
        .login-card h2 {
            color: #202124;
            margin-bottom: 5px;
        }
        .login-card p {
            color: #5f6368;
            font-size: 14px;
            margin-bottom: 30px;
        }
        .input-group {
            margin-bottom: 20px;
            text-align: left;
        }
        .input-group label {
            display: block;
            color: #5f6368;
            font-size: 13px;
            margin-bottom: 5px;
            font-weight: bold;
        }
        .input-group input {
            width: 100%;
            padding: 10px;
            border: 1px solid #dadce0;
            border-radius: 8px;
            box-sizing: border-box;
            outline: none;
        }
        .input-group input:focus {
            border-color: #1a73e8;
        }
        .btn-login {
            background-color: #1a73e8;
            color: white;
            border: none;
            padding: 12px;
            width: 100%;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }
        .btn-login:hover {
            background-color: #1557b0;
        }
    </style>
</head>
<body>

    <div class="login-card">
        <div style="font-size: 40px; color: #1a73e8; margin-bottom: 10px;">
            <i class="bi bi-shield-lock-fill"></i>
        </div>
        <h2>Acceso al Sistema</h2>
        <p>Módulo de Consulta Documental</p>

        <form method="POST" action="login.php">
            <div class="input-group">
                <label>Nombre de Usuario (ID de Empleado)</label>
                <input type="text" name="usuario" placeholder="Ej. Juan Pérez" required>
            </div>
            <div class="input-group">
                <label>Contraseña (Simulada)</label>
                <input type="password" name="password" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn-login">Ingresar al Dashboard</button>
        </form>
    </div>

</body>
</html>