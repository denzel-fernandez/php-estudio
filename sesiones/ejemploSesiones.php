<?php
session_start(); // Inicia o recupera la sesión

$error = null;

// Comprueba que se hayan enviado ambos campos
if (isset($_POST["login"], $_POST["password"])) {
    $login = trim($_POST["login"]);
    $password = trim($_POST["password"]);

    // Rechaza campos vacíos o compuestos solo por espacios
    if ($login === "" || $password === "") {
        $error = "Debes completar el login y la contraseña.";
    } elseif ($login === $password) {
        $_SESSION["login"] = $login;

        // Inicializa o incrementa el contador de accesos
        if (isset($_SESSION["visitas"])) {
            $_SESSION["visitas"]++;
        } else {
            $_SESSION["visitas"] = 1;
        }
    } else {

        $error = "Login y contraseña incorrectos.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejemplo de sesiones</title>
</head>
<body>

<h1>Login</h1>

<form method="post">
    <label for="login">Login:</label>
    <input type="text" id="login" name="login" required>

    <label for="password">Contraseña:</label>
    <input type="password" id="password" name="password" required>

    <button type="submit">Entrar</button>
</form>

<?php if ($error !== null): ?>
    <p><?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?></p>
<?php endif; ?>

<?php if (isset($_SESSION["login"])): ?>
    <p>Usuario: <?= htmlspecialchars($_SESSION["login"], ENT_QUOTES, "UTF-8") ?></p>
    <p>Número de accesos: <?= (int) $_SESSION["visitas"] ?></p>
<?php endif; ?>

</body>
</html>