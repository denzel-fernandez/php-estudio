<?php

$usuarios= [];
$usuario;
$visitas; 

if(isset($_COOKIE["user"]) && trim($_COOKIE["user"]) != ""){
    $usuario = $_COOKIE["user"];
}else{
    $usuario = "Invitado";
}

if(isset($_POST["usuario"]))
    $usuario = $_POST["usuario"];



if(isset($_COOKIE["users"]) && trim($_COOKIE["users"]) != ""){
    $usuarios = json_decode($_COOKIE["users"], true);
    if(!in_array($usuario, $usuarios))
        $usuarios[] = $usuario; 
}
if(isset($_COOKIE["visitas"])){
    $visitas = (int) $_COOKIE["visitas"] +1;
} else $visitas=1;

setcookie("user" , $usuario, time() + 3600);
setcookie("users" , json_encode($usuarios) , time() + 3600*24);
setcookie("visitas" , (string) $visitas , time() + 3600 * 24);
var_dump($usuarios)

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Contador de visitas</title>
</head>
<body>
    <?php if (!empty($usuario)): ?>
        <h2>Hola <?php echo $usuario; ?></h2>
    <?php else: ?>
        <h2>Hola</h2>
    <?php endif; ?>

    <p><?php 
            if($visitas >1) echo "Esta es visita numero $visitas";
            else echo "Esta es tu primera visita";
        ?></p>

    <form method="post">
        <label for="usuario">Nombre de usuario:</label>
        <input type="text" id="usuario" name="usuario">
        <button type="submit" name="log">Cambiar sesión</button>
        <br><br>
        <button type="submit" name="reset">Reiniciar contador</button>
        <?php foreach($usuarios as $usuario){?>
            <p> <?php echo "$usuario <br>";
         }?> </p>
    </form>
</body>
</html>
