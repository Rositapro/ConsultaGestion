<?php
session_start();

$error_login = "";

// Si el usuario presiona el botón de entrar
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $correo = trim($_POST['correo']);
    $password = trim($_POST['password']);
    
    // 1. Preparamos el paquete de datos para enviárselo a Odeth
    $datos_a_enviar = json_encode(array(
        "correo" => $correo,
        "password" => $password
    ));

    // =====================================================================
    // ⚠️ LA RUTA DE ODETH: 
    // Aquí deberás poner la URL exacta del endpoint de login que haga Odeth en .NET.
    // Ejemplo temporal: http://host.docker.internal:5000/api/login
    // =====================================================================
    $url_odeth = "http://localhost/api/simulador_odeth.php";

    // 2. Iniciamos la comunicación con el sistema de Odeth (Usando cURL)
    $ch = curl_init($url_odeth);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $datos_a_enviar);
    curl_setopt($ch, CURLOPT_HTTPHEADER, array(
        'Content-Type: application/json',
        'Content-Length: ' . strlen($datos_a_enviar)
    ));

    // 3. Ejecutamos la petición y guardamos la respuesta de Odeth
    $respuesta_json = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    // 4. Analizamos la respuesta
    if ($http_code == 200) { // 200 significa "OK / Éxito" en el mundo de las APIs
        
        $datos_usuario = json_decode($respuesta_json);
        
        // Verificamos que Odeth nos haya mandado los datos esperados
        if (isset($datos_usuario->nombre) && isset($datos_usuario->idusuario)) {
            // Guardamos los datos REALES en la memoria del navegador
            $_SESSION['idusuario'] = $datos_usuario->idusuario;
            $_SESSION['nombreusuario'] = $datos_usuario->nombre;
            $_SESSION['rolusuario'] = isset($datos_usuario->rol) ? $datos_usuario->rol : 'Operario';
            
            // Lo enviamos directo a tu portal principal
            header("Location: index.php");
            exit();
        } else {
            $error_login = "Error del sistema central: Faltan datos en la respuesta.";
        }
        
    } elseif ($http_code == 401 || $http_code == 404) {
        // 401 o 404 significaría que Odeth no encontró el usuario o la contraseña está mal
        $error_login = "Credenciales incorrectas. Verifica tu correo y contraseña.";
    } else {
        // Si el contenedor de Odeth está apagado o hay un error de conexión
        $error_login = "Error de conexión con el servidor central de autenticación.";
    }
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
        .login-card h2 { color: #202124; margin-bottom: 5px; }
        .login-card p { color: #5f6368; font-size: 14px; margin-bottom: 30px; }
        .input-group { margin-bottom: 20px; text-align: left; }
        .input-group label { display: block; color: #5f6368; font-size: 13px; margin-bottom: 5px; font-weight: bold; }
        .input-group input { width: 100%; padding: 10px; border: 1px solid #dadce0; border-radius: 8px; box-sizing: border-box; outline: none; }
        .input-group input:focus { border-color: #1a73e8; }
        .btn-login { background-color: #1a73e8; color: white; border: none; padding: 12px; width: 100%; border-radius: 8px; font-size: 16px; font-weight: bold; cursor: pointer; }
        .btn-login:hover { background-color: #1557b0; }
        .error-msj { color: #ea4335; font-size: 13px; margin-bottom: 15px; font-weight: bold; }
    </style>
</head>
<body>

    <div class="login-card">
        <div style="font-size: 40px; color: #1a73e8; margin-bottom: 10px;">
            <i class="bi bi-shield-lock-fill"></i>
        </div>
        <h2>Acceso al Sistema</h2>
        <p>Módulo de Consulta Documental</p>

        <?php if ($error_login !== ""): ?>
            <div class="error-msj"><?= htmlspecialchars($error_login) ?></div>
        <?php endif; ?>

        <form method="POST" action="login.php">
            <div class="input-group">
                <label>Correo Electrónico Corporativo</label>
                <input type="email" name="correo" placeholder="ejemplo@alpha.com" required>
            </div>
            <div class="input-group">
                <label>Contraseña</label>
                <input type="password" name="password" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn-login">Verificar e Ingresar</button>
        </form>
    </div>

</body>
</html>