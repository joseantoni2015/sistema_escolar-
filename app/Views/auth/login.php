<?php
session_start();

$error = "";
$usuario = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $usuario = trim($_POST["usuario"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($usuario === "" || $password === "") {
        $error = "Completa todos los campos.";
    } else {

        try {
            $conexion = new PDO(
                "mysql:host=localhost;dbname=mi_sistema;charset=utf8mb4",
                "root",
                "",
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                ]
            );

            // Permite buscar tanto por nombre de usuario como por correo electrónico
            $sql = "SELECT * FROM usuarios WHERE usuario = :usuario OR correo = :usuario LIMIT 1";

            $consulta = $conexion->prepare($sql);
            $consulta->execute(["usuario" => $usuario]);

            $datos = $consulta->fetch();

            if ($datos && password_verify($password, $datos["password"])) {

                session_regenerate_id(true);

                $_SESSION["id_usuario"] = $datos["id"];
                $_SESSION["usuario"] = $datos["usuario"];

                header("Location: dashboard.php");
                exit;

            } else {
                $error = "Usuario o contraseña incorrectos.";
            }

        } catch (PDOException $e) {
            $error = "Ocurrió un error al intentar iniciar sesión. Inténtalo más tarde.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión | Mi Sistema</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #F3F6FC;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            color: #0B1C30;
        }

        .login-container {
            width: 100%;
            max-width: 450px;
            padding: 20px;
        }

        .login-card {
            background: white;
            padding: 40px;
            border-radius: 12px;
            border-top: 4px solid #765B06;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
        }

        .logo {
            text-align: center;
            margin-bottom: 30px;
        }

        .logo-icon {
            width: 55px;
            height: 55px;
            background: #002147;
            color: white;
            border: 2px solid #765B06;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: auto auto 12px;
            font-size: 28px;
            font-weight: bold;
        }

        .logo h2 {
            color: #002147;
            text-transform: uppercase;
        }

        .logo p {
            color: #765B06;
            font-size: 11px;
            letter-spacing: 2px;
            margin-top: 5px;
        }

        .login-header {
            margin-bottom: 25px;
        }

        .login-header h1 {
            font-size: 29px;
            color: #002147;
            margin-bottom: 8px;
        }

        .login-header p {
            color: #666;
            font-size: 14px;
            line-height: 1.5;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .form-group input {
            width: 100%;
            padding: 13px;
            border: 1px solid #C4C6CF;
            border-radius: 6px;
            outline: none;
            font-size: 14px;
        }

        .form-group input:focus {
            border-color: #002147;
            box-shadow: 0 0 0 3px rgba(0, 33, 71, 0.1);
        }

        .password-box {
            position: relative;
        }

        .password-box input {
            padding-right: 75px;
        }

        .password-box button {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #002147;
            cursor: pointer;
            font-weight: bold;
            font-size: 13px;
        }

        .options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            font-size: 12px;
            margin-bottom: 25px;
        }

        .options a {
            color: #002147;
            text-decoration: none;
        }

        .btn-login {
            width: 100%;
            padding: 14px;
            background: #002147;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
        }

        .btn-login:hover {
            background: #163D68;
        }

        .alert {
            padding: 12px;
            background: #FEE2E2;
            color: #991B1B;
            border-radius: 6px;
            margin-bottom: 18px;
            font-size: 13px;
        }

        footer {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
            font-size: 12px;
            color: #666;
        }

        @media(max-width: 480px) {
            .login-card {
                padding: 25px;
            }
            .login-header h1 {
                font-size: 25px;
            }
        }
    </style>
</head>

<body>

    <div class="login-container">
        <div class="login-card">
            <div class="logo">
                <div class="logo-icon">M</div>
                <h2>Mi Sistema</h2>
                <p>PORTAL ADMINISTRATIVO</p>
            </div>

            <div class="login-header">
                <h1>Iniciar Sesión</h1>
                <p>Ingresa tus credenciales para acceder al sistema.</p>
            </div>

            <?php if ($error !== ""): ?>
                <div class="alert">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label>Correo electrónico o usuario</label>
                    <input
                        type="text"
                        name="usuario"
                        placeholder="Ingresa tu usuario o correo"
                        value="<?= htmlspecialchars($usuario) ?>"
                        autocomplete="username"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>Contraseña</label>
                    <div class="password-box">
                        <input
                            type="password"
                            name="password"
                            id="password"
                            placeholder="Ingresa tu contraseña"
                            autocomplete="current-password"
                            required
                        >
                        <button type="button" id="togglePassword">
                            Mostrar
                        </button>
                    </div>
                </div>

                <div class="options">
                    <label>
                        <input type="checkbox" name="remember">
                        Mantener sesión iniciada
                    </label>
                    <a href="#">¿Olvidaste tu contraseña?</a>
                </div>

                <button type="submit" class="btn-login">
                    Ingresar al Sistema
                </button>
            </form>
        </div>

        <footer>
            <span>© 2026 Mi Sistema</span>
            <span>Soporte Técnico</span>
        </footer>
    </div>

    <script>
        const togglePassword = document.getElementById("togglePassword");
        const password = document.getElementById("password");

        togglePassword.addEventListener("click", function () {
            if (password.type === "password") {
                password.type = "text";
                togglePassword.textContent = "Ocultar";
            } else {
                password.type = "password";
                togglePassword.textContent = "Mostrar";
            }
        });
    </script>
</body>
</html>