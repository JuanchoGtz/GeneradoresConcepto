<?php 
require_once 'conexion.php';
session_start();
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = $_POST["usuario"];
    $contrasena = $_POST["contrasena"];

    $query = $conn->prepare("SELECT * FROM usuarios WHERE usuario = ?");
    $query->execute([$usuario]);
    $user = $query->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($contrasena, $user["contrasena"])) {
        $_SESSION["usuario"] = $user["usuario"];
        $_SESSION["rol"] = $user["rol"];

        if ($user["rol"] === "admin") {
            header("Location: admin.php");
        } else {
            header("Location: usuario.php");
        }
        exit();
    } else {
        $error = "Usuario o contraseña incorrectos.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <style>
        body {
            background-color: #ffffff;
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .login-container {
            background-color: #ffffff;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
            width: 320px;
            text-align: center;
        }
        .logo {
            width: 200px;  /* Ajusta el tamaño según el logo */
            height: auto;
            margin-bottom: 15px;
        }

        h2 {
            color: #6d3167;
        }

        input {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        button {
            width: 100%;
            padding: 10px;
            background-color: #023c4a;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }

        button:hover {
            background-color: #6d3167;
        }

        .error {
            color: red;
            margin-bottom: 10px;
        }

        .link {
            display: block;
            margin-top: 10px;
            color: #023c4a;
            text-decoration: none;
        }

        .link:hover {
            color: #6d3167;
        }
    </style>
</head>
<body>
    <div class="login-container">
    <img src="imagenes/logo.jfif" alt="Logo de la empresa" class="logo">
        <h2>Iniciar Sesión</h2>
        <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>
        <form method="post">
            <input type="text" name="usuario" placeholder="Usuario" required>
            <input type="password" name="contrasena" placeholder="Contraseña" required>
            <button type="submit">Ingresar</button>
        </form>
        <a class="link" href="usuarios.php">Continuar sin cuenta</a>
    </div>
</body>
</html>


