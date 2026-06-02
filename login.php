<?php
session_start();

$error_login = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $correo = trim($_POST['correo']);
    $password = trim($_POST['password']);
    
    $datos_a_enviar = json_encode(array(
        "correo" => $correo,
        "password" => $password
    ));

    // RUTA DE ODETH
    $url_odeth = "http://localhost/api/simulador_odeth.php"; 

    $ch = curl_init($url_odeth);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $datos_a_enviar);
    curl_setopt($ch, CURLOPT_HTTPHEADER, array(
        'Content-Type: application/json',
        'Content-Length: ' . strlen($datos_a_enviar)
    ));

    $respuesta_json = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($http_code == 200) { 
        $datos_usuario = json_decode($respuesta_json);
        
        if (isset($datos_usuario->nombre) && isset($datos_usuario->idusuario)) {
            $_SESSION['idusuario'] = $datos_usuario->idusuario;
            $_SESSION['nombreusuario'] = $datos_usuario->nombre;
            $_SESSION['rolusuario'] = isset($datos_usuario->rol) ? $datos_usuario->rol : 'Operario';
            
            header("Location: index.php");
            exit();
        } else {
            $error_login = "Error del sistema central: Faltan datos en la respuesta.";
        }
        
    } elseif ($http_code == 401 || $http_code == 404) {
        $error_login = "Credenciales incorrectas. Verifica tu correo y contraseña.";
    } else {
        $error_login = "Error de conexión con el servidor central de autenticación.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso Seguro - QualityDoc</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel+Decorative:wght@700&family=Lato:wght@400;700&family=Playfair+Display:ital,wght@0,500;0,700;1,400&display=swap" rel="stylesheet">

    <style>
        :root {
            --dark-espresso: #1A120B;
            --mocha-brown: #3C2A21;
            --warm-taupe: #D5CEB8;
            --champagne-ivory: #F4F0E6;
            --gold-accent: #C4A45C;
            --text-dark: #2C241B;
            --error-red: #8B2E2E;
        }

        body {
            font-family: 'Lato', sans-serif;
            background-color: var(--champagne-ivory);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            color: var(--text-dark);
        }

        .login-card {
            background-color: white;
            padding: 40px 30px;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(26, 18, 11, 0.08);
            width: 100%;
            max-width: 400px;
            text-align: center;
            border-top: 4px solid var(--gold-accent);
        }

        .brand-text {
            font-family: 'Cinzel Decorative', cursive;
            color: var(--mocha-brown);
            font-size: 28px;
            margin-bottom: 5px;
        }
        .brand-dot {
            color: var(--gold-accent);
        }

        .login-card p {
            font-family: 'Playfair Display', serif;
            color: var(--mocha-brown);
            font-size: 16px;
            margin-bottom: 30px;
            font-style: italic;
        }

        .input-group {
            margin-bottom: 20px;
            text-align: left;
            position: relative;
        }

        .input-group label {
            display: block;
            color: var(--text-dark);
            font-size: 14px;
            margin-bottom: 8px;
            font-weight: 700;
        }

        .input-group input {
            width: 100%;
            padding: 12px 15px 12px 40px; /* Espacio para el ícono */
            border: 1px solid var(--warm-taupe);
            border-radius: 8px;
            box-sizing: border-box;
            outline: none;
            font-family: 'Lato', sans-serif;
            transition: all 0.3s ease;
            background-color: #FAFAF8;
        }

        .input-group i {
            position: absolute;
            top: 38px;
            left: 15px;
            color: var(--gold-accent);
        }

        .input-group input:focus {
            border-color: var(--gold-accent);
            box-shadow: 0 0 0 3px rgba(196, 164, 92, 0.2);
            background-color: white;
        }

        .btn-login {
            background: linear-gradient(135deg, var(--mocha-brown), var(--dark-espresso));
            color: white;
            border: none;
            padding: 12px;
            width: 100%;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            font-family: 'Lato', sans-serif;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 10px;
        }

        .btn-login:hover {
            background: linear-gradient(135deg, var(--dark-espresso), var(--mocha-brown));
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(26, 18, 11, 0.2);
        }

        .error-msj {
            color: var(--error-red);
            font-size: 14px;
            margin-bottom: 20px;
            font-weight: bold;
            background-color: rgba(139, 46, 46, 0.1);
            padding: 10px;
            border-radius: 6px;
            border-left: 3px solid var(--error-red);
        }
    </style>
</head>
<body>

    <div class="login-card">
        <div class="brand-text">Quality<span class="brand-dot">Doc</span></div>
        <p>Módulo de Consulta y Reportes</p>

        <?php if ($error_login !== ""): ?>
            <div class="error-msj"><i class="bi bi-exclamation-circle-fill"></i> <?= htmlspecialchars($error_login) ?></div>
        <?php endif; ?>

        <form method="POST" action="login.php">
            <div class="input-group">
                <label>Correo Electrónico Corporativo</label>
                <i class="bi bi-envelope"></i>
                <input type="email" name="correo" placeholder="ejemplo@qualitydoc.com" required>
            </div>
            <div class="input-group">
                <label>Contraseña</label>
                <i class="bi bi-key"></i>
                <input type="password" name="password" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn-login">Verificar e Ingresar</button>
        </form>
    </div>

</body>
</html>