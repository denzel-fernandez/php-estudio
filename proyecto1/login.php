<?php
session_abort();
session_start();
$_SESSION['usuarios']=[
    'ana' => ['nombre' => 'Ana', 'password' => '1234'],
    'luis' => ['nombre' => 'Luis', 'password' => 'abcd'],
];
$usuario = "";
$error = false;

if($_SERVER["REQUEST_METHOD"] === "POST"){

    if(trim($_POST["usuario"]) != "" && isset($_POST["pass"])){
        if(array_key_exists(strtolower($_POST["usuario"]) , $_SESSION['usuarios'])){
            if($_POST["pass"] === $_SESSION['usuarios'][strtolower($_POST["usuario"])]['password']){
                $_SESSION['usuario'] = $_POST["usuario"];
                header("Location: inicio.php");
                exit();
            }
        } 
        
    }
        $error = true;
}


?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="estilos.css">
        <title>Login</title>
    </head>

    <body>
        <section class="login">
            <div class="tarjeta">
                <h3 id="login">Inicio de sesión</h3>
                <form method="POST" action="login.php">
                    <input type="text" name="usuario" id="user" placeholder="Nombre de usuario"> <br>
                    <input type="password" name="pass" id="password"><br>
                    <button type="submit" id="botonlogin">Iniciar sesión</button>
                </form>
                <?php
                if($error == true){?>
                    <p class="error">Error: Usuario o contraseña incorrectos</p>
                <?php }?>
            </div>
        </section>
    </body>
</html>