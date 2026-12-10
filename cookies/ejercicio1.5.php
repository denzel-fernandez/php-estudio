<?php

$usuarios = [];

if (isset($_COOKIE["listado"])){
    $var1 = explode("," , $_COOKIE["listado"]);
    foreach($var1 as $dato){
        $dni = substr($dato, 0, strpos($dato, ":"));
        $nombre = substr($dato, strpos($dato , ":")+1);
        $usuarios[$dni] = $nombre;
    }
    
}
if(isset($_POST["nombre"]) && isset($_POST["dni"])){
    $usuarios[$_POST["dni"]] = $_POST["nombre"];
}


$listalimpia = [];
    foreach ($usuarios as $dni => $nombre) {
        $listalimpia[] = "$dni:$nombre";
    }
setcookie("listado", implode(",", $listalimpia), time() + 3600 * 24 * 3);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Contador de visitas</title>
</head>
<body>
    <h1>Agregar usuarios</h1>
    <form method="POST">
        <input type="text" name="nombre" placeholder="NOMBRE"> 
        <input type="text" name="dni" placeholder="DNI"><br>
        <button type="submit">Enviar datos</button>

    </form>

    <h1>Listado de Usuarios</h1>
    <?php foreach ($usuarios as $key => $value) {
        echo "DNI: $key : Nombre: $value <br>" ;
    }
        
    ?>

</body>
</html>