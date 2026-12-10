<?php
session_start();
$nombre = $_SESSION["usuario"];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="estilos.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio</title>
</head>
<body>
    <header>
            <h3>AulaReservas</h3>
            <h3 class="margen">Sesión: <?php echo $_SESSION["usuario"]?>  <a href="login.php">Cerrar sesión</a></h3>
    </header>

    <main>
        <p>Hola, <?php echo($nombre)?></p>
        <p>¿Qué quieres hacer?</p>
        <a href="salas.php"><button>Salas disponibles</button></a>
        <a href="misreservas.php"><button>Ver tus reservas</button></a> <br><br>
        <?php if(count($_SESSION["reservas"]) > 0){?>
            <p>Próxima reserva: <?php $_SESSION["reservas"][0];}?></p>

    </main>

    <footer>

    </footer>
</body>
</html>