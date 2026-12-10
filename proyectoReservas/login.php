<?php
session_start();

$error = false;
$usuario = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = is_string($_POST['usuario'] ?? null) ? trim($_POST['usuario']) : '';
    $pass    = is_string($_POST['pass'] ?? null) ? $_POST['pass'] : '';
    $cuentas = usuarios();

    if (isset($cuentas[$usuario]) && $cuentas[$usuario]['password'] === $pass) {
        session_regenerate_id(true);
        $_SESSION['usuario'] = $usuario;
        if (!isset($_SESSION['reservas'])) {
            crear_reservas_ejemplo();
        }
        header('Location: inicio.php');
        exit();
    }
    $error = true;
}

cabecera('Login', false);
?>
    <section class="login">
        <div class="tarjeta">
            <h3 id="login">Inicio de sesión</h3>
            <form method="POST" action="login.php">
                <label for="user">Usuario</label>
                <input type="text" name="usuario" id="user" value="<?= esc($usuario) ?>" placeholder="Nombre de usuario">
                <label for="password">Contraseña</label>
                <input type="password" name="pass" id="password">
                <button type="submit" id="botonlogin">Entrar</button>
            </form>
            <?php if ($error) { ?>
                <p>Error: Usuario o contraseña incorrectos</p>
            <?php } ?>
        </div>
    </section>
<?php pie();
