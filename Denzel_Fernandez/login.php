<?php 

session_start();
$users = [
    'nombre' => "profe",
    'contrasenya' => "1234"
];
$userCorrecto;

if($_SERVER["REQUEST_METHOD"] === "POST" && $_POST["usuario"] === $users["nombre"] && $_POST["clave"] === $users["contrasenya"]){
    $userCorrecto = true;
    $_SESSION['usuario'] = 'profe';
    if($_POST["recordar"] === true){
        setcookie('usuario' , $_POST['usuario'], time() + 3600*24*7);
    }
    header("Location: menu.php");
    exit();
    
} else{
    $userCorrecto = false;
}

?>


<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Acceso</title>
</head>

<body>
    <h1>Cuaderno del profesor · Acceso</h1>
    <?php if($userCorrecto = false){?>
    <div>Usuario o contraseña incorrectos</div>
    <?php }?>
    <form action="login.php" method="post">
        <label for="usuario">Usuario</label><input id="usuario" name="usuario" required>
        <label for="clave">Contraseña</label><input id="clave" name="clave" type="password" required>
        <label><input type="checkbox" name="recordar"> Recordar mi usuario</label>
        <button type="submit">Entrar</button>
    </form>
</body>

</html>